<?php

use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Volt::route('/login', 'auth.login')->name('login');
    Volt::route('/register', 'auth.register')->name('register'); 
});

Route::middleware('auth')->group(function () {
    
    Volt::route('/dashboard', 'product-gallery')->name('dashboard');

    Route::middleware('can:admin-only')->group(function () {
        Volt::route('/admin/products', 'admin.product-manager')->name('admin.products');
    });

    Route::post('/logout', function () {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect('/');
    })->name('logout');
});