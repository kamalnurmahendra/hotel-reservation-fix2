<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Reservation;
use App\Models\User;
use App\Notifications\ReservationConfirmedNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ReservationController extends Controller
{
    public function checkAvailability(Request $request)
    {
        $request->validate([
            'check_in' => 'required|date|after_or_equal:today',
            'check_out' => 'required|date|after:check_in',
            'guests' => 'required|integer|min:1'
        ]);

        $checkIn = \Carbon\Carbon::parse($request->check_in);
        $checkOut = \Carbon\Carbon::parse($request->check_out);
        $nights = $checkIn->diffInDays($checkOut);

        $availableRooms = Room::where('is_available', true)
            ->where('capacity', '>=', $request->guests)
            ->where('available_rooms', '>', 0)
            ->get()
            ->filter(function ($room) use ($checkIn, $checkOut) {
                // Count existing reservations for the room during the requested period
                $reservedCount = $room->reservations()
                    ->where(function ($query) use ($checkIn, $checkOut) {
                    $query->whereBetween('check_in', [$checkIn, $checkOut])
                        ->orWhereBetween('check_out', [$checkIn, $checkOut])
                        ->orWhere(function ($q) use ($checkIn, $checkOut) {
                            $q->where('check_in', '<=', $checkIn)
                                ->where('check_out', '>=', $checkOut);
                        });
                })
                    ->whereIn('status', ['confirmed', 'pending'])
                    ->count();

                // Room is available if available_rooms > reserved_count
                return $room->available_rooms > $reservedCount;
            })
            ->map(function ($room) use ($checkIn, $checkOut, $nights, $request) {
                // Calculate total price and add calculated fields
                $room->total_price = $room->price_per_night * $nights;
                $room->nights = $nights;
                $room->check_in = $checkIn->format('Y-m-d');
                $room->check_out = $checkOut->format('Y-m-d');
                $room->guests = $request->guests;

                return $room;
            });

        return view('hotel.availability', compact('availableRooms', 'checkIn', 'checkOut', 'nights', 'request'));
    }

    public function create(Request $request, $roomId)
    {
        // Check if user is authenticated
        if (!Auth::check()) {
            return redirect()->guest(route('login'))
                ->with('info', 'Please login to make a reservation.');
        }

        $room = Room::findOrFail($roomId);

        // Validate that the room is available
        if (!$room->is_available || $room->available_rooms <= 0) {
            return redirect()->route('room.detail', $roomId)
                ->with('error', 'This room is currently not available.');
        }

        // Only validate booking dates if they are provided
        if ($request->has(['check_in', 'check_out', 'guests'])) {
            $request->validate([
                'check_in' => 'required|date|after_or_equal:today',
                'check_out' => 'required|date|after:check_in',
                'guests' => 'required|integer|min:1|max:' . $room->capacity
            ]);

            // Validate that the room is still available for the requested dates
            $checkIn = \Carbon\Carbon::parse($request->check_in);
            $checkOut = \Carbon\Carbon::parse($request->check_out);

            $reservedCount = $room->reservations()
                ->where(function ($query) use ($checkIn, $checkOut) {
                    $query->whereBetween('check_in', [$checkIn, $checkOut])
                        ->orWhereBetween('check_out', [$checkIn, $checkOut])
                        ->orWhere(function ($q) use ($checkIn, $checkOut) {
                            $q->where('check_in', '<=', $checkIn)
                                ->where('check_out', '>=', $checkOut);
                        });
                })
                ->whereIn('status', ['confirmed', 'pending'])
                ->count();

            if ($reservedCount >= $room->available_rooms) {
                return redirect()->route('room.detail', $roomId)
                    ->with('error', 'This room is no longer available for the selected dates.');
            }

            // Calculate total price for display
            $nights = $checkIn->diffInDays($checkOut);
            $totalPrice = $room->price_per_night * $nights;

            // Pre-fill guest information if user is logged in
            $prefilledData = [
                'check_in' => $request->check_in,
                'check_out' => $request->check_out,
                'guests' => $request->guests,
                'total_price' => $totalPrice,
                'nights' => $nights
            ];
        } else {
            // No booking dates provided, use defaults
            $prefilledData = [
                'check_in' => '',
                'check_out' => '',
                'guests' => '',
                'total_price' => 0,
                'nights' => 0
            ];
        }

        // Pre-fill guest information if user is logged in
        if (Auth::check()) {
            $prefilledData['guest_name'] = Auth::user()->name;
            $prefilledData['guest_email'] = Auth::user()->email;
            $prefilledData['guest_phone'] = Auth::user()->phone ?? '';
        }

        return view('hotel.reservation', compact('room', 'prefilledData'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'guest_name' => 'required|string|max:255',
            'guest_email' => 'required|email',
            'guest_phone' => 'required|string|max:20',
            'check_in' => 'required|date|after_or_equal:today',
            'check_out' => 'required|date|after:check_in',
            'guests' => 'required|integer|min:1',
            'special_requests' => 'nullable|string|max:1000'
        ]);

        $room = Room::findOrFail($request->room_id);

        // Validate room capacity
        if ($request->guests > $room->capacity) {
            return back()->with('error', 'Number of guests exceeds room capacity.')
                ->withInput();
        }

        // Check if room is still available for the requested dates
        $checkIn = \Carbon\Carbon::parse($request->check_in);
        $checkOut = \Carbon\Carbon::parse($request->check_out);

        $reservedCount = $room->reservations()
            ->where(function ($query) use ($checkIn, $checkOut) {
                $query->whereBetween('check_in', [$checkIn, $checkOut])
                    ->orWhereBetween('check_out', [$checkIn, $checkOut])
                    ->orWhere(function ($q) use ($checkIn, $checkOut) {
                        $q->where('check_in', '<=', $checkIn)
                            ->where('check_out', '>=', $checkOut);
                    });
            })
            ->whereIn('status', ['confirmed', 'pending'])
            ->count();

        if ($reservedCount >= $room->available_rooms) {
            return back()->with('error', 'This room is no longer available for the selected dates.')
                ->withInput();
        }

        // Calculate total price using Carbon
        $nights = $checkIn->diffInDays($checkOut);
        $totalPrice = $room->price_per_night * $nights;

        // If user is logged in, use their data as guest information
        $guestName = $request->guest_name;
        $guestEmail = $request->guest_email;
        $guestPhone = $request->guest_phone;

        if (Auth::check()) {
            $user = Auth::user();
            // Use customer's name if not provided
            if (empty($request->guest_name)) {
                $guestName = $user->name;
            }
            // Use customer's email if not provided
            if (empty($request->guest_email)) {
                $guestEmail = $user->email;
            }
            // Use customer's phone if not provided
            if (empty($request->guest_phone)) {
                $guestPhone = $user->phone ?? '';
            }
        }

        $reservation = Reservation::create([
            'room_id' => $room->id,
            'user_id' => Auth::id(), // Link to user if logged in
            // Ensure customer_name is never null when inserting into DB
            'customer_name' => !empty($guestName) ? $guestName : ($guestEmail ?? 'Guest'), // Keep for compatibility
            'guest_name' => !empty($guestName) ? $guestName : null,
            'guest_email' => $guestEmail ?? null,
            'guest_phone' => $guestPhone ?? null,
            'customer_phone' => $guestPhone, // Keep for compatibility
            'check_in' => $request->check_in,
            'check_out' => $request->check_out,
            'number_of_guests' => $request->guests,
            'total_price' => $totalPrice,
            'special_requests' => $request->special_requests,
            'reservation_code' => Reservation::generateReservationCode(),
            'status' => 'pending', // Set to pending, user will confirm
            'payment_status' => 'pending' // Payment collected at check-in
        ]);

        // If the user is not authenticated, store this reservation id in session so it can be linked after login
        if (!Auth::check()) {
            session([
                'pending_reservation_id' => $reservation->id,
                'pending_reservation_message' => 'Please login or register to confirm your booking.'
            ]);

            return redirect()->guest(route('login'))
                ->with('info', 'Your reservation has been saved. Please login or register to confirm your booking.');
        }

        // Redirect to confirmation page for logged-in users
        return redirect()->route('reservation.confirmation', $reservation->id)
            ->with('success', 'Reservation created successfully! Please confirm your booking.');
    }

    public function confirmation($id)
    {
        $reservation = Reservation::with('room', 'user')->findOrFail($id);

        // Redirect guest to login, then check authorization for non-admin users
        if (!Auth::check()) {
            return redirect()->guest(route('login'))
                ->with('info', 'Please login to view this reservation.');
        }

        if (!Auth::user()->isAdmin() && $reservation->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access to this reservation.');
        }

        return view('hotel.confirmation', compact('reservation'));
    }

    public function confirmReservation($id)
    {
        $reservation = Reservation::findOrFail($id);

        // Redirect guest to login, then check authorization for non-admin users
        if (!Auth::check()) {
            return redirect()->guest(route('login'))
                ->with('info', 'Please login to confirm this reservation.');
        }

        if (!Auth::user()->isAdmin() && $reservation->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access to this reservation.');
        }

        // Update status to confirmed
        $reservation->update(['status' => 'confirmed']);

        // Notify admins about the confirmed reservation
        $admins = User::where('role', 'admin')->get();
        foreach ($admins as $admin) {
            $admin->notify(new ReservationConfirmedNotification($reservation));
        }

        return redirect()->route('reservations.my')
            ->with('success', 'Reservation confirmed successfully! Your reservation code is: ' . $reservation->reservation_code);
    }

    /**
     * Get check-in link for customer
     */
    public function getCheckInLink($id)
    {
        $reservation = Reservation::findOrFail($id);

        // Only allow customers to get check-in link for their own reservations
        if (!Auth::check() || $reservation->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access.');
        }

        // Allow check-in from the day before arrival date
        $checkInDate = \Carbon\Carbon::parse($reservation->check_in);
        $today = \Carbon\Carbon::today();

        if ($today->lt($checkInDate->subDay()) || $reservation->payment_status === 'paid') {
            return back()->with('info', 'Check-in is only available from the day before your arrival date.');
        }

        return redirect()->route('payment.checkin', $reservation->id);
    }

    /**
     * Show customer's pending reservations for payment
     */
    public function pendingPayments()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $pendingReservations = Reservation::where('user_id', Auth::id())
            ->where('payment_status', 'pending')
            ->with('room')
            ->where('check_in', '>=', \Carbon\Carbon::yesterday())
            ->orderBy('check_in')
            ->get();

        return view('hotel.pending-payments', compact('pendingReservations'));
    }

    public function myReservations()
    {
        $reservations = Reservation::where('user_id', Auth::id())
            ->with('room')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('hotel.my-reservations', compact('reservations'));
    }

    /**
     * Show check-out form for a reservation
     */
    public function checkOutForm($id)
    {
        $reservation = Reservation::with('room', 'user')->findOrFail($id);

        // Check if user can access this reservation
        if (!Auth::check() || (!Auth::user()->isAdmin() && $reservation->user_id !== Auth::id())) {
            abort(403, 'Unauthorized access to this reservation.');
        }

        // Check if reservation is eligible for check-out
        if ($reservation->status !== 'checked_in') {
            return redirect()->route('reservations.my')
                ->with('error', 'This reservation is not eligible for check-out.');
        }

        // Calculate billing information
        $billingInfo = $this->calculateCheckOutBill($reservation);

        return view('hotel.checkout', compact('reservation', 'billingInfo'));
    }

    /**
     * Process check-out with final calculations
     */
    public function processCheckOut(Request $request, $id)
    {
        $request->validate([
            'actual_check_out' => 'required|date|after_or_equal:' . $request->check_in,
            'additional_charges' => 'nullable|numeric|min:0',
            'additional_charges_description' => 'nullable|string|max:500',
            'notes' => 'nullable|string|max:1000'
        ]);

        $reservation = Reservation::with('room')->findOrFail($id);

        // Check if user can process this check-out
        if (!Auth::check() || !Auth::user()->isAdmin()) {
            abort(403, 'Only administrators can process check-outs.');
        }

        // Calculate final billing
        $billingInfo = $this->calculateCheckOutBill($reservation, $request);

        // Update reservation with check-out information
        $reservation->update([
            'checked_out_at' => $request->actual_check_out,
            'final_amount' => $billingInfo['final_amount'],
            'late_checkout_fee' => $billingInfo['late_checkout_fee'],
            'early_checkout_discount' => $billingInfo['early_checkout_discount'],
            'additional_charges' => $billingInfo['additional_charges'],
            'service_charge' => $billingInfo['service_charge'],
            'tax_amount' => $billingInfo['tax_amount'],
            'checkout_details' => json_encode([
                'actual_check_out' => $request->actual_check_out,
                'additional_charges_description' => $request->additional_charges_description,
                'notes' => $request->notes,
                'calculated_at' => now()
            ]),
            'checkout_processed_by' => Auth::id(),
            'status' => 'completed'
        ]);

        return redirect()->route('reservations.my')
            ->with('success', 'Check-out processed successfully! Final amount: Rp ' . number_format($billingInfo['final_amount'], 0, ',', '.'));
    }

    /**
     * Calculate check-out bill with comprehensive formulas
     */
    private function calculateCheckOutBill($reservation, $request = null)
    {
        $room = $reservation->room;
        $checkInDate = \Carbon\Carbon::parse($reservation->check_in);
        $scheduledCheckOut = \Carbon\Carbon::parse($reservation->check_out);
        $actualCheckOut = $request ? \Carbon\Carbon::parse($request->actual_check_out) : now();

        // Base calculation: nights stayed
        $nightsStayed = $checkInDate->diffInDays($actualCheckOut->copy()->endOfDay());
        $nightsStayed = max(1, $nightsStayed); // Minimum 1 night

        // 1. Base Room Charge
        $baseRoomCharge = $room->price_per_night * $nightsStayed;

        // 2. Late Check-out Fee Calculation
        $lateCheckoutFee = 0;
        if ($actualCheckOut->gt($scheduledCheckOut)) {
            $lateHours = $actualCheckOut->diffInHours($scheduledCheckOut);
            if ($lateHours > 0) {
                // Late check-out fee: 50% of nightly rate for first 2 hours, full rate after 2 hours
                if ($lateHours <= 2) {
                    $lateCheckoutFee = ($room->price_per_night * 0.5);
                } else {
                    $lateCheckoutFee = $room->price_per_night;
                }
            }
        }

        // 3. Early Check-out Discount
        $earlyCheckoutDiscount = 0;
        if ($actualCheckOut->lt($scheduledCheckOut)) {
            // Early check-out discount: 50% of unused nights
            $unusedNights = $scheduledCheckOut->diffInDays($actualCheckOut->copy()->endOfDay());
            if ($unusedNights > 0) {
                $earlyCheckoutDiscount = ($room->price_per_night * $unusedNights * 0.5);
            }
        }

        // 4. Additional Charges
        $additionalCharges = 0;
        $additionalChargesDescription = '';
        if ($request && $request->additional_charges > 0) {
            $additionalCharges = $request->additional_charges;
            $additionalChargesDescription = $request->additional_charges_description ?? '';
        }

        // 5. Service Charge (10% of room charge + additional charges)
        $serviceCharge = ($baseRoomCharge + $additionalCharges) * 0.10;

        // 6. Tax Amount (11% VAT)
        $subtotal = $baseRoomCharge + $lateCheckoutFee + $additionalCharges + $serviceCharge - $earlyCheckoutDiscount;
        $taxAmount = $subtotal * 0.11;

        // 7. Final Amount
        $finalAmount = $subtotal + $taxAmount;

        return [
            'nights_stayed' => $nightsStayed,
            'base_room_charge' => $baseRoomCharge,
            'late_checkout_fee' => $lateCheckoutFee,
            'early_checkout_discount' => $earlyCheckoutDiscount,
            'additional_charges' => $additionalCharges,
            'additional_charges_description' => $additionalChargesDescription,
            'service_charge' => $serviceCharge,
            'tax_amount' => $taxAmount,
            'subtotal' => $subtotal,
            'final_amount' => $finalAmount,
            'check_in_date' => $checkInDate,
            'scheduled_check_out' => $scheduledCheckOut,
            'actual_check_out' => $actualCheckOut
        ];
    }

    /**
     * Get reservation billing summary for admin
     */
    public function billingSummary($id)
    {
        $reservation = Reservation::with('room', 'user')->findOrFail($id);

        if (!Auth::check() || !Auth::user()->isAdmin()) {
            abort(403, 'Unauthorized access.');
        }

        $billingInfo = $this->calculateCheckOutBill($reservation);

        return response()->json([
            'reservation' => $reservation,
            'billing' => $billingInfo
        ]);
    }

    /**
     * Quick check-out for checked-in reservations
     */
    public function quickCheckOut($id)
    {
        $reservation = Reservation::with('room')->findOrFail($id);

        if (!Auth::check() || !Auth::user()->isAdmin()) {
            abort(403, 'Unauthorized access.');
        }

        if ($reservation->status !== 'checked_in') {
            return back()->with('error', 'Reservation is not in checked-in status.');
        }

        // Process immediate check-out at scheduled time
        $billingInfo = $this->calculateCheckOutBill($reservation);

        $reservation->update([
            'checked_out_at' => now(),
            'final_amount' => $billingInfo['final_amount'],
            'late_checkout_fee' => $billingInfo['late_checkout_fee'],
            'early_checkout_discount' => $billingInfo['early_checkout_discount'],
            'additional_charges' => $billingInfo['additional_charges'],
            'service_charge' => $billingInfo['service_charge'],
            'tax_amount' => $billingInfo['tax_amount'],
            'checkout_details' => json_encode([
                'quick_checkout' => true,
                'calculated_at' => now()
            ]),
            'checkout_processed_by' => Auth::id(),
            'status' => 'completed'
        ]);

        return back()->with('success', 'Quick check-out completed successfully!');
    }
}