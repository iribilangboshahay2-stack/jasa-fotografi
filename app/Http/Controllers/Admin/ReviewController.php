<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;

use App\Models\Review;
use App\Models\Booking;

use Illuminate\Http\Request;

class ReviewController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Review::with([

            'booking.user',

            'booking.package',

        ]);

        if ($request->filled('search')) {

            $query->whereHas('booking.user', function ($q) use ($request) {

                $q->where(
                    'name',
                    'ILIKE',
                    '%'.$request->search.'%'
                );

            });

        }

        $reviews = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view(
            'admin.reviews.index',
            compact('reviews')
        );
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $bookings = Booking::with([

                'user',

                'package',

                'bookingStatus'

            ])
            ->whereHas('bookingStatus', function ($query) {

                $query->where('status_code','finished');

            })
            ->doesntHave('review')
            ->orderByDesc('booking_date')
            ->get();

        return view(
            'admin.reviews.create',
            compact('bookings')
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([

            'booking_id' => 'required|exists:bookings,id|unique:reviews,booking_id',

            'rating' => 'required|integer|between:1,5',

            'review' => 'nullable|string',

            'is_published' => 'nullable',

            'admin_reply' => 'nullable|string',

        ], [

            'booking_id.required' => 'Booking wajib dipilih.',

            'booking_id.unique' => 'Booking sudah memiliki review.',

            'rating.required' => 'Rating wajib dipilih.',

            'rating.between' => 'Rating harus antara 1 sampai 5.',

        ]);

        Review::create([

            'booking_id' => $validated['booking_id'],

            'rating' => $validated['rating'],

            'review' => $validated['review'],

            'is_published' => $request->has('is_published'),

            'admin_reply' => $validated['admin_reply'],

        ]);

        return redirect()
            ->route('admin.reviews.index')
            ->with(
                'success',
                'Review berhasil ditambahkan.'
            );
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Review $review)
    {
        $bookings = Booking::with([

                'user',

                'package',

                'bookingStatus'

            ])
            ->where(function ($query) use ($review) {

                $query->whereHas('bookingStatus', function ($q) {

                    $q->where('status_code', 'finished');

                })
                ->whereDoesntHave('review')

                ->orWhere('id', $review->booking_id);

            })
            ->orderByDesc('booking_date')
            ->get();

        return view(
            'admin.reviews.edit',
            compact(
                'review',
                'bookings'
            )
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Review $review)
    {
        $validated = $request->validate([

            'booking_id' => 'required|exists:bookings,id|unique:reviews,booking_id,' . $review->id,

            'rating' => 'required|integer|between:1,5',

            'review' => 'nullable|string',

            'admin_reply' => 'nullable|string',

        ]);

        $review->update([

            'booking_id' => $validated['booking_id'],

            'rating' => $validated['rating'],

            'review' => $validated['review'],

            'is_published' => $request->has('is_published'),

            'admin_reply' => $validated['admin_reply'],

        ]);

        return redirect()
            ->route('admin.reviews.index')
            ->with(
                'success',
                'Review berhasil diperbarui.'
            );
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Review $review)
    {
        $review->delete();

        return redirect()
            ->route('admin.reviews.index')
            ->with(
                'success',
                'Review berhasil dihapus.'
            );
    }

    public function trash()
    {
        $reviews = Review::onlyTrashed()
            ->with([
                'booking.user',
                'booking.package'
            ])
            ->latest()
            ->paginate(10);

        return view(
            'admin.reviews.trash',
            compact('reviews')
        );
    }

    public function restore($id)
    {
        Review::onlyTrashed()
            ->findOrFail($id)
            ->restore();

        return redirect()
            ->route('admin.reviews.trash')
            ->with(
                'success',
                'Review berhasil dipulihkan.'
            );
    }
    
}
