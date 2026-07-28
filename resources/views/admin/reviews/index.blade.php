@extends('adminlte::page')

@section('title','Data Review')

@section('content_header')

<h1>Data Review</h1>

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
                href="{{ route('admin.reviews.create') }}"
                class="btn btn-primary">

                <i class="fas fa-plus"></i>

                Tambah Review

            </a>

            <a
                href="{{ route('admin.reviews.trash') }}"
                class="btn btn-secondary">

                <i class="fas fa-trash"></i>

                Data Terhapus

            </a>

        </div>

        <form
            action="{{ route('admin.reviews.index') }}"
            method="GET">

            <div class="input-group">

                <input
                    type="text"
                    name="search"
                    class="form-control"
                    placeholder="Cari Client..."
                    value="{{ request('search') }}">

                <button
                    class="btn btn-primary">

                    <i class="fas fa-search"></i>

                </button>

            </div>

        </form>

    </div>

    <div class="card-body">

        <table class="table table-bordered table-hover">

            <thead>

                <tr>

                    <th width="60">No</th>

                    <th>Booking</th>

                    <th>Client</th>

                    <th>Paket</th>

                    <th>Rating</th>

                    <th>Review</th>

                    <th>Publish</th>

                    <th width="180">Aksi</th>

                </tr>

            </thead>

            <tbody>

                @forelse($reviews as $review)

                <tr>

                    <td>

                        {{ $loop->iteration }}

                    </td>

                    <td>

                        {{ $review->booking->booking_code }}

                    </td>

                    <td>

                        {{ $review->booking->user->name }}

                    </td>

                    <td>

                        {{ $review->booking->package->package_name }}

                    </td>

                    <td>

                        {{ $review->stars }}

                    </td>

                    <td>

                        {{ $review->review ?? '-' }}

                    </td>

                    <td>

                        @if($review->is_published)

                        <span class="badge bg-success">

                            Published

                        </span>

                        @else

                        <span class="badge bg-secondary">

                            Draft

                        </span>

                        @endif

                    </td>

                    <td>

                        <a
                            href="{{ route('admin.reviews.edit',$review) }}"
                            class="btn btn-warning btn-sm">

                            <i class="fas fa-edit"></i>

                            Edit

                        </a>

                        <form
                            action="{{ route('admin.reviews.destroy',$review) }}"
                            method="POST"
                            class="d-inline">

                            @csrf

                            @method('DELETE')

                            <button
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('Yakin ingin menghapus review ini?')">

                                <i class="fas fa-trash"></i>

                                Hapus

                            </button>

                        </form>

                    </td>

                </tr>

                @empty

                <tr>

                    <td
                        colspan="8"
                        class="text-center">

                        Belum ada data review.

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

        <br>

        {{ $reviews->links() }}

    </div>

</div>

@stop