
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard | SewaKhoj')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 text-gray-800 antialiased">

<div class="min-h-screen md:flex">

    <!-- SIDEBAR -->
    <aside class="bg-brand-dark text-white w-full md:w-64 md:min-h-screen p-6">

        <a href="/admin/dashboard" class="text-2xl font-extrabold">
            Sewa<span class="text-gold">Khoj</span>
        </a>

        <p class="text-xs text-gray-300 mt-2 uppercase tracking-widest">
            Administration
        </p>

        <nav class="mt-10 space-y-2">

            <a href="/admin/dashboard"
               class="block bg-white/10 text-white rounded-lg px-4 py-3 font-semibold">
                Dashboard
            </a>

            <a href="#users"
               class="block text-gray-200 hover:bg-white/10 rounded-lg px-4 py-3">
                Users
            </a>

            <a href="#providers"
               class="block text-gray-200 hover:bg-white/10 rounded-lg px-4 py-3">
                Service Providers
            </a>

            <a href="#services"
               class="block text-gray-200 hover:bg-white/10 rounded-lg px-4 py-3">
                Services
            </a>

            <a href="#categories"
               class="block text-gray-200 hover:bg-white/10 rounded-lg px-4 py-3">
                Categories
            </a>

            <a href="#settings"
               class="block text-gray-200 hover:bg-white/10 rounded-lg px-4 py-3">
                Settings
            </a>

        </nav>

        <div class="mt-10 border-t border-white/20 pt-6">
            <a href="/" class="block text-gray-300 hover:text-gold">
                ← Visit Website
            </a>

            <a href="/login" class="block text-gray-300 hover:text-gold mt-4">
                Logout
            </a>
        </div>

    </aside>

    <!-- MAIN CONTENT -->
    <div class="flex-1 min-w-0">

        <header class="bg-white border-b border-gray-200 px-6 py-5 flex justify-between items-center">
            <div>
                <h1 class="text-xl font-bold text-gray-900">
                    @yield('page-heading', 'Dashboard')
                </h1>
                <p class="text-sm text-gray-500">
                    Manage your SewaKhoj platform
                </p>
            </div>

            <div class="text-right">
                <p class="font-semibold text-brand">Administrator</p>
                <p class="text-xs text-gray-500">Admin Panel</p>
            </div>
        </header>

        <main class="p-6 md:p-8">
            @yield('content')
        </main>

    </div>

</div>

</body>
</html>
