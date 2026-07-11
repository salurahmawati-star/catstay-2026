@extends('frontend.layouts.app')

@section('title', 'Dashboard')

@section('content')

<section class="section">

    <div class="container">

        <div class="section-header">

            <span class="section-eyebrow">
                Dashboard
            </span>

            <h2 class="section-title">
                Halo, {{ auth()->user()->name }} 👋
            </h2>

            <p class="section-desc">
                Selamat datang kembali di CatStay. Semoga harimu menyenangkan bersama anabul kesayanganmu.
            </p>

        </div>

        <div class="stats-grid">

            <div class="stat-card">

                <div style="font-size:40px;">🐱</div>

                <div class="stat-value">
                    {{ auth()->user()->cats()->count() }}
                </div>

                <div class="stat-label">
                    Total Kucing
                </div>

            </div>

            <div class="stat-card">

                <div style="font-size:40px;">📦</div>

                <div class="stat-value">
                    {{ auth()->user()->orders()->count() }}
                </div>

                <div class="stat-label">
                    Total Pesanan
                </div>

            </div>

            <div class="stat-card">

                <div style="font-size:40px;">⏳</div>

                <div class="stat-value">
                    {{ auth()->user()->orders()->where('status','pending')->count() }}
                </div>

                <div class="stat-label">
                    Menunggu
                </div>

            </div>

            <div class="stat-card">

                <div style="font-size:40px;">✅</div>

                <div class="stat-value">
                    {{ auth()->user()->orders()->where('status','completed')->count() }}
                </div>

                <div class="stat-label">
                    Selesai
                </div>

            </div>

        </div>

        <h3 style="margin-top:50px;margin-bottom:20px;">
            Menu Cepat
        </h3>

        <div class="services-grid">

            <a href="{{ route('customer.cats.index') }}"
                class="service-card"
                style="text-decoration:none;transition:.3s;">

                <div class="service-card-body">

                    <h3>🐱 Kucing Saya</h3>

                    <p>
                        Tambahkan, ubah, dan kelola data kucing yang akan dititipkan.
                    </p>

                </div>

            </a>

            <a href="{{ route('customer.orders.create') }}"
                class="service-card"
                style="text-decoration:none;transition:.3s;">

                <div class="service-card-body">

                    <h3>📝 Booking Baru</h3>

                    <p>
                        Ajukan penitipan kucing dengan mudah.
                    </p>

                </div>

            </a>

            <a href="{{ route('customer.orders') }}"
                class="service-card"
                style="text-decoration:none;transition:.3s;">

                <div class="service-card-body">

                    <h3>📦 Riwayat Pesanan</h3>

                    <p>
                        Lihat status dan detail seluruh pesanan.
                    </p>

                </div>

            </a>

            <a href="{{ route('customer.profile') }}"
                class="service-card"
                style="text-decoration:none;transition:.3s;">

                <div class="service-card-body">

                    <h3>👤 Profil Saya</h3>

                    <p>
                        Kelola informasi akun dan data pribadi.
                    </p>

                </div>

            </a>

        </div>

        <div style="
            margin-top:50px;
            padding:25px;
            border-radius:18px;
            background:#F8FAFC;
            border:1px solid #E5E7EB;">

            <h3 style="margin-bottom:10px;">
                💡 Tips CatStay
            </h3>

            <p style="margin:0;color:#6B7280;line-height:1.8;">
                Pastikan data kucing sudah lengkap sebelum melakukan booking.
                Setelah pembayaran diverifikasi, admin akan memberikan laporan kondisi
                kucing sebanyak tiga kali sehari selama masa penitipan.
            </p>

        </div>

        <div style="margin-top:40px;">

            <form action="{{ route('logout') }}" method="POST">

                @csrf

                <button class="btn btn-danger">

                    Logout

                </button>

            </form>

        </div>

    </div>

</section>

@endsection