@extends('adminlte::page')

@section('title','Pembayaran')

@section('content_header')

<h1>Pembayaran Booking</h1>

@stop

@section('content')

@if($errors->any())

<div class="alert alert-danger">

    <ul class="mb-0">

        @foreach($errors->all() as $error)

        <li>{{ $error }}</li>

        @endforeach

    </ul>

</div>

@endif

<div class="card">

    <div class="card-body">

        <form
            action="{{ route('client.payments.store') }}"
            method="POST"
            enctype="multipart/form-data">

            @csrf

            @include('client.payments.form')

            <button class="btn btn-success">

                Kirim Pembayaran

            </button>

            <a
                href="{{ route('client.bookings.show',$booking) }}"
                class="btn btn-secondary">

                Kembali

            </a>

        </form>

    </div>

</div>

@stop