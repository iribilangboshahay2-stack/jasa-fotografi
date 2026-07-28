@extends('adminlte::page')

@section('title', 'Galeri')

@section('content_header')

<h1>Data Galeri</h1>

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
            href="{{ route('admin.galleries.create') }}"
            class="btn btn-primary">

            <i class="fas fa-plus"></i>

            Tambah Gallery

        </a>

        <a
            href="{{ route('admin.galleries.trash') }}"
            class="btn btn-secondary">

            <i class="fas fa-trash"></i>

            Data Terhapus

        </a>

    </div>

    <div class="card-body">

        <table class="table table-bordered">

            <thead>

                <tr>

                    <th>No</th>

                    <th>Booking</th>

                    <th>Judul</th>

                    <th>Foto</th>

                    <th>Urutan</th>

                    <th>Download</th>

                    <th>Aksi</th>

                </tr>

            </thead>

            <tbody>

                @forelse($galleries as $gallery)

                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td>

                        <strong>

                            {{ $gallery->booking->booking_code }}

                        </strong>

                        <br>

                        <small class="text-muted">

                            {{ $gallery->booking->user->name }}

                        </small>

                    </td>

                    <td>{{ $gallery->photo_title }}</td>

                    <td>

                        <img
                            src="{{ $gallery->photo_url }}"
                            width="120"
                            class="img-thumbnail"
                            style="cursor:pointer"
                            data-toggle="modal"
                            data-target="#previewPhoto{{ $gallery->id }}">

                    </td>

                    <td>

                        {{ $gallery->photo_order }}

                    </td>

                    <td>

                        @if($gallery->is_downloadable)

                            <span class="badge bg-success">

                                Ya

                            </span>

                        @else

                            <span class="badge bg-secondary">

                                Tidak

                            </span>

                        @endif

                    </td>
                    <td>

                        <a
                            href="{{ route('admin.galleries.edit', $gallery) }}"
                            class="btn btn-warning btn-sm">

                            Edit

                        </a>

                    </td>

                </tr>
                
                <div
                    class="modal fade"
                    id="previewPhoto{{ $gallery->id }}"
                    tabindex="-1"
                    aria-hidden="true">

                    <div class="modal-dialog modal-xl">

                        <div class="modal-content">

                            <div class="modal-header">

                                <h5 class="modal-title">

                                    {{ $gallery->photo_title ?? 'Preview Foto' }}

                                </h5>

                                <button
                                    type="button"
                                    class="close"
                                    data-dismiss="modal">

                                    <span>&times;</span>

                                </button>

                            </div>

                            <div class="modal-body text-center">

                                <img
                                    src="{{ $gallery->photo_url }}"
                                    class="img-fluid">

                                @if($gallery->description)

                                <hr>

                                <p>{{ $gallery->description }}</p>

                                @endif

                            </div>

                        </div>

                    </div>

                </div>

                @empty

                <tr>

                    <td colspan="5" class="text-center">

                        Belum ada data gallery.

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