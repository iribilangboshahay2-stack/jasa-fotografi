@extends('adminlte::page')

@section('title','Dashboard Client')

@section('content_header')

<h1>Dashboard Client</h1>

@stop

@section('content')

<div class="row">

    <div class="col-md-3">

        <div class="small-box bg-primary">

            <div class="inner">

                <h3>{{ $totalBooking }}</h3>

                <p>Total Booking</p>

            </div>

        </div>

    </div>

    <div class="col-md-3">

        <div class="small-box bg-success">

            <div class="inner">

                <h3>{{ $activeBooking }}</h3>

                <p>Booking Aktif</p>

            </div>

        </div>

    </div>

    <div class="col-md-3">

        <div class="small-box bg-info">

            <div class="inner">

                <h3>{{ $finishedBooking }}</h3>

                <p>Selesai</p>

            </div>

        </div>

    </div>

    <div class="col-md-3">

        <div class="small-box bg-danger">

            <div class="inner">

                <h3>{{ $unpaidBooking }}</h3>

                <p>Belum Lunas</p>

            </div>

        </div>

    </div>

</div>

<div class="card">

    <div class="card-header">

        <h3 class="card-title">

            Booking Terbaru

        </h3>

    </div>

    <div class="card-body">

        <table class="table table-bordered">

            <thead>

                <tr>

                    <th>Kode</th>

                    <th>Paket</th>

                    <th>Status</th>

                    <th>Pembayaran</th>

                </tr>

            </thead>

            <tbody>

                @forelse($latestBookings as $booking)

                <tr>

                    <td>{{ $booking->booking_code }}</td>

                    <td>{{ $booking->package->package_name }}</td>

                    <td>{{ $booking->bookingStatus->status_name }}</td>

                    <td>{{ ucfirst($booking->payment_status) }}</td>

                </tr>

                @empty

                <tr>

                    <td colspan="4" class="text-center">

                        Belum ada booking.

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@stop