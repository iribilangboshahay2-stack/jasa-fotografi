@extends('adminlte::page')

@section('title','Gallery Saya')

@section('content_header')

<h1>Gallery Saya</h1>

@stop

@section('content')

<div class="row">

@forelse($galleries as $gallery)

<div class="col-md-4">

<div class="card">

<img
    src="{{ asset('storage/'.$gallery->photo) }}"
    class="card-img-top"
    style="height:250px;object-fit:cover;">

<div class="card-body">

<h5>

{{ $gallery->booking->package->package_name }}

</h5>

@if($gallery->photo_title)

<p>

<strong>{{ $gallery->photo_title }}</strong>

</p>

@endif

@if($gallery->description)

<p>

{{ Str::limit($gallery->description,80) }}

</p>

@endif

<a
href="{{ route('client.galleries.show',$gallery) }}"
class="btn btn-info btn-sm">

<i class="fas fa-eye"></i>

Lihat

</a>

</div>

</div>

</div>

@empty

<div class="col-md-12">

<div class="alert alert-warning">

Belum ada foto yang tersedia.

</div>

</div>

@endforelse

</div>

<div class="mt-3">

{{ $galleries->links() }}

</div>

@stop