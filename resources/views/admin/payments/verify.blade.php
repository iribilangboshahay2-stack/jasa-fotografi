@extends('adminlte::page')

@section('title','Verifikasi Pembayaran')

@section('content_header')

<h1>Verifikasi Pembayaran</h1>

@stop

@section('content')

<div class="card">

    <div class="card-body">

        <form
            action="{{ route('admin.payments.verify.update', $payment) }}"
            method="POST">

            @csrf
            @method('PUT')

            <div class="form-group mb-3">

                <label>Status</label>

                <select
                    name="payment_status"
                    class="form-control">

                    <option value="verified">

                        Verified

                    </option>

                    <option value="rejected">

                        Rejected

                    </option>

                </select>

            </div>

            <div class="form-group mb-3">

                <label>Catatan Admin</label>

                <textarea
                    name="admin_notes"
                    class="form-control"
                    rows="4"></textarea>

            </div>

            <button class="btn btn-success">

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