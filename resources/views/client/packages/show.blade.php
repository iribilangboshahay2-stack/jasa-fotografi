@extends('adminlte::page')

@section('title','Detail Paket')

@section('content_header')

<h1>Detail Paket</h1>

@stop

@section('content')

<div class="card">

    <div class="card-body">

        @if($package->image)

        <img
            src="{{ asset('storage/'.$package->image) }}"
            class="img-fluid mb-3">

        @endif

        <h2>

            {{ $package->package_name }}

        </h2>

        <h4>

            Rp {{ number_format($package->price,0,',','.') }}

        </h4>

        <p>

            {{ $package->description }}

        </p>

        <a href="{{ route('client.bookings.create',[
            'package'=>$package->id
        ]) }}"
        class="btn btn-success">

        Booking Sekarang

        </a>

        <a href="{{ route('client.packages.index') }}"
            class="btn btn-secondary">

            Kembali

        </a>

    </div>

</div>

@stop