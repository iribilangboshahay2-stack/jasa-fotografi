<!DOCTYPE html>
<html>

<head>

    <meta charset="utf-8">

    <style>
        body {

            font-family: DejaVu Sans;

            font-size: 12px;

        }

        table {

            width: 100%;

            border-collapse: collapse;

        }

        table th,
        table td {

            border: 1px solid #000;

            padding: 6px;

        }

        h2 {

            text-align: center;

            margin-bottom: 20px;

        }
    </style>

</head>

<body>

    <h2>

        LAPORAN DATA BOOKING

    </h2>

    <table>

        <thead>

            <tr>

                <th>No</th>

                <th>Kode</th>

                <th>Client</th>

                <th>Paket</th>

                <th>Photographer</th>

                <th>Status</th>

                <th>Total</th>

            </tr>

        </thead>

        <tbody>

            @foreach($bookings as $booking)

            <tr>

                <td>

                    {{ $loop->iteration }}

                </td>

                <td>

                    {{ $booking->booking_code }}

                </td>

                <td>

                    {{ $booking->user->name }}

                </td>

                <td>

                    {{ $booking->package->package_name }}

                </td>

                <td>

                    {{ $booking->schedule->photographer->name }}

                </td>

                <td>

                    {{ $booking->bookingStatus->status_name }}

                </td>

                <td>

                    Rp {{ number_format($booking->total_price,0,',','.') }}

                </td>

            </tr>

            @endforeach

        </tbody>

    </table>

</body>

</html>