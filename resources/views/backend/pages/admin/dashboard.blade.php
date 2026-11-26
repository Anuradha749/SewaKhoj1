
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

<!-- STATISTICS -->
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-10">

    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
        <p class="text-gray-500 text-sm">Total Users</p>
        <h3 class="text-3xl font-extrabold text-brand mt-3">1,250</h3>
        <p class="text-xs text-gray-400 mt-2">Registered customers</p>
    </div>

    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
        <p class="text-gray-500 text-sm">Service Providers</p>
        <h3 class="text-3xl font-extrabold text-brand mt-3">320</h3>
        <p class="text-xs text-gray-400 mt-2">Provider accounts</p>
    </div>

    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
        <p class="text-gray-500 text-sm">Total Services</p>
        <h3 class="text-3xl font-extrabold text-brand mt-3">185</h3>
        <p class="text-xs text-gray-400 mt-2">Published service listings</p>
    </div>

    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
        <p class="text-gray-500 text-sm">Categories</p>
        <h3 class="text-3xl font-extrabold text-brand mt-3">12</h3>
        <p class="text-xs text-gray-400 mt-2">Available service categories</p>
    </div>

</div>

<!-- QUICK ACTIONS -->
<div class="mb-10">
    <h2 class="text-xl font-bold text-gray-900 mb-5">
        Quick Actions
    </h2>

    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">

        <a href="#users"
           class="bg-white p-5 rounded-xl border border-gray-200 hover:border-brand hover:shadow-md transition">
            <span class="text-2xl">👥</span>
            <h3 class="font-bold mt-3">Manage Users</h3>
            <p class="text-sm text-gray-500 mt-1">View and manage accounts</p>
        </a>

        <a href="#providers"
           class="bg-white p-5 rounded-xl border border-gray-200 hover:border-brand hover:shadow-md transition">
            <span class="text-2xl">🛠️</span>
            <h3 class="font-bold mt-3">Manage Providers</h3>
            <p class="text-sm text-gray-500 mt-1">Manage service professionals</p>
        </a>

        <a href="#services"
           class="bg-white p-5 rounded-xl border border-gray-200 hover:border-brand hover:shadow-md transition">
            <span class="text-2xl">📋</span>
            <h3 class="font-bold mt-3">Manage Services</h3>
            <p class="text-sm text-gray-500 mt-1">Manage service listings</p>
        </a>

        <a href="#categories"
           class="bg-white p-5 rounded-xl border border-gray-200 hover:border-brand hover:shadow-md transition">
            <span class="text-2xl">📂</span>
            <h3 class="font-bold mt-3">Manage Categories</h3>
            <p class="text-sm text-gray-500 mt-1">Organise service categories</p>
        </a>

    </div>
</div>

<!-- USERS TABLE -->
<section id="users" class="bg-white rounded-xl shadow-sm border border-gray-100 mb-8">

    <div class="p-6 flex flex-wrap justify-between items-center gap-3">
        <div>
            <h2 class="text-xl font-bold">Manage Users</h2>
            <p class="text-sm text-gray-500 mt-1">Registered customer accounts</p>
        </div>

        <button type="button"
                class="bg-brand text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-brand-dark">
            + Add User
        </button>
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
                <tr>
                    <td class="px-6 py-4 font-semibold">Ram Sharma</td>
                    <td class="px-6 py-4">ram@example.com</td>
                    <td class="px-6 py-4">Normal User</td>
                    <td class="px-6 py-4">
                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs">Active</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <button type="button" class="text-brand font-semibold mr-3">Edit</button>
                        <button type="button" class="text-red-600 font-semibold">Delete</button>
                    </td>
                </tr>

                <tr>
                    <td class="px-6 py-4 font-semibold">Sita Thapa</td>
                    <td class="px-6 py-4">sita@example.com</td>
                    <td class="px-6 py-4">Normal User</td>
                    <td class="px-6 py-4">
                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs">Active</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <button type="button" class="text-brand font-semibold mr-3">Edit</button>
                        <button type="button" class="text-red-600 font-semibold">Delete</button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</section>

<!-- PROVIDERS TABLE -->
<section id="providers" class="bg-white rounded-xl shadow-sm border border-gray-100 mb-8">

    <div class="p-6 flex flex-wrap justify-between items-center gap-3">
        <div>
            <h2 class="text-xl font-bold">Manage Service Providers</h2>
            <p class="text-sm text-gray-500 mt-1">Provider profiles and approval status</p>
        </div>

        <button type="button"
                class="bg-brand text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-brand-dark">
            + Add Provider
        </button>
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
                <tr>
                    <td class="px-6 py-4 font-semibold">Hari Electrician</td>
                    <td class="px-6 py-4">hari@example.com</td>
                    <td class="px-6 py-4">Electrical Work</td>
                    <td class="px-6 py-4">
                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs">Approved</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <button type="button" class="text-brand font-semibold mr-3">Edit</button>
                        <button type="button" class="text-red-600 font-semibold">Delete</button>
                    </td>
                </tr>

                <tr>
                    <td class="px-6 py-4 font-semibold">Maya Cleaning</td>
                    <td class="px-6 py-4">maya@example.com</td>
                    <td class="px-6 py-4">Cleaning</td>
                    <td class="px-6 py-4">
                        <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs">Pending</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <button type="button" class="text-brand font-semibold mr-3">Edit</button>
                        <button type="button" class="text-red-600 font-semibold">Delete</button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</section>

<!-- SERVICES TABLE -->
<section id="services" class="bg-white rounded-xl shadow-sm border border-gray-100 mb-8">

    <div class="p-6 flex flex-wrap justify-between items-center gap-3">
        <div>
            <h2 class="text-xl font-bold">Manage Services</h2>
            <p class="text-sm text-gray-500 mt-1">Services listed on SewaKhoj</p>
        </div>

        <button type="button"
                class="bg-brand text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-brand-dark">
            + Add Service
        </button>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-gray-50 text-gray-500">
                <tr>
                    <th class="px-6 py-4">Service Name</th>
                    <th class="px-6 py-4">Category</th>
                    <th class="px-6 py-4">Provider</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4">Actions</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-100">
                <tr>
                    <td class="px-6 py-4 font-semibold">Home Pipe Repair</td>
                    <td class="px-6 py-4">Plumbing</td>
                    <td class="px-6 py-4">Ram Plumbing</td>
                    <td class="px-6 py-4">
                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs">Published</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <button type="button" class="text-brand font-semibold mr-3">Edit</button>
                        <button type="button" class="text-red-600 font-semibold">Delete</button>
                    </td>
                </tr>

                <tr>
                    <td class="px-6 py-4 font-semibold">House Cleaning</td>
                    <td class="px-6 py-4">Cleaning</td>
                    <td class="px-6 py-4">Maya Cleaning</td>
                    <td class="px-6 py-4">
                        <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs">Pending</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <button type="button" class="text-brand font-semibold mr-3">Edit</button>
                        <button type="button" class="text-red-600 font-semibold">Delete</button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</section>

<!-- CATEGORIES TABLE -->
<section id="categories" class="bg-white rounded-xl shadow-sm border border-gray-100 mb-8">

    <div class="p-6 flex flex-wrap justify-between items-center gap-3">
        <div>
            <h2 class="text-xl font-bold">Manage Categories</h2>
            <p class="text-sm text-gray-500 mt-1">Organise available service categories</p>
        </div>

        <button type="button"
                class="bg-brand text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-brand-dark">
            + Add Category
        </button>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-gray-50 text-gray-500">
                <tr>
                    <th class="px-6 py-4">Category Name</th>
                    <th class="px-6 py-4">Description</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4">Actions</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-100">
                <tr>
                    <td class="px-6 py-4 font-semibold">Plumbing</td>
                    <td class="px-6 py-4">Pipe repairs and installations</td>
                    <td class="px-6 py-4">Active</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <button type="button" class="text-brand font-semibold mr-3">Edit</button>
                        <button type="button" class="text-red-600 font-semibold">Delete</button>
                    </td>
                </tr>

                <tr>
                    <td class="px-6 py-4 font-semibold">Cleaning</td>
                    <td class="px-6 py-4">Home and office cleaning</td>
                    <td class="px-6 py-4">Active</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <button type="button" class="text-brand font-semibold mr-3">Edit</button>
                        <button type="button" class="text-red-600 font-semibold">Delete</button>
                    </td>
                </tr>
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
