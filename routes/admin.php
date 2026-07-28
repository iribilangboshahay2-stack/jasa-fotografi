<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PackageCategoryController;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Controllers\Admin\PackageController;
use App\Http\Controllers\Admin\PhotographerController;
use App\Http\Controllers\Admin\PhotographerScheduleController;
use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\ReviewController;


Route::middleware([
    'auth',
    AdminMiddleware::class
])
->prefix('admin')
->name('admin.')
->group(function () {

    //dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    //report
        Route::get(
            'bookings/report/pdf',
            [BookingController::class, 'report']
        )->name('bookings.report');

    // Package Categories
    Route::resource('package-categories', PackageCategoryController::class);

    Route::get(
        'package-categories/trash',
        [PackageCategoryController::class, 'trash']
    )->name('package-categories.trash');

    Route::put(
        'package-categories/{id}/restore',
        [PackageCategoryController::class, 'restore']
    )->name('package-categories.restore');

    // Packages
    Route::get(
        'packages/trash',
        [PackageController::class,'trash']
    )->name('packages.trash');

    Route::put(
        'packages/{id}/restore',
        [PackageController::class,'restore']
    )->name('packages.restore');

    Route::resource('packages', PackageController::class);

    // Photographers
    Route::get(
        'photographers/trash',
        [PhotographerController::class,'trash']
    )->name('photographers.trash');

    Route::put(
        'photographers/{id}/restore',
        [PhotographerController::class,'restore']
    )->name('photographers.restore');

    Route::resource(
        'photographers',
        PhotographerController::class
    );

    // Photographer Schedules
    Route::get(
        'photographer-schedules/trash',
        [PhotographerScheduleController::class,'trash']
    )->name('photographer-schedules.trash');

    Route::put(
        'photographer-schedules/{id}/restore',
        [PhotographerScheduleController::class,'restore']
    )->name('photographer-schedules.restore');

    Route::resource(
        'photographer-schedules',
        PhotographerScheduleController::class
    );

    // Bookings
    Route::get(
        'bookings/trash',
        [BookingController::class, 'trash']
    )->name('bookings.trash');

    Route::put(
        'bookings/{id}/restore',
        [BookingController::class, 'restore']
    )->name('bookings.restore');

    Route::put(
        'bookings/{booking}/status',
        [BookingController::class, 'updateStatus']
    )->name('bookings.update-status');

    Route::resource('bookings', BookingController::class);      

    //Payments
    Route::get(
        'payments/trash',
        [PaymentController::class,'trash']
    )->name('payments.trash');

    Route::put(
        'payments/{id}/restore',
        [PaymentController::class,'restore']
    )->name('payments.restore');

    Route::get(
        'payments/{payment}/verify',
        [PaymentController::class, 'verifyForm']
    )->name('payments.verify');

    Route::put(
        'payments/{payment}/verify',
        [PaymentController::class, 'verify']
    )->name('payments.verify.update');
    
    Route::resource(
        'payments',
        PaymentController::class
    );

    //Galleries
    Route::get(
        'galleries/trash',
        [GalleryController::class,'trash']
    )->name('galleries.trash');

    Route::put(
        'galleries/{id}/restore',
        [GalleryController::class,'restore']
    )->name('galleries.restore');

    Route::resource(
        'galleries',
        GalleryController::class
    );

    //review

    Route::get(
        'reviews/trash',
        [ReviewController::class,'trash']
    )->name('reviews.trash');

    Route::put(
        'reviews/{id}/restore',
        [ReviewController::class,'restore']
    )->name('reviews.restore');

    Route::resource(
        'reviews',
        ReviewController::class
    );


});