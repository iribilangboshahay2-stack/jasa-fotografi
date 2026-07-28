@extends('adminlte::page')

@section('title', 'Jadwal Fotografer')

@section('content_header')

<h1>Jadwal Fotografer</h1>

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

            <a href="{{ route('admin.photographer-schedules.create') }}"
                class="btn btn-primary">

                <i class="fas fa-plus"></i>

                Tambah Jadwal

            </a>

            <a href="{{ route('admin.photographer-schedules.trash') }}"
                class="btn btn-secondary">

                <i class="fas fa-trash"></i>

                Data Terhapus

            </a>

        </div>

    </div>

    <div class="card-body">

        <table class="table table-bordered table-hover">

            <thead>

                <tr>

                    <th>No</th>

                    <th>Photographer</th>

                    <th>Tanggal</th>

                    <th>Jam Mulai</th>

                    <th>Jam Selesai</th>

                    <th>Status</th>

                    <th>Catatan</th>

                    <th width="170">Aksi</th>

                </tr>

            </thead>

            <tbody>

                @forelse($schedules as $schedule)

                <tr>

                    <td>

                        {{ $schedules->firstItem() + $loop->index }}

                    </td>

                    <td>

                        {{ $schedule->photographer->name }}

                    </td>

                    <td>

                        {{ \Carbon\Carbon::parse($schedule->schedule_date)->format('d-m-Y') }}

                    </td>

                    <td>

                        {{ $schedule->start_time }}

                    </td>

                    <td>

                        {{ $schedule->end_time }}

                    </td>

                    <td>

                        @if($schedule->schedule_status=='available')

                        <span class="badge bg-success">

                            Available

                        </span>

                        @elseif($schedule->schedule_status=='booked')

                        <span class="badge bg-danger">

                            Booked

                        </span>

                        @else

                        <span class="badge bg-secondary">

                            Off

                        </span>

                        @endif

                    </td>

                    <td>

                        {{ $schedule->notes }}

                    </td>

                    <td>

                        <a href="{{ route('admin.photographer-schedules.edit',$schedule) }}"
                            class="btn btn-warning btn-sm">

                            Edit

                        </a>

                        <form
                            action="{{ route('admin.photographer-schedules.destroy',$schedule) }}"
                            method="POST"
                            class="d-inline">

                            @csrf
                            @method('DELETE')

                            <button
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('Hapus jadwal ini?')">

                                Hapus

                            </button>

                        </form>

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="8"
                        class="text-center">

                        Belum ada jadwal.

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

        <br>

        {{ $schedules->links() }}

    </div>

</div>

@stop