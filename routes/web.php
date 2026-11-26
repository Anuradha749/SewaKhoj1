


<?php

use Illuminate\Support\Facades\Route;

// Homepage
Route::get('/', function () {
    return view('frontend.pages.home');
});

// Authentication pages
Route::get('/register', function () {
    return view('frontend.pages.register');
})->name('register');

Route::get('/login', function () {
    return view('frontend.pages.login');
})->name('login');


Route::get('/admin/dashboard', function () {
    return view('backend.pages.admin.dashboard');
})->name('admin.dashboard');



