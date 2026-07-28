<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Client\DashboardController;
use App\Http\Middleware\ClientMiddleware;
use App\Http\Controllers\Client\PackageController;
use App\Http\Controllers\Client\BookingController;
use App\Http\Controllers\Client\PaymentController;
use App\Http\Controllers\Client\GalleryController;
use App\Http\Controllers\Client\ReviewController;

Route::middleware(['auth', ClientMiddleware::class])
    ->prefix('client')
    ->name('client.')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        Route::resource(
            'packages',
            PackageController::class
        )->only([
            'index',
            'show'
        ]);

        Route::resource(
            'bookings',
            BookingController::class
        )->only([
            'index',
            'create',
            'store',
            'show'
        ]);

        Route::get(
            'bookings/{booking}/payment',
            [PaymentController::class, 'create']
        )->name('payments.create');

        Route::post(
            'payments',
            [PaymentController::class, 'store']
        )->name('payments.store');

        Route::resource(
            'galleries',
            GalleryController::class
        )->only([
            'index',
            'show'
        ]);

        Route::resource(
            'reviews',
            ReviewController::class
        )->only([
            'index',
            'create',
            'store',
            'show'
        ]);
    });
