<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    // Store customer review
    public function store(Request $request, Service $service)
    {
        // Only normal customers can submit reviews
        if (Auth::user()->account_type !== 'normal_user') {
            abort(403, 'Only customers can submit reviews.');
        }

        // Validate review details
        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        // Prevent reviewing inactive services
        if ($service->status !== 'active') {
            abort(404);
        }

        // Prevent duplicate reviews
        $existingReview = $service->reviews()
            ->where('user_id', Auth::id())
            ->first();

        if ($existingReview) {
            return back()->with('error', 'You have already reviewed this service.');
        }

        // Save review
        $service->reviews()->create([
            'user_id' => Auth::id(),
            'rating' => $validated['rating'],
            'comment' => $validated['comment'] ?? null,
        ]);

        return back()->with('success', 'Thank you! Your review has been submitted.');
    }
}
