
@extends('frontend.layouts.app')

@section('title', 'Login | SewaKhoj')

@section('content')

<section class="min-h-screen bg-brand-light py-16 px-5 flex items-center">
    <div class="max-w-md w-full mx-auto">

        <div class="bg-white rounded-2xl shadow-lg p-8 md:p-10">

            <div class="text-center mb-8">

                <a href="/" class="text-3xl font-extrabold text-brand">
                    Sewa<span class="text-gold">Khoj</span>
                </a>

                <h1 class="text-3xl font-bold text-gray-900 mt-6">
                    Welcome Back!
                </h1>

                <p class="text-gray-500 mt-2">
                    Login to your SewaKhoj account.
                </p>

            </div>

            <form action="#" method="GET" class="space-y-6">

                <!-- Email -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Email Address
                    </label>

                    <input
                        type="email"
                        name="email"
                        placeholder="Enter your email"
                        required
                        class="w-full border border-gray-200 rounded-lg px-4 py-3 outline-none focus:border-brand focus:ring-2 focus:ring-brand/10"
                    >
                </div>

                <!-- Password -->
                <div>
                    <div class="flex justify-between items-center mb-2">
                        <label class="block text-sm font-semibold text-gray-700">
                            Password
                        </label>

                        <a href="#" class="text-sm text-brand font-semibold hover:underline">
                            Forgot Password?
                        </a>
                    </div>

                    <input
                        type="password"
                        name="password"
                        placeholder="Enter your password"
                        required
                        class="w-full border border-gray-200 rounded-lg px-4 py-3 outline-none focus:border-brand focus:ring-2 focus:ring-brand/10"
                    >
                </div>

                <!-- Remember Me -->
                <div class="flex items-center gap-2">
                    <input
                        type="checkbox"
                        name="remember"
                        class="accent-brand"
                    >

                    <label class="text-sm text-gray-600">
                        Remember me
                    </label>
                </div>

                <!-- Submit -->
                <button
                    type="submit"
                    class="w-full bg-brand text-white py-3.5 rounded-lg font-bold hover:bg-brand-dark transition"
                >
                    Login to Account
                </button>

            </form>

            <div class="text-center mt-7">
                <p class="text-gray-600 text-sm">
                    Don't have an account?
                    <a href="/register" class="text-brand font-bold hover:underline">
                        Create Account
                    </a>
                </p>
            </div>

        </div>

    </div>
</section>

@endsection
