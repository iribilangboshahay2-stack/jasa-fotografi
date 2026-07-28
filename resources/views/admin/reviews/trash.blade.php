@extends('adminlte::page')

@section('title','Data Review Terhapus')

@section('content_header')

<h1>Data Review Terhapus</h1>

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
            href="{{ route('admin.reviews.index') }}"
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

                    <th>Paket</th>

                    <th>Rating</th>

                    <th>Publish</th>

                    <th>Deleted At</th>

                    <th width="120">Aksi</th>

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

                        {{ $review->deleted_at->format('d-m-Y H:i') }}

                    </td>

                    <td>

                        <form
                            action="{{ route('admin.reviews.restore',$review->id) }}"
                            method="POST">

                            @csrf
                            @method('PUT')

                            <button
                                class="btn btn-success btn-sm"
                                onclick="return confirm('Pulihkan review ini?')">

                                <i class="fas fa-undo"></i>

                                Restore

                            </button>

                        </form>

                    </td>

                </tr>

                @empty

                <tr>

                    <td
                        colspan="8"
                        class="text-center">

                        Tidak ada data review yang dihapus.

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