<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BookingStatus;
use App\Models\Package;
use App\Models\PhotographerSchedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with([
                'package',
                'schedule.photographer',
                'bookingStatus'
            ])
            ->where(
                'user_id',
                Auth::id()
            )
            ->latest()
            ->paginate(10);

        return view(
            'client.bookings.index',
            compact('bookings')
        );
    }

    public function create(Request $request)
    {
        $packages = Package::active()
            ->orderBy('package_name')
            ->get();

        $selectedPackage = $request->package;

        $schedules = PhotographerSchedule::available()
            ->with('photographer')
            ->orderBy('schedule_date')
            ->orderBy('start_time')
            ->get();

        return view(
            'client.bookings.create',
            compact(
                'packages',
                'schedules',
                'selectedPackage'
            )
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([

            'package_id' => 'required|exists:packages,id',

            'schedule_id' => 'required|exists:photographer_schedules,id',

            'location' => 'required|string',

            'notes' => 'nullable|string',

        ]);

        $schedule = PhotographerSchedule::findOrFail(
            $validated['schedule_id']
        );

        if ($schedule->schedule_status != 'available') {

            return back()
                ->withInput()
                ->withErrors([
                    'schedule_id' => 'Jadwal sudah dipakai.'
                ]);

        }

        DB::transaction(function () use ($validated) {

            $package = Package::findOrFail(
                $validated['package_id']
            );

            $status = BookingStatus::where(
                'status_code',
                'pending'
            )->firstOrFail();

            Booking::create([

                'booking_code' => 'BK-'.time(),

                'booking_date' => now(),

                'user_id' => auth()->id(),

                'package_id' => $validated['package_id'],

                'schedule_id' => $validated['schedule_id'],

                'booking_status_id' => $status->id,

                'location' => $validated['location'],

                'notes' => $validated['notes'],

                'total_price' => $package->price,

                'down_payment' => 0,

                'remaining_payment' => $package->price,

                'payment_status' => 'unpaid',

            ]);

            $schedule = PhotographerSchedule::find(
                $validated['schedule_id']
            );

            $schedule->update([

                'schedule_status' => 'booked'

            ]);

        });

        return redirect()
            ->route('client.bookings.index')
            ->with(
                'success',
                'Booking berhasil dibuat. Silakan lakukan pembayaran Down Payment.'
            );
    }

    public function show(Booking $booking)
    {
        abort_unless(
            $booking->user_id == auth()->id(),
            403
        );

        $booking->load([
            'package',
            'schedule.photographer',
            'bookingStatus',
            'payments.paymentMethod',
            'galleries',
            'review',
        ]);

        return view(
            'client.bookings.show',
            compact('booking')
        );
    }

}