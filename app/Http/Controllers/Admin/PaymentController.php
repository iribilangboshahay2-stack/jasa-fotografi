<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Booking;
use App\Models\PaymentMethod;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Payment::with([
            'booking.user',
            'paymentMethod',
            'verifier'
        ]);

        if ($request->filled('search')) {

            $query->where(
                'payment_code',
                'ILIKE',
                '%'.$request->search.'%'
            );

        }

        $payments = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view(
            'admin.payments.index',
            compact('payments')
        );
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $bookings = Booking::where('payment_status','!=','paid')
            ->with([
                'user',
                'package'
            ])
            ->orderByDesc('booking_date')
            ->get();

        $paymentMethods = PaymentMethod::active()
            ->orderBy('method_name')
            ->get();

        return view(
            'admin.payments.create',
            compact(
                'bookings',
                'paymentMethods'
            )
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([

            'booking_id' => 'required|exists:bookings,id',

            'payment_method_id' => 'required|exists:payment_methods,id',

            'amount' => 'required|numeric|min:1',

            'payment_type' => 'required|in:dp,settlement,refund',

            'admin_notes' => 'nullable|string',

        ], [

            'booking_id.required' => 'Booking wajib dipilih.',

            'payment_method_id.required' => 'Metode pembayaran wajib dipilih.',

            'amount.required' => 'Nominal pembayaran wajib diisi.',

        ]);

        // Ambil data booking
        $booking = Booking::findOrFail($validated['booking_id']);

        // Pastikan nominal tidak melebihi sisa pembayaran
        if ($validated['amount'] > $booking->remaining_payment) {

            return back()
                ->withInput()
                ->withErrors([
                    'amount' => 'Nominal pembayaran melebihi sisa pembayaran.'
                ]);

        }

        DB::transaction(function () use ($validated, $booking) {

            Payment::create([

                'booking_id' => $booking->id,

                'payment_method_id' => $validated['payment_method_id'],

                'payment_code' => $this->generatePaymentCode(),

                'payment_date' => now(),

                'amount' => $validated['amount'],

                'payment_type' => $validated['payment_type'],

                'payment_status' => 'pending',

                'admin_notes' => $validated['admin_notes'],

            ]);

            $downPayment = $booking->down_payment + $validated['amount'];

            $remainingPayment = $booking->remaining_payment - $validated['amount'];

            $paymentStatus = $remainingPayment <= 0
                ? 'paid'
                : 'down_payment';

            $booking->update([

                'down_payment' => $downPayment,

                'remaining_payment' => $remainingPayment,

                'payment_status' => $paymentStatus,

            ]);

        });

        return redirect()
            ->route('admin.payments.index')
            ->with(
                'success',
                'Pembayaran berhasil ditambahkan.'
            );
    }

    /**
     * generate a unique payment code in the format PAY-YYYYMMDD-XXXX where XXXX is a sequential number for the day.
     */
    protected function generatePaymentCode(): string
    {
        $today = now()->format('Ymd');

        $lastPayment = Payment::whereDate(
                'payment_date',
                today()
            )
            ->latest('id')
            ->first();

        $number = 1;

        if ($lastPayment) {

            $lastNumber = (int) substr(
                $lastPayment->payment_code,
                -4
            );

            $number = $lastNumber + 1;

        }

        return 'PAY-'
            . $today
            . '-'
            . str_pad(
                $number,
                4,
                '0',
                STR_PAD_LEFT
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
    public function edit(Payment $payment)
    {
        $bookings = Booking::with('user')
            ->orderBy('booking_code')
            ->get();

        $methods = PaymentMethod::active()
            ->orderBy('method_name')
            ->get();

        return view(
            'admin.payments.edit',
            compact(
                'payment',
                'bookings',
                'methods'
            )
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Payment $payment)
    {
        $validated = $request->validate([

            'booking_id' => 'required|exists:bookings,id',

            'payment_method_id' => 'required|exists:payment_methods,id',

            'amount' => 'required|numeric|min:1',

            'payment_type' => 'required|in:dp,settlement,refund',

            'admin_notes' => 'nullable|string',

        ], [

            'booking_id.required' => 'Booking wajib dipilih.',

            'payment_method_id.required' => 'Metode pembayaran wajib dipilih.',

            'amount.required' => 'Nominal pembayaran wajib diisi.',

        ]);

        DB::transaction(function () use ($validated, $payment) {

            $booking = Booking::findOrFail($payment->booking_id);

            // Kembalikan nominal lama
            $downPayment = $booking->down_payment - $payment->amount;

            $remainingPayment = $booking->remaining_payment + $payment->amount;

            // Cek nominal baru
            if ($validated['amount'] > $remainingPayment) {

                throw \Illuminate\Validation\ValidationException::withMessages([

                    'amount' => 'Nominal pembayaran melebihi sisa pembayaran.'

                ]);

            }

            // Hitung ulang
            $downPayment += $validated['amount'];

            $remainingPayment -= $validated['amount'];

            $status = $remainingPayment <= 0
                ? 'paid'
                : ($downPayment > 0 ? 'down_payment' : 'unpaid');

            $payment->update([

                'booking_id' => $validated['booking_id'],

                'payment_method_id' => $validated['payment_method_id'],

                'amount' => $validated['amount'],

                'payment_type' => $validated['payment_type'],

                'admin_notes' => $validated['admin_notes'],

            ]);

            $booking->update([

                'down_payment' => $downPayment,

                'remaining_payment' => $remainingPayment,

                'payment_status' => $status,

            ]);

        });

        return redirect()
            ->route('admin.payments.index')
            ->with(
                'success',
                'Pembayaran berhasil diperbarui.'
            );
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Payment $payment)
    {
        DB::transaction(function () use ($payment) {

            $booking = $payment->booking;

            $downPayment = $booking->down_payment - $payment->amount;

            if ($downPayment < 0) {
                $downPayment = 0;
            }

            $remainingPayment = $booking->total_price - $downPayment;

            if ($downPayment == 0) {

                $status = 'unpaid';

            } elseif ($remainingPayment == 0) {

                $status = 'paid';

            } else {

                $status = 'down_payment';

            }

            $booking->update([

                'down_payment' => $downPayment,

                'remaining_payment' => $remainingPayment,

                'payment_status' => $status,

            ]);

            $payment->delete();

        });

        return redirect()
            ->route('admin.payments.index')
            ->with(
                'success',
                'Pembayaran berhasil dihapus.'
            );
    }

    public function trash()
    {
        $payments = Payment::onlyTrashed()
            ->with([
                'booking.user',
                'paymentMethod'
            ])
            ->latest()
            ->paginate(10);

        return view(
            'admin.payments.trash',
            compact('payments')
        );
    }

    public function restore($id)
    {
        $payment = Payment::onlyTrashed()->findOrFail($id);

        DB::transaction(function () use ($payment) {

            $booking = $payment->booking;

            $downPayment = $booking->down_payment + $payment->amount;

            $remainingPayment = $booking->total_price - $downPayment;

            $status = $remainingPayment <= 0
                ? 'paid'
                : 'down_payment';

            $booking->update([

                'down_payment' => $downPayment,

                'remaining_payment' => $remainingPayment,

                'payment_status' => $status,

            ]);

            $payment->restore();

        });

        return redirect()
            ->route('admin.payments.trash')
            ->with(
                'success',
                'Pembayaran berhasil dipulihkan.'
            );
    }

    public function verifyForm(Payment $payment)
    {
        return view(
            'admin.payments.verify',
            compact('payment')
        );
    }

    public function verify(Request $request, Payment $payment)
    {
        $validated = $request->validate([

            'payment_status' => 'required|in:verified,rejected',

            'admin_notes' => 'nullable|string',

        ]);

        $payment->update([

            'payment_status' => $validated['payment_status'],

            'admin_notes' => $validated['admin_notes'],

            'verified_by' => auth()->id(),

            'verified_at' => now(),

        ]);

        $payment->booking->update([
            'payment_status' => 'paid',
        ]);

        if ($validated['payment_status'] == 'verified') {

            $payment->booking->update([

                'payment_status' => 'paid',

            ]);

        }

        return redirect()
            ->route('admin.payments.index')
            ->with(
                'success',
                'Status pembayaran berhasil diperbarui.'
            );
    }
}