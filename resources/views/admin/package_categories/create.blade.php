@extends('adminlte::page')

@section('title', 'Tambah Kategori Paket')

@section('content_header')
<h1>Tambah Kategori Paket</h1>
@stop

@section('content')

<div class="card">

    <div class="card-body">

        <form action="{{ route('admin.package-categories.store') }}"
              method="POST">

            @csrf

            <div class="mb-3">

                <label>Nama Kategori</label>

                <input
                    type="text"
                    name="category_name"
                    class="form-control @error('category_name') is-invalid @enderror"
                    value="{{ old('category_name') }}"
                >

                @error('category_name')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror

            </div>

            <div class="mb-3">

                <label>Deskripsi</label>

                <textarea
                    name="description"
                    class="form-control"
                    rows="3"
                >{{ old('description') }}</textarea>

            </div>

            <div class="mb-3">

                <label>Status</label>

                <select
                    name="status"
                    class="form-control">

                    <option value="1">Aktif</option>
                    <option value="0">Nonaktif</option>

                </select>

            </div>

            <button class="btn btn-primary">

                Simpan

            </button>

            <a href="{{ route('admin.package-categories.index') }}"
               class="btn btn-secondary">

                Kembali

            </a>

        </form>

    </div>

</div>

@stop