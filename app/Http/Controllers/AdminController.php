<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Room;
use App\Models\Reservation;
use App\Models\User;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalRooms = Room::count();
        $availableRooms = Room::where('is_available', true)->count();
        $todayReservations = Reservation::whereDate('check_in', today())->count();
        $totalCustomers = User::count();
        $reservations = Reservation::with('room')->latest()->take(5)->get();
        return view('admin.dashboard', compact('totalRooms', 'availableRooms', 'todayReservations', 'totalCustomers', 'reservations'));
    }

    // Rooms
    public function rooms()
    {
        $rooms = Room::latest()->get();
        return view('admin.rooms.index', compact('rooms'));
    }

    public function createRoom()
    {
        return view('admin.rooms.create');
    }

    public function storeRoom(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'capacity' => 'required|integer',
            'description' => 'nullable|string',
        ]);
        $data['is_available'] = true;
        Room::create($data);
        return redirect()->route('admin.rooms')->with('success', 'Room created');
    }

    public function editRoom($id)
    {
        $room = Room::findOrFail($id);
        return view('admin.rooms.edit', compact('room'));
    }

    public function updateRoom(Request $request, $id)
    {
        $room = Room::findOrFail($id);
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'capacity' => 'required|integer',
            'description' => 'nullable|string',
            'is_available' => 'nullable|boolean',
        ]);
        $data['is_available'] = $request->boolean('is_available');
        $room->update($data);
        return redirect()->route('admin.rooms')->with('success', 'Room updated');
    }

    public function deleteRoom($id)
    {
        $room = Room::findOrFail($id);
        $room->delete();
        return redirect()->route('admin.rooms')->with('success', 'Room deleted');
    }

    // Reservations
    public function reservations()
    {
        $reservations = Reservation::with(['user', 'room'])->latest()->get();
        return view('admin.reservations.index', compact('reservations'));
    }

    public function createReservation()
    {
        $rooms = Room::where('is_available', true)->get();
        $customers = User::all();
        return view('admin.reservations.create', compact('rooms', 'customers'));
    }

    public function storeReservation(Request $request)
    {
        $data = $request->validate([
            'user_id' => 'required|exists:users,id',
            'room_id' => 'required|exists:rooms,id',
            'guest_name' => 'required|string|max:255',
            'guest_email' => 'required|email',
            'guest_phone' => 'nullable|string|max:30',
            'check_in' => 'required|date',
            'check_out' => 'required|date|after:check_in',
            'number_of_guests' => 'required|integer|min:1',
            'total_price' => 'required|numeric|min:0',
            'special_requests' => 'nullable|string',
            'status' => 'required|in:pending,confirmed,cancelled,completed',
        ]);
        $data['reservation_code'] = Reservation::generateReservationCode();
        Reservation::create($data);
        return redirect()->route('admin.reservations')->with('success', 'Reservation created');
    }

    public function editReservation($id)
    {
        $reservation = Reservation::findOrFail($id);
        $rooms = Room::all();
        $customers = User::all();
        return view('admin.reservations.edit', compact('reservation', 'rooms', 'customers'));
    }

    public function updateReservation(Request $request, $id)
    {
        $reservation = Reservation::findOrFail($id);
        $data = $request->validate([
            'user_id' => 'required|exists:users,id',
            'room_id' => 'required|exists:rooms,id',
            'guest_name' => 'required|string|max:255',
            'guest_email' => 'required|email',
            'guest_phone' => 'nullable|string|max:30',
            'check_in' => 'required|date',
            'check_out' => 'required|date|after:check_in',
            'number_of_guests' => 'required|integer|min:1',
            'total_price' => 'required|numeric|min:0',
            'special_requests' => 'nullable|string',
            'status' => 'required|in:pending,confirmed,cancelled,completed',
        ]);
        $reservation->update($data);
        return redirect()->route('admin.reservations')->with('success', 'Reservation updated');
    }

    public function deleteReservation($id)
    {
        $reservation = Reservation::findOrFail($id);
        $reservation->delete();
        return redirect()->route('admin.reservations')->with('success', 'Reservation deleted');
    }

    // Customers
    public function customers()
    {
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized access.');
        }

        $customers = User::byRole('customer')->latest()->get();
        return view('admin.customers.index', compact('customers'));
    }

    public function createCustomer()
    {
        return view('admin.customers.create');
    }

    public function storeCustomer(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'nullable|string|max:30',
            'password' => 'required|string|min:6',
        ]);
        $data['password'] = bcrypt($data['password']);
        User::create($data);
        return redirect()->route('admin.customers.index')->with('success', 'Customer created');
    }

    public function editCustomer($id)
    {
        $customer = User::findOrFail($id);
        return view('admin.customers.edit', compact('customer'));
    }

    public function updateCustomer(Request $request, $id)
    {
        $customer = User::findOrFail($id);
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $customer->id,
            'phone' => 'nullable|string|max:30',
            'password' => 'nullable|string|min:6',
        ]);
        if (!empty($data['password'])) {
            $data['password'] = bcrypt($data['password']);
        } else {
            unset($data['password']);
        }
        $customer->update($data);
        return redirect()->route('admin.customers.index')->with('success', 'Customer updated');
    }

    public function deleteCustomer($id)
    {
        $customer = User::findOrFail($id);
        $customer->delete();
        return redirect()->route('admin.customers.index')->with('success', 'Customer deleted');
    }
}
