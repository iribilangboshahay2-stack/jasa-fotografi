@extends('adminlte::page')

@section('title', 'Data Jadwal Terhapus')

@section('content_header')

<h1>Data Jadwal Terhapus</h1>

@stop

@section('content')

@if(session('success'))

<div class="alert alert-success">

    {{ session('success') }}

</div>

@endif

<div class="card">

    <div class="card-header">

        <a href="{{ route('admin.photographer-schedules.index') }}"
        class="btn btn-primary">

            <i class="fas fa-arrow-left"></i>

            Kembali

        </a>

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
                        action="{{ route('admin.photographer-schedules.restore', $schedule->id) }}"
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