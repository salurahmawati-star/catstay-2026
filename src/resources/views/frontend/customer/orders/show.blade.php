@extends('frontend.layouts.app')

@section('title', 'Detail Pesanan')

@section('content')

<section class="section">
    <div class="container">

        <div class="section-header">
            <span class="section-eyebrow">
                Detail Pesanan
            </span>

            <h2 class="section-title">
                {{ $order->order_number }}
            </h2>

            <p class="section-desc">
                Detail informasi pesanan penitipan kucing.
            </p>
        </div>

        @if(session('success'))
            <div style="background:#DCFCE7;color:#166534;padding:15px;border-radius:12px;margin-bottom:20px;">
                {{ session('success') }}
            </div>
        @endif

        <div class="service-card">
            <div class="service-card-body">

                <table style="width:100%;line-height:2">

                    <tr>
                        <td width="220"><strong>No Pesanan</strong></td>
                        <td>{{ $order->order_number }}</td>
                    </tr>

                    <tr>
                        <td><strong>Nama Kucing</strong></td>
                        <td>{{ $order->cat->name }}</td>
                    </tr>

                    <tr>
                        <td><strong>Check In</strong></td>
                        <td>{{ $order->check_in_date->format('d M Y') }}</td>
                    </tr>

                    <tr>
                        <td><strong>Check Out</strong></td>
                        <td>{{ $order->check_out_date->format('d M Y') }}</td>
                    </tr>

                    <tr>
                        <td><strong>Lokasi Penjemputan</strong></td>
                        <td>{{ $order->pickup_location ?: '-' }}</td>
                    </tr>

                    <tr>
                        <td><strong>Catatan</strong></td>
                        <td>{{ $order->note ?: '-' }}</td>
                    </tr>

                    <tr>
                        <td><strong>Total Pembayaran</strong></td>
                        <td>
                            <strong>
                                Rp {{ number_format($order->total_amount,0,',','.') }}
                            </strong>
                        </td>
                    </tr>

                    <tr>
                        <td><strong>Status Order</strong></td>
                        <td>
                            <span class="badge">
                                {{ ucfirst($order->status) }}
                            </span>
                        </td>
                    </tr>

                </table>

            </div>
        </div>

        <h3 style="margin-top:35px;margin-bottom:15px;">
            Detail Layanan
        </h3>

        <table class="table">

            <thead>

                <tr>
                    <th>Layanan</th>
                    <th>Hari</th>
                    <th>Harga / Hari</th>
                    <th>Subtotal</th>
                </tr>

            </thead>

            <tbody>

            @foreach($order->orderDetails as $detail)

                <tr>

                    <td>{{ $detail->service->name }}</td>

                    <td>{{ $detail->days }} Hari</td>

                    <td>
                        Rp {{ number_format($detail->price_per_day,0,',','.') }}
                    </td>

                    <td>
                        Rp {{ number_format($detail->subtotal,0,',','.') }}
                    </td>

                </tr>

            @endforeach

            </tbody>

        </table>

        {{-- ========================= --}}
        {{-- LAPORAN KONDISI KUCING --}}
        {{-- ========================= --}}

        <h3 style="margin-top:40px;margin-bottom:20px;">
            🐱 Laporan Kondisi Kucing
        </h3>

        @if($order->catReports->isEmpty())

            <div class="service-card">

                <div class="service-card-body">

                    <p>Belum ada laporan kondisi kucing.</p>

                </div>

            </div>

        @else

            @foreach($order->catReports as $report)

                <div class="service-card" style="margin-bottom:20px;">

                    <div class="service-card-body">

                        <h4 style="margin-bottom:15px;">

                            {{ $report->report_date->format('d M Y') }}

                            -

                            @switch($report->session)

                                @case('morning')
                                    🌅 Pagi
                                    @break

                                @case('afternoon')
                                    ☀️ Siang
                                    @break

                                @case('evening')
                                    🌙 Malam
                                    @break

                            @endswitch

                        </h4>

                        @if($report->photo)

                            <img
                                src="{{ asset('storage/'.$report->photo) }}"
                                width="250"
                                style="border-radius:10px;margin-bottom:20px;">

                        @endif

                        <table style="width:100%;line-height:2">

                            <tr>
                                <td width="180"><strong>Sudah Makan</strong></td>
                                <td>{{ $report->food_status ? 'Ya' : 'Belum' }}</td>
                            </tr>

                            <tr>
                                <td><strong>Sudah Minum</strong></td>
                                <td>{{ $report->water_status ? 'Ya' : 'Belum' }}</td>
                            </tr>

                            <tr>
                                <td><strong>BAB / BAK</strong></td>
                                <td>{{ $report->toilet_status ?: '-' }}</td>
                            </tr>

                            <tr>
                                <td><strong>Kondisi</strong></td>
                                <td>{{ $report->condition }}</td>
                            </tr>

                            <tr>
                                <td><strong>Catatan</strong></td>
                                <td>{{ $report->note ?: '-' }}</td>
                            </tr>

                        </table>

                    </div>

                </div>

            @endforeach

        @endif

        <div style="margin-top:30px;display:flex;gap:10px;flex-wrap:wrap;">

            <a
                href="{{ route('customer.orders') }}"
                class="btn btn-secondary">

                ← Kembali

            </a>

            @if(!$order->payment)

                <a
                    href="{{ route('customer.orders.payment', $order) }}"
                    class="btn btn-primary">

                    Upload Bukti Pembayaran

                </a>

            @else

                <button
                    class="btn btn-success"
                    disabled>

                    Bukti Pembayaran Sudah Dikirim

                </button>

            @endif

        </div>

    </div>
</section>

@endsection