@extends('adminlte::page')

@section('title','Edit Pembayaran')

@section('content_header')

<h1>Edit Pembayaran</h1>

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
            action="{{ route('admin.payments.update',$payment) }}"
            method="POST">

            @csrf
            @method('PUT')

            <div class="mb-3">

                <label>Booking</label>

                <select
                    name="booking_id"
                    class="form-control">

                    @foreach($bookings as $booking)

                    <option
                        value="{{ $booking->id }}"
                        {{ old('booking_id',$payment->booking_id)==$booking->id ? 'selected':'' }}>

                        {{ $booking->booking_code }}
                        -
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

                    @foreach($methods as $method)

                    <option
                        value="{{ $method->id }}"
                        {{ old('payment_method_id',$payment->payment_method_id)==$method->id ? 'selected':'' }}>

                        {{ $method->method_name }}

                    </option>

                    @endforeach

                </select>

            </div>

            <div class="mb-3">

                <label>Nominal</label>

                <input
                    type="number"
                    name="amount"
                    class="form-control"
                    value="{{ old('amount',$payment->amount) }}">

            </div>

            <div class="mb-3">

                <label>Jenis Pembayaran</label>

                <select
                    name="payment_type"
                    class="form-control">

                    <option
                        value="dp"
                        {{ old('payment_type',$payment->payment_type)=='dp' ? 'selected':'' }}>

                        DP

                    </option>

                    <option
                        value="settlement"
                        {{ old('payment_type',$payment->payment_type)=='settlement' ? 'selected':'' }}>

                        Pelunasan

                    </option>

                    <option
                        value="refund"
                        {{ old('payment_type',$payment->payment_type)=='refund' ? 'selected':'' }}>

                        Refund

                    </option>

                </select>

            </div>

            <div class="mb-3">

                <label>Catatan</label>

                <textarea
                    name="admin_notes"
                    rows="3"
                    class="form-control">{{ old('admin_notes',$payment->admin_notes) }}</textarea>

            </div>

            <button class="btn btn-primary">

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