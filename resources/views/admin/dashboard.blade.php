@extends('adminlte::page')

@section('title','Dashboard')

@section('content_header')

<h1>Dashboard Admin</h1>

@stop

@section('content')

<div class="row">

    <div class="col-lg-4 col-md-6">

        <div class="small-box bg-primary">

            <div class="inner">

                <h3>{{ $totalBookings }}</h3>

                <p>Total Booking</p>

            </div>

            <div class="icon">

                <i class="fas fa-calendar-check"></i>

            </div>

        </div>

    </div>

    <div class="col-lg-4 col-md-6">

        <div class="small-box bg-success">

            <div class="inner">

                <h3>{{ $totalClients }}</h3>

                <p>Total Client</p>

            </div>

            <div class="icon">

                <i class="fas fa-users"></i>

            </div>

        </div>

    </div>

    <div class="col-lg-4 col-md-6">

        <div class="small-box bg-warning">

            <div class="inner">

                <h3>{{ $totalPayments }}</h3>

                <p>Total Payment</p>

            </div>

            <div class="icon">

                <i class="fas fa-money-bill-wave"></i>

            </div>

        </div>

    </div>

</div>

<div class="row">

    <div class="col-lg-4 col-md-6">

        <div class="small-box bg-info">

            <div class="inner">

                <h3>{{ $totalGallery }}</h3>

                <p>Total Gallery</p>

            </div>

            <div class="icon">

                <i class="fas fa-images"></i>

            </div>

        </div>

    </div>

    <div class="col-lg-4 col-md-6">

        <div class="small-box bg-secondary">

            <div class="inner">

                <h3>{{ $totalPhotographers }}</h3>

                <p>Photographer</p>

            </div>

            <div class="icon">

                <i class="fas fa-camera"></i>

            </div>

        </div>

    </div>

    <div class="col-lg-4 col-md-6">

        <div class="small-box bg-danger">

            <div class="inner">

                <h3>⭐ {{ $averageRating }}</h3>

                <p>Average Rating</p>

            </div>

            <div class="icon">

                <i class="fas fa-star"></i>

            </div>

        </div>

    </div>

</div>

<div class="row">

    <div class="col-md-12">

        <div class="small-box bg-success">

            <div class="inner">

                <h3>

                    Rp {{ number_format($totalRevenue,0,',','.') }}

                </h3>

                <p>Total Pendapatan</p>

            </div>

            <div class="icon">

                <i class="fas fa-wallet"></i>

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

                    <th>Client</th>

                    <th>Status</th>

                </tr>

            </thead>

            <tbody>

                @foreach($latestBookings as $booking)

                <tr>

                    <td>

                        {{ $booking->booking_code }}

                    </td>

                    <td>

                        {{ $booking->user->name }}

                    </td>

                    <td>

                        {{ $booking->bookingStatus->status_name }}

                    </td>

                </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>

<div class="card">

    <div class="card-header">

        <h3 class="card-title">

            Statistik Status Booking

        </h3>

    </div>

    <div class="card-body">

        <table class="table table-striped">

            <thead>

                <tr>

                    <th>Status</th>

                    <th>Total</th>

                </tr>

            </thead>

            <tbody>

                @foreach($bookingStatus as $status)

                <tr>

                    <td>

                        {{ $status->status_name }}

                    </td>

                    <td>

                        {{ $status->bookings_count }}

                    </td>

                </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>

<div class="card">

    <div class="card-header">

        <h3 class="card-title">

            Grafik Booking Bulanan

        </h3>

    </div>

    <div class="card-body">

        <canvas id="bookingChart"></canvas>

    </div>

</div>
@stop

@section('js')

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

const months = [

'Jan','Feb','Mar','Apr','Mei','Jun',

'Jul','Agu','Sep','Okt','Nov','Des'

];

let labels = [];

let data = [];

@foreach($bookingChart as $item)

labels.push(months[{{ $item->month }}-1]);

data.push({{ $item->total }});

@endforeach

new Chart(

document.getElementById('bookingChart'),

{

type:'bar',

data:{

labels:labels,

datasets:[{

label:'Jumlah Booking',

data:data

}]

}

}

);

</script>

@stop