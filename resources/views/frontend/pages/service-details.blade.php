
@extends('frontend.layouts.app')

@section('title', $service->title . ' | SewaKhoj')

@section('content')

<section class="py-16 px-6 bg-gray-50 min-h-screen">

    <div class="max-w-4xl mx-auto">

        <!-- BACK BUTTON -->
        <a href="/#available-services"
           class="text-blue-600 font-semibold hover:underline">
            ← Back to Services
        </a>

        <!-- SERVICE DETAILS -->
        <div class="bg-white rounded-2xl shadow-md p-8 mt-6">

            <span class="inline-block bg-blue-100 text-blue-700 px-4 py-2 rounded-full text-sm font-semibold">
                {{ $service->category }}
            </span>

            <h1 class="text-3xl font-bold text-gray-900 mt-5">
                {{ $service->title }}
            </h1>
            @if($service->reviews_count > 0)
    <div class="mt-3 flex items-center gap-2">
        <span class="text-yellow-500 text-xl">
            {{ str_repeat('★', (int) round($service->reviews_avg_rating)) }}
        </span>

        <span class="font-semibold text-gray-800">
            {{ number_format($service->reviews_avg_rating, 1) }}/5
        </span>

        <span class="text-gray-500 text-sm">
            ({{ $service->reviews_count }}
            {{ $service->reviews_count == 1 ? 'review' : 'reviews' }})
        </span>
    </div>
@else
    <p class="text-gray-400 text-sm mt-3">No ratings yet</p>
@endif

            <div class="mt-8 space-y-5">

                <!-- DESCRIPTION -->
                <div>
                    <h3 class="font-bold text-gray-800">Description</h3>

                    <p class="text-gray-600 mt-2">
                        {{ $service->description ?? 'No description available.' }}
                    </p>
                </div>

                <!-- PROVIDER -->
                <div>
                    <h3 class="font-bold text-gray-800">Service Provider</h3>

                    <p class="text-gray-600 mt-2">
                        {{ $service->user->name }}
                    </p>

                    <p class="text-gray-600 mt-2">
                        Phone: {{ $service->user->phone ?? 'Not provided' }}
                    </p>

                    @if($service->user->phone)
                        <a href="tel:{{ $service->user->phone }}"
                           class="inline-block mt-4 bg-green-600 text-white px-6 py-3 rounded-xl font-bold hover:bg-green-700 transition">
                            Contact Provider
                        </a>
                    @endif
                </div>

                <!-- LOCATION -->
                <div>
                    <h3 class="font-bold text-gray-800">Location</h3>

                    <p class="text-gray-600 mt-2">
                        {{ $service->location }}
                    </p>
                </div>

                <!-- PRICE -->
                <div>
                    <h3 class="font-bold text-gray-800">Price</h3>

                    <p class="text-green-600 text-xl font-bold mt-2">
                        Rs. {{ number_format($service->price, 2) }}
                    </p>
                </div>

                <!-- AVAILABILITY -->
                <div>
                    <h3 class="font-bold text-gray-800">Availability</h3>

                    <p class="text-gray-600 mt-2">
                        {{ $service->availability ?? 'Contact provider' }}
                    </p>
                </div>

            </div>
        </div>


        <!-- CUSTOMER REVIEWS -->
        <div class="bg-white rounded-2xl shadow-md p-8 mt-8">

            <h2 class="text-2xl font-bold text-gray-900">
                Customer Reviews
            </h2>

            <p class="text-gray-500 mt-2">
                See what customers say about this service.
            </p>

            <!-- SUCCESS MESSAGE -->
            @if(session('success'))
                <div class="bg-green-100 text-green-700 p-4 rounded-xl mt-5">
                    {{ session('success') }}
                </div>
            @endif

            <!-- ERROR MESSAGE -->
            @if(session('error'))
                <div class="bg-red-100 text-red-700 p-4 rounded-xl mt-5">
                    {{ session('error') }}
                </div>
            @endif

            <!-- VALIDATION ERRORS -->
            @if($errors->any())
                <div class="bg-red-100 text-red-700 p-4 rounded-xl mt-5">
                    <ul class="list-disc pl-5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif


            <!-- DISPLAY EXISTING REVIEWS -->
            <div class="mt-8 space-y-6">

                @forelse($service->reviews as $review)

                    <div class="border-b border-gray-200 pb-6">

                        <h3 class="font-bold text-gray-800">
                            {{ $review->user->name }}
                        </h3>

                        <p class="text-yellow-500 text-lg mt-2">
                            {{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}
                        </p>

                        <p class="text-gray-600 mt-2">
                            {{ $review->comment ?? 'No written comment.' }}
                        </p>

                        <p class="text-gray-400 text-sm mt-2">
                            {{ $review->created_at->format('d M Y') }}
                        </p>

                    </div>

                @empty

                    <p class="text-gray-500">
                        No reviews yet. Be the first to review this service!
                    </p>

                @endforelse

            </div>


            <!-- REVIEW FORM -->
            @auth

                @if(auth()->user()->account_type === 'normal_user')

                    @if(!$service->reviews->firstWhere('user_id', auth()->id()))

                        <div class="border-t border-gray-200 mt-8 pt-8">

                            <h3 class="text-xl font-bold text-gray-900">
                                Write a Review
                            </h3>

                            <form action="{{ route('reviews.store', $service->id) }}"
                                  method="POST"
                                  class="mt-6 space-y-5">

                                @csrf

                                <!-- RATING -->
                                <div>

                                    <label class="block font-semibold text-gray-700 mb-2">
                                        Your Rating
                                    </label>

                                    <select name="rating"
                                            required
                                            class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:border-blue-500">

                                        <option value="">Select Rating</option>
                                        <option value="5">5 - Excellent ★★★★★</option>
                                        <option value="4">4 - Very Good ★★★★</option>
                                        <option value="3">3 - Good ★★★</option>
                                        <option value="2">2 - Fair ★★</option>
                                        <option value="1">1 - Poor ★</option>

                                    </select>

                                </div>

                                <!-- COMMENT -->
                                <div>

                                    <label class="block font-semibold text-gray-700 mb-2">
                                        Your Comment
                                    </label>

                                    <textarea name="comment"
                                              rows="4"
                                              maxlength="1000"
                                              placeholder="Share your experience with this service..."
                                              class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:border-blue-500">{{ old('comment') }}</textarea>

                                </div>

                                <!-- SUBMIT -->
                                <button type="submit"
                                        class="bg-blue-600 text-white px-8 py-3 rounded-xl font-bold hover:bg-blue-700 transition">
                                    Submit Review
                                </button>

                            </form>

                        </div>

                    @else

                        <p class="text-green-600 font-semibold mt-8">
                            You have already reviewed this service. Thank you!
                        </p>

                    @endif

                @endif

            @else

                <p class="text-gray-500 mt-8">
                    Please
                    <a href="{{ route('login') }}"
                       class="text-blue-600 font-semibold hover:underline">
                        log in
                    </a>
                    as a customer to write a review.
                </p>

            @endauth

        </div>

    </div>

</section>

@endsection
