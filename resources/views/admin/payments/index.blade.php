@extends('adminlte::page')

@section('title','Data Pembayaran')

@section('content_header')

<h1>Data Pembayaran</h1>

@stop

@section('content')

@if(session('success'))

<div class="alert alert-success">

    {{ session('success') }}

</div>

@endif

<div class="card">

    <div class="card-header d-flex justify-content-between">

        <form
            action=""
            method="GET"
            class="d-flex">

            <input
                type="text"
                name="search"
                class="form-control me-2"
                placeholder="Cari kode pembayaran..."
                value="{{ request('search') }}">

            <button
                class="btn btn-primary">

                Cari

            </button>

        </form>

        <div>

            <a
                href="{{ route('admin.payments.trash') }}"
                class="btn btn-secondary m-2">

                Data Terhapus

            </a>

            <a
                href="{{ route('admin.payments.create') }}"
                class="btn btn-primary">

                Tambah Pembayaran

            </a>

        </div>

    </div>

    <div class="card-body table-responsive">

        <table class="table table-bordered">

            <thead>

                <tr>

                    <th>No</th>

                    <th>Kode</th>

                    <th>Client</th>

                    <th>Metode</th>

                    <th>Nominal</th>

                    <th>Status</th>

                    <th>Aksi</th>

                </tr>

            </thead>

            <tbody>

                @forelse($payments as $payment)

                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $payment->payment_code }}</td>

                    <td>{{ $payment->booking->user->name }}</td>

                    <td>{{ $payment->paymentMethod->method_name }}</td>

                    <td>

                        Rp {{ number_format($payment->amount,0,',','.') }}

                    </td>

                    <td>

                        {{ ucfirst($payment->payment_status) }}

                    </td>

                    <td>

                        <a
                            href="{{ route('admin.payments.edit',$payment) }}"
                            class="btn btn-warning btn-sm">

                            Edit

                        </a>
                        
                        @if($payment->payment_status == 'pending')

                        <a
                            href="{{ route('admin.payments.verify', $payment) }}"
                            class="btn btn-success btn-sm">

                            <i class="fas fa-check"></i>

                            Verifikasi

                        </a>

                        @endif
                        <form
                            action="{{ route('admin.payments.destroy',$payment) }}"
                            method="POST"
                            class="d-inline">

                            @csrf
                            @method('DELETE')

                            <button
                                onclick="return confirm('Hapus pembayaran ini?')"
                                class="btn btn-danger btn-sm">

                                Hapus

                            </button>

                        </form>

                    </td>

                </tr>

                @empty

                <tr>

                    <td
                        colspan="7"
                        class="text-center">

                        Belum ada data pembayaran.

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@stop