<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Models\Booking;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Gallery::with([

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

        $galleries = Gallery::with([
                'booking.user'
            ])
            ->orderByDesc('booking_id')
            ->orderBy('photo_order')
            ->paginate(10);

        return view(
            'admin.galleries.index',
            compact('galleries')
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

            'bookingStatus',

        ])
        ->whereHas('bookingStatus', function ($query) {

            $query->where('status_code', 'finished');

        })
        ->orderByDesc('booking_date')
        ->get();

        return view(
            'admin.galleries.create',
            compact('bookings')
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([

            'booking_id' => 'required|exists:bookings,id',

            'photo_title' => 'nullable|string|max:100',

            'photo' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',

            'description' => 'nullable|string',

            'photo_order' => 'required|integer|min:1',

            'is_downloadable' => 'nullable',

        ], [

            'booking_id.required' => 'Booking wajib dipilih.',

            'photo.required' => 'Foto wajib dipilih.',

            'photo.image' => 'File harus berupa gambar.',

            'photo.max' => 'Ukuran gambar maksimal 5 MB.',

        ]);

        $path = $request
            ->file('photo')
            ->store('galleries', 'public');

        Gallery::create([

            'booking_id' => $validated['booking_id'],

            'photo_title' => $validated['photo_title'],

            'photo' => $path,

            'description' => $validated['description'],

            'photo_order' => $validated['photo_order'],

            'is_downloadable' => $request->has('is_downloadable'),

            'uploaded_by' => Auth::id(),

        ]);

        return redirect()

            ->route('admin.galleries.index')

            ->with(
                'success',
                'Foto berhasil diupload.'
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
    public function edit(Gallery $gallery)
    {
        $bookings = Booking::with([
                'user',
                'package',
                'bookingStatus'
            ])
            ->where(function ($query) use ($gallery) {

                $query->whereHas('bookingStatus', function ($q) {

                    $q->where('status_code', 'finished');

                })
                ->orWhere('id', $gallery->booking_id);

            })
            ->orderByDesc('booking_date')
            ->get();

        return view(
            'admin.galleries.edit',
            compact(
                'gallery',
                'bookings'
            )
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Gallery $gallery)
    {
        $validated = $request->validate([

            'booking_id' => 'required|exists:bookings,id',

            'photo_title' => 'nullable|string|max:100',

            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',

            'description' => 'nullable|string',

            'photo_order' => 'required|integer|min:1',

        ]);

        $data = [

            'booking_id' => $validated['booking_id'],

            'photo_title' => $validated['photo_title'],

            'description' => $validated['description'],

            'photo_order' => $validated['photo_order'],

            'is_downloadable' => $request->has('is_downloadable'),

        ];

        if ($request->hasFile('photo')) {

            if (
                $gallery->photo &&
                Storage::disk('public')->exists($gallery->photo)
            ) {

                Storage::disk('public')->delete($gallery->photo);

            }

            $data['photo'] = $request
                ->file('photo')
                ->store('galleries', 'public');

        }

        $gallery->update($data);

        return redirect()
            ->route('admin.galleries.index')
            ->with(
                'success',
                'Gallery berhasil diperbarui.'
            );
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Gallery $gallery)
    {
        $gallery->delete();

        return redirect()
            ->route('admin.galleries.index')
            ->with(
                'success',
                'Gallery berhasil dihapus.'
            );
    }

    public function trash()
    {
        $galleries = Gallery::onlyTrashed()
            ->with([
                'booking.user'
            ])
            ->latest()
            ->paginate(10);

        return view(
            'admin.galleries.trash',
            compact('galleries')
        );
    }

    public function restore($id)
    {
        Gallery::onlyTrashed()
            ->findOrFail($id)
            ->restore();

        return redirect()
            ->route('admin.galleries.trash')
            ->with(
                'success',
                'Gallery berhasil dipulihkan.'
            );
    }
}
