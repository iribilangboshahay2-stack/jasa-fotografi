@extends('adminlte::page')

@section('title','Detail Booking')

@section('content_header')

<h1>Detail Booking</h1>

@stop

@section('content')

<div class="card">

    <div class="card-body">

        <table class="table table-bordered">

            <tr>
                <th width="250">Kode Booking</th>
                <td>{{ $booking->booking_code }}</td>
            </tr>

            <tr>
                <th>Paket</th>
                <td>{{ $booking->package->package_name }}</td>
            </tr>

            <tr>
                <th>Photographer</th>
                <td>{{ $booking->schedule->photographer->name }}</td>
            </tr>

            <tr>
                <th>Tanggal</th>
                <td>
                    {{ $booking->schedule->schedule_date->format('d-m-Y') }}
                </td>
            </tr>

            <tr>
                <th>Jam</th>
                <td>

                    {{ substr($booking->schedule->start_time,0,5) }}

                    -

                    {{ substr($booking->schedule->end_time,0,5) }}

                </td>
            </tr>

            <tr>
                <th>Lokasi</th>
                <td>{{ $booking->location }}</td>
            </tr>

            <tr>
                <th>Catatan</th>
                <td>{{ $booking->notes ?? '-' }}</td>
            </tr>

            <tr>
                <th>Total</th>
                <td>

                    Rp {{ number_format($booking->total_price,0,',','.') }}

                </td>
            </tr>

            <tr>
                <th>Down Payment</th>
                <td>

                    Rp {{ number_format($booking->down_payment,0,',','.') }}

                </td>
            </tr>

            <tr>
                <th>Sisa Pembayaran</th>
                <td>

                    Rp {{ number_format($booking->remaining_payment,0,',','.') }}

                </td>
            </tr>

            <tr>
                <th>Status Pesanan</th>

                <td>

                    {{ $booking->bookingStatus->status_name }}

                </td>

            </tr>

            <tr>
                <th>Status Pembayaran</th>

                <td>

                    @if($booking->payment_status == 'unpaid')

                        <span class="badge badge-secondary">
                            Belum Bayar
                        </span>

                    @elseif($booking->payment_status == 'pending')

                        <span class="badge badge-warning">
                            Menunggu Verifikasi
                        </span>

                    @elseif($booking->payment_status == 'paid')

                        <span class="badge badge-success">
                            Lunas
                        </span>

                    @endif

                </td>

            </tr>

        </table>

        <br>
        @if(!$booking->payment && $booking->payment_status != 'paid')

        <a
            href="{{ route('client.payments.create',$booking) }}"
            class="btn btn-success">

            <i class="fas fa-money-bill-wave"></i>

            Bayar

        </a>

        @endif
        <a
            href="{{ route('client.bookings.index') }}"
            class="btn btn-secondary">

            Kembali

        </a>

    </div>

</div>

@stop