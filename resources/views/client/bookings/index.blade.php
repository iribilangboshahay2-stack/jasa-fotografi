@extends('adminlte::page')

@section('title','Booking Saya')

@section('content_header')

<h1>Booking Saya</h1>

@stop

@section('content')

@if(session('success'))

<div class="alert alert-success">

    {{ session('success') }}

</div>

@endif

<div class="mb-3">

    <a
        href="{{ route('client.bookings.create') }}"
        class="btn btn-primary">

        Booking Baru

    </a>

</div>

<div class="card">

    <div class="card-body">

        <table class="table table-bordered">

            <thead>

                <tr>

                    <th>Kode</th>

                    <th>Paket</th>

                    <th>Status</th>

                    <th>Total</th>

                    <th>Status Pembayaran</th>

                    <th>Aksi</th>

                </tr>

            </thead>

            <tbody>

                @forelse($bookings as $booking)

                <tr>

                    <td>{{ $booking->booking_code }}</td>

                    <td>{{ $booking->package->package_name }}</td>

                    <td>{{ $booking->bookingStatus->status_name }}</td>

                    <td>

                        Rp {{ number_format($booking->total_price,0,',','.') }}

                    </td>
                    
                    <td>

                    @if($booking->payment_status=='unpaid')

                    <span class="badge bg-danger">

                    Belum Bayar

                    </span>

                    @elseif($booking->payment_status=='down_payment')

                    <span class="badge bg-warning">

                    DP

                    </span>

                    @else

                    <span class="badge bg-success">

                    Lunas

                    </span>

                    @endif

                    </td>
                    <td>

                        <a
                            href="{{ route('client.bookings.show',$booking) }}"
                            class="btn btn-info btn-sm">

                            Detail

                        </a>

                    </td>

                    
                </tr>

                @empty

                <tr>

                    <td colspan="5" class="text-center">

                        Belum ada booking.

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

        {{ $bookings->links() }}

    </div>

</div>

@stop