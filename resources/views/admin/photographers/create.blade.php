@extends('adminlte::page')

@section('title','Tambah Photographer')

@section('content_header')

<h1>Tambah Photographer</h1>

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
action="{{ route('admin.photographers.store') }}"
method="POST"
enctype="multipart/form-data">

@csrf

<div class="mb-3">

<label>Nama</label>

<input
type="text"
name="name"
class="form-control"
value="{{ old('name') }}">

</div>

<div class="mb-3">

<label>Spesialisasi</label>

<input
type="text"
name="specialization"
class="form-control"
value="{{ old('specialization') }}">

</div>

<div class="mb-3">

<label>No Telepon</label>

<input
type="text"
name="phone"
class="form-control"
value="{{ old('phone') }}">

</div>

<div class="mb-3">

<label>Email</label>

<input
type="email"
name="email"
class="form-control"
value="{{ old('email') }}">

</div>

<div class="mb-3">

<label>Foto</label>

<input
type="file"
name="photo"
class="form-control">

</div>

<div class="mb-3">

<label>Status</label>

<select
name="status"
class="form-control">

<option value="1">Aktif</option>

<option value="0">Nonaktif</option>

</select>

</div>

<button
class="btn btn-primary">

<i class="fas fa-save"></i>

Simpan

</button>

<a
href="{{ route('admin.photographers.index') }}"
class="btn btn-secondary">

Kembali

</a>

</form>

</div>

</div>

@stop