<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\PaymentMethod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    public function create(Booking $booking)
    {
        abort_unless(
            $booking->user_id == Auth::id(),
            403
        );

        if ($booking->payment) {
            return redirect()
                ->route('client.bookings.show', $booking)
                ->with(
                    'warning',
                    'Pembayaran untuk booking ini sudah dikirim.'
                );
        }
        
        $methods = PaymentMethod::active()
            ->orderBy('method_name')
            ->get();

        return view(
            'client.payments.create',
            compact(
                'booking',
                'methods'
            )
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([

            'booking_id' => 'required|exists:bookings,id',

            'payment_method_id' => 'required|exists:payment_methods,id',

            'amount' => 'required|numeric|min:1',

            'proof_image' => 'required|image|max:2048',

        ]);

        $booking = Booking::findOrFail(
            $validated['booking_id']
        );

        abort_unless(
            $booking->user_id == Auth::id(),
            403
        );

        DB::transaction(function () use ($validated,$request,$booking){

            $image = $request
                ->file('proof_image')
                ->store(
                    'payments',
                    'public'
                );

            Payment::create([

                'booking_id'=>$booking->id,

                'payment_method_id'=>$validated['payment_method_id'],

                'payment_code'=>'PAY-'.time(),

                'payment_date'=>now(),

                'amount'=>$validated['amount'],

                'payment_type'=>$booking->down_payment>0
                    ? 'settlement'
                    : 'dp',

                'payment_status'=>'pending',

                'proof_image'=>$image,

            ]);

        });

        return redirect()
            ->route(
                'client.bookings.show',
                $booking
            )
            ->with(
                'success',
                'Pembayaran berhasil dikirim. Menunggu verifikasi admin.'
            );
    }
}