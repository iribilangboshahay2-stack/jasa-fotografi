@extends('adminlte::page')

@section('title', 'Fotografer Terhapus')

@section('content_header')

<h1>Fotografer Terhapus</h1>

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

            <a
                href="{{ route('admin.photographers.create') }}"
                class="btn btn-primary">

                <i class="fas fa-plus"></i>

                Tambah Photographer

            </a>

        </div>

    </div>

    <div class="card-body">

        <table class="table table-bordered table-hover">

            <thead>

                <tr>

                    <th>No</th>

                    <th>Foto</th>

                    <th>Nama</th>

                    <th>Spesialisasi</th>

                    <th>Telepon</th>

                    <th>Email</th>

                    <th>Status</th>

                    <th width="170">Aksi</th>

                </tr>

            </thead>

            <tbody>

            @forelse($photographers as $photographer)

                <tr>

                    <td>

                        {{ $photographers->firstItem() + $loop->index }}

                    </td>

                    <td>

                        @if($photographer->photo)

                            <img
                                src="{{ asset('storage/'.$photographer->photo) }}"
                                width="80"
                                class="img-thumbnail">

                        @else

                            -

                        @endif

                    </td>

                    <td>{{ $photographer->name }}</td>

                    <td>{{ $photographer->specialization }}</td>

                    <td>{{ $photographer->phone }}</td>

                    <td>{{ $photographer->email }}</td>

                    <td>

                        @if($photographer->status)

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

                        <a href="{{ route('admin.photographers.edit', $photographer) }}"
                        class="btn btn-warning btn-sm">

                            <i class="fas fa-edit"></i>

                            Edit

                        </a>

                        <form
                            action="{{ route('admin.photographers.restore',$photographer->id) }}"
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

                        Belum ada data fotografer.

                    </td>

                </tr>

            @endforelse

            </tbody>

        </table>

        <br>

        {{ $photographers->links() }}

    </div>

</div>

@stop