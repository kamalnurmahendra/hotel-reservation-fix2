@extends('admin.layouts.app')

@section('content')
    <div class="page-content">
        <div class="container-fluid">

            <h4>Add Room</h4>

            <form action="{{ route('rooms.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label>Room Number</label>
                    <input type="text" name="room_number" class="form-control @error('room_number') is-invalid @enderror"
                        value="{{ old('room_number') }}">
                    @error('room_number')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label>Type</label>
                    <input type="text" name="type" class="form-control @error('type') is-invalid @enderror"
                        value="{{ old('type') }}">
                    @error('type')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label>Price</label>
                    <input type="number" name="price" class="form-control @error('price') is-invalid @enderror"
                        value="{{ old('price') }}">
                    @error('price')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- 🔥 TAMBAHAN IMAGE -->
                <div class="mb-3">
                    <label>Room Image</label>
                    <input type="file" name="image" class="form-control @error('image') is-invalid @enderror">
                    @error('image')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button class="btn btn-primary">Save</button>
                <a href="{{ route('rooms.index') }}" class="btn btn-secondary">Back</a>
            </form>

        </div>
    </div>
@endsection