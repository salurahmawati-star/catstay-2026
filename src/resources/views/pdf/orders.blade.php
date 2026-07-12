<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">

    <style>
        body {
            font-family: DejaVu Sans;
            font-size: 12px;
        }

        h2 {
            text-align: center;
            margin-bottom: 0;
        }

        p {
            margin: 3px 0;
        }

        .summary {
            margin-top: 15px;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table th,
        table td {
            border: 1px solid #000;
            padding: 7px;
        }

        table th {
            background: #eeeeee;
        }
    </style>
</head>

<body>

    <h2>LAPORAN DATA PESANAN CATSTAY</h2>

    <p>
        Periode :
        {{ \Carbon\Carbon::createFromDate($year, $month, 1)->translatedFormat('F Y') }}
    </p>

    <p>
        Tanggal Cetak :
        {{ now()->format('d-m-Y H:i') }}
    </p>

    <hr>

    <div class="summary">
        <p><strong>Total Pesanan :</strong> {{ $totalOrders }}</p>
        <p><strong>Pending :</strong> {{ $pending }}</p>
        <p><strong>Selesai :</strong> {{ $completed }}</p>
        <p><strong>Dibatalkan :</strong> {{ $cancelled }}</p>
        <p>
            <strong>Total Pendapatan :</strong>
            Rp {{ number_format($totalRevenue, 0, ',', '.') }}
        </p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>No Pesanan</th>
                <th>Pelanggan</th>
                <th>Kucing</th>
                <th>Check In</th>
                <th>Check Out</th>
                <th>Status</th>
                <th>Total</th>
            </tr>
        </thead>

        <tbody>
            @forelse($orders as $order)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $order->order_number }}</td>
                    <td>{{ $order->user->name ?? '-' }}</td>
                    <td>{{ $order->cat->name ?? '-' }}</td>
                    <td>{{ $order->check_in_date->format('d-m-Y') }}</td>
                    <td>{{ $order->check_out_date->format('d-m-Y') }}</td>
                    <td>{{ ucfirst($order->status) }}</td>
                    <td>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align:center">
                        Tidak ada data.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>

</html>