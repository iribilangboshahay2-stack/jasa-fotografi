@extends('adminlte::page')

@section('title','Buat Review')

@section('content_header')

<h1>Buat Review</h1>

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
            action="{{ route('client.reviews.store') }}"
            method="POST">

            @csrf

            <div class="form-group mb-3">

                <label>Booking</label>

                <select
                    name="booking_id"
                    class="form-control"
                    required>

                    <option value="">

                        -- Pilih Booking --

                    </option>

                    @foreach($bookings as $booking)

                    <option value="{{ $booking->id }}">

                        {{ $booking->booking_code }}

                        -

                        {{ $booking->package->package_name }}

                    </option>

                    @endforeach

                </select>

            </div>

            <div class="form-group mb-3">

                <label>Rating</label>

                <select
                    name="rating"
                    class="form-control"
                    required>

                    @for($i=1;$i<=5;$i++)

                        <option value="{{ $i }}">

                        {{ $i }} ⭐

                        </option>

                        @endfor

                </select>

            </div>

            <div class="form-group mb-3">

                <label>Review</label>

                <textarea
                    name="review"
                    class="form-control"
                    rows="5"
                    required></textarea>

            </div>

            <button class="btn btn-primary">

                Kirim Review

            </button>

            <a
                href="{{ route('client.reviews.index') }}"
                class="btn btn-secondary">

                Kembali

            </a>

        </form>

    </div>

</div>

@stop