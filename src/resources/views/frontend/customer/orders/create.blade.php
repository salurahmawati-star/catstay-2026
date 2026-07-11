@extends('frontend.layouts.app')

@section('title', 'Buat Pesanan')

@section('content')

<section class="section">

    <div class="container">

        <div class="section-header">

            <span class="section-eyebrow">
                Booking
            </span>

            <h2 class="section-title">
                Buat Pesanan Penitipan
            </h2>

            <p class="section-desc">
                Lengkapi formulir berikut untuk melakukan booking penitipan kucing.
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

                    @foreach ($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        @endif

        <form method="POST"
            action="{{ route('customer.orders.store') }}">

            @csrf

            <div class="service-card">

                <div class="service-card-body">

                    <div class="form-group">

                        <label>Kucing</label>

                        <select
                            name="cat_id"
                            class="form-control"
                            required>

                            <option value="">Pilih Kucing</option>

                            @foreach($cats as $cat)

                                <option value="{{ $cat->id }}">

                                    {{ $cat->name }}

                                    ({{ $cat->breed }})

                                </option>

                            @endforeach

                        </select>

                    </div>

                    <div class="form-group">

                        <label>Layanan</label>

                        <select
                            id="service"
                            name="service_id"
                            class="form-control"
                            required>

                            <option value="">Pilih Layanan</option>

                            @foreach($services as $service)

                                <option
                                    value="{{ $service->id }}"
                                    data-price="{{ $service->price_per_day }}">

                                    {{ $service->name }}

                                    - Rp {{ number_format($service->price_per_day,0,',','.') }}/Hari

                                </option>

                            @endforeach

                        </select>

                    </div>

                    <div class="form-group">

                        <label>Check In</label>

                        <input
                            id="checkin"
                            type="date"
                            name="check_in_date"
                            class="form-control"
                            min="{{ now()->toDateString() }}"
                            required>

                    </div>

                    <div class="form-group">

                        <label>Check Out</label>

                        <input
                            id="checkout"
                            type="date"
                            name="check_out_date"
                            class="form-control"
                            min="{{ now()->toDateString() }}"
                            required>

                    </div>

                    <div class="form-group">

                        <label>Lokasi Penjemputan</label>

                        <input
                            type="text"
                            name="pickup_location"
                            class="form-control">

                    </div>

                    <div class="form-group">

                        <label>Catatan</label>

                        <textarea
                            rows="4"
                            name="note"
                            class="form-control"></textarea>

                    </div>

                </div>

            </div>

            <div class="service-card"
                style="margin-top:25px;">

                <div class="service-card-body">

                    <h3 style="margin-bottom:20px;">

                        💰 Ringkasan Booking

                    </h3>

                    <table style="width:100%;line-height:2.2;">

                        <tr>

                            <td>Harga / Hari</td>

                            <td align="right">

                                <strong id="price">

                                    Rp 0

                                </strong>

                            </td>

                        </tr>

                        <tr>

                            <td>Durasi</td>

                            <td align="right">

                                <strong id="days">

                                    0 Hari

                                </strong>

                            </td>

                        </tr>

                        <tr>

                            <td colspan="2">

                                <hr>

                            </td>

                        </tr>

                        <tr>

                            <td style="font-size:18px;">

                                <strong>Total</strong>

                            </td>

                            <td
                                align="right"
                                style="font-size:24px;
                                color:#2563EB;">

                                <strong id="total">

                                    Rp 0

                                </strong>

                            </td>

                        </tr>

                    </table>

                </div>

            </div>

            <div style="margin-top:30px;display:flex;gap:10px;">

                <button class="btn btn-primary">

                    📝 Buat Pesanan

                </button>

                <a
                    href="{{ route('customer.orders') }}"
                    class="btn btn-secondary">

                    Batal

                </a>

            </div>

        </form>

    </div>

</section>

<script>

const service=document.getElementById('service');
const checkin=document.getElementById('checkin');
const checkout=document.getElementById('checkout');

function hitung(){

    let harga=0;

    if(service.selectedIndex>0){

        harga=parseFloat(
            service.options[
                service.selectedIndex
            ].dataset.price
        );

    }

    let hari=0;

    if(checkin.value && checkout.value){

        const inDate=new Date(checkin.value);
        const outDate=new Date(checkout.value);

        hari=Math.ceil(
            (outDate-inDate)/(1000*60*60*24)
        );

        if(hari<=0){

            hari=1;

        }

    }

    document.getElementById('price').innerHTML=
        'Rp '+harga.toLocaleString('id-ID');

    document.getElementById('days').innerHTML=
        hari+' Hari';

    document.getElementById('total').innerHTML=
        'Rp '+(harga*hari).toLocaleString('id-ID');

}

service.addEventListener('change',hitung);
checkin.addEventListener('change',hitung);
checkout.addEventListener('change',hitung);

</script>

@endsection