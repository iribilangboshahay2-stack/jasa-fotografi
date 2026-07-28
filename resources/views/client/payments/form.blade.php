<input
    type="hidden"
    name="booking_id"
    value="{{ $booking->id }}">

<div class="form-group mb-3">

    <label>Total Tagihan</label>

    <input
        type="text"
        class="form-control"
        readonly
        value="Rp {{ number_format($booking->remaining_payment,0,',','.') }}">

</div>

<div class="form-group mb-3">

    <label>Metode Pembayaran</label>

    <select
        name="payment_method_id"
        class="form-control"
        required>

        <option value="">

            -- Pilih Metode --

        </option>

        @foreach($methods as $method)

        <option value="{{ $method->id }}">

            {{ $method->method_name }}

            ({{ $method->account_number }})

        </option>

        @endforeach

    </select>

</div>

<div class="form-group mb-3">

    <label>Nominal Transfer</label>

    <input
        type="number"
        name="amount"
        class="form-control"
        value="{{ old('amount',$booking->remaining_payment) }}"
        required>

</div>

<div class="form-group mb-3">

    <label>Bukti Transfer</label>

    <input
        type="file"
        name="proof_image"
        class="form-control"
        required>

</div>