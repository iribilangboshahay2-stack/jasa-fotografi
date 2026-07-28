@extends('adminlte::page')

@section('title','Review Saya')

@section('content_header')

<h1>Review Saya</h1>

@stop

@section('content')

<a
    href="{{ route('client.reviews.create') }}"
    class="btn btn-primary mb-3">

    <i class="fas fa-plus"></i>

    Buat Review

</a>

<div class="card">

    <div class="card-body table-responsive">

        <table class="table table-bordered table-striped">

            <thead>

                <tr>

                    <th>No</th>

                    <th>Paket</th>

                    <th>Rating</th>

                    <th>Status</th>

                    <th>Aksi</th>

                </tr>

            </thead>

            <tbody>

                @forelse($reviews as $review)

                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $review->booking->package->package_name }}</td>

                    <td>{{ $review->stars() }}</td>

                    <td>

                        @if($review->is_published)

                        <span class="badge badge-success">

                            Published

                        </span>

                        @else

                        <span class="badge badge-warning">

                            Pending

                        </span>

                        @endif

                    </td>

                    <td>

                        <a
                            href="{{ route('client.reviews.show',$review) }}"
                            class="btn btn-info btn-sm">

                            Detail

                        </a>

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="5" class="text-center">

                        Belum ada review.

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

{{ $reviews->links() }}

@stop