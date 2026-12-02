
@extends('frontend.layouts.app')

@section('title', 'Create Account | SewaKhoj')

@section('content')

<section class="min-h-screen bg-brand-light py-14 px-5">
    <div class="max-w-2xl mx-auto">

        <div class="bg-white rounded-2xl shadow-lg p-8 md:p-10">

            <div class="text-center mb-8">
                <a href="/" class="text-3xl font-extrabold text-brand">
                    Sewa<span class="text-gold">Khoj</span>
                </a>

                <h1 class="text-3xl font-bold text-gray-900 mt-6">
                    Create Your Account
                </h1>

                <p class="text-gray-500 mt-2">
                    Join SewaKhoj and get started today.
                </p>
            </div>

      <form action="{{ route('register.store') }}" method="POST">
    @csrf
    @if ($errors->any())
    <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-5">
        <ul class="list-disc pl-5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

                <!-- Account Type -->
                <div>
                    <label class="block text-gray-800 font-semibold mb-3">
                        What type of account do you want?
                    </label>

                    <div class="grid md:grid-cols-2 gap-4">

                        <label class="cursor-pointer">
                            <input
                                type="radio"
                                name="account_type"
                                value="normal_user"
                                class="peer sr-only"
                                required
                            >

                            <div class="border-2 border-gray-200 rounded-xl p-5 peer-checked:border-brand peer-checked:bg-brand-light transition">
                                <div class="text-3xl mb-3">👤</div>

                                <h3 class="font-bold text-gray-900">
                                    Normal User
                                </h3>

                                <p class="text-sm text-gray-500 mt-2">
                                    I want to find and hire service professionals.
                                </p>

                                <p class="text-brand text-sm font-semibold mt-3">
                                    Find Services →
                                </p>
                            </div>
                        </label>

                        <label class="cursor-pointer">
                            <input
                                type="radio"
                                name="account_type"
                                value="service_provider"
                                class="peer sr-only"
                                required
                            >

                            <div class="border-2 border-gray-200 rounded-xl p-5 peer-checked:border-brand peer-checked:bg-brand-light transition">
                                <div class="text-3xl mb-3">🛠️</div>

                                <h3 class="font-bold text-gray-900">
                                    Service Provider
                                </h3>

                                <p class="text-sm text-gray-500 mt-2">
                                    I want to offer services and find customers.
                                </p>

                                <p class="text-brand text-sm font-semibold mt-3">
                                    Offer Services →
                                </p>
                            </div>
                        </label>

                    </div>
                </div>

                <!-- Full Name -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Full Name
                    </label>

                    <input
                        type="text"
                        name="name"
                        placeholder="Enter your full name"
                        required
                        class="w-full border border-gray-200 rounded-lg px-4 py-3 outline-none focus:border-brand focus:ring-2 focus:ring-brand/10"
                    >
                </div>

                <!-- Email -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Email Address
                    </label>

                    <input
                        type="email"
                        name="email"
                        placeholder="example@email.com"
                        required
                        class="w-full border border-gray-200 rounded-lg px-4 py-3 outline-none focus:border-brand focus:ring-2 focus:ring-brand/10"
                    >
                </div>

                <!-- Phone -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Phone Number
                    </label>

                    <input
                        type="tel"
                        name="phone"
                        placeholder="Enter your phone number"
                        required
                        class="w-full border border-gray-200 rounded-lg px-4 py-3 outline-none focus:border-brand focus:ring-2 focus:ring-brand/10"
                    >
                </div>

                <!-- Location -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Location
                    </label>

                    <input
                        type="text"
                        name="location"
                        placeholder="City or address"
                        required
                        class="w-full border border-gray-200 rounded-lg px-4 py-3 outline-none focus:border-brand focus:ring-2 focus:ring-brand/10"
                    >
                </div>

                <!-- Password -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Password
                    </label>

                    <input
                        type="password"
                        name="password"
                        placeholder="Create a password"
                        minlength="8"
                        required
                        class="w-full border border-gray-200 rounded-lg px-4 py-3 outline-none focus:border-brand focus:ring-2 focus:ring-brand/10"
                    >
                </div>

                <!-- Confirm Password -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Confirm Password
                    </label>

                    <input
                        type="password"
                        name="password_confirmation"
                        placeholder="Confirm your password"
                        minlength="8"
                        required
                        class="w-full border border-gray-200 rounded-lg px-4 py-3 outline-none focus:border-brand focus:ring-2 focus:ring-brand/10"
                    >
                </div>

                <!-- Terms -->
                <div class="flex items-start gap-3 text-sm text-gray-600">
                    <input
                        type="checkbox"
                        name="terms"
                        required
                        class="mt-1 accent-brand"
                    >

                    <label>
                        I agree to the
                        <a href="#" class="text-brand font-semibold">Terms and Conditions</a>
                        and
                        <a href="#" class="text-brand font-semibold">Privacy Policy</a>.
                    </label>
                </div>

                <!-- Submit -->
                <button
                    type="submit"
                    class="w-full bg-brand text-white py-3.5 rounded-lg font-bold hover:bg-brand-dark transition"
                >
                    Create Account
                </button>

            </form>

            <p class="text-center text-gray-600 text-sm mt-7">
                Already have an account?
                <a href="/login" class="text-brand font-bold hover:underline">
                    Login
                </a>
            </p>

        </div>
    </div>
</section>

@endsection
