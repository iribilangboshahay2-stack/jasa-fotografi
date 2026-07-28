@extends('adminlte::page')

@section('title','Tambah Booking')

@section('content_header')

<h1>Tambah Booking</h1>

@stop

@section('content')

<div class="card">

    <div class="card-body">
        @if ($errors->any())

        <div class="alert alert-danger">

            <ul class="mb-0">

                @foreach ($errors->all() as $error)

                <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

        @endif
        <form action="{{ route('admin.bookings.store') }}" method="POST">

            @csrf

            <div class="mb-3">

                <label>Client</label>

                <select
                    name="user_id"
                    class="form-control @error('user_id') is-invalid @enderror">

                    <option value="">-- Pilih Client --</option>

                    @foreach($clients as $client)

                    <option
                        value="{{ $client->id }}"
                        {{ old('user_id') == $client->id ? 'selected' : '' }}>

                        {{ $client->name }}

                    </option>

                    @endforeach

                </select>

                @error('user_id')

                <small class="text-danger">{{ $message }}</small>

                @enderror

            </div>

            <div class="mb-3">

                <label>Paket</label>

                <select
                    id="package_id"
                    name="package_id"
                    class="form-control @error('package_id') is-invalid @enderror">

                    <option value="">-- Pilih Paket --</option>

                    @foreach($packages as $package)

                    <option
                        value="{{ $package->id }}"
                        data-price="{{ $package->price }}"
                        {{ old('package_id') == $package->id ? 'selected' : '' }}>

                        {{ $package->package_name }}

                    </option>

                    @endforeach

                </select>

                @error('package_id')

                <small class="text-danger">{{ $message }}</small>

                @enderror

            </div>

            <div class="mb-3">

                <label>Jadwal Photographer</label>

                <select
                    name="schedule_id"
                    class="form-control @error('schedule_id') is-invalid @enderror">

                    <option value="">-- Pilih Jadwal --</option>

                    @foreach($schedules as $schedule)

                    <option
                        value="{{ $schedule->id }}"
                        {{ old('schedule_id') == $schedule->id ? 'selected' : '' }}>

                        {{ $schedule->photographer->name }}
                        |
                        {{ $schedule->schedule_date->format('d-m-Y') }}
                        |
                        {{ substr($schedule->start_time,0,5) }}
                        -
                        {{ substr($schedule->end_time,0,5) }}

                    </option>

                    @endforeach

                </select>

                @error('schedule_id')

                <small class="text-danger">

                    {{ $message }}

                </small>

                @enderror

            </div>

            <div class="mb-3">

                <label>Lokasi Pemotretan</label>

                <textarea
                    name="location"
                    rows="3"
                    class="form-control @error('location') is-invalid @enderror">{{ old('location') }}</textarea>

                @error('location')

                <small class="text-danger">

                    {{ $message }}

                </small>

                @enderror

            </div>

            <div class="mb-3">

                <label>Catatan</label>

                <textarea
                    name="notes"
                    rows="3"
                    class="form-control">{{ old('notes') }}</textarea>

            </div>

            <div class="mb-3">

                <label>Total Harga</label>

                <input
                    id="total_price"
                    type="text"
                    class="form-control"
                    readonly>

            </div>

            <button class="btn btn-primary">

                Simpan

            </button>

            <a
                href="{{ route('admin.packages.index') }}"
                class="btn btn-secondary">

                Kembali

            </a>

        </form>

    </div>

</div>

@stop

@section('js')

<script>

document.getElementById('package_id')
.addEventListener('change',function(){

    let price=this.options[this.selectedIndex].dataset.price;

    if(price){

        document.getElementById('total_price').value=

            new Intl.NumberFormat(
                'id-ID',
                {
                    style:'currency',
                    currency:'IDR'
                }

            ).format(price);

    }else{

        document.getElementById('total_price').value='';

    }

});

</script>

@stop