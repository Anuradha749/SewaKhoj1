@extends('backend.layout.admin')

@section('content')
<div class="container-fluid">

    <h2 class="mb-4">Provider Dashboard</h2>

    <div class="card shadow-sm p-4 mb-4">
        <h4>Welcome to SewaKhoj!</h4>

        <p>You are logged in as a Service Provider.</p>

        <p>
            Manage your services, update your prices,
            and connect with customers.
        </p>

        <div class="mt-3">
            <a href="{{ route('provider.services.create') }}"
                class="btn btn-primary me-2">
                + Add New Service
            </a>

            <a href="{{ route('provider.services.index') }}"
                class="btn btn-success">
                My Services
            </a>
        </div>
    </div>

    <div class="row">

        <div class="col-md-6 mb-3">
            <div class="card shadow-sm p-4">
                <h5>Add Services</h5>
                <p>List your services so customers can find you.</p>

                <a href="{{ route('provider.services.create') }}"
                    class="btn btn-outline-primary">
                    Add Service
                </a>
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <div class="card shadow-sm p-4">
                <h5>Manage Services</h5>
                <p>View, edit and delete your existing services.</p>

                <a href="{{ route('provider.services.index') }}"
                    class="btn btn-outline-success">
                    Manage Services
                </a>
            </div>
        </div>

    </div>

</div>
@endsection
