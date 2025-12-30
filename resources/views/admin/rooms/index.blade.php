@extends('admin.layouts.app')

@section('content')
    <div class="container-fluid">

        <h4>Rooms</h4>

        <a href="{{ route('admin.rooms.create') }}" class="btn btn-primary mb-3">
            Add Room
        </a>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <table class="table table-bordered align-middle">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Image</th> <!-- 🔥 tambahan -->
                    <th>Room Number</th>
                    <th>Type</th>
                    <th>Price</th>
                    <th width="180">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($rooms as $room)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <!-- IMAGE -->
                        <td class="text-center">
                            @if($room->images && count($room->images) > 0)
                                <img src="{{ asset($room->images[0]) }}" width="80" class="rounded">
                            @else
                                <span class="text-muted">No Image</span>
                            @endif
                        </td>

                        <td>{{ $room->room_number }}</td>
                        <td>{{ $room->room_type }}</td>
                        <td>Rp {{ number_format($room->price_per_night, 0, ',', '.') }}</td>
                        <td>
                            <a href="{{ route('admin.rooms.edit', $room->id) }}" class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <form action="{{ route('admin.rooms.delete', $room->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')

                                <button class="btn btn-danger btn-sm" onclick="return confirm('Hapus data?')">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

    </div>
@endsection