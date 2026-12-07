
@extends('backend.layout.admin')

@section('content')
<div class="container-fluid">

    <div class="card shadow-sm p-4">
        <h2 class="mb-4">Edit Service</h2>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('provider.services.update', $service->id) }}"
            method="POST">

            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Service Category</label>
                <select name="category" class="form-control" required>
                    @foreach ([
                        'Plumbing',
                        'Electrical',
                        'Cleaning',
                        'Carpentry',
                        'Painting',
                        'Appliance Repair'
                    ] as $category)
                        <option value="{{ $category }}"
                            {{ old('category', $service->category) == $category ? 'selected' : '' }}>
                            {{ $category }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Service Name</label>
                <input type="text" name="title"
                    class="form-control"
                    value="{{ old('title', $service->title) }}"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control"
                    rows="4">{{ old('description', $service->description) }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Price (NPR)</label>
                <input type="number" name="price"
                    class="form-control"
                    min="0" step="0.01"
                    value="{{ old('price', $service->price) }}"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">Location</label>
                <input type="text" name="location"
                    class="form-control"
                    value="{{ old('location', $service->location) }}"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">Availability</label>
                <input type="text" name="availability"
                    class="form-control"
                    value="{{ old('availability', $service->availability) }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-control" required>
                    <option value="active"
                        {{ old('status', $service->status) == 'active' ? 'selected' : '' }}>
                        Active
                    </option>
                    <option value="inactive"
                        {{ old('status', $service->status) == 'inactive' ? 'selected' : '' }}>
                        Inactive
                    </option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">
                Update Service
            </button>

            <a href="{{ route('provider.services.index') }}"
                class="btn btn-secondary">
                Cancel
            </a>

        </form>
    </div>

</div>
@endsection
