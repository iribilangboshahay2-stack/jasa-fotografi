@extends('adminlte::page')

@section('title','Tambah Galeri')

@section('content_header')

<h1>Tambah Galeri</h1>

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
            action="{{ route('admin.galleries.store') }}"
            method="POST"
            enctype="multipart/form-data">

            @csrf

            <div class="mb-3">

                <label>Booking</label>

                <select
                    name="booking_id"
                    class="form-control">

                    <option value="">-- Pilih Booking --</option>

                    @foreach($bookings as $booking)

                    <option
                        value="{{ $booking->id }}"
                        {{ old('booking_id')==$booking->id?'selected':'' }}>

                        {{ $booking->booking_code }}

                        |

                        {{ $booking->user->name }}

                        |

                        {{ $booking->package->package_name }}

                    </option>

                    @endforeach

                </select>

            </div>

            <div class="mb-3">

                <label>Judul Foto</label>

                <input
                    type="text"
                    name="photo_title"
                    class="form-control"
                    value="{{ old('photo_title') }}">

            </div>

            <div class="mb-3">

                <label>Upload Foto</label>

                <input
                    type="file"
                    name="photo"
                    class="form-control">

            </div>

            <div class="mb-3">

                <label>Deskripsi</label>

                <textarea
                    name="description"
                    rows="3"
                    class="form-control">{{ old('description') }}</textarea>

            </div>

            <div class="mb-3">

                <label>Urutan Foto</label>

                <input
                    type="number"
                    name="photo_order"
                    class="form-control"
                    value="{{ old('photo_order',1) }}">

            </div>

            <div class="form-check mb-3">

                <input
                    class="form-check-input"
                    type="checkbox"
                    name="is_downloadable"
                    value="1">

                <label
                    class="form-check-label">

                    Boleh didownload client

                </label>

            </div>

            <button
                class="btn btn-primary">

                <i class="fas fa-save"></i>

                Simpan

            </button>

            <a
                href="{{ route('admin.galleries.index') }}"
                class="btn btn-secondary">

                Kembali

            </a>

        </form>

    </div>

</div>

@stop