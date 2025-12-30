@extends('admin.layouts.app')

@section('content')
    <div class="container mt-4">
        <h3>Edit Reservation</h3>
        <div class="card p-4 shadow-sm">
            <form action="{{ route('admin.reservations.update', $reservation->id) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Customer Selection -->
                <div class="mb-3">
                    <label for="user_id" class="form-label">Customer</label>
                    <select name="user_id" id="user_id" class="form-select @error('user_id') is-invalid @enderror" required>
                        <option value="">-- Select Customer --</option>
                        @foreach($customers as $customer)
                            <option value="{{ $customer->id }}" {{ old('user_id', $reservation->user_id) == $customer->id ? 'selected' : '' }}>
                                {{ $customer->name }} ({{ $customer->email }})
                            </option>
                        @endforeach
                    </select>
                    @error('user_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Guest Name -->
                <div class="mb-3">
                    <label for="guest_name" class="form-label">Guest Name</label>
                    <input type="text" name="guest_name" id="guest_name"
                        class="form-control @error('guest_name') is-invalid @enderror" value="{{ old('guest_name', $reservation->guest_name) }}"
                        required>
                    @error('guest_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Guest Email -->
                <div class="mb-3">
                    <label for="guest_email" class="form-label">Guest Email</label>
                    <input type="email" name="guest_email" id="guest_email"
                        class="form-control @error('guest_email') is-invalid @enderror" value="{{ old('guest_email', $reservation->guest_email) }}"
                        required>
                    @error('guest_email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Guest Phone -->
                <div class="mb-3">
                    <label for="guest_phone" class="form-label">Guest Phone</label>
                    <input type="text" name="guest_phone" id="guest_phone"
                        class="form-control @error('guest_phone') is-invalid @enderror" value="{{ old('guest_phone', $reservation->guest_phone) }}">
                    @error('guest_phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Room Selection -->
                <div class="mb-3">
                    <label for="room_id" class="form-label">Room</label>
                    <select name="room_id" id="room_id" class="form-select @error('room_id') is-invalid @enderror" required>
                        <option value="">-- Select Room --</option>
                        @foreach($rooms as $room)
                            <option value="{{ $room->id }}" {{ old('room_id', $reservation->room_id) == $room->id ? 'selected' : '' }}>
                                {{ $room->room_number }} - {{ $room->room_type }}
                            </option>
                        @endforeach
                    </select>
                    @error('room_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Check-in Date -->
                <div class="mb-3">
                    <label for="check_in" class="form-label">Check In Date</label>
                    <input type="date" name="check_in" id="check_in"
                        class="form-control @error('check_in') is-invalid @enderror" value="{{ old('check_in', $reservation->check_in->format('Y-m-d')) }}"
                        required>
                    @error('check_in')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Check-out Date -->
                <div class="mb-3">
                    <label for="check_out" class="form-label">Check Out Date</label>
                    <input type="date" name="check_out" id="check_out"
                        class="form-control @error('check_out') is-invalid @enderror"
                        value="{{ old('check_out', $reservation->check_out->format('Y-m-d')) }}" required>
                    @error('check_out')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Number of Guests -->
                <div class="mb-3">
                    <label for="number_of_guests" class="form-label">Number of Guests</label>
                    <input type="number" name="number_of_guests" id="number_of_guests"
                        class="form-control @error('number_of_guests') is-invalid @enderror" value="{{ old('number_of_guests', $reservation->number_of_guests) }}"
                        min="1" required>
                    @error('number_of_guests')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Total Price -->
                <div class="mb-3">
                    <label for="total_price" class="form-label">Total Price</label>
                    <input type="number" name="total_price" id="total_price"
                        class="form-control @error('total_price') is-invalid @enderror" value="{{ old('total_price', $reservation->total_price) }}"
                        step="0.01" required>
                    @error('total_price')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Special Requests -->
                <div class="mb-3">
                    <label for="special_requests" class="form-label">Special Requests</label>
                    <textarea name="special_requests" id="special_requests"
                        class="form-control @error('special_requests') is-invalid @enderror">{{ old('special_requests', $reservation->special_requests) }}</textarea>
                    @error('special_requests')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Status -->
                <div class="mb-3">
                    <label for="status" class="form-label">Status</label>
                    <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
                        <option value="">-- Select Status --</option>
                        <option value="pending" {{ old('status', $reservation->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="confirmed" {{ old('status', $reservation->status) == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                        <option value="cancelled" {{ old('status', $reservation->status) == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        <option value="completed" {{ old('status', $reservation->status) == 'completed' ? 'selected' : '' }}>Completed</option>
                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Buttons -->
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="{{ route('admin.reservations') }}" class="btn btn-secondary">Back</a>
                </div>
            </form>
        </div>
    </div>
@endsection