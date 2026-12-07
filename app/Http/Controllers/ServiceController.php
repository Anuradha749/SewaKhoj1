<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ServiceController extends Controller
{
    // Display provider's services
    public function index()
    {
        $services = Service::where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('backend.pages.provider.services.index', compact('services'));
    }

    // Show add service form
    public function create()
    {
        return view('backend.pages.provider.services.create');
    }

    // Save new service
    public function store(Request $request)
    {
        if (Auth::user()->account_type !== 'service_provider') {
            abort(403);
        }

        $validated = $request->validate([
            'category' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'location' => 'required|string|max:255',
            'availability' => 'nullable|string|max:255',
        ]);

        Auth::user()->services()->create($validated);

        return redirect()->route('provider.services.index')
            ->with('success', 'Service added successfully!');
    }

    // Show edit form
    public function edit(Service $service)
    {
        $this->authorizeService($service);

        return view('backend.pages.provider.services.edit', compact('service'));
    }

    // Update service
    public function update(Request $request, Service $service)
    {
        $this->authorizeService($service);

        $validated = $request->validate([
            'category' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'location' => 'required|string|max:255',
            'availability' => 'nullable|string|max:255',
            'status' => 'required|in:active,inactive',
        ]);

        $service->update($validated);

        return redirect()->route('provider.services.index')
            ->with('success', 'Service updated successfully!');
    }

    // Delete service
    public function destroy(Service $service)
    {
        $this->authorizeService($service);

        $service->delete();

        return redirect()->route('provider.services.index')
            ->with('success', 'Service deleted successfully!');
    }
// Show service details to customers
// Show service details and customer reviews
// Show service details and customer reviews
public function show(Service $service)
{
    $service = Service::with(['user', 'reviews.user'])
        ->withAvg('reviews', 'rating')
        ->withCount('reviews')
        ->where('status', 'active')
        ->findOrFail($service->id);

    return view('frontend.pages.service-details', compact('service'));
}
    // Check ownership
    private function authorizeService(Service $service)
    {
        if (
            Auth::user()->account_type !== 'service_provider' ||
            $service->user_id !== Auth::id()
        ) {
            abort(403);
        }
    }
}
