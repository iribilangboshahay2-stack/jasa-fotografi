@extends('adminlte::page')

@section('title','Booking Baru')

@section('content_header')

<h1>Booking Baru</h1>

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
            action="{{ route('client.bookings.store') }}"
            method="POST">

            @csrf

            @include('client.bookings.form')

            <button
                class="btn btn-primary">

                Booking

            </button>

            <a
                href="{{ route('client.bookings.index') }}"
                class="btn btn-secondary">

                Kembali

            </a>

        </form>

    </div>

</div>

@stop