<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\Booking;
use App\Models\User;
use App\Models\Payment;
use App\Models\Gallery;
use App\Models\Photographer;
use App\Models\Review;
use App\Models\BookingStatus;

use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBookings = Booking::count();

        $totalClients = User::where('role', 'client')->count();

        $totalPayments = Payment::count();

        $totalGallery = Gallery::count();

        $totalPhotographers = Photographer::count();

        $averageRating = round(
            Review::avg('rating') ?? 0,
            1
        );

        $totalRevenue = Payment::where(
                'payment_status',
                'verified'
            )->sum('amount');

        $latestBookings = Booking::with([
                'user',
                'bookingStatus'
            ])
            ->latest()
            ->take(5)
            ->get();

        $bookingStatus = BookingStatus::withCount('bookings')
            ->get();

        $bookingChart = Booking::selectRaw("
                EXTRACT(MONTH FROM booking_date) as month,
                COUNT(*) as total
            ")
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        return view(
            'admin.dashboard',
            compact(
                'totalBookings',
                'totalClients',
                'totalPayments',
                'totalGallery',
                'totalPhotographers',
                'averageRating',
                'totalRevenue',
                'latestBookings',
                'bookingStatus',
                'bookingChart'
            )
        );
    }


}