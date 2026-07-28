@extends('adminlte::page')

@section('title','Edit Paket')

@section('content_header')

<h1>Edit Paket</h1>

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
        <form
            action="{{ route('admin.packages.update', $package) }}"
            method="POST"
            enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="mb-3">

                <label>Kategori Paket</label>

                <select
                    name="package_category_id"
                    class="form-control">

                    <option value="">-- Pilih Kategori --</option>

                    @foreach($categories as $category)

                        <option
                            value="{{ $category->id }}"
                            {{ old('package_category_id', $package->package_category_id) == $category->id ? 'selected' : '' }}>

                            {{ $category->category_name }}

                        </option>

                    @endforeach

                </select>

            </div>

            <div class="mb-3">

                <label>Nama Paket</label>

                <input
                    type="text"
                    name="package_name"
                    class="form-control"
                    value="{{ old('package_name', $package->package_name) }}">

            </div>

            <div class="mb-3">

                <label>Deskripsi</label>

                <textarea
                    name="description"
                    class="form-control"
                    rows="4">{{ old('description', $package->description) }}</textarea>

            </div>

            <div class="mb-3">

                <label>Harga</label>

                <input
                    type="number"
                    name="price"
                    class="form-control"
                    value="{{ old('price', $package->price) }}">

            </div>

            <div class="mb-3">

                <label>Durasi (Jam)</label>

                <input
                    type="number"
                    name="duration"
                    class="form-control"
                    value="{{ old('duration', $package->duration) }}">

            </div>

            <div class="mb-3">

                <label>Jumlah Foto Edit</label>

                <input
                    type="number"
                    name="edited_photo"
                    class="form-control"
                    value="{{ old('edited_photo', $package->edited_photo) }}">

            </div>

            <div class="mb-3">

                <label>Maksimal Orang</label>

                <input
                    type="number"
                    name="max_people"
                    class="form-control"
                    value="{{ old('max_people', $package->max_people) }}">

            </div>

            <div class="mb-3">

                <label>Estimasi Pengiriman (Hari)</label>

                <input
                    type="number"
                    name="delivery_day"
                    class="form-control"
                    value="{{ old('delivery_day', $package->delivery_day) ?? 7 }}">

            </div>

            <div class="mb-3">

                <label>Thumbnail</label>

                <input
                    type="file"
                    name="thumbnail"
                    class="form-control">

                @if($package->thumbnail)
                    <div class="mt-2">

                    <img
                        src="{{ asset('storage/'.$package->thumbnail) }}"
                        width="150"
                        class="img-thumbnail">

                    </div>

                @endif  
            </div>

            <div class="mb-3">

                <label>Status</label>

                <select
                    name="status"
                    class="form-control">

                    <option value="1" {{ old('status', $package->status)==1 ? 'selected' : '' }}>
                        Aktif
                    </option>

                    <option value="0" {{ old('status', $package->status)==0 ? 'selected' : '' }}>
                        Nonaktif
                    </option>

                </select>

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