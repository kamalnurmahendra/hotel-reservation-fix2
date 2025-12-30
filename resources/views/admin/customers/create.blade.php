@extends('admin.layouts.app')

@section('content')
    <h4 class="mb-4">Add Customer</h4>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.customers.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label>Name</label>
                    <input type="text" name="name" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Phone</label>
                    <input type="text" name="phone" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control">
                </div>

                <button class="btn btn-success">Save</button>
                <a href="{{ route('admin.customers.index') }}" class="btn btn-secondary">Back</a>
            </form>
        </div>
    </div>
@endsection