@extends('adminlte::page')

@section('title','Edit Jadwal')

@section('content_header')

<h1>Edit Jadwal Fotografer</h1>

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
            action="{{ route('admin.photographer-schedules.update',$photographerSchedule) }}"
            method="POST">

            @csrf
            @method('PUT')

            <div class="mb-3">

                <label>Photographer</label>

                <select
                    name="photographer_id"
                    class="form-control">

                    <option value="">-- Pilih Photographer --</option>

                        @foreach($photographers as $photographer)

                        <option
                            value="{{ $photographer->id }}"
                            {{ old(
                                'photographer_id',
                                $photographerSchedule->photographer_id
                            ) == $photographer->id ? 'selected' : '' }}>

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
                    value="{{ old('schedule_date', $photographerSchedule->schedule_date->format('Y-m-d')) }}">

            </div>


            <div class="mb-3">

                <label>Jam Mulai</label>

                <input
                    type="time"
                    name="start_time"
                    class="form-control"
                    value="{{ old('start_time', substr($photographerSchedule->start_time, 0, 5)) }}">

            </div>


            <div class="mb-3">

                <label>Jam Selesai</label>

                <input
                    type="time"
                    name="end_time"
                    class="form-control"
                    value="{{ old('end_time', substr($photographerSchedule->end_time, 0, 5)) }}">

            </div>


            <div class="mb-3">

                <label>Status</label>

                <select
                    name="schedule_status"
                    class="form-control">

                    <option
                        value="available"
                        {{ old('schedule_status',$photographerSchedule->schedule_status)=='available'?'selected':'' }}>

                        Available

                    </option>

                    <option
                        value="booked"
                        {{ old('schedule_status',$photographerSchedule->schedule_status)=='booked'?'selected':'' }}>

                        Booked

                    </option>

                    <option
                        value="off"
                        {{ old('schedule_status',$photographerSchedule->schedule_status)=='off'?'selected':'' }}>

                        Off

                    </option>

                </select>

            </div>


            <div class="mb-3">

                <label>Catatan</label>

                <textarea
                    name="notes"
                    class="form-control"
                    rows="3">{{ old('notes', $photographerSchedule->notes) }}</textarea>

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