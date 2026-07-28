@extends('adminlte::page')

@section('title','Edit Review')

@section('content_header')

<h1>Edit Review</h1>

@stop

@section('content')

@if($errors->any())

<div class="alert alert-danger">

    <ul class="mb-0">

        @foreach($errors->all() as $error)

        <li>{{ $error }}</li>

        @endforeach

    </ul>

</div>

@endif

<div class="card">

    <div class="card-body">

        <form
            action="{{ route('admin.reviews.update',$review) }}"
            method="POST">

            @csrf
            @method('PUT')

            <div class="mb-3">

                <label>Booking</label>

                <select
                    name="booking_id"
                    class="form-control @error('booking_id') is-invalid @enderror">

                    <option value="">-- Pilih Booking --</option>

                    @foreach($bookings as $booking)

                    <option
                        value="{{ $booking->id }}"
                        {{ old('booking_id',$review->booking_id)==$booking->id ? 'selected' : '' }}>

                        {{ $booking->booking_code }}
                        |
                        {{ $booking->user->name }}
                        |
                        {{ $booking->package->package_name }}

                    </option>

                    @endforeach

                </select>

                @error('booking_id')

                <small class="text-danger">

                    {{ $message }}

                </small>

                @enderror

            </div>

            <div class="mb-3">

                <label>Rating</label>

                <select
                    name="rating"
                    class="form-control @error('rating') is-invalid @enderror">

                    <option value="">-- Pilih Rating --</option>

                    @for($i=1;$i<=5;$i++)

                    <option
                        value="{{ $i }}"
                        {{ old('rating',$review->rating)==$i ? 'selected' : '' }}>

                        {{ str_repeat('⭐', $i) }}

                    </option>

                    @endfor

                </select>

                @error('rating')

                <small class="text-danger">

                    {{ $message }}

                </small>

                @enderror

            </div>

            <div class="mb-3">

                <label>Review</label>

                <textarea
                    name="review"
                    rows="4"
                    class="form-control @error('review') is-invalid @enderror">{{ old('review',$review->review) }}</textarea>

                @error('review')

                <small class="text-danger">

                    {{ $message }}

                </small>

                @enderror

            </div>

            <div class="mb-3">

                <div class="form-check">

                    <input
                        type="checkbox"
                        class="form-check-input"
                        id="is_published"
                        name="is_published"
                        value="1"
                        {{ old('is_published',$review->is_published) ? 'checked' : '' }}>

                    <label
                        class="form-check-label"
                        for="is_published">

                        Publish Review

                    </label>

                </div>

            </div>

            <div class="mb-3">

                <label>Balasan Admin</label>

                <textarea
                    name="admin_reply"
                    rows="3"
                    class="form-control @error('admin_reply') is-invalid @enderror">{{ old('admin_reply',$review->admin_reply) }}</textarea>

                @error('admin_reply')

                <small class="text-danger">

                    {{ $message }}

                </small>

                @enderror

            </div>

            <button
                type="submit"
                class="btn btn-primary">

                <i class="fas fa-save"></i>

                Simpan

            </button>

            <a
                href="{{ route('admin.reviews.index') }}"
                class="btn btn-secondary">

                <i class="fas fa-arrow-left"></i>

                Kembali

            </a>

        </form>

    </div>

</div>

@stop