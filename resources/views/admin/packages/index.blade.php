@extends('adminlte::page')

@section('title', 'Data Paket')

@section('content_header')

<h1>Data Paket</h1>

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

            <a href="{{ route('admin.packages.create') }}"
            class="btn btn-primary me-2">

                <i class="fas fa-plus"></i>

                Tambah Paket

            </a>

            <a href="{{ route('admin.packages.trash') }}"
            class="btn btn-secondary">

                <i class="fas fa-trash"></i>

                Data Terhapus

            </a>

        </div>
        <form action="{{ route('admin.packages.index') }}"
            method="GET"
            class="d-flex">

            <input
                type="text"
                name="search"
                class="form-control me-2"
                placeholder="Cari paket..."
                value="{{ request('search') }}">

            <button class="btn btn-success">

                <i class="fas fa-search"></i>

            </button>

        </form>
    </div>

    <div class="card-body">

        <table class="table table-bordered table-hover">

            <thead>

                <tr>

                    <th>No</th>

                    <th>Thumbnail</th>

                    <th>Nama Paket</th>

                    <th>Kategori</th>

                    <th>Harga</th>

                    <th>Durasi</th>

                    <th>Status</th>

                    <th width="150">Aksi</th>

                </tr>

            </thead>

            <tbody>

            @forelse($packages as $package)

                <tr>

                    <td>{{ $packages->firstItem() + $loop->index }}</td>

                    <td>

                        @if($package->thumbnail)

                            <img
                                src="{{ asset('storage/'.$package->thumbnail) }}"
                                width="80">

                        @else

                            -

                        @endif

                    </td>

                    <td>{{ $package->package_name }}</td>

                    <td>{{ $package->packageCategory->category_name }}</td>

                    <td>

                        Rp {{ number_format($package->price,0,',','.') }}

                    </td>

                    <td>{{ $package->duration }} Jam</td>

                    <td>

                        @if($package->status)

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

                        <a href="{{ route('admin.packages.edit',$package) }}"
                        class="btn btn-warning btn-sm">

                            <i class="fas fa-edit"></i>

                            Edit

                        </a>

                        <form
                            action="{{ route('admin.packages.destroy',$package) }}"
                            method="POST"
                            class="d-inline">

                            @csrf
                            @method('DELETE')

                            <button
                                onclick="return confirm('Hapus paket ini?')"
                                class="btn btn-danger btn-sm">

                                <i class="fas fa-trash"></i>

                                Hapus

                            </button>

                        </form>

                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="8"
                        class="text-center">

                        Belum ada data.

                    </td>

                </tr>

            @endforelse

            </tbody>

        </table>

        <br>

        {{ $packages->links() }}

    </div>

</div>

@stop