<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Service;

class AdminController extends Controller
{
    public function index()
    {
        if (auth()->user()->account_type !== 'admin') {
    abort(403, 'Unauthorized access.');
}
        $totalUsers = User::where('account_type', 'normal_user')->count();

        $totalProviders = User::where('account_type', 'service_provider')->count();

        $totalServices = Service::count();

        $totalCategories = Service::distinct('category')
            ->count('category');
            $categories = Service::select('category')
    ->distinct()
    ->orderBy('category')
    ->get();
            $users = User::where('account_type', 'normal_user')
    ->latest()
    ->get();
    $providers = User::where('account_type', 'service_provider')
    ->latest()
    ->get();
    $services = Service::with('user')
    ->latest()
    ->get();

        return view('backend.pages.admin.dashboard', compact(
            'totalUsers',
            'totalProviders',
            'totalServices',
            'totalCategories',
            'users',
            'providers',
            'services',
            'categories'
        ));
    }
    public function destroyUser(User $user)
{
    if (auth()->user()->account_type !== 'admin') {
        abort(403, 'Unauthorized access.');
    }

    if ($user->account_type !== 'normal_user') {
        abort(403, 'Only customer accounts can be deleted here.');
    }

    $user->delete();

    return redirect()
        ->route('admin.dashboard')
        ->with('success', 'Customer account deleted successfully.');
}
public function showProvider(User $user)
{
    if (auth()->user()->account_type !== 'admin') {
        abort(403, 'Unauthorized access.');
    }

    if ($user->account_type !== 'service_provider') {
        abort(404, 'Provider not found.');
    }

    $user->load('services');

    return view('backend.pages.admin.provider-details', compact('user'));
}
public function toggleProviderStatus(User $user)
{
    if (auth()->user()->account_type !== 'admin') {
        abort(403, 'Unauthorized access.');
    }

    if ($user->account_type !== 'service_provider') {
        abort(404, 'Provider not found.');
    }

    $user->status = $user->status === 'active'
        ? 'inactive'
        : 'active';

    $user->save();

    return redirect()
        ->route('admin.dashboard')
        ->with('success', 'Provider status updated successfully.');
}
}
