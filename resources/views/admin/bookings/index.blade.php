@extends('adminlte::page')

@section('title', 'Pemesanan')

@section('content_header')

<h1>Data Pemesanan</h1>

@stop

@section('content')

@if(session('success'))

<div class="alert alert-success">

    {{ session('success') }}

</div>

@endif

<div class="card">

    <div class="card-header d-flex justify-content-between">

        <div>

            <a
                href="{{ route('admin.bookings.trash') }}"
                class="btn btn-secondary">

                <i class="fas fa-trash"></i>

                Data Terhapus

            </a>

            <a
                href="{{ route('admin.bookings.report') }}"
                class="btn btn-danger">

                <i class="fas fa-file-pdf"></i>

                Export PDF

            </a>
        </div>

    </div>

    <div class="card-body">

        <table class="table table-bordered table-hover">

            <thead>

                <tr>

                    <th>No</th>

                    <th>Kode</th>

                    <th>Client</th>

                    <th>Paket</th>

                    <th>Photographer</th>

                    <th>Tanggal</th>

                    <th>Status Booking</th>

                    <th>Total</th>

                    <th>DP</th>

                    <th>Sisa</th>

                    <th>Status Pembayaran</th>

<th width="170">Aksi</th>

                </tr>

            </thead>

            <tbody>

                @forelse($bookings as $booking)

                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $booking->booking_code }}</td>

                    <td>{{ $booking->user->name }}</td>

                    <td>{{ $booking->package->package_name }}</td>

                    <td>{{ $booking->schedule->photographer->name }}</td>

                    <td>

                        {{ $booking->schedule->schedule_date->format('d-m-Y') }}

                        <br>

                        <small>

                            {{ substr($booking->schedule->start_time,0,5) }}

                            -

                            {{ substr($booking->schedule->end_time,0,5) }}

                        </small>

                    </td>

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

                    <td>

                        Rp {{ number_format($booking->total_price,0,',','.') }}

                    </td>

                    <td>

                        Rp {{ number_format($booking->down_payment,0,',','.') }}

                    </td>

                    <td>

                        Rp {{ number_format($booking->remaining_payment,0,',','.') }}

                    </td>

                    <td>

                        @php

                            $paymentColor = match($booking->payment_status){

                                'unpaid' => 'danger',

                                'down_payment' => 'warning',

                                'paid' => 'success',

                                'refund' => 'secondary',

                                default => 'dark',

                            };

                        @endphp

                        <span class="badge bg-{{ $paymentColor }}">

                            {{ ucfirst(str_replace('_',' ',$booking->payment_status)) }}

                        </span>

                    </td>

                    <td>

                        <a
                            href="{{ route('admin.bookings.show',$booking) }}"
                            class="btn btn-info btn-sm">

                            <i class="fas fa-eye"></i>

                            Detail

                        </a>   

                        <a
                            href="{{ route('admin.bookings.edit',$booking) }}"
                            class="btn btn-warning btn-sm">

                            <i class="fas fa-edit"></i>

                            Edit

                        </a>

                        <form
                            action="{{ route('admin.bookings.destroy',$booking) }}"
                            method="POST"
                            class="d-inline">

                            @csrf
                            @method('DELETE')

                            <button
                                onclick="return confirm('Yakin ingin menghapus booking ini?')"
                                class="btn btn-danger btn-sm">

                                Hapus

                            </button>

                        </form>                        
                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="12" class="text-center">

                        Belum ada data booking.

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

        <div class="card-footer">

            {{ $bookings->links() }}

        </div>
        <br>

        {{ $bookings->links() }}

    </div>

</div>

@stop