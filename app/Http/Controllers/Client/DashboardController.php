<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Gallery;
use App\Models\Payment;
use App\Models\Review;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = auth()->id();

        $bookingCount = Booking::where(
            'user_id',
            $userId
        )->count();

        $paymentCount = Payment::whereHas(
            'booking',
            function ($query) use ($userId) {

                $query->where(
                    'user_id',
                    $userId
                );

            }
        )->count();

        $galleryCount = Gallery::whereHas(
            'booking',
            function ($query) use ($userId) {

                $query->where(
                    'user_id',
                    $userId
                );

            }
        )->count();

        $reviewCount = Review::whereHas(
            'booking',
            function ($query) use ($userId) {

                $query->where(
                    'user_id',
                    $userId
                );

            }
        )->count();

        return view(
            'client.dashboard',
            compact(
                'bookingCount',
                'paymentCount',
                'galleryCount',
                'reviewCount'
            )
        );
    }
}