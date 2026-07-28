@extends('adminlte::page')

@section('title', 'Data Pembayaran Terhapus')

@section('content_header')

<h1>Data Pembayaran Terhapus</h1>

@stop

@section('content')

@if(session('success'))

<div class="alert alert-success">

    {{ session('success') }}

</div>

@endif

<div class="card">

    <div class="card-header">

        <a
            href="{{ route('admin.payments.index') }}"
            class="btn btn-primary">

            <i class="fas fa-arrow-left"></i>

            Kembali

        </a>

    </div>

    <div class="card-body">

        <table class="table table-bordered table-hover">

            <thead>

                <tr>

                    <th width="50">No</th>

                    <th>Kode Payment</th>

                    <th>Kode Booking</th>

                    <th>Client</th>

                    <th>Metode</th>

                    <th>Nominal</th>

                    <th>Tipe</th>

                    <th>Status</th>

                    <th width="120">Aksi</th>

                </tr>

            </thead>

            <tbody>

                @forelse($payments as $payment)

                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $payment->payment_code }}</td>

                    <td>{{ $payment->booking->booking_code }}</td>

                    <td>{{ $payment->booking->user->name }}</td>

                    <td>{{ $payment->paymentMethod->method_name }}</td>

                    <td>

                        Rp {{ number_format($payment->amount,0,',','.') }}

                    </td>

                    <td>

                        @switch($payment->payment_type)

                            @case('dp')

                                Down Payment

                                @break

                            @case('settlement')

                                Pelunasan

                                @break

                            @case('refund')

                                Refund

                                @break

                        @endswitch

                    </td>

                    <td>

                        @php

                            $color = match($payment->payment_status){

                                'pending' => 'warning',

                                'verified' => 'success',

                                'rejected' => 'danger',

                                default => 'secondary'

                            };

                        @endphp

                        <span class="badge bg-{{ $color }}">

                            {{ ucfirst($payment->payment_status) }}

                        </span>

                    </td>

                    <td>

                        <form
                            action="{{ route('admin.payments.restore',$payment->id) }}"
                            method="POST">

                            @csrf
                            @method('PUT')

                            <button
                                class="btn btn-success btn-sm"
                                onclick="return confirm('Pulihkan pembayaran ini?')">

                                <i class="fas fa-undo"></i>

                                Restore

                            </button>

                        </form>

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="9" class="text-center">

                        Tidak ada data pembayaran yang dihapus.

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

        <br>

        {{ $payments->links() }}

    </div>

</div>

@stop