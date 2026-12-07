
@extends('frontend.layouts.app')

@section('title', 'SewaKhoj | Find Trusted Local Services')

@section('content')

<!-- HERO SECTION -->
<section class="bg-brand-light py-24 px-6">
    <div class="max-w-6xl mx-auto text-center">

        <span class="inline-block bg-white text-brand px-5 py-2 rounded-full text-sm font-semibold shadow-sm">
            Your Trusted Local Service Marketplace
        </span>

        <h1 class="text-4xl md:text-6xl font-extrabold text-gray-900 mt-7 leading-tight">
            Find the Right Service,
            <span class="text-brand">Near You.</span>
        </h1>

        <p class="text-gray-600 text-lg mt-6 max-w-2xl mx-auto">
            Discover trusted local professionals for your everyday needs.
            Search, compare and connect with service providers easily.
        </p>

        <!-- SEARCH FORM -->
        <div class="bg-white shadow-xl rounded-2xl p-3 mt-10 max-w-4xl mx-auto">

            <form action="/#available-services" method="GET"
                  class="flex flex-col md:flex-row gap-3">

                <input
                    type="text"
                    name="service"
                    value="{{ request('service') }}"
                    placeholder="What service do you need?"
                    class="flex-1 px-5 py-4 rounded-xl border border-gray-200 outline-none focus:border-brand"
                >

                <input
                    type="text"
                    name="location"
                    value="{{ request('location') }}"
                    placeholder="Enter your location"
                    class="flex-1 px-5 py-4 rounded-xl border border-gray-200 outline-none focus:border-brand"
                >

                <button
                    type="submit"
                    class="bg-brand text-white px-9 py-4 rounded-xl font-bold hover:bg-brand-dark transition">
                    Search Services
                </button>

                <a href="/"
                   class="bg-gray-200 text-gray-700 px-6 py-4 rounded-xl font-bold hover:bg-gray-300 transition text-center">
                    Clear Search
                </a>

            </form>
        </div>

        <p class="text-gray-500 text-sm mt-5">
            Popular searches: Plumber · Electrician · Cleaning · Carpenter
        </p>

    </div>
</section>


<!-- POPULAR SERVICES -->
<section id="services" class="py-20 px-6">
    <div class="max-w-7xl mx-auto">

        <div class="text-center mb-14">

            <span class="text-brand font-bold uppercase tracking-wider text-sm">
                Explore Categories
            </span>

            <h2 class="text-3xl md:text-4xl font-extrabold text-gray-900 mt-3">
                Popular Services
            </h2>

            <p class="text-gray-500 mt-4">
                Find the right professionals for all your needs.
            </p>

        </div>

        @php
            $services = [
                ['icon' => '🔧', 'name' => 'Plumbing'],
                ['icon' => '⚡', 'name' => 'Electrician'],
                ['icon' => '🧹', 'name' => 'Cleaning'],
                ['icon' => '🪚', 'name' => 'Carpentry'],
                ['icon' => '🎨', 'name' => 'Painting'],
                ['icon' => '❄️', 'name' => 'AC Repair'],
                ['icon' => '🚗', 'name' => 'Vehicle Repair'],
                ['icon' => '🏠', 'name' => 'Home Services'],
            ];
        @endphp

        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">

            @foreach($services as $service)

                <div class="bg-white border border-gray-100 rounded-2xl p-8 text-center hover:shadow-xl hover:border-brand transition duration-300">

                    <div class="w-16 h-16 bg-brand-light rounded-2xl flex items-center justify-center text-3xl mx-auto mb-5">
                        {{ $service['icon'] }}
                    </div>

                    <h3 class="font-bold text-gray-800">
                        {{ $service['name'] }}
                    </h3>

                    <p class="text-gray-400 text-sm mt-2">
                        Find local experts
                    </p>

                </div>

            @endforeach

        </div>

    </div>
</section>


<!-- AVAILABLE SERVICES FROM DATABASE -->
<section id="available-services" class="py-20 px-6 bg-gray-50">

    <div class="max-w-7xl mx-auto">

        <div class="text-center mb-12">

            <span class="text-brand font-bold uppercase tracking-wider text-sm">
                Find Local Professionals
            </span>

            <h2 class="text-3xl md:text-4xl font-extrabold text-gray-900 mt-3">
                Available Services
            </h2>

            <!-- SEARCH RESULT MESSAGE -->
            @if(request()->hasAny(['service', 'location']))

                <p class="text-gray-500 mt-4">

                    {{ $listings->count() }}
                    {{ $listings->count() == 1 ? 'service' : 'services' }} found

                    @if(request('service'))
                        for "{{ request('service') }}"
                    @endif

                    @if(request('location'))
                        in "{{ request('location') }}"
                    @endif

                </p>

            @endif

            <p class="text-gray-500 mt-4">
                Explore services offered by our registered providers.
            </p>

        </div>

        @if($listings->isNotEmpty())

            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-7">

                @foreach($listings as $listing)

                    <!-- SERVICE CARD -->
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 hover:shadow-lg transition">

                        <span class="inline-block bg-brand-light text-brand px-3 py-1 rounded-full text-sm font-semibold">
                            {{ $listing->category }}
                        </span>

                        <h3 class="text-xl font-bold text-gray-800 mt-4">
                            {{ $listing->title }}
                        </h3>
                        @if($listing->reviews_count > 0)
    <div class="mt-3 flex items-center gap-2">
        <span class="text-yellow-500">
            {{ str_repeat('★', (int) round($listing->reviews_avg_rating)) }}
        </span>

        <span class="text-gray-700 font-semibold">
            {{ number_format($listing->reviews_avg_rating, 1) }}/5
        </span>

        <span class="text-gray-500 text-sm">
            ({{ $listing->reviews_count }}
            {{ $listing->reviews_count == 1 ? 'review' : 'reviews' }})
        </span>
    </div>
@else
    <p class="text-gray-400 text-sm mt-3">No ratings yet</p>
@endif

                        <p class="text-gray-500 mt-3">
                            {{ $listing->description ?? 'Professional local service.' }}
                        </p>

                        <div class="mt-5 space-y-2 text-sm text-gray-600">

                            <p>
                                <strong>Provider:</strong>
                                {{ $listing->user->name }}
                            </p>

                            <p>
                                <strong>Location:</strong>
                                {{ $listing->location }}
                            </p>

                            <p>
                                <strong>Price:</strong>
                                Rs. {{ number_format($listing->price, 2) }}
                            </p>

                            <p>
                                <strong>Availability:</strong>
                                {{ $listing->availability ?? 'Contact provider' }}
                            </p>

                        </div>

                        <!-- VIEW DETAILS BUTTON -->
                        <a href="{{ route('services.show', $listing->id) }}"
                           class="inline-block mt-6 bg-brand text-white px-6 py-3 rounded-xl font-bold hover:bg-brand-dark transition">
                            View Details
                        </a>

                    </div>

                @endforeach

            </div>

        @else

            <div class="bg-white rounded-2xl p-10 text-center shadow-sm">

                <h3 class="text-xl font-bold text-gray-800">
                    No Services Available Yet
                </h3>

                <p class="text-gray-500 mt-3">
                    Please check back later for available local services.
                </p>

            </div>

        @endif

    </div>
</section>


<!-- WHY CHOOSE US -->
<section id="about" class="bg-gray-50 py-20 px-6">

    <div class="max-w-7xl mx-auto">

        <div class="text-center mb-14">

            <span class="text-brand font-bold uppercase tracking-wider text-sm">
                Why SewaKhoj?
            </span>

            <h2 class="text-3xl md:text-4xl font-extrabold text-gray-900 mt-3">
                Services Made Simple
            </h2>

        </div>

        <div class="grid md:grid-cols-3 gap-8">

            <div class="bg-white p-9 rounded-2xl shadow-sm text-center">
                <div class="text-4xl mb-5">🛡️</div>
                <h3 class="font-bold text-xl">Trusted Professionals</h3>
                <p class="text-gray-500 mt-3">
                    Discover service providers and make informed choices.
                </p>
            </div>

            <div class="bg-white p-9 rounded-2xl shadow-sm text-center">
                <div class="text-4xl mb-5">⚡</div>
                <h3 class="font-bold text-xl">Easy Search</h3>
                <p class="text-gray-500 mt-3">
                    Find the services you need without wasting time.
                </p>
            </div>

            <div class="bg-white p-9 rounded-2xl shadow-sm text-center">
                <div class="text-4xl mb-5">🤝</div>
                <h3 class="font-bold text-xl">Simple Connection</h3>
                <p class="text-gray-500 mt-3">
                    Connect directly with professionals for your requirements.
                </p>
            </div>

        </div>

    </div>
</section>


<!-- HOW IT WORKS -->
<section id="how-it-works" class="py-20 px-6">

    <div class="max-w-6xl mx-auto text-center">

        <span class="text-brand font-bold uppercase tracking-wider text-sm">
            Simple Process
        </span>

        <h2 class="text-3xl md:text-4xl font-extrabold text-gray-900 mt-3">
            How SewaKhoj Works
        </h2>

        <p class="text-gray-500 mt-4 mb-14">
            Three simple steps to find the right service.
        </p>

        <div class="grid md:grid-cols-3 gap-10">

            <div>
                <div class="w-20 h-20 rounded-full bg-brand-light flex items-center justify-center text-4xl mx-auto">
                    🔍
                </div>
                <h3 class="font-bold text-xl mt-6">1. Search</h3>
                <p class="text-gray-500 mt-3">
                    Search for the service you need in your area.
                </p>
            </div>

            <div>
                <div class="w-20 h-20 rounded-full bg-brand-light flex items-center justify-center text-4xl mx-auto">
                    ⭐
                </div>
                <h3 class="font-bold text-xl mt-6">2. Compare</h3>
                <p class="text-gray-500 mt-3">
                    Explore providers and compare your options.
                </p>
            </div>

            <div>
                <div class="w-20 h-20 rounded-full bg-brand-light flex items-center justify-center text-4xl mx-auto">
                    🤝
                </div>
                <h3 class="font-bold text-xl mt-6">3. Connect</h3>
                <p class="text-gray-500 mt-3">
                    Contact your preferred service provider.
                </p>
            </div>

        </div>

    </div>
</section>


<!-- CALL TO ACTION -->
<section class="bg-brand py-20 px-6">

    <div class="max-w-4xl mx-auto text-center">

        <h2 class="text-3xl md:text-4xl font-extrabold text-white">
            Are You a Service Provider?
        </h2>

        <p class="text-brand-muted mt-5 text-lg">
            Join SewaKhoj and connect with customers looking for your services.
        </p>

        <a href="/register"
           class="inline-block mt-8 bg-gold text-brand-dark px-9 py-4 rounded-xl font-bold hover:bg-yellow-400 transition">
            Join SewaKhoj Today
        </a>

    </div>
</section>

@endsection
