@extends('adminlte::page')

@section('title','Daftar Paket')

@section('content_header')

<h1>Daftar Paket Fotografi</h1>

@stop

@section('content')

<div class="row">

@forelse($packages as $package)

<div class="col-md-4">

    <div class="card">

        @if($package->image)

        <img
            src="{{ asset('storage/'.$package->image) }}"
            class="card-img-top"
            style="height:220px;object-fit:cover;">

        @endif

        <div class="card-body">

            <h5>

                {{ $package->package_name }}

            </h5>

            <p>

                {{ $package->packageCategory->package_category_name }}

            </p>

            <h4>

                Rp {{ number_format($package->price,0,',','.') }}

            </h4>

            <a
                href="{{ route('client.packages.show',$package) }}"
                class="btn btn-info btn-sm">

                Detail

            </a>

        </div>

    </div>

</div>

@empty

<div class="col-md-12">

<div class="alert alert-warning">

Belum ada paket tersedia.

</div>

</div>

@endforelse

</div>

{{ $packages->links() }}

@stop