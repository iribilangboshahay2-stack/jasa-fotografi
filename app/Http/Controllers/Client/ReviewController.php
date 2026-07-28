<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index()
    {
        $reviews = Review::with([
                'booking.package'
            ])
            ->whereHas('booking', function ($query) {

                $query->where(
                    'user_id',
                    auth()->id()
                );

            })
            ->latest()
            ->paginate(10);

        return view(
            'client.reviews.index',
            compact('reviews')
        );
    }

    public function create()
    {
        $bookings = Booking::with([
                'package',
                'bookingStatus'
            ])
            ->where('user_id', auth()->id())
            ->whereHas('bookingStatus', function ($query) {

                $query->where(
                    'status_code',
                    'finished'
                );

            })
            ->doesntHave('review')
            ->get();

        return view(
            'client.reviews.create',
            compact('bookings')
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([

            'booking_id' => 'required|exists:bookings,id',

            'rating' => 'required|integer|between:1,5',

            'review' => 'required|string',

        ]);

        Review::create([

            'booking_id' => $validated['booking_id'],

            'rating' => $validated['rating'],

            'review' => $validated['review'],

            'is_published' => false,

        ]);

        return redirect()
            ->route('client.reviews.index')
            ->with(
                'success',
                'Review berhasil dikirim dan menunggu persetujuan admin.'
            );
    }

    public function show(Review $review)
    {
        abort_unless(
            $review->booking->user_id == auth()->id(),
            403
        );

        return view(
            'client.reviews.show',
            compact('review')
        );
    }
}