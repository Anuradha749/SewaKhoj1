
@extends('backend.layout.admin')

@section('content')
<div class="container-fluid">
    <div class="card shadow-sm p-4">
        <h2 class="mb-4">Add New Service</h2>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('provider.services.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Service Category</label>
                <select name="category" class="form-control" required>
                    <option value="">Select Category</option>
                    <option value="Plumbing">Plumbing</option>
                    <option value="Electrical">Electrical</option>
                    <option value="Cleaning">Cleaning</option>
                    <option value="Carpentry">Carpentry</option>
                    <option value="Painting">Painting</option>
                    <option value="Appliance Repair">Appliance Repair</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Service Name</label>
                <input type="text" name="title"
                    class="form-control" placeholder="Enter service name" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control"
                    rows="4" placeholder="Describe your service"></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Price (NPR)</label>
                <input type="number" name="price" class="form-control"
                    min="0" step="0.01" placeholder="Enter price" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Service Location</label>
                <input type="text" name="location" class="form-control"
                    placeholder="Enter your service location" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Availability</label>
                <input type="text" name="availability" class="form-control"
                    placeholder="Example: Sunday - Friday, 9 AM - 5 PM">
            </div>

            <button type="submit" class="btn btn-primary">
                Add Service
            </button>

            <a href="{{ route('provider.services.index') }}"
                class="btn btn-secondary">
                Cancel
            </a>
        </form>
    </div>
</div>
@endsection
