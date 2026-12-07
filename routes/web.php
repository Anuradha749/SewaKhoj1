<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\ServiceController;
use Illuminate\Http\Request;
use App\Models\Service;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\AdminController;

// Homepage and service search
Route::get('/', function (Request $request) {

    $query = Service::with('user')
        ->withAvg('reviews', 'rating')
        ->withCount('reviews')
        ->where('status', 'active');

    if ($request->filled('service')) {
        $search = $request->service;

        $query->where(function ($q) use ($search) {
            $q->where('title', 'like', "%{$search}%")
                ->orWhere('category', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%");
        });
    }

    if ($request->filled('location')) {
        $query->where(
            'location',
            'like',
            '%' . $request->location . '%'
        );
    }

    $listings = $query->latest()->get();

    return view('frontend.pages.home', compact('listings'));
});

// Registration
Route::get('/register', function () {
    return view('frontend.pages.register');
})->name('register');

Route::post('/register', [RegisterController::class, 'store'])
    ->name('register.store');

// Login and logout
Route::get('/login', function () {
    return view('frontend.pages.login');
})->name('login');

Route::post('/login', [LoginController::class, 'store'])
    ->name('login.store');

Route::post('/logout', [LoginController::class, 'destroy'])
    ->name('logout');

// Admin routes
Route::middleware(['auth'])->group(function () {

    Route::get('/admin/dashboard', [AdminController::class, 'index'])
        ->name('admin.dashboard');

    Route::delete('/admin/users/{user}', [AdminController::class, 'destroyUser'])
        ->name('admin.users.destroy');

    Route::get('/admin/providers/{user}', [AdminController::class, 'showProvider'])
        ->name('admin.providers.show');

    Route::patch('/admin/providers/{user}/status', [AdminController::class, 'toggleProviderStatus'])
        ->name('admin.providers.toggle-status');
});

// Customer dashboard
Route::get('/user/dashboard', function () {
    return view('backend.pages.user.dashboard');
})->name('user.dashboard');

// Customer reviews and service details
Route::middleware(['auth'])->group(function () {

    Route::post('/services/{service}/reviews', [ReviewController::class, 'store'])
        ->name('reviews.store');

    Route::get('/services/{service}', [ServiceController::class, 'show'])
        ->name('services.show');
});

// Protected provider routes
Route::middleware(['auth', 'provider.active'])->group(function () {

    Route::get('/provider/dashboard', function () {
        return view('backend.pages.provider.dashboard');
    })->name('provider.dashboard');

    Route::get('/provider/services', [ServiceController::class, 'index'])
        ->name('provider.services.index');

    Route::get('/provider/services/create', [ServiceController::class, 'create'])
        ->name('provider.services.create');

    Route::post('/provider/services', [ServiceController::class, 'store'])
        ->name('provider.services.store');

    Route::get('/provider/services/{service}/edit', [ServiceController::class, 'edit'])
        ->name('provider.services.edit');

    Route::put('/provider/services/{service}', [ServiceController::class, 'update'])
        ->name('provider.services.update');

    Route::delete('/provider/services/{service}', [ServiceController::class, 'destroy'])
        ->name('provider.services.destroy');
});
