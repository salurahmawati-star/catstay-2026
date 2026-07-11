@extends('frontend.layouts.app')

@section('title', $service->name)

@section('content')

<section class="section">

    <div class="container">

        <div class="detail-grid">

            <div class="detail-image">

                @if($service->image)

                    <img
                        src="{{ asset('storage/' . $service->image) }}"
                        alt="{{ $service->name }}"
                        class="detail-img">

                @else

                    <div class="detail-placeholder">
                        🐱
                    </div>

                @endif

            </div>

            <div class="detail-content">

                <span class="section-eyebrow">
                    {{ strtoupper($service->category->name) }}
                </span>

                <h1 class="section-title">
                    {{ $service->name }}
                </h1>

                <h2 class="detail-price">
                    Rp {{ number_format($service->price_per_day,0,',','.') }}
                    <small>/ hari</small>
                </h2>

                <p class="section-desc">
                    {{ $service->description }}
                </p>

                <h3>Fasilitas</h3>

                <p>
                    {{ $service->facilities }}
                </p>

                <div style="margin-top:30px">

                    @auth

                        <a
                            href="{{ route('customer.orders.create') }}"
                            class="btn btn-primary">

                            Booking Sekarang

                        </a>

                    @else

                        <a
                            href="{{ route('login') }}"
                            class="btn btn-primary">

                            Login untuk Booking

                        </a>

                    @endauth

                    <a
                        href="{{ route('home') }}#layanan"
                        class="btn btn-outline">

                        Kembali

                    </a>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection