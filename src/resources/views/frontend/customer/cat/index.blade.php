@extends('frontend.layouts.app')

@section('title', 'Kucing Saya')

@section('content')

<section class="section">

    <div class="container">

        <div class="section-header">

            <span class="section-eyebrow">
                Kucing Saya
            </span>

            <h2 class="section-title">
                Data Kucing
            </h2>

            <p class="section-desc">
                Kelola seluruh data anabul yang akan dititipkan.
            </p>

        </div>

        @if(session('success'))

            <div style="
                background:#DCFCE7;
                color:#166534;
                padding:16px;
                border-radius:12px;
                margin-bottom:25px;">

                {{ session('success') }}

            </div>

        @endif

        <div style="margin-bottom:30px;">

            <a
                href="{{ route('customer.cats.create') }}"
                class="btn btn-primary">

                + Tambah Kucing

            </a>

        </div>

        @if($cats->count())

            <div class="services-grid">

                @foreach($cats as $cat)

                    <div class="service-card">

                        @if($cat->photo)

                            <img
                                src="{{ asset('storage/'.$cat->photo) }}"
                                alt="{{ $cat->name }}"
                                style="
                                    width:100%;
                                    height:220px;
                                    object-fit:cover;
                                    border-radius:18px 18px 0 0;">

                        @endif

                        <div class="service-card-body">

                            <h3>

                                🐱 {{ $cat->name }}

                            </h3>

                            <p>

                                <strong>Ras</strong><br>

                                {{ $cat->breed }}

                            </p>

                            <p>

                                <strong>Umur</strong><br>

                                {{ $cat->age }}
                                {{ $cat->age_type == 'year' ? 'Tahun' : 'Bulan' }}

                            </p>

                            <p>

                                <strong>Berat</strong><br>

                                {{ $cat->weight }} Kg

                            </p>

                            <p>

                                <strong>Jenis Kelamin</strong><br>

                                @if($cat->gender == 'male')

                                    <span style="
                                        background:#DBEAFE;
                                        color:#1D4ED8;
                                        padding:5px 12px;
                                        border-radius:999px;
                                        font-size:13px;">

                                        Jantan

                                    </span>

                                @else

                                    <span style="
                                        background:#FCE7F3;
                                        color:#BE185D;
                                        padding:5px 12px;
                                        border-radius:999px;
                                        font-size:13px;">

                                        Betina

                                    </span>

                                @endif

                            </p>

                            <p>

                                <strong>Kondisi</strong><br>

                                {{ $cat->health_condition ?: '-' }}

                            </p>

                            <p>

                                <strong>Catatan</strong><br>

                                {{ $cat->special_note ?: '-' }}

                            </p>

                            <div style="
                                margin-top:25px;
                                display:flex;
                                gap:10px;">

                                <a
                                    href="{{ route('customer.cats.edit',$cat) }}"
                                    class="btn btn-primary">

                                    Edit

                                </a>

                                <form
                                    action="{{ route('customer.cats.destroy',$cat) }}"
                                    method="POST">

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        onclick="return confirm('Yakin ingin menghapus data kucing ini?')"
                                        class="btn btn-danger">

                                        Hapus

                                    </button>

                                </form>

                            </div>

                        </div>

                    </div>

                @endforeach

            </div>

        @else

            <div class="service-card">

                <div class="service-card-body"
                    style="text-align:center;">

                    <h3>

                        🐱 Belum Ada Data Kucing

                    </h3>

                    <p>

                        Tambahkan data kucing terlebih dahulu sebelum melakukan booking.

                    </p>

                    <a
                        href="{{ route('customer.cats.create') }}"
                        class="btn btn-primary">

                        Tambah Kucing

                    </a>

                </div>

            </div>

        @endif

    </div>

</section>

@endsection