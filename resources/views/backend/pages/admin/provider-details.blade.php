@extends('backend.layout.admin')

@section('content')
<div class="container-fluid">

    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Provider Details</h2>
            <p class="text-gray-500 mt-1">View service provider information</p>
        </div>

        <a href="{{ route('admin.dashboard') }}"
           class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300">
            Back to Dashboard
        </a>
    </div>

    <!-- PROVIDER INFORMATION -->
    <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
        <h3 class="text-lg font-bold mb-5">Personal Information</h3>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <p class="text-sm text-gray-500">Full Name</p>
                <p class="font-semibold text-gray-800">{{ $user->name }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Email Address</p>
                <p class="font-semibold text-gray-800">{{ $user->email }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Phone Number</p>
                <p class="font-semibold text-gray-800">{{ $user->phone ?: 'Not provided' }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Location</p>
                <p class="font-semibold text-gray-800">{{ $user->location ?: 'Not provided' }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Account Type</p>
                <p class="font-semibold text-gray-800">Service Provider</p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Registered On</p>
                <p class="font-semibold text-gray-800">
                    {{ $user->created_at->format('d M Y') }}
                </p>
            </div>
        </div>
    </div>

    <!-- PROVIDER SERVICES -->
    <div class="bg-white rounded-xl shadow-sm p-6">
        <h3 class="text-lg font-bold mb-5">Services Listed by Provider</h3>

        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3">Service Name</th>
                        <th class="px-4 py-3">Category</th>
                        <th class="px-4 py-3">Price</th>
                        <th class="px-4 py-3">Location</th>
                        <th class="px-4 py-3">Status</th>
                    </tr>
                </thead>

                <tbody class="divide-y">
                    @forelse($user->services as $service)
                        <tr>
                            <td class="px-4 py-3 font-semibold">
                                {{ $service->title }}
                            </td>

                            <td class="px-4 py-3">
                                {{ $service->category }}
                            </td>

                            <td class="px-4 py-3">
                                Rs. {{ number_format($service->price, 2) }}
                            </td>

                            <td class="px-4 py-3">
                                {{ $service->location }}
                            </td>

                            <td class="px-4 py-3">
                                {{ ucfirst($service->status) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-6 text-center text-gray-500">
                                This provider has not listed any services yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
