@extends('adminlte::page')

@section('title','Tambah Pembayaran')

@section('content_header')

<h1>Tambah Pembayaran</h1>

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
            action="{{ route('admin.payments.store') }}"
            method="POST">

            @csrf

            <div class="mb-3">

                <label>Booking</label>

                <select
                    id="booking_id"
                    name="booking_id"
                    class="form-control">

                    <option value="">

                        -- Pilih Booking --

                    </option>

                    @foreach($bookings as $booking)

                    <option
                        value="{{ $booking->id }}"
                        data-total="{{ $booking->total_price }}"
                        data-remaining="{{ $booking->remaining_payment }}"
                        data-client="{{ $booking->user->name }}">

                        {{ $booking->booking_code }}
                        |
                        {{ $booking->user->name }}

                    </option>

                    @endforeach

                </select>

            </div>

            <div class="mb-3">

                <label>Metode Pembayaran</label>

                <select
                    name="payment_method_id"
                    class="form-control">

                    <option value="">

                        -- Pilih Metode --

                    </option>

                    @foreach($paymentMethods as $method)

                    <option
                        value="{{ $method->id }}">

                        {{ $method->method_name }}

                    </option>

                    @endforeach

                </select>

            </div>

            <div class="mb-3">

                <label>Jenis Pembayaran</label>

                <select
                    name="payment_type"
                    class="form-control">

                    <option value="dp">

                        DP

                    </option>

                    <option value="settlement">

                        Pelunasan

                    </option>

                    <option value="refund">

                        Refund

                    </option>

                </select>

            </div>

            <div class="mb-3">

                <label>Nominal</label>

                <input
                    type="number"
                    name="amount"
                    class="form-control">

            </div>

            <div class="mb-3">

                <label>Catatan</label>

                <textarea
                    name="admin_notes"
                    rows="3"
                    class="form-control"></textarea>

            </div>

            <button
                class="btn btn-primary">

                <i class="fas fa-save"></i>

                Simpan

            </button>

            <a
                href="{{ route('admin.payments.index') }}"
                class="btn btn-secondary">

                Kembali

            </a>

        </form>

    </div>

</div>

@stop

@section('js')

<script>
    document.getElementById('booking_id')
        .addEventListener('change', function() {

            let option = this.options[this.selectedIndex];

            console.log(option.dataset.remaining);

        });
</script>

@stop