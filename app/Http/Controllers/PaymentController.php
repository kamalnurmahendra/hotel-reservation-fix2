<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class PaymentController extends Controller
{
    /**
     * Display the payment/check-in page for a reservation
     */
    public function showPaymentForm($reservationId)
    {
        $reservation = Reservation::with(['room', 'user'])
            ->where('id', $reservationId)
            ->firstOrFail();

        // Check if user owns this reservation or is admin
        if (!Auth::user()->isAdmin() && $reservation->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access to this reservation.');
        }

        // Only show payment for reservations with pending payment status
        if ($reservation->payment_status === 'paid') {
            return redirect()->route('reservation.confirmation', $reservationId)
                ->with('info', 'This reservation has already been paid.');
        }

        // Check if the reservation is still valid (not past check-out date)
        if (\Carbon\Carbon::parse($reservation->check_out)->lt(\Carbon\Carbon::today())) {
            return redirect()->route('reservation.confirmation', $reservationId)
                ->with('error', 'This reservation has expired and can no longer be paid.');
        }

        // Calculate remaining days until check-in
        $daysUntilCheckIn = \Carbon\Carbon::today()->diffInDays(\Carbon\Carbon::parse($reservation->check_in), false);

        return view('payment.checkin', compact('reservation', 'daysUntilCheckIn'));
    }

    /**
     * Process the payment for check-in
     */
    public function processPayment(Request $request, $reservationId)
    {
        $reservation = Reservation::with(['room', 'user'])
            ->where('id', $reservationId)
            ->firstOrFail();

        // Check if user owns this reservation or is admin
        if (!Auth::user()->isAdmin() && $reservation->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access to this reservation.');
        }

        // Validate payment details
        $validatedData = $request->validate([
            'payment_method' => 'required|in:cash,card,bank_transfer',
            'card_number' => 'required_if:payment_method,card|regex:/^[0-9]{13,19}$/',
            'card_holder_name' => 'required_if:payment_method,card|string|max:255',
            'expiry_date' => 'required_if:payment_method,card|regex:/^(0[1-9]|1[0-2])\/([0-9]{2})$/',
            'cvv' => 'required_if:payment_method,card|regex:/^[0-9]{3,4}$/',
            'bank_reference' => 'required_if:payment_method,bank_transfer|string|max:100',
            'agree_to_terms' => 'required|accepted'
        ]);

        try {
            DB::beginTransaction();

            // Double-check reservation is still valid
            if ($reservation->payment_status === 'paid') {
                DB::rollback();
                return back()->with('error', 'This reservation has already been paid.');
            }

            // Update reservation payment status
            $reservation->update([
                'payment_status' => 'paid',
                'status' => 'confirmed', // Confirm reservation after payment
                'checked_in_at' => now(), // Mark as checked in
            ]);

            // Store payment details
            $paymentData = [
                'payment_method' => $request->payment_method,
                'payment_reference' => $this->generatePaymentReference($request->payment_method),
            ];

            // Add payment method specific data
            if ($request->payment_method === 'card') {
                $paymentData['card_last_four'] = substr($request->card_number, -4);
                $paymentData['card_holder_name'] = $request->card_holder_name;
            } elseif ($request->payment_method === 'bank_transfer') {
                $paymentData['bank_reference'] = $request->bank_reference;
            }

            // If admin is processing, log the payment
            if (Auth::user()->isAdmin()) {
                $paymentData['payment_processed_by'] = Auth::id();
            }

            $reservation->update($paymentData);

            DB::commit();

            $successMessage = 'Payment processed successfully! ';
            if (Auth::user()->isAdmin()) {
                $successMessage .= 'Guest has been checked in.';
            } else {
                $successMessage .= 'You are now checked in. Thank you for your stay!';
            }

            return redirect()->route('reservation.confirmation', $reservationId)
                ->with('success', $successMessage);

        } catch (\Exception $e) {
            DB::rollback();

            // Log the error for debugging
            \Log::error('Payment processing failed: ' . $e->getMessage());

            return back()->with('error', 'Payment processing failed. Please try again or contact support.')
                ->withInput();
        }
    }

    /**
     * Generate payment reference
     */
    private function generatePaymentReference($method)
    {
        $prefix = match ($method) {
            'cash' => 'CASH',
            'card' => 'CARD',
            'bank_transfer' => 'BANK',
            default => 'PAY'
        };

        return $prefix . date('Ymd') . strtoupper(\Illuminate\Support\Str::random(8));
    }

    /**
     * Show payment history for admin
     */
    public function paymentHistory()
    {
        $reservations = Reservation::with(['room', 'user'])
            ->where('payment_status', 'paid')
            ->latest()
            ->paginate(20);

        return view('admin.payments.history', compact('reservations'));
    }

    /**
     * Show pending check-ins for today
     */
    public function todayCheckIns()
    {
        $todayCheckIns = Reservation::with(['room', 'user'])
            ->whereDate('check_in', today())
            ->where('payment_status', 'pending')
            ->get();

        return view('admin.checkins.today', compact('todayCheckIns'));
    }
}