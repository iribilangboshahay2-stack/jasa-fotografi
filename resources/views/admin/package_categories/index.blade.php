@extends('adminlte::page')

@section('title', 'Kategori Paket')

@section('content_header')
<h1>Kategori Paket</h1>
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

            <a href="{{ route('admin.package-categories.create') }}"
            class="btn btn-primary me-2">

                <i class="fas fa-plus"></i>
                Tambah Kategori

            </a>

            <a href="{{ route('admin.package-categories.trash') }}"
            class="btn btn-secondary">

                <i class="fas fa-trash"></i>
                Data Terhapus

            </a>

        </div>

        <form action="{{ route('admin.package-categories.index') }}"
            method="GET"
            class="d-flex">

            <input
                type="text"
                name="search"
                class="form-control me-2"
                placeholder="Cari kategori..."
                value="{{ request('search') }}">

            <button class="btn btn-success">

                <i class="fas fa-search"></i>

            </button>

        </form>

    </div>

    <div class="card-body">

        <table class="table table-bordered table-striped">

            <thead>

                <tr>

                    <th>No</th>

                    <th>Nama Kategori</th>

                    <th>Status</th>

                    <th>Aksi</th>

                </tr>

            </thead>

            <tbody>

            @forelse($categories as $category)

                <tr>

                    <td>{{ $categories->firstItem() + $loop->index }}</td>

                    <td>{{ $category->category_name }}</td>

                    <td>

                        @if($category->status)

                            <span class="badge bg-success">

                                Aktif

                            </span>

                        @else

                            <span class="badge bg-danger">

                                Nonaktif

                            </span>

                        @endif

                    </td>

                    <td>

                        <!-- Tombol Edit -->
                        <a href="{{ route('admin.package-categories.edit', $category) }}"
                        class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i> Edit
                        </a>

                        <!-- Tombol Hapus -->
                        <form action="{{ route('admin.package-categories.destroy', $category) }}"
                            method="POST"
                            style="display:inline-block;"
                            onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">

                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-danger btn-sm">
                                <i class="fas fa-trash"></i> Hapus
                            </button>

                        </form>

                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="4"
                        class="text-center">

                        Belum ada data.

                    </td>

                </tr>

            @endforelse

            </tbody>

        </table>

        <br>

        {{ $categories->links() }}

    </div>

</div>

@stop