<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Package;
use App\Models\PhotographerSchedule;
use App\Models\BookingStatus;
use App\Models\Booking;
use App\Models\BookingStatusLog;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

use Illuminate\Http\Request;

class BookingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Booking::with([
            'user',
            'package',
            'schedule.photographer',
            'bookingStatus'
        ]);

        if ($request->filled('search')) {

            $query->whereHas('user', function ($q) use ($request) {

                $q->where(
                    'name',
                    'ILIKE',
                    '%' . $request->search . '%'
                );

            });

        }

        $bookings = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view(
            'admin.bookings.index',
            compact('bookings')
        );
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $clients = User::where('role', 'client')
            ->orderBy('name')
            ->get();

        $packages = Package::where('status', true)
            ->orderBy('package_name')
            ->get();

        $schedules = PhotographerSchedule::available()
            ->with('photographer')
            ->orderBy('schedule_date')
            ->orderBy('start_time')
            ->get();

        return view(
            'admin.bookings.create',
            compact(
                'clients',
                'packages',
                'schedules'
            )
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([

            'user_id' => 'required|exists:users,id',

            'package_id' => 'required|exists:packages,id',

            'schedule_id' => 'required|exists:photographer_schedules,id',

            'location' => 'required|string',

            'notes' => 'nullable|string',

        ]);

        $schedule = PhotographerSchedule::findOrFail($validated['schedule_id']);

        if ($schedule->schedule_status !== 'available') {
            return back()
                ->withInput()
                ->withErrors([
                    'schedule_id' => 'Jadwal sudah tidak tersedia.'
                ]);
        }

        DB::transaction(function () use ($validated) {

            $package = Package::findOrFail($validated['package_id']);

            $pendingStatus = BookingStatus::where(
                'status_code',
                'pending'
            )->firstOrFail();

            $schedule = PhotographerSchedule::findOrFail(
                $validated['schedule_id']
            );

            if ($schedule->schedule_status !== 'available') {

                return back()
                    ->withInput()
                    ->withErrors([

                        'schedule_id' =>
                            'Jadwal sudah tidak tersedia.'

                    ]);

            }

            $booking = Booking::create([

                'booking_code' => $this->generateBookingCode(),

                'booking_date' => now(),

                'user_id' => $validated['user_id'],

                'package_id' => $validated['package_id'],

                'schedule_id' => $validated['schedule_id'],

                'booking_status_id' => $pendingStatus->id,

                'location' => $validated['location'],

                'notes' => $validated['notes'],

                'total_price' => $package->price,

                'down_payment' => 0,

                'remaining_payment' => $package->price,

                'payment_status' => 'unpaid',

            ]);

            BookingStatusLog::create([

                'booking_id' => $booking->id,

                'old_status_id' => $pendingStatus->id,

                'new_status_id' => $pendingStatus->id,

                'updated_by' => auth()->id(),

                'notes' => 'Booking berhasil dibuat.',

            ]);

            PhotographerSchedule::find($validated['schedule_id'])
                ->update([

                    'schedule_status' => 'booked'

                ]);

        });

        return redirect()
            ->route('admin.bookings.index')
            ->with(
                'success',
                'Booking berhasil dibuat.'
            );
    }

    /**
     * Display the specified resource.
     */
    public function show(Booking $booking)
    {
        $booking->load([

            'user',

            'package',

            'schedule.photographer',

            'bookingStatus',

            'statusLogs.oldStatus',

            'statusLogs.newStatus',

            'statusLogs.updatedBy',

        ]);

        $currentStatus = $booking->bookingStatus->status_code;

        $allowedTransitions = [

            'pending' => [
                'pending',
                'confirmed',
                'cancelled'
            ],

            'confirmed' => [
                'confirmed',
                'on_going',
                'cancelled'
            ],

            'on_going' => [
                'on_going',
                'editing'
            ],

            'editing' => [
                'editing',
                'finished'
            ],

            'finished' => [
                'finished'
            ],

            'cancelled' => [
                'cancelled'
            ],

        ];

        $statuses = BookingStatus::whereIn(
                'status_code',
                $allowedTransitions[$currentStatus] ?? [$currentStatus]
            )
            ->orderBy('id')
            ->get();

        return view(

            'admin.bookings.show',

            compact(

                'booking',

                'statuses'

            )

        );
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Booking $booking)
    {
        $clients = User::where('role', 'client')
            ->orderBy('name')
            ->get();

        $packages = Package::where('status', true)
            ->orderBy('package_name')
            ->get();

        $schedules = PhotographerSchedule::where(function ($query) use ($booking) {

                $query->available()
                    ->orWhere('id', $booking->schedule_id);

            })
            ->with('photographer')
            ->orderBy('schedule_date')
            ->orderBy('start_time')
            ->get();

        return view(
            'admin.bookings.edit',
            compact(
                'booking',
                'clients',
                'packages',
                'schedules'
            )
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Booking $booking)
    {
        $validated = $request->validate([

            'user_id' => 'required|exists:users,id',
            'package_id' => 'required|exists:packages,id',
            'schedule_id' => 'required|exists:photographer_schedules,id',
            'location' => 'required|string',
            'notes' => 'nullable|string',

        ], [

            'user_id.required' => 'Client wajib dipilih.',
            'package_id.required' => 'Paket wajib dipilih.',
            'schedule_id.required' => 'Jadwal wajib dipilih.',
            'location.required' => 'Lokasi wajib diisi.',

        ]);

        $currentStatus = $booking->bookingStatus->status_code;

        $newStatus = BookingStatus::findOrFail(
            $validated['booking_status_id']
        );

        $allowedTransitions = [

            'pending' => [
                'pending',
                'confirmed',
                'cancelled'
            ],

            'confirmed' => [
                'confirmed',
                'on_going',
                'cancelled'
            ],

            'on_going' => [
                'on_going',
                'editing'
            ],

            'editing' => [
                'editing',
                'finished'
            ],

            'finished' => [
                'finished'
            ],

            'cancelled' => [
                'cancelled'
            ],

        ];

        if (! in_array(
            $newStatus->status_code,
            $allowedTransitions[$currentStatus] ?? []
        )) {

            return back()
                ->withErrors([
                    'booking_status_id' => 'Perubahan status tidak diperbolehkan.'
                ]);

        }

        $package = Package::findOrFail($validated['package_id']);

        // Jika jadwal berubah
        if ($booking->schedule_id != $validated['schedule_id']) {

            $newSchedule = PhotographerSchedule::findOrFail(
                $validated['schedule_id']
            );

            if ($newSchedule->schedule_status != 'available') {

                return back()
                    ->withInput()
                    ->withErrors([
                        'schedule_id' => 'Jadwal sudah digunakan.'
                    ]);
            }

            // Bebaskan jadwal lama
            PhotographerSchedule::where(
                'id',
                $booking->schedule_id
            )->update([
                'schedule_status' => 'available'
            ]);

            // Booking jadwal baru
            $newSchedule->update([
                'schedule_status' => 'booked'
            ]);
        }

        // Update booking
        $booking->update([

            'user_id' => $validated['user_id'],
            'package_id' => $validated['package_id'],
            'schedule_id' => $validated['schedule_id'],
            'location' => $validated['location'],
            'notes' => $validated['notes'],
            'total_price' => $package->price,
            'remaining_payment' => $package->price - $booking->down_payment,

        ]);

        return redirect()
            ->route('admin.bookings.index')
            ->with(
                'success',
                'Booking berhasil diperbarui.'
            );
    }

    protected function generateBookingCode(): string
    {
        $today = now()->format('Ymd');

        $lastBooking = Booking::whereDate(
                'booking_date',
                today()
            )
            ->latest('id')
            ->first();

        $number = 1;

        if ($lastBooking) {

            $lastNumber = (int) substr(
                $lastBooking->booking_code,
                -4
            );

            $number = $lastNumber + 1;

        }

        return 'BK-'
            . $today
            . '-'
            . str_pad(
                $number,
                4,
                '0',
                STR_PAD_LEFT
            );
    }

    public function updateStatus(Request $request, Booking $booking)
    {
        $validated = $request->validate([

            'booking_status_id' => 'required|exists:booking_statuses,id',

            'notes' => 'nullable|string',

        ]);

        if ($booking->booking_status_id == $validated['booking_status_id']) {

            return back()
                ->with(
                    'success',
                    'Status booking tidak berubah.'
                );

        }

        DB::transaction(function () use ($booking, $validated) {

            BookingStatusLog::create([

                'booking_id' => $booking->id,

                'old_status_id' => $booking->booking_status_id,

                'new_status_id' => $validated['booking_status_id'],

                'updated_by' => auth()->id(),

                'notes' => $validated['notes'],

            ]);

            $booking->update([

                'booking_status_id' => $validated['booking_status_id']

            ]);

        });

        return back()->with(
            'success',
            'Status booking berhasil diperbarui.'
        );
    }

    //*report*
    public function report()
    {
        $bookings = Booking::with([
            'user',
            'package',
            'schedule.photographer',
            'bookingStatus'
        ])
        ->orderByDesc('booking_date')
        ->get();

        $pdf = Pdf::loadView(
            'admin.bookings.report',
            compact('bookings')
        );

        return $pdf->download('laporan-booking.pdf');
    }
    
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Booking $booking)
    {
        DB::transaction(function () use ($booking) {

            // Bebaskan kembali jadwal photographer
            $booking->schedule->update([
                'schedule_status' => 'available'
            ]);

            // Soft delete booking
            $booking->delete();

        });

        return redirect()
            ->route('admin.bookings.index')
            ->with('success', 'Booking berhasil dihapus.');
    }

    public function trash()
    {
        $bookings = Booking::onlyTrashed()
            ->with([
                'user',
                'package',
                'schedule.photographer'
            ])
            ->latest()
            ->paginate(10);

        return view(
            'admin.bookings.trash',
            compact('bookings')
        );
    }

    public function restore($id)
    {
        $booking = Booking::onlyTrashed()
            ->findOrFail($id);

        $booking->restore();

        // Booking kembali mengunci jadwal
        if ($booking->schedule) {

            $booking->schedule->update([
                'schedule_status' => 'booked'
            ]);

        }

        return redirect()
            ->route('admin.bookings.trash')
            ->with(
                'success',
                'Booking berhasil direstore.'
            );
    }
}
