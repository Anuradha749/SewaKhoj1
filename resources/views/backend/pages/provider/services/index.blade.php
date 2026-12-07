
@extends('backend.layout.admin')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>My Services</h2>

        <a href="{{ route('provider.services.create') }}"
            class="btn btn-primary">
            + Add New Service
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if ($services->isEmpty())
        <div class="card shadow-sm p-4 text-center">
            <h5>No Services Added Yet</h5>
            <p>Start by adding your first service.</p>

            <a href="{{ route('provider.services.create') }}"
                class="btn btn-primary">
                Add Your First Service
            </a>
        </div>
    @else

        <div class="card shadow-sm">
            <div class="table-responsive">
                <table class="table table-bordered table-hover mb-0">

                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Category</th>
                            <th>Service Name</th>
                            <th>Price (NPR)</th>
                            <th>Location</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($services as $service)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $service->category }}</td>
                                <td>{{ $service->title }}</td>
                                <td>Rs. {{ number_format($service->price, 2) }}</td>
                                <td>{{ $service->location }}</td>
                                <td>
                                    <span class="badge {{ $service->status == 'active' ? 'bg-success' : 'bg-secondary' }}">
                                        {{ ucfirst($service->status) }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('provider.services.edit', $service->id) }}"
                                        class="btn btn-sm btn-warning">
                                        Edit
                                    </a>

                                    <form action="{{ route('provider.services.destroy', $service->id) }}"
                                        method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('Are you sure you want to delete this service?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="btn btn-sm btn-danger">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>
        </div>

    @endif

</div>
@endsection
