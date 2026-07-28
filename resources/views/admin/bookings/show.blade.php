@extends('adminlte::page')

@section('title','Detail Pemesanan')

@section('content_header')

<h1>Detail Pemesanan</h1>

@stop

@section('content')

<div class="card">

    <div class="card-header">

        <h5>Ubah Status Booking</h5>

    </div>

    <div class="card-body">

        <form
            action="{{ route('admin.bookings.update-status',$booking) }}"
            method="POST">

            @csrf
            @method('PUT')

            <div class="mb-3">

                <label>Status Baru</label>

                <select
                    name="booking_status_id"
                    class="form-control">

                    @foreach($statuses as $status)

                    <option
                        value="{{ $status->id }}"
                        {{ $booking->booking_status_id == $status->id ? 'selected' : '' }}>

                        {{ $status->status_name }}

                    </option>

                    @endforeach

                </select>

            </div>

            <div class="mb-3">

                <label>Catatan</label>

                <textarea
                    name="notes"
                    rows="3"
                    class="form-control"></textarea>

            </div>

            <button
                class="btn btn-primary">

                <i class="fas fa-save"></i>

                Simpan Status

            </button>

        </form>

    </div>

</div>

<div class="card">

    <div class="card-header">

        <h5>Riwayat Status</h5>

    </div>

    <div class="card-body">

        <table class="table table-bordered">

            <thead>

                <tr>

                    <th>Tanggal</th>

                    <th>Status Lama</th>

                    <th>Status Baru</th>

                    <th>Admin</th>

                    <th>Catatan</th>

                </tr>

            </thead>

            <tbody>

                @forelse($booking->statusLogs->sortByDesc('created_at') as $log)

                <tr>

                    <td>

                        {{ $log->created_at->format('d-m-Y H:i') }}

                    </td>

                    <td>

                        {{ $log->oldStatus->status_name }}

                    </td>

                    <td>

                        {{ $log->newStatus->status_name }}

                    </td>

                    <td>

                        {{ $log->updatedBy?->name ?? '-' }}

                    </td>

                    <td>

                        {{ $log->notes ?? '-' }}

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="5" class="text-center">

                        Belum ada riwayat perubahan status.

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

<div class="card">

    <div class="card-header">

        <h4>{{ $booking->booking_code }}</h4>

    </div>

    <div class="card-body">

        <table class="table table-bordered">

            <tr>

                <th width="250">Client</th>

                <td>{{ $booking->user->name }}</td>

            </tr>

            <tr>

                <th>Paket</th>

                <td>{{ $booking->package->package_name }}</td>

            </tr>

            <tr>

                <th>Photographer</th>

                <td>{{ $booking->schedule->photographer->name }}</td>

            </tr>

            <tr>

                <th>Tanggal</th>

                <td>

                    {{ $booking->schedule->schedule_date->format('d-m-Y') }}

                </td>

            </tr>

            <tr>

                <th>Lokasi</th>

                <td>

                    {{ $booking->location }}

                </td>

            </tr>

            <tr>

                <th>Status Booking</th>

                <td>

                    @php

                    $color = match($booking->bookingStatus->status_code){

                    'pending' => 'warning',

                    'confirmed' => 'primary',

                    'on_going' => 'info',

                    'editing' => 'secondary',

                    'finished' => 'success',

                    'cancelled' => 'danger',

                    default => 'dark',

                    };

                    @endphp

                    <span class="badge bg-{{ $color }}">

                        {{ $booking->bookingStatus->status_name }}

                    </span>

                </td>

            </tr>

        </table>

    </div>

</div>

<div class="mt-3">

    <a
        href="{{ route('admin.bookings.index') }}"
        class="btn btn-secondary">

        <i class="fas fa-arrow-left"></i>

        Kembali

    </a>

</div>
@stop