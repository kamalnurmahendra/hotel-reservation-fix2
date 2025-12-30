@extends('admin.layouts.app')
@section('title', 'Edit Room')
@section('page-title', 'Edit Room')
@section('content')
    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.rooms.update', $room->id) }}">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Name</label>
                        <input type="text" name="name" value="{{ old('name', $room->name) }}" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Price</label>
                        <input type="number" step="0.01" name="price" value="{{ old('price', $room->price) }}"
                            class="form-control" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Capacity</label>
                        <input type="number" name="capacity" value="{{ old('capacity', $room->capacity) }}"
                            class="form-control" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control"
                            rows="4">{{ old('description', $room->description) }}</textarea>
                    </div>
                    <div class="col-12 form-check">
                        <input class="form-check-input" type="checkbox" name="is_available" value="1" id="is_available" {{ old('is_available', $room->is_available) ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_available">Available</label>
                    </div>
                </div>
                <div class="mt-3">
                    <button class="btn btn-primary">Update</button>
                    <a href="{{ route('admin.rooms') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection