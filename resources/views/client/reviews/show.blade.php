@extends('adminlte::page')

@section('title','Detail Review')

@section('content_header')

<h1>Detail Review</h1>

@stop

@section('content')

<div class="card">

    <div class="card-body">

        <h4>

            {{ $review->booking->package->package_name }}

        </h4>

        <hr>

        <p>

            <strong>Rating :</strong>

            {{ $review->stars() }}

        </p>

        <p>

            <strong>Review :</strong>

        </p>

        <p>

            {{ $review->review }}

        </p>

        @if($review->admin_reply)

        <hr>

        <h5>

            Balasan Admin

        </h5>

        <p>

            {{ $review->admin_reply }}

        </p>

        @endif

        <a
            href="{{ route('client.reviews.index') }}"
            class="btn btn-secondary">

            Kembali

        </a>

    </div>

</div>

@stop