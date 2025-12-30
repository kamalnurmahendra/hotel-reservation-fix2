<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            // Check if there's a pending reservation that needs to be linked
            $pendingReservationId = session('pending_reservation_id');
            if ($pendingReservationId) {
                // Link the reservation to the logged-in user
                $reservation = \App\Models\Reservation::find($pendingReservationId);
                if ($reservation && !$reservation->user_id) {
                    $reservation->update(['user_id' => Auth::id()]);

                    // Clear the session data
                    session()->forget(['pending_reservation_id', 'pending_reservation_message']);

                    // Redirect to my reservations with success message
                    return redirect()->route('reservations.my')
                        ->with('success', 'Login successful! Your reservation has been linked to your account.');
                }
            }

            // Redirect based on user role
            if (Auth::user()->isAdmin()) {
                return redirect()->intended(route('admin.dashboard'));
            }

            return redirect()->intended(route('home'));
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function showRegisterForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ]);
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => bcrypt($data['password']),
            'role' => 'customer' // Default role for registrations
        ]);
        Auth::login($user);

        // Check if there's a pending reservation that needs to be linked
        $pendingReservationId = session('pending_reservation_id');
        if ($pendingReservationId) {
            // Link the reservation to the newly registered user
            $reservation = \App\Models\Reservation::find($pendingReservationId);
            if ($reservation && !$reservation->user_id) {
                $reservation->update(['user_id' => $user->id]);

                // Clear the session data
                session()->forget(['pending_reservation_id', 'pending_reservation_message']);

                // Redirect to my reservations with success message
                return redirect()->route('reservations.my')
                    ->with('success', 'Registration successful! Your reservation has been linked to your account.');
            }
        }

        return redirect()->intended(route('home'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home');
    }
}
