@extends('frontend.layouts.app')

@section('title', 'Pesanan Saya')

@section('content')

<section class="section">

    <div class="container">

        <div class="section-header">

            <span class="section-eyebrow">
                Pesanan
            </span>

            <h2 class="section-title">
                Riwayat Pesanan Saya
            </h2>

            <p class="section-desc">
                Kelola dan lihat seluruh riwayat penitipan kucing Anda.
            </p>

        </div>

        @if(session('success'))

            <div style="
                background:#DCFCE7;
                color:#166534;
                padding:16px;
                border-radius:12px;
                margin-bottom:25px;">

                ✅ {{ session('success') }}

            </div>

        @endif

        @if($orders->isEmpty())

            <div class="service-card">

                <div class="service-card-body" style="text-align:center">

                    <h3>🐱 Belum Ada Pesanan</h3>

                    <p style="margin:15px 0;">
                        Yuk buat pesanan penitipan pertamamu.
                    </p>

                    <a
                        href="{{ route('customer.orders.create') }}"
                        class="btn btn-primary">

                        + Buat Pesanan

                    </a>

                </div>

            </div>

        @else

            <div class="service-card">

                <div class="service-card-body">

                    <table class="table">

                        <thead>

                            <tr>

                                <th>No Pesanan</th>
                                <th>Kucing</th>
                                <th>Periode</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Aksi</th>

                            </tr>

                        </thead>

                        <tbody>

                        @foreach($orders as $order)

                            <tr>

                                <td>

                                    <strong>
                                        {{ $order->order_number }}
                                    </strong>

                                </td>

                                <td>

                                    🐱 {{ $order->cat->name }}

                                </td>

                                <td>

                                    {{ $order->check_in_date->format('d M Y') }}

                                    <br>

                                    <small style="color:#6B7280;">
                                        sampai

                                        {{ $order->check_out_date->format('d M Y') }}
                                    </small>

                                </td>

                                <td>

                                    <strong>

                                        Rp {{ number_format($order->total_amount,0,',','.') }}

                                    </strong>

                                </td>

                                <td>

                                    @switch($order->status)

                                        @case('pending')

                                            <span style="
                                                background:#FEF3C7;
                                                color:#92400E;
                                                padding:6px 12px;
                                                border-radius:999px;
                                                font-size:13px;">

                                                Menunggu

                                            </span>

                                            @break

                                        @case('confirmed')

                                            <span style="
                                                background:#DBEAFE;
                                                color:#1D4ED8;
                                                padding:6px 12px;
                                                border-radius:999px;
                                                font-size:13px;">

                                                Dikonfirmasi

                                            </span>

                                            @break

                                        @case('completed')

                                            <span style="
                                                background:#DCFCE7;
                                                color:#166534;
                                                padding:6px 12px;
                                                border-radius:999px;
                                                font-size:13px;">

                                                Selesai

                                            </span>

                                            @break

                                        @default

                                            <span style="
                                                background:#F3F4F6;
                                                color:#374151;
                                                padding:6px 12px;
                                                border-radius:999px;
                                                font-size:13px;">

                                                {{ ucfirst($order->status) }}

                                            </span>

                                    @endswitch

                                </td>

                                <td>

                                    <a
                                        href="{{ route('customer.orders.show', $order) }}"
                                        class="btn btn-primary">

                                        Lihat Detail

                                    </a>

                                </td>

                            </tr>

                        @endforeach

                        </tbody>

                    </table>

                </div>

            </div>

        @endif

    </div>

</section>

@endsection