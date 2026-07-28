@extends('adminlte::page')

@section('title','Edit Photographer')

@section('content_header')

<h1>Edit Photographer</h1>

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
action="{{ route('admin.photographers.update',$photographer) }}"
method="POST"
enctype="multipart/form-data">

@csrf
@method('PUT')

<div class="mb-3">

<label>Nama</label>

<input
type="text"
name="name"
class="form-control"
value="{{ old('name', $photographer->name) }}">

</div>

<div class="mb-3">

<label>Spesialisasi</label>

<input
type="text"
name="specialization"
class="form-control"
value="{{ old('specialization', $photographer->specialization) }}">

</div>

<div class="mb-3">

<label>No Telepon</label>

<input
type="text"
name="phone"
class="form-control"
value="{{ old('phone', $photographer->phone) }}">

</div>

<div class="mb-3">

<label>Email</label>

<input
type="email"
name="email"
class="form-control"
value="{{ old('email', $photographer->email) }}">

</div>

<div class="mb-3">

<label>Foto</label>

<input
type="file"
name="photo"
class="form-control">
    @if($photographer->photo)

        <div class="mt-2">

            <img
                src="{{ asset('storage/'.$photographer->photo) }}"
                width="150"
                class="img-thumbnail">

        </div>

    @endif
</div>

<div class="mb-3">

<label>Status</label>

<select
name="status"
class="form-control">

<option value="1"
{{ old('status',$photographer->status)==1 ? 'selected' : '' }}>
Aktif
</option>

<option value="0"
{{ old('status',$photographer->status)==0 ? 'selected' : '' }}>
Nonaktif
</option>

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