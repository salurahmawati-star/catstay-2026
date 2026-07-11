@extends('frontend.layouts.app')

@section('title', 'Pembayaran')

@section('content')

<section class="section">

    <div class="container">

        <div class="section-header">

            <span class="section-eyebrow">
                Pembayaran
            </span>

            <h2 class="section-title">
                Upload Bukti Pembayaran
            </h2>

            <p class="section-desc">
                Selesaikan pembayaran untuk pesanan
                <strong>{{ $order->order_number }}</strong>.
            </p>

        </div>

        @if ($errors->any())

            <div style="
                background:#FEE2E2;
                color:#991B1B;
                padding:18px;
                border-radius:12px;
                margin-bottom:25px;">

                <strong>Terjadi Kesalahan</strong>

                <ul style="margin-top:10px;">

                    @foreach($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        @endif

        <div class="service-card">

            <div class="service-card-body">

                <table style="width:100%;line-height:2.2;">

                    <tr>

                        <td width="220">

                            <strong>No Pesanan</strong>

                        </td>

                        <td>

                            {{ $order->order_number }}

                        </td>

                    </tr>

                    <tr>

                        <td>

                            <strong>Total Pembayaran</strong>

                        </td>

                        <td style="
                            font-size:28px;
                            color:#2563EB;
                            font-weight:bold;">

                            Rp {{ number_format($order->total_amount,0,',','.') }}

                        </td>

                    </tr>

                </table>

            </div>

        </div>

        <div class="service-card"
            style="margin-top:25px;">

            <div class="service-card-body">

                <h3 style="margin-bottom:20px;">

                    Informasi Rekening

                </h3>

                <table style="width:100%;line-height:2;">

                    <tr>

                        <td width="220">

                            Bank

                        </td>

                        <td>

                            BCA

                        </td>

                    </tr>

                    <tr>

                        <td>

                            Nomor Rekening

                        </td>

                        <td>

                            <strong>1234567890</strong>

                        </td>

                    </tr>

                    <tr>

                        <td>

                            Atas Nama

                        </td>

                        <td>

                            CatStay Indonesia

                        </td>

                    </tr>

                </table>

                <div style="
                    margin-top:20px;
                    padding:15px;
                    background:#EFF6FF;
                    border-radius:12px;
                    color:#1E40AF;">

                    💡 Setelah melakukan transfer,
                    silakan upload bukti pembayaran di bawah ini.

                </div>

            </div>

        </div>

        <form
            action="{{ route('customer.orders.payment.store', $order) }}"
            method="POST"
            enctype="multipart/form-data"
            style="margin-top:30px;">

            @csrf

            <div class="service-card">

                <div class="service-card-body">

                    <div class="form-group">

                        <label>

                            Metode Pembayaran

                        </label>

                        <select
                            name="payment_method"
                            class="form-control"
                            required>

                            <option value="">

                                Pilih Metode

                            </option>

                            <option value="bank_transfer">

                                Transfer Bank

                            </option>

                            <option value="e_wallet">

                                E-Wallet

                            </option>

                            <option value="qris">

                                QRIS

                            </option>

                        </select>

                    </div>

                    <div class="form-group">

                        <label>

                            Upload Bukti Pembayaran

                        </label>

                        <input
                            type="file"
                            name="payment_proof"
                            class="form-control"
                            accept="image/*"
                            required>

                        <small style="color:#6B7280;">

                            Format JPG, PNG atau JPEG.
                            Maksimal 2 MB.

                        </small>

                    </div>

                </div>

            </div>

            <div style="
                margin-top:30px;
                display:flex;
                gap:10px;
                flex-wrap:wrap;">

                <button class="btn btn-primary">

                    📤 Kirim Bukti Pembayaran

                </button>

                <a
                    href="{{ route('customer.orders.show', $order) }}"
                    class="btn btn-secondary">

                    ← Kembali

                </a>

            </div>

        </form>

    </div>

</section>

@endsection