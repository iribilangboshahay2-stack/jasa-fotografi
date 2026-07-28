<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Gallery;

class GalleryController extends Controller
{
    public function index()
    {
        $galleries = Gallery::with([
                'booking.package'
            ])
            ->whereHas('booking', function ($query) {

                $query->where(
                    'user_id',
                    auth()->id()
                );

            })
            ->latest()
            ->paginate(12);

        return view(
            'client.galleries.index',
            compact('galleries')
        );
    }

    public function show(Gallery $gallery)
    {
        abort_unless(
            $gallery->booking->user_id == auth()->id(),
            403
        );

        $gallery->load([
            'booking.package'
        ]);

        return view(
            'client.galleries.show',
            compact('gallery')
        );
    }
}