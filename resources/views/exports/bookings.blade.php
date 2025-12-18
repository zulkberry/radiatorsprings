<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <style>
        table,
        th,
        td {
            border: 1px solid #111;
            border-collapse: collapse;
            padding: 8px;
        }

        th {
            background-color: #f2f2f2;
        }

        h2 {
            margin-bottom: 0;
        }
    </style>
</head>

<body>
    <h2>Data Booking</h2>
    <p>Export pada: {{ \Carbon\Carbon::now()->format('d-m-Y H:i') }}</p>

    @if (!empty($range))
        @php
            $dates = explode(' to ', $range);
            $start = $dates[0] ?? null;
            $end = $dates[1] ?? $start;
        @endphp

        @if ($start)
            <p>
                Filter Tanggal:
                {{ \Carbon\Carbon::parse($start)->format('d-m-Y') }}
                @if ($start !== $end)
                    s/d {{ \Carbon\Carbon::parse($end)->format('d-m-Y') }}
                @endif
            </p>
        @endif
    @endif



    <table>
        <thead>
            <tr>
                <th>Nama</th>
                <th>No WA</th>
                <th>Jenis Mobil</th>
                <th>Lokasi</th>
                <th>Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($bookings as $booking)
                <tr>
                    <td>{{ $booking->name }}</td>
                    <td>{{ $booking->no_wa }}</td>
                    <td>{{ $booking->jenis_mobil }}</td>
                    <td>{{ $booking->lokasi }}</td>
                    <td>{{ $booking->created_at->format('d-m-Y H:i') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>
