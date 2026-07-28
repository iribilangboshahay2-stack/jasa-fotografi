@extends('adminlte::page')

@section('title','Detail Gallery')

@section('content_header')

<h1>Detail Gallery</h1>

@stop

@section('content')

<div class="card">

    <div class="card-body text-center">

        <img
            src="{{ asset('storage/'.$gallery->photo) }}"
            class="img-fluid rounded mb-3">

        @if($gallery->photo_title)

        <h3>

            {{ $gallery->photo_title }}

        </h3>

        @endif

        @if($gallery->description)

        <p>

            {{ $gallery->description }}

        </p>

        @endif

        <p>

            <strong>Paket :</strong>

            {{ $gallery->booking->package->package_name }}

        </p>

        @if($gallery->is_downloadable)

        <a
            href="{{ asset('storage/'.$gallery->photo) }}"
            download
            class="btn btn-success">

            <i class="fas fa-download"></i>

            Download

        </a>

        @endif

        <a
            href="{{ route('client.galleries.index') }}"
            class="btn btn-secondary">

            Kembali

        </a>

    </div>

</div>

@stop