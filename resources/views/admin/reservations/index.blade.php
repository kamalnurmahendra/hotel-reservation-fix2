@extends('admin.layouts.app')

@section('content')
    <h4 class="mb-4">Reservations</h4>

    <a href="{{ route('admin.reservations.create') }}" class="btn btn-primary mb-3">
        + Add Reservation
    </a>

    <div class="card">
        <div class="card-body">
            <table class="table table-bordered table-hover">
                <thead class="thead-light">
                    <tr>
                        <th>#</th>
                        <th>Customer</th>
                        <th>Room</th>
                        <th>Check In</th>
                        <th>Check Out</th>
                        <th>Status</th>
                        <th width="150">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($reservations as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->guest_name }}</td>
                            <td>{{ $item->room->room_number ?? '-' }}</td>
                            <td>{{ $item->check_in->format('Y-m-d') }}</td>
                            <td>{{ $item->check_out->format('Y-m-d') }}</td>
                            <td>
                                <span class="badge badge-success">{{ $item->status }}</span>
                            </td>
                            <td>
                                <a href="{{ route('admin.reservations.edit', $item->id) }}"
                                    class="btn btn-sm btn-warning">Edit</a>

                                <form action="{{ route('admin.reservations.delete', $item->id) }}" method="POST"
                                    class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button onclick="return confirm('Delete this data?')" class="btn btn-sm btn-danger">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">
                                No reservations found
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection