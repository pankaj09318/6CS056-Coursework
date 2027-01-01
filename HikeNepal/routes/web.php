<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\TrailController;
use App\Http\Controllers\PublicTrailController;
use App\Http\Controllers\FavouriteController;

// Public website
Route::get('/', [PublicTrailController::class, 'home'])
    ->name('home');

Route::get('/trails', [PublicTrailController::class, 'index'])
    ->name('trails.index');

Route::get('/trails/{slug}', [PublicTrailController::class, 'show'])
    ->name('trails.show');

// Authentication
Route::middleware('guest')->group(function () {

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.store');

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.store');

});

Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Admin routes
    Route::middleware('admin')->group(function () {

        Route::get('/admin/dashboard', function () {
            return view('admin.dashboard');
        })->name('admin.dashboard');

        Route::resource('/admin/categories', CategoryController::class)
            ->except(['show'])
            ->names('admin.categories');

        Route::resource('/admin/trails', TrailController::class)
            ->except(['show'])
            ->names('admin.trails');

    });

    // Registered hiker routes
    Route::middleware('hiker')->group(function () {

        Route::get('/hiker/dashboard', function () {
            return view('hiker.dashboard');
        })->name('hiker.dashboard');

        Route::get('/hiker/favourites', [FavouriteController::class, 'index'])
            ->name('hiker.favourites.index');

        Route::post('/hiker/favourites/{trailId}', [FavouriteController::class, 'toggle'])
            ->name('hiker.favourites.toggle');

    });

});