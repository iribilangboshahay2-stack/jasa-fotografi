@extends('adminlte::page')

@section('title', 'Data Paket Terhapus')

@section('content_header')

<h1>Data Paket Terhapus</h1>

@stop

@section('content')

@if(session('success'))

<div class="alert alert-success">

    {{ session('success') }}

</div>

@endif

<div class="card">

    <div class="card-header">

        <a href="{{ route('admin.packages.create') }}"
           class="btn btn-primary">

            <i class="fas fa-plus"></i>

            Tambah Paket

        </a>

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
                            action="{{ route('admin.packages.restore',$package->id) }}"
                            method="POST">

                            @csrf
                            @method('PUT')

                            <button
                                class="btn btn-success btn-sm">

                                <i class="fas fa-undo"></i>

                                Restore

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