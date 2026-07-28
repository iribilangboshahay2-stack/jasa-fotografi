@extends('adminlte::page')

@section('title','Data Galeri Terhapus')

@section('content_header')

<h1>Data Galeri Terhapus</h1>

@stop

@section('content')

@if(session('success'))

<div class="alert alert-success">

    {{ session('success') }}

</div>

@endif

<div class="card">

    <div class="card-header">

        <a
            href="{{ route('admin.galleries.index') }}"
            class="btn btn-primary">

            <i class="fas fa-arrow-left"></i>

            Kembali

        </a>

    </div>

    <div class="card-body">

        <table class="table table-bordered table-hover">

            <thead>

                <tr>

                    <th width="60">No</th>

                    <th>Kode Booking</th>

                    <th>Client</th>

                    <th>Judul Foto</th>

                    <th>Foto</th>

                    <th>Deleted At</th>

                    <th width="120">Aksi</th>

                </tr>

            </thead>

            <tbody>

                @forelse($galleries as $gallery)

                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td>

                        {{ $gallery->booking->booking_code }}

                    </td>

                    <td>

                        {{ $gallery->booking->user->name }}

                    </td>

                    <td>

                        {{ $gallery->photo_title ?? '-' }}

                    </td>

                    <td>

                        @if($gallery->photo)

                        <img
                            src="{{ asset('storage/'.$gallery->photo) }}"
                            width="120"
                            class="img-thumbnail">

                        @else

                        <span class="text-muted">

                            Tidak ada foto

                        </span>

                        @endif

                    </td>

                    <td>

                        {{ $gallery->deleted_at->format('d-m-Y H:i') }}

                    </td>

                    <td>

                        <form
                            action="{{ route('admin.galleries.restore',$gallery->id) }}"
                            method="POST">

                            @csrf
                            @method('PUT')

                            <button
                                onclick="return confirm('Pulihkan data gallery ini?')"
                                class="btn btn-success btn-sm">

                                <i class="fas fa-undo"></i>

                                Restore

                            </button>

                        </form>

                    </td>

                </tr>

                @empty

                <tr>

                    <td
                        colspan="7"
                        class="text-center">

                        Tidak ada data gallery yang dihapus.

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

        <br>

        {{ $galleries->links() }}

    </div>

</div>

@stop