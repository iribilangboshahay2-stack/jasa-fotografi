@extends('adminlte::page')

@section('title','Tambah Jadwal')

@section('content_header')

<h1>Tambah Jadwal Photographer</h1>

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
            action="{{ route('admin.photographer-schedules.store') }}"
            method="POST">

            @csrf

            <div class="mb-3">

                <label>Photographer</label>

                <select
                    name="photographer_id"
                    class="form-control">

                    <option value="">-- Pilih Photographer --</option>

                    @foreach($photographers as $photographer)

                    <option
                        value="{{ $photographer->id }}"
                        {{ old('photographer_id')==$photographer->id ? 'selected' : '' }}>

                        {{ $photographer->name }}

                    </option>

                    @endforeach

                </select>

            </div>

            
            <div class="mb-3">

                <label>Tanggal</label>

                <input
                    type="date"
                    name="schedule_date"
                    class="form-control"
                    value="{{ old('schedule_date') }}">

            </div>

            
            <div class="mb-3">

                <label>Jam Mulai</label>

                <input
                    type="time"
                    name="start_time"
                    class="form-control"
                    value="{{ old('start_time') }}">

            </div>

            
            <div class="mb-3">

                <label>Jam Selesai</label>

                <input
                    type="time"
                    name="end_time"
                    class="form-control"
                    value="{{ old('end_time') }}">

            </div>

            
            <div class="mb-3">

                <label>Status</label>

                <select
                    name="schedule_status"
                    class="form-control">

                    <option value="available">Available</option>

                    <option value="booked">Booked</option>

                    <option value="off">Off</option>

                </select>

            </div>

            
            <div class="mb-3">

                <label>Catatan</label>

                <textarea
                    name="notes"
                    class="form-control"
                    rows="3">{{ old('notes') }}</textarea>

            </div>

            
            <button
                class="btn btn-primary">

                <i class="fas fa-save"></i>

                Simpan

            </button>

            <a
                href="{{ route('admin.photographer-schedules.index') }}"
                class="btn btn-secondary">

                Kembali

            </a>

        </form>

    </div>

</div>

@stop