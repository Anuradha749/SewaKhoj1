@extends('backend.layout.admin')

@section('title', 'Admin Dashboard | SewaKhoj')
@section('page-heading', 'Dashboard Overview')

@section('content')

<!-- WELCOME -->
<div class="mb-8">
    <h2 class="text-2xl font-bold text-gray-900">
        Welcome, Admin 👋
    </h2>
    <p class="text-gray-500 mt-1">
        Here is an overview of your SewaKhoj platform.
    </p>
</div>

<!-- SUCCESS MESSAGE -->
@if(session('success'))
    <div class="mb-6 bg-green-100 text-green-700 p-4 rounded-lg">
        {{ session('success') }}
    </div>
@endif

<!-- STATISTICS -->
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-10">

    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
        <p class="text-gray-500 text-sm">Total Users</p>
        <h3 class="text-3xl font-extrabold text-brand mt-3">{{ $totalUsers }}</h3>
        <p class="text-xs text-gray-400 mt-2">Registered customers</p>
    </div>

    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
        <p class="text-gray-500 text-sm">Service Providers</p>
        <h3 class="text-3xl font-extrabold text-brand mt-3">{{ $totalProviders }}</h3>
        <p class="text-xs text-gray-400 mt-2">Provider accounts</p>
    </div>

    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
        <p class="text-gray-500 text-sm">Total Services</p>
        <h3 class="text-3xl font-extrabold text-brand mt-3">{{ $totalServices }}</h3>
        <p class="text-xs text-gray-400 mt-2">Published service listings</p>
    </div>

    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
        <p class="text-gray-500 text-sm">Categories</p>
        <h3 class="text-3xl font-extrabold text-brand mt-3">{{ $totalCategories }}</h3>
        <p class="text-xs text-gray-400 mt-2">Available service categories</p>
    </div>

</div>

<!-- QUICK ACTIONS -->
<div class="mb-10">
    <h2 class="text-xl font-bold text-gray-900 mb-5">Quick Actions</h2>

    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">

        <a href="#users" class="bg-white p-5 rounded-xl border border-gray-200 hover:border-brand hover:shadow-md transition">
            <span class="text-2xl">👥</span>
            <h3 class="font-bold mt-3">Manage Users</h3>
            <p class="text-sm text-gray-500 mt-1">View and manage accounts</p>
        </a>

        <a href="#providers" class="bg-white p-5 rounded-xl border border-gray-200 hover:border-brand hover:shadow-md transition">
            <span class="text-2xl">🛠️</span>
            <h3 class="font-bold mt-3">Manage Providers</h3>
            <p class="text-sm text-gray-500 mt-1">Manage service professionals</p>
        </a>

        <a href="#services" class="bg-white p-5 rounded-xl border border-gray-200 hover:border-brand hover:shadow-md transition">
            <span class="text-2xl">📋</span>
            <h3 class="font-bold mt-3">Manage Services</h3>
            <p class="text-sm text-gray-500 mt-1">Manage service listings</p>
        </a>

        <a href="#categories" class="bg-white p-5 rounded-xl border border-gray-200 hover:border-brand hover:shadow-md transition">
            <span class="text-2xl">📂</span>
            <h3 class="font-bold mt-3">Manage Categories</h3>
            <p class="text-sm text-gray-500 mt-1">Organise service categories</p>
        </a>

    </div>
</div>

<!-- USERS TABLE -->
<section id="users" class="bg-white rounded-xl shadow-sm border border-gray-100 mb-8">

    <div class="p-6">
        <h2 class="text-xl font-bold">Manage Users</h2>
        <p class="text-sm text-gray-500 mt-1">Registered customer accounts</p>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-gray-50 text-gray-500">
                <tr>
                    <th class="px-6 py-4">Name</th>
                    <th class="px-6 py-4">Email</th>
                    <th class="px-6 py-4">Account Type</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4">Actions</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-100">
                @forelse($users as $user)
                    <tr>
                        <td class="px-6 py-4 font-semibold">
                            {{ $user->name }}
                        </td>

                        <td class="px-6 py-4">
                            {{ $user->email }}
                        </td>

                        <td class="px-6 py-4">Normal User</td>

                        <td class="px-6 py-4">
                            {{ ucfirst($user->status ?? 'active') }}
                        </td>

                        <td class="px-6 py-4">
                            <form action="{{ route('admin.users.destroy', $user->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Are you sure you want to delete this customer?');">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="bg-red-100 text-red-700 px-4 py-2 rounded-lg text-sm font-semibold hover:bg-red-200">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-6 text-center text-gray-500">
                            No registered customers found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>

<!-- PROVIDERS TABLE -->
<section id="providers" class="bg-white rounded-xl shadow-sm border border-gray-100 mb-8">

    <div class="p-6">
        <h2 class="text-xl font-bold">Manage Service Providers</h2>
        <p class="text-sm text-gray-500 mt-1">Provider profiles and account status</p>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-gray-50 text-gray-500">
                <tr>
                    <th class="px-6 py-4">Provider</th>
                    <th class="px-6 py-4">Email</th>
                    <th class="px-6 py-4">Speciality</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4">Actions</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-100">
                @forelse($providers as $provider)
                    <tr>
                        <td class="px-6 py-4 font-semibold">
                            {{ $provider->name }}
                        </td>

                        <td class="px-6 py-4">
                            {{ $provider->email }}
                        </td>

                        <td class="px-6 py-4">
                            {{ $provider->services->pluck('category')->unique()->implode(', ') ?: 'No services listed' }}
                        </td>

                        <td class="px-6 py-4">
                            <span class="px-3 py-1 rounded-full text-xs
                                {{ ($provider->status ?? 'active') === 'active' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                {{ ucfirst($provider->status ?? 'active') }}
                            </span>
                        </td>

                        <td class="px-6 py-4">
                            <div class="flex flex-col gap-2">

                                <a href="{{ route('admin.providers.show', $provider->id) }}"
                                   class="bg-blue-100 text-blue-700 px-4 py-2 rounded-lg text-sm font-semibold text-center hover:bg-blue-200">
                                    View Details
                                </a>

                                <form action="{{ route('admin.providers.toggle-status', $provider->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Are you sure you want to change this provider status?');">

                                    @csrf
                                    @method('PATCH')

                                    <button type="submit"
                                            class="w-full px-4 py-2 rounded-lg text-sm font-semibold
                                            {{ ($provider->status ?? 'active') === 'active' ? 'bg-red-100 text-red-700 hover:bg-red-200' : 'bg-green-100 text-green-700 hover:bg-green-200' }}">
                                        {{ ($provider->status ?? 'active') === 'active' ? 'Deactivate' : 'Activate' }}
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-6 text-center text-gray-500">
                            No registered service providers found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>

<!-- SERVICES TABLE -->
<section id="services" class="bg-white rounded-xl shadow-sm border border-gray-100 mb-8">

    <div class="p-6">
        <h2 class="text-xl font-bold">Manage Services</h2>
        <p class="text-sm text-gray-500 mt-1">Services listed on SewaKhoj</p>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-gray-50 text-gray-500">
                <tr>
                    <th class="px-6 py-4">Service Name</th>
                    <th class="px-6 py-4">Category</th>
                    <th class="px-6 py-4">Provider</th>
                    <th class="px-6 py-4">Status</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-100">
                @forelse($services as $service)
                    <tr>
                        <td class="px-6 py-4 font-semibold">
                            {{ $service->title }}
                        </td>

                        <td class="px-6 py-4">
                            {{ $service->category }}
                        </td>

                        <td class="px-6 py-4">
                            {{ $service->user->name ?? 'Unknown Provider' }}
                        </td>

                        <td class="px-6 py-4">
                            <span class="px-3 py-1 rounded-full text-xs
                                {{ $service->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                                {{ ucfirst($service->status) }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-6 text-center text-gray-500">
                            No services found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>

<!-- CATEGORIES TABLE -->
<section id="categories" class="bg-white rounded-xl shadow-sm border border-gray-100 mb-8">

    <div class="p-6">
        <h2 class="text-xl font-bold">Manage Categories</h2>
        <p class="text-sm text-gray-500 mt-1">Organise available service categories</p>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-gray-50 text-gray-500">
                <tr>
                    <th class="px-6 py-4">Category Name</th>
                    <th class="px-6 py-4">Number of Services</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4">Actions</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-100">
                @forelse($categories as $category)
                    <tr>
                        <td class="px-6 py-4 font-semibold">
                            {{ $category->category }}
                        </td>

                        <td class="px-6 py-4">
                            {{ \App\Models\Service::where('category', $category->category)->count() }}
                        </td>

                        <td class="px-6 py-4">
                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs">
                                Active
                            </span>
                        </td>

                        <td class="px-6 py-4">-</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-6 text-center text-gray-500">
                            No categories found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>

<!-- SETTINGS -->
<section id="settings" class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
    <h2 class="text-xl font-bold">Admin Settings</h2>
    <p class="text-gray-500 text-sm mt-2">
        Platform settings and administrator account management will be added here.
    </p>
</section>

@endsection
