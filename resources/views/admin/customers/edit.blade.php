@extends('admin.layouts.app')

@section('content')
    <h4 class="mb-4">Edit Customer</h4>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.customers.update', $customer->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label>Name</label>
                    <input type="text" name="name" class="form-control" value="{{ $customer->name }}">
                </div>

                <div class="form-group">
                    <label>Phone</label>
                    <input type="text" name="phone" class="form-control" value="{{ $customer->phone }}">
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" value="{{ $customer->email }}">
                </div>

                <button class="btn btn-success">Update</button>
                <a href="{{ route('admin.customers.index') }}" class="btn btn-secondary">Back</a>
            </form>
        </div>
    </div>
@endsection