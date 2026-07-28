<div class="form-group mb-3">

    <label>Paket</label>

    <select
        name="package_id"
        class="form-control"
        required>

        <option value="">-- Pilih Paket --</option>

        @foreach($packages as $package)

        <option
            value="{{ $package->id }}"

            @selected(
            old('package_id',$selectedPackage)==$package->id
            )>

            {{ $package->package_name }}

            -

            Rp {{ number_format($package->price,0,',','.') }}

        </option>

        @endforeach

    </select>

</div>

<div class="form-group mb-3">

    <label>Jadwal</label>

    <select
        name="schedule_id"
        class="form-control"
        required>

        <option value="">-- Pilih Jadwal --</option>

        @foreach($schedules as $schedule)

        <option
            value="{{ $schedule->id }}"
            @selected(old('schedule_id')==$schedule->id)>

            {{ $schedule->schedule_date->format('d-m-Y') }}
            |

            {{ substr($schedule->start_time,0,5) }}

            -

            {{ substr($schedule->end_time,0,5) }}

            |

            {{ $schedule->photographer->name }}

        </option>

        @endforeach

    </select>

</div>

<div class="form-group mb-3">

    <label>Lokasi</label>

    <textarea
        name="location"
        class="form-control"
        rows="3"
        required>{{ old('location') }}</textarea>

</div>

<div class="form-group mb-3">

    <label>Catatan</label>

    <textarea
        name="notes"
        class="form-control"
        rows="3">{{ old('notes') }}</textarea>

</div>