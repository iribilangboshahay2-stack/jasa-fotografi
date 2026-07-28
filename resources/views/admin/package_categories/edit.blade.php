@extends('adminlte::page')

@section('title', 'Edit Kategori Paket')

@section('content_header')
<h1>Edit Kategori Paket</h1>
@stop

@section('content')

<div class="card">

    <div class="card-body">

        <form action="{{ route('admin.package-categories.update', $packageCategory) }}"
              method="POST">

            @csrf
            @method('PUT')

            <div class="mb-3">

                <label>Nama Kategori</label>

                <input
                    type="text"
                    name="category_name"
                    class="form-control @error('category_name') is-invalid @enderror"
                    value="{{ old('category_name', $packageCategory->category_name) }}"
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
                >{{ old('description', $packageCategory->description) }}</textarea>

            </div>

            <div class="mb-3">

                <label>Status</label>

                <select
                    name="status"
                    class="form-control">

                    <option value="1" {{ $packageCategory->status ? 'selected' : '' }}>
                        Aktif
                    </option>

                    <option value="0" {{ !$packageCategory->status ? 'selected' : '' }}>
                        Nonaktif
                    </option>

                </select>

            </div>

            <button class="btn btn-primary">
                Update
            </button>

            <a href="{{ route('admin.package-categories.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>

</div>

@stop