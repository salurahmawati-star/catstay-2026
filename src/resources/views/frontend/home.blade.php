@extends('frontend.layouts.app')

@section('title', 'Beranda')

@section('content')



<!-- ============================================================
     HALAMAN-HALAMAN
============================================================ -->

<!-- ===== BERANDA ===== -->
<div class="page active" id="page-beranda">

  <section id="hero" class="hero">
    <div class="container">
      <div class="hero-inner">
        <div class="hero-text">
            <span class="hero-eyebrow">
                {{ $websiteSetting->hero_badge ?? '🐾 Penitipan Kucing Terpercaya' }}
            </span>
            <h1 class="hero-title">
                {!! nl2br(e($websiteSetting->hero_title ?? 'Titipkan Kucing dengan Tenang')) !!}
            </h1>
            <p class="hero-subtitle">
                {{ $websiteSetting->hero_subtitle ?? 'CatStay hadir untuk memudahkan pemesanan penitipan kucing kesayanganmu. Pantau kondisi mereka secara real-time, langsung dari genggamanmu.' }}
            </p>
        </div>
        <div class="hero-visual">

            @if($websiteSetting?->hero_image)

                <img
                src="{{ asset('storage/' . $websiteSetting->hero_image) }}?v={{ $websiteSetting->updated_at?->timestamp }}"
                alt="Hero Image"
                class="hero-cat-image">

            @endif

        </div>
      </div>
    </div>
  </section>

  <!-- Layanan Unggulan -->
<section id="layanan" class="section services-section">

    <div class="container">

        <div class="section-header">

            <span class="section-eyebrow">
                KAMAR PENITIPAN
            </span>

            <h2 class="section-title">
                Pilih Kamar Terbaik untuk Kucing Kesayangan
            </h2>

            <p class="section-desc">
                Berbagai pilihan kamar yang bersih, nyaman, dan aman agar
                kucing tetap merasa tenang selama masa penitipan.
            </p>

        </div>

        <div class="services-grid">

            @foreach ($services->take(3) as $service)

                <div class="service-card">

                    <div class="service-card-img">

                        @if ($service->image)

                            <img
                                src="{{ asset('storage/'.$service->image) }}"
                                alt="{{ $service->name }}"
                                class="service-image">

                        @else

                            <div class="service-placeholder">
                                🐱
                            </div>

                        @endif

                        <span class="service-card-badge">
                            {{ $service->is_active ? 'Tersedia' : 'Penuh' }}
                        </span>

                    </div>

                    <div class="service-card-body">

                        <span class="service-card-cat">
                            {{ strtoupper($service->category->name) }}
                        </span>

                        <h3 class="service-card-name">
                            {{ $service->name }}
                        </h3>

                        <p class="service-card-desc">
                            {{ \Illuminate\Support\Str::limit($service->description, 95) }}
                        </p>

                        <div class="service-card-footer">

                            <div class="service-price">

                                <strong>
                                    Rp {{ number_format($service->price_per_day,0,',','.') }}
                                </strong>

                                <span>/ hari</span>

                            </div>

                            <a
                                href="{{ route('service.show', $service) }}"
                                class="btn btn-outline btn-sm">

                                Detail

                            </a>

                        </div>

                    </div>

                </div>

            @endforeach

        </div>

    </div>

</section>

  <!-- Cara Kerja -->
  <section id="cara-kerja" class="section">
    <div class="container">
      <div class="section-header">
        <span class="section-eyebrow">Cara Kerja</span>
        <h2 class="section-title">Mudah dalam 4 Langkah</h2>
      </div>
      <div class="features-grid">
        <div class="feature-card"><div class="feature-icon">📝</div><div class="feature-title">1. Daftar & Login</div><div class="feature-desc">Buat akun gratis dan lengkapi profil kucing kamu.</div></div>
        <div class="feature-card"><div class="feature-icon">📅</div><div class="feature-title">2. Pilih Layanan</div><div class="feature-desc">Pilih paket penitipan dan tentukan tanggal masuk–keluar.</div></div>
        <div class="feature-card"><div class="feature-icon">💳</div><div class="feature-title">3. Bayar</div><div class="feature-desc">Upload bukti transfer dan tunggu konfirmasi dari kami.</div></div>
        <div class="feature-card"><div class="feature-icon">📸</div><div class="feature-title">4. Pantau Kondisi</div><div class="feature-desc">Lihat foto dan catatan kondisi kucing setiap hari.</div></div>
      </div>
    </div>
  </section>

  <!-- Testimoni -->
  <section id="testimoni" class="section">
    <div class="container">
      <div class="section-header">
        <span class="section-eyebrow">Testimoni</span>
        <h2 class="section-title">Kata Mereka</h2>
      </div>
      <div class="testimonials-grid">
        <div class="testimonial-card">
          <div class="testimonial-stars">★★★★★</div>
          <p class="testimonial-text">"Pertama kali titip kucing via sistem online, ternyata sangat mudah! Bisa lihat kondisi Mochi lewat foto yang dikirim setiap hari. Hati jadi tenang waktu traveling."</p>
          <div class="testimonial-author"><div class="author-avatar">😊</div><div><div class="author-name">Siti Rahayu</div><div class="author-info">Pelanggan sejak 2023 · Pemilik Mochi 🐱</div></div></div>
        </div>
        <div class="testimonial-card">
          <div class="testimonial-stars">★★★★★</div>
          <p class="testimonial-text">"Proses booking sangat cepat dan transparan. Konfirmasi langsung masuk ke dashboard. Tidak perlu lagi WhatsApp bolak-balik."</p>
          <div class="testimonial-author"><div class="author-avatar">😄</div><div><div class="author-name">Budi Santoso</div><div class="author-info">Pelanggan sejak 2024 · Pemilik Kopi &amp; Teh ☕</div></div></div>
        </div>
        <div class="testimonial-card">
          <div class="testimonial-stars">★★★★★</div>
          <p class="testimonial-text">"Paket VIP-nya worth it banget! Kucingku dapat kamar privat ber-AC. Laporan kondisi dikirim setiap hari lengkap dengan foto. Recommended!"</p>
          <div class="testimonial-author"><div class="author-avatar">🥰</div><div><div class="author-name">Anita Dewi</div><div class="author-info">Pelanggan VIP · Pemilik Luna &amp; Biscuit 🐾</div></div></div>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="footer">
    <div class="container">
      <div class="footer-grid">
        <div class="footer-brand">
          <div class="navbar-brand" style="margin-bottom:var(--space-3)">
            <div class="brand-icon">🐱</div>
            <span class="brand-name" style="color:#fff">{{ $websiteSetting->site_name ?? 'CatStay' }}</span>
          </div>
          <p>Sistem penitipan kucing berbasis web yang memudahkan kamu menitipkan kucing kesayangan dengan aman, nyaman, dan terpercaya.</p>
        </div>
        <div>
          <h5>Navigasi</h5>
          <ul>
            <li><a href="#" data-page="beranda">Beranda</a></li>
            <li><a href="#" data-page="layanan">Layanan</a></li>
            <li><a href="#" data-page="kontak">Kontak</a></li>
            <li><a href="#" data-page="login">Masuk</a></li>
          </ul>
        </div>
        <div>
          <h5>Layanan</h5>
          <ul>
            <li><a href="#">Regular Stay</a></li>
            <li><a href="#">Premium Care</a></li>
            <li><a href="#">VIP Suite</a></li>
          </ul>
        </div>
        <div>
          <h5>Kontak</h5>
          <ul>
            <li><a href="#">📱 {{ $websiteSetting->whatsapp ?? '+62 812-3456-7890' }}</a></li>
            <li><a href="#">📧 {{ $websiteSetting->email ?? 'hello@catstay.id' }}</a></li>
            <li><a href="#">📍 {{ $websiteSetting->address ?? 'Bekasi, Jawa Barat' }}</a></li>
            <li><a href="#">⏰ {{ $websiteSetting->working_hours ?? 'Senin–Jumat 08.00–17.00' }}</a></li>
          </ul>
        </div>
      </div>
      <div class="footer-bottom">
        <span>© 2026 CatStay. Semua hak dilindungi.</span>
        <span>Dibuat dengan ❤️ untuk pemilik kucing Indonesia</span>
      </div>
    </div>
  </footer>
</div>

<!-- ===== HALAMAN LAYANAN ===== -->
<div class="page" id="page-layanan">
  <section class="section">
    <div class="container">
      <div class="section-header">
        <span class="section-eyebrow">Semua Paket</span>
        <h2 class="section-title">Layanan Penitipan Kucing</h2>
        <p class="section-desc">Pilih paket yang paling sesuai kebutuhan kucing kamu.</p>
      </div>
      <div class="services-grid">
        <div class="service-card">
          <div class="service-card-img">🏠<span class="service-card-badge">Tersedia 8/10</span></div>
          <div class="service-card-body">
            <div class="service-card-cat">Standar</div>
            <div class="service-card-name">Regular Stay</div>
            <div class="service-card-desc">Kandang bersih dan nyaman, makan 2× sehari, air segar selalu tersedia.</div>
            <div class="service-card-footer"><div class="service-price">Rp 75.000 <span>/ hari</span></div><button class="btn btn-primary btn-sm" data-page="detail-layanan">Lihat Detail</button></div>
          </div>
        </div>
        <div class="service-card">
          <div class="service-card-img">⭐<span class="service-card-badge">Tersedia 5/8</span></div>
          <div class="service-card-body">
            <div class="service-card-cat">Premium</div>
            <div class="service-card-name">Premium Care</div>
            <div class="service-card-desc">Kandang lebih luas, makan 3× sehari, waktu bermain, laporan kondisi harian.</div>
            <div class="service-card-footer"><div class="service-price">Rp 120.000 <span>/ hari</span></div><button class="btn btn-primary btn-sm" data-page="detail-layanan">Lihat Detail</button></div>
          </div>
        </div>
        <div class="service-card">
          <div class="service-card-img">👑<span class="service-card-badge" style="background:var(--clr-warning)">Tersedia 2/4</span></div>
          <div class="service-card-body">
            <div class="service-card-cat">VIP</div>
            <div class="service-card-name">VIP Suite</div>
            <div class="service-card-desc">Ruang privat ber-AC, makanan premium, grooming, foto & video setiap hari.</div>
            <div class="service-card-footer"><div class="service-price">Rp 200.000 <span>/ hari</span></div><button class="btn btn-primary btn-sm" data-page="detail-layanan">Lihat Detail</button></div>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>

<!-- ===== DETAIL LAYANAN ===== -->
<div class="page" id="page-detail-layanan">
  <div class="container" style="padding-top:var(--space-10);padding-bottom:var(--space-16)">
    <button class="btn btn-ghost" data-page="layanan" style="margin-bottom:var(--space-6)">← Kembali ke Layanan</button>
    <div style="display:grid;grid-template-columns:2fr 1fr;gap:var(--space-8);align-items:start">
      <div>
        <div style="background:var(--clr-sand);border-radius:var(--radius-lg);height:280px;display:flex;align-items:center;justify-content:center;font-size:5rem;margin-bottom:var(--space-6)">⭐</div>
        <span class="section-eyebrow">Paket Premium</span>
        <h2 style="margin-bottom:var(--space-4)">Premium Care</h2>
        <p style="color:var(--clr-muted);line-height:1.8;margin-bottom:var(--space-6)">
          Layanan penitipan kucing premium dengan kandang yang lebih luas dan nyaman. Kucing kamu akan mendapatkan perhatian penuh dari petugas berpengalaman kami, termasuk waktu bermain ekstra dan laporan kondisi harian.
        </p>
        <h4 style="margin-bottom:var(--space-4)">Fasilitas</h4>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:var(--space-3);margin-bottom:var(--space-6)">
          <div style="display:flex;align-items:center;gap:var(--space-2);font-size:var(--text-sm)">✅ Kandang premium (80×60 cm)</div>
          <div style="display:flex;align-items:center;gap:var(--space-2);font-size:var(--text-sm)">✅ Makan 3× sehari</div>
          <div style="display:flex;align-items:center;gap:var(--space-2);font-size:var(--text-sm)">✅ Air segar selalu tersedia</div>
          <div style="display:flex;align-items:center;gap:var(--space-2);font-size:var(--text-sm)">✅ Waktu bermain 30 menit/hari</div>
          <div style="display:flex;align-items:center;gap:var(--space-2);font-size:var(--text-sm)">✅ Laporan kondisi harian</div>
          <div style="display:flex;align-items:center;gap:var(--space-2);font-size:var(--text-sm)">✅ Foto kondisi setiap hari</div>
        </div>
      </div>
      <div class="card" style="position:sticky;top:var(--space-8)">
        <div class="card-body">
          <div style="text-align:center;padding:var(--space-4) 0">
            <div style="font-family:var(--font-display);font-size:var(--text-4xl);font-weight:700;color:var(--clr-rust)">Rp 120.000</div>
            <div style="color:var(--clr-muted);font-size:var(--text-sm)">per hari</div>
          </div>
          <div style="display:flex;justify-content:space-between;padding:var(--space-3) 0;border-top:1px solid var(--clr-border);font-size:var(--text-sm)"><span style="color:var(--clr-muted)">Kapasitas</span><span style="font-weight:600">8 kucing</span></div>
          <div style="display:flex;justify-content:space-between;padding:var(--space-3) 0;border-top:1px solid var(--clr-border);font-size:var(--text-sm)"><span style="color:var(--clr-muted)">Tersedia</span><span style="font-weight:600;color:var(--clr-success)">5 slot</span></div>
          <div style="display:flex;justify-content:space-between;padding:var(--space-3) 0;border-top:1px solid var(--clr-border);font-size:var(--text-sm)"><span style="color:var(--clr-muted)">Min. menginap</span><span style="font-weight:600">1 hari</span></div>
          <button class="btn btn-primary btn-block btn-lg" style="margin-top:var(--space-5)" data-page="buat-pesanan">Pesan Sekarang</button>
          <button class="btn btn-ghost btn-block" style="margin-top:var(--space-2)" data-page="register">Daftar dulu jika belum punya akun</button>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- ===== KONTAK ===== -->
<div class="page" id="page-kontak">
  <section class="section">
    <div class="container">
      <div class="section-header"><span class="section-eyebrow">Hubungi Kami</span><h2 class="section-title">Ada Pertanyaan?</h2></div>
      <div class="contact-grid">
        <div>
          <div class="contact-info-item"><div class="contact-icon">📱</div><div><h5>WhatsApp</h5><p>+62 812-3456-7890<br>Senin–Jumat 08.00–17.00</p></div></div>
          <div class="contact-info-item"><div class="contact-icon">📧</div><div><h5>Email</h5><p>hello@catstay.id<br>Respon dalam 1×24 jam</p></div></div>
          <div class="contact-info-item"><div class="contact-icon">📍</div><div><h5>Alamat</h5><p>Jl. Kucing Bahagia No. 12,<br>Bekasi, Jawa Barat 17148</p></div></div>
          <div class="contact-info-item"><div class="contact-icon">⏰</div><div><h5>Jam Operasional</h5><p>Senin–Jumat: 08.00–17.00 WIB<br>Sabtu: 09.00–14.00 WIB</p></div></div>
        </div>
        <div class="card"><div class="card-header"><div class="card-title">Kirim Pesan</div></div><div class="card-body">
          <div class="form-group"><label class="form-label">Nama <span class="required">*</span></label><input class="form-control" placeholder="Nama lengkap"></div>
          <div class="form-group"><label class="form-label">Email <span class="required">*</span></label><input class="form-control" type="email" placeholder="email@kamu.com"></div>
          <div class="form-group"><label class="form-label">Pesan <span class="required">*</span></label><textarea class="form-control" rows="4" placeholder="Tulis pertanyaan atau pesanmu..."></textarea></div>
          <button class="btn btn-primary btn-block" onclick="showToast('Pesan terkirim! Kami akan menghubungimu segera.','success')">Kirim Pesan</button>
        </div></div>
      </div>
    </div>
  </section>
</div>

<!-- ===== LOGIN ===== -->
<div class="page" id="page-login">
  <div class="auth-wrapper">
    <div class="auth-visual">
      <div class="auth-visual-content">
        <span class="auth-cat-icon">🐱</span>
        <h2>Selamat Datang Kembali</h2>
        <p>Masuk untuk memantau kondisi kucing kamu dan mengelola pesanan penitipan.</p>
        <div class="auth-features">
          <div class="auth-feature"><div class="auth-feature-icon">📸</div><span>Lihat foto kondisi kucing setiap hari</span></div>
          <div class="auth-feature"><div class="auth-feature-icon">📦</div><span>Kelola pesanan dengan mudah</span></div>
          <div class="auth-feature"><div class="auth-feature-icon">💳</div><span>Upload bukti pembayaran langsung</span></div>
        </div>
      </div>
    </div>
    <div class="auth-form-panel">
      <div class="auth-form-box">
        <div class="auth-form-header">
          <a class="navbar-brand" href="#" data-page="beranda" style="display:inline-flex;margin-bottom:var(--space-5)">
            <div class="brand-icon">🐱</div><span class="brand-name">Cat<span>Stay</span></span>
          </a>
          <h3>Masuk ke Akun</h3>
          <p>Belum punya akun? <a href="#" data-page="register">Daftar gratis</a></p>
        </div>
        <form id="loginForm">
          <div class="form-group">
            <label class="form-label" for="loginEmail">Email <span class="required">*</span></label>
            <input class="form-control" id="loginEmail" type="email" placeholder="email@kamu.com">
          </div>
          <div class="form-group">
            <label class="form-label" for="loginPassword">Password <span class="required">*</span></label>
            <input class="form-control" id="loginPassword" type="password" placeholder="••••••••">
            <span class="form-help"><a href="#" style="color:var(--clr-rust)">Lupa password?</a></span>
          </div>
          <button class="btn btn-primary btn-block btn-lg" type="submit">Masuk</button>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- ===== REGISTER ===== -->
<div class="page" id="page-register">
  <div class="auth-wrapper">
    <div class="auth-visual">
      <div class="auth-visual-content">
        <span class="auth-cat-icon">😺</span>
        <h2>Bergabung dengan CatStay</h2>
        <p>Daftar gratis dan nikmati kemudahan menitipkan kucing kamu kapan saja.</p>
        <div class="auth-features">
          <div class="auth-feature"><div class="auth-feature-icon">🆓</div><span>Pendaftaran 100% gratis</span></div>
          <div class="auth-feature"><div class="auth-feature-icon">🐾</div><span>Daftarkan hingga 5 kucing</span></div>
          <div class="auth-feature"><div class="auth-feature-icon">📊</div><span>Dashboard pemantauan lengkap</span></div>
        </div>
      </div>
    </div>
    <div class="auth-form-panel">
      <div class="auth-form-box">
        <div class="auth-form-header">
          <a class="navbar-brand" href="#" data-page="beranda" style="display:inline-flex;margin-bottom:var(--space-5)">
            <div class="brand-icon">🐱</div><span class="brand-name">Cat<span>Stay</span></span>
          </a>
          <h3>Buat Akun Baru</h3>
          <p>Sudah punya akun? <a href="#" data-page="login">Masuk di sini</a></p>
        </div>
        <form id="registerForm">
          <div class="form-group">
            <label class="form-label" for="regName">Nama Lengkap <span class="required">*</span></label>
            <input class="form-control" id="regName" placeholder="Nama lengkap kamu">
          </div>
          <div class="form-row">
            <div class="form-group">
              <label class="form-label" for="regEmail">Email <span class="required">*</span></label>
              <input class="form-control" id="regEmail" type="email" placeholder="email@kamu.com">
            </div>
            <div class="form-group">
              <label class="form-label" for="regPhone">No. WhatsApp <span class="required">*</span></label>
              <input class="form-control" id="regPhone" placeholder="08xxxxxxxxxx">
            </div>
          </div>
          <div class="form-row">
            <div class="form-group">
              <label class="form-label" for="regPassword">Password <span class="required">*</span></label>
              <input class="form-control" id="regPassword" type="password" placeholder="Min. 8 karakter">
            </div>
            <div class="form-group">
              <label class="form-label" for="regConfirm">Konfirmasi Password <span class="required">*</span></label>
              <input class="form-control" id="regConfirm" type="password" placeholder="Ulangi password">
            </div>
          </div>
          <button class="btn btn-primary btn-block btn-lg" type="submit">Buat Akun</button>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- ===== DASHBOARD PELANGGAN ===== -->
<div class="page" id="page-customer-dashboard">
  <div class="dashboard-layout" style="margin-left:var(--sidebar-w)">
    <div class="dashboard-main">
      <div class="dash-topbar">
        <div class="dash-topbar-left"><h2>Dashboard</h2><p>Selamat datang kembali, Siti Rahayu 👋</p></div>
        <div class="dash-topbar-right"><button class="btn btn-ghost notif-btn">🔔<span class="notif-dot"></span></button></div>
      </div>
      <div class="dash-content">
        <div class="stats-grid" style="grid-template-columns:repeat(3,1fr)">
          <div class="stat-card"><div class="stat-icon orange">🐱</div><div><div class="stat-num" data-count="2">0</div><div class="stat-label">Total Kucing</div></div></div>
          <div class="stat-card"><div class="stat-icon blue">📦</div><div><div class="stat-num" data-count="2">0</div><div class="stat-label">Pesanan Aktif</div></div></div>
          <div class="stat-card"><div class="stat-icon green">✅</div><div><div class="stat-num" data-count="7">0</div><div class="stat-label">Total Pesanan</div></div></div>
        </div>

        <div class="alert alert-info"><span class="alert-icon">🐾</span><span>Mochi sedang dalam penitipan Premium Care. <a href="#" data-page="customer-order-detail" style="color:var(--clr-info);font-weight:600">Lihat kondisi terkini →</a></span></div>

        <div class="card">
          <div class="card-header">
            <div class="card-title">Pesanan Terbaru</div>
            <button class="btn btn-ghost btn-sm" data-page="customer-orders">Lihat semua</button>
          </div>
          <div class="table-wrapper">
            <table class="data-table">
              <thead><tr><th>Kode Pesanan</th><th>Kucing</th><th>Layanan</th><th>Tanggal</th><th>Status</th><th></th></tr></thead>
              <tbody>
                <tr>
                  <td><span class="order-code">CS-20260621-0012</span></td>
                  <td>Mochi 🐱</td><td>Premium Care</td><td>21–28 Jun 2026</td>
                  <td><span class="badge badge-active">Dalam Penitipan</span></td>
                  <td><button class="btn btn-ghost btn-sm" data-page="customer-order-detail">Detail</button></td>
                </tr>
                <tr>
                  <td><span class="order-code">CS-20260620-0008</span></td>
                  <td>Kopi 😸</td><td>Regular Stay</td><td>20–23 Jun 2026</td>
                  <td><span class="badge badge-pending">Menunggu Verifikasi</span></td>
                  <td><button class="btn btn-ghost btn-sm" data-page="customer-order-detail">Detail</button></td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- ===== PROFIL KUCING ===== -->
<div class="page" id="page-profil-kucing">
  <div class="dashboard-layout" style="margin-left:var(--sidebar-w)">
    <div class="dashboard-main">
      <div class="dash-topbar">
        <div class="dash-topbar-left"><h2>Profil Kucing</h2><p>Kelola data kucing yang akan dititipkan</p></div>
        <div class="dash-topbar-right"><button class="btn btn-primary" onclick="openModal('modalAddCat')">+ Tambah Kucing</button></div>
      </div>
      <div class="dash-content">
        <div class="alert alert-info"><span class="alert-icon">ℹ️</span><span>Kamu dapat mendaftarkan maksimal <strong>5 kucing</strong>. Saat ini kamu memiliki <strong>2 kucing</strong>.</span></div>
        <div class="cat-cards-grid" id="catCardsGrid"></div>
      </div>
    </div>
  </div>
</div>

<!-- ===== BUAT PESANAN ===== -->
<div class="page" id="page-buat-pesanan">
  <div class="dashboard-layout" style="margin-left:var(--sidebar-w)">
    <div class="dashboard-main">
      <div class="dash-topbar"><div class="dash-topbar-left"><h2>Buat Pesanan</h2><p>Isi detail penitipan kucing kamu</p></div></div>
      <div class="dash-content">
        <div style="display:grid;grid-template-columns:2fr 1fr;gap:var(--space-6)">
          <div class="card">
            <div class="card-header"><div class="card-title">Detail Pesanan</div></div>
            <div class="card-body">
              <form id="orderForm">
                <div class="form-group">
                  <label class="form-label" for="orderCat">Pilih Kucing <span class="required">*</span></label>
                  <select class="form-control" id="orderCat"><option value="">— Pilih kucing —</option></select>
                </div>
                <div class="form-group">
                  <label class="form-label" for="orderService">Pilih Layanan <span class="required">*</span></label>
                  <select class="form-control" id="orderService">
                    <option value="">— Pilih layanan —</option>
                    <option value="standard">Regular Stay — Rp 75.000/hari</option>
                    <option value="premium">Premium Care — Rp 120.000/hari</option>
                    <option value="vip">VIP Suite — Rp 200.000/hari</option>
                  </select>
                </div>
                <div class="form-row">
                  <div class="form-group">
                    <label class="form-label" for="orderCheckIn">Tanggal Masuk <span class="required">*</span></label>
                    <input class="form-control" id="orderCheckIn" type="date">
                    <span class="form-help">Minimal H+1 dari hari ini</span>
                  </div>
                  <div class="form-group">
                    <label class="form-label" for="orderCheckOut">Tanggal Keluar <span class="required">*</span></label>
                    <input class="form-control" id="orderCheckOut" type="date">
                  </div>
                </div>
                <div class="form-group">
                  <label class="form-label" for="orderLocation">Lokasi Pengambilan</label>
                  <input class="form-control" id="orderLocation" placeholder="Alamat pengambilan kucing (opsional)">
                </div>
                <div class="form-group">
                  <label class="form-label" for="orderNote">Catatan Tambahan</label>
                  <textarea class="form-control" id="orderNote" placeholder="Misalnya: alergi makanan, obat rutin, dll."></textarea>
                </div>
                <button class="btn btn-primary btn-lg" type="submit">Buat Pesanan</button>
              </form>
            </div>
          </div>
          <div>
            <div class="card">
              <div class="card-header"><div class="card-title">💰 Estimasi Biaya</div></div>
              <div class="card-body">
                <div class="cost-box" id="costEstimateBox">
                  <p style="color:var(--clr-muted);font-size:var(--text-sm);text-align:center">Pilih layanan dan tanggal untuk melihat estimasi biaya</p>
                </div>
              </div>
            </div>
            <div class="card" style="margin-top:var(--space-4)">
              <div class="card-body">
                <h5 style="font-size:var(--text-sm);margin-bottom:var(--space-3)">📋 Cara Pembayaran</h5>
                <ol style="font-size:var(--text-sm);color:var(--clr-muted);padding-left:var(--space-4);line-height:2">
                  <li>Buat pesanan</li>
                  <li>Upload bukti transfer</li>
                  <li>Tunggu konfirmasi admin (maks. 2×24 jam)</li>
                  <li>Pesanan dikonfirmasi ✅</li>
                </ol>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- ===== PESANAN SAYA ===== -->
<div class="page" id="page-customer-orders">
  <div class="dashboard-layout" style="margin-left:var(--sidebar-w)">
    <div class="dashboard-main">
      <div class="dash-topbar">
        <div class="dash-topbar-left"><h2>Pesanan Saya</h2><p>Kelola seluruh pesanan penitipan kamu</p></div>
        <div class="dash-topbar-right"><button class="btn btn-primary" data-page="buat-pesanan">+ Buat Pesanan Baru</button></div>
      </div>
      <div class="dash-content">
        <div id="customerOrdersTabs">
          <div class="tabs">
            <button class="tab-btn active" data-tab="tab-all-orders">Semua</button>
            <button class="tab-btn" data-tab="tab-active-orders">Aktif</button>
            <button class="tab-btn" data-tab="tab-done-orders">Selesai</button>
          </div>
          <div class="tab-panel active" id="tab-all-orders">
            <div class="table-wrapper">
              <table class="data-table">
                <thead><tr><th>Kode Pesanan</th><th>Kucing</th><th>Layanan</th><th>Tanggal</th><th>Total</th><th>Status</th><th></th></tr></thead>
                <tbody>
                  <tr><td><span class="order-code">CS-20260621-0012</span></td><td>Mochi 🐱</td><td>Premium Care</td><td>21–28 Jun</td><td>Rp 840.000</td><td><span class="badge badge-active">Dalam Penitipan</span></td><td><button class="btn btn-ghost btn-sm" data-page="customer-order-detail">Detail</button></td></tr>
                  <tr><td><span class="order-code">CS-20260620-0008</span></td><td>Kopi 😸</td><td>Regular Stay</td><td>20–23 Jun</td><td>Rp 225.000</td><td><span class="badge badge-pending">Menunggu Verifikasi</span></td><td><button class="btn btn-ghost btn-sm" data-page="customer-order-detail">Detail</button></td></tr>
                  <tr><td><span class="order-code">CS-20260601-0003</span></td><td>Mochi 🐱</td><td>VIP Suite</td><td>1–5 Jun</td><td>Rp 800.000</td><td><span class="badge badge-done">Selesai</span></td><td><button class="btn btn-ghost btn-sm" data-page="customer-order-detail">Detail</button></td></tr>
                </tbody>
              </table>
            </div>
          </div>
          <div class="tab-panel" id="tab-active-orders">
            <div class="table-wrapper"><table class="data-table"><thead><tr><th>Kode</th><th>Kucing</th><th>Layanan</th><th>Status</th><th></th></tr></thead><tbody>
              <tr><td><span class="order-code">CS-20260621-0012</span></td><td>Mochi 🐱</td><td>Premium Care</td><td><span class="badge badge-active">Dalam Penitipan</span></td><td><button class="btn btn-ghost btn-sm" data-page="customer-order-detail">Detail</button></td></tr>
              <tr><td><span class="order-code">CS-20260620-0008</span></td><td>Kopi 😸</td><td>Regular Stay</td><td><span class="badge badge-pending">Menunggu Verifikasi</span></td><td><button class="btn btn-ghost btn-sm" data-page="customer-order-detail">Detail</button></td></tr>
            </tbody></table></div>
          </div>
          <div class="tab-panel" id="tab-done-orders">
            <div class="empty-state"><div class="empty-state-icon">✅</div><h4>Riwayat selesai</h4><p>Pesanan yang telah selesai akan muncul di sini.</p></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- ===== DETAIL PESANAN (PELANGGAN) ===== -->
<div class="page" id="page-customer-order-detail">
  <div class="dashboard-layout" style="margin-left:var(--sidebar-w)">
    <div class="dashboard-main">
      <div class="dash-topbar">
        <div class="dash-topbar-left"><h2>Detail Pesanan</h2><p><span class="order-code">CS-20260621-0012</span></p></div>
        <div class="dash-topbar-right"><span class="badge badge-active" style="font-size:var(--text-sm);padding:var(--space-2) var(--space-4)">Kucing Dalam Penitipan</span></div>
      </div>
      <div class="dash-content">
        <div class="order-detail-grid">
          <div style="display:flex;flex-direction:column;gap:var(--space-5)">
            <div class="card">
              <div class="card-header"><div class="card-title">Informasi Pesanan</div></div>
              <div class="card-body">
                <div class="order-info-row"><span class="order-info-label">Kode Pesanan</span><span class="order-code">CS-20260621-0012</span></div>
                <div class="order-info-row"><span class="order-info-label">Kucing</span><span class="order-info-value">Mochi (Persia, Betina, 2 thn)</span></div>
                <div class="order-info-row"><span class="order-info-label">Layanan</span><span class="order-info-value">Premium Care</span></div>
                <div class="order-info-row"><span class="order-info-label">Tanggal Masuk</span><span class="order-info-value">21 Juni 2026</span></div>
                <div class="order-info-row"><span class="order-info-label">Tanggal Keluar</span><span class="order-info-value">28 Juni 2026 (7 hari)</span></div>
                <div class="order-info-row"><span class="order-info-label">Total Biaya</span><span class="order-info-value" style="color:var(--clr-rust);font-size:var(--text-lg)">Rp 840.000</span></div>
              </div>
            </div>

            <div class="card">
              <div class="card-header"><div class="card-title">💳 Pembayaran</div><span class="badge badge-confirmed">Lunas</span></div>
              <div class="card-body">
                <div class="order-info-row"><span class="order-info-label">Metode</span><span class="order-info-value">Bank Transfer — BCA</span></div>
                <div class="order-info-row"><span class="order-info-label">Bukti</span><span class="order-info-value" style="color:var(--clr-success)">✅ Telah diverifikasi</span></div>
              </div>
            </div>

            <div class="card">
              <div class="card-header"><div class="card-title">🐾 Kondisi Kucing</div></div>
              <div class="card-body">
                <div class="condition-feed">
                  <div class="condition-item">
                    <div class="condition-date"><div class="condition-day">28</div><div class="condition-mon">Jun</div></div>
                    <div class="condition-thumb">😺</div>
                    <div class="condition-text"><h5>Baik — Aktif & Ceria</h5><p>Mochi sangat aktif hari ini! Sudah makan dengan lahap dan bermain selama 30 menit. Bulu terlihat bersih dan berkilau.</p></div>
                  </div>
                  <div class="condition-item">
                    <div class="condition-date"><div class="condition-day">27</div><div class="condition-mon">Jun</div></div>
                    <div class="condition-thumb">🐱</div>
                    <div class="condition-text"><h5>Baik — Beradaptasi</h5><p>Mochi mulai beradaptasi dengan baik. Nafsu makan normal, tidur cukup. Sesekali bermain dengan mainan baru.</p></div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div>
            <div class="card">
              <div class="card-header"><div class="card-title">Riwayat Status</div></div>
              <div class="card-body">
                <div class="status-timeline">
                  <div class="timeline-item"><div class="timeline-left"><div class="timeline-dot done"></div><div class="timeline-line"></div></div><div class="timeline-content"><div class="timeline-title">Pesanan Dibuat</div><div class="timeline-time">21 Jun 2026, 09.14</div></div></div>
                  <div class="timeline-item"><div class="timeline-left"><div class="timeline-dot done"></div><div class="timeline-line"></div></div><div class="timeline-content"><div class="timeline-title">Pembayaran Diverifikasi</div><div class="timeline-time">21 Jun 2026, 11.30</div></div></div>
                  <div class="timeline-item"><div class="timeline-left"><div class="timeline-dot active"></div><div class="timeline-line"></div></div><div class="timeline-content"><div class="timeline-title">Kucing Dalam Penitipan</div><div class="timeline-time">21 Jun 2026, 13.00</div></div></div>
                  <div class="timeline-item"><div class="timeline-left"><div class="timeline-dot"></div></div><div class="timeline-content"><div class="timeline-title" style="color:var(--clr-muted)">Selesai</div><div class="timeline-note">Estimasi 28 Jun 2026</div></div></div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- ===== PEMBAYARAN ===== -->
<div class="page" id="page-pembayaran">
  <div class="dashboard-layout" style="margin-left:var(--sidebar-w)">
    <div class="dashboard-main">
      <div class="dash-topbar"><div class="dash-topbar-left"><h2>Upload Pembayaran</h2><p>Kode Pesanan: CS-20260620-0008</p></div></div>
      <div class="dash-content">
        <div style="display:grid;grid-template-columns:2fr 1fr;gap:var(--space-6)">
          <div class="card">
            <div class="card-header"><div class="card-title">Detail Pembayaran</div></div>
            <div class="card-body">
              <div class="cost-box" style="margin-bottom:var(--space-5)">
                <div class="cost-row"><span>Regular Stay × 3 hari</span><span>Rp 225.000</span></div>
                <hr class="cost-divider">
                <div class="cost-row cost-total"><span>Total</span><span>Rp 225.000</span></div>
              </div>
              <div class="form-group">
                <label class="form-label">Metode Pembayaran <span class="required">*</span></label>
                <select class="form-control">
                  <option>Bank Transfer — BCA (1234567890)</option>
                  <option>Bank Transfer — Mandiri (0987654321)</option>
                  <option>GoPay / OVO / Dana (QRIS)</option>
                </select>
              </div>
              <div class="form-group">
                <label class="form-label">Bukti Pembayaran <span class="required">*</span></label>
                <div class="file-upload-area" id="paymentUploadArea">
                  <span class="file-upload-icon">📤</span>
                  <p class="file-upload-text"><strong>Klik untuk upload</strong> atau seret file ke sini</p>
                  <p class="file-upload-text" style="margin-top:4px">JPG, PNG, PDF · Maks. 3MB</p>
                </div>
                <input type="file" id="paymentFile" accept=".jpg,.jpeg,.png,.pdf" style="display:none">
              </div>
              <button class="btn btn-primary btn-lg" onclick="showToast('Bukti pembayaran berhasil diupload! Menunggu verifikasi admin.','success')">Kirim Bukti Pembayaran</button>
            </div>
          </div>
          <div class="card">
            <div class="card-header"><div class="card-title">ℹ️ Panduan Transfer</div></div>
            <div class="card-body">
              <div style="font-size:var(--text-sm);color:var(--clr-muted);line-height:2">
                <p>Transfer ke rekening berikut:</p>
                <div style="background:var(--clr-sand);border-radius:var(--radius-sm);padding:var(--space-4);margin:var(--space-3) 0;font-family:var(--font-mono)">
                  BCA 1234567890<br>
                  a.n. CatStay Indonesia
                </div>
                <p>Nominal tepat: <strong style="color:var(--clr-rust)">Rp 225.000</strong></p>
                <br>
                <p>Setelah transfer, upload bukti di sini. Verifikasi dilakukan dalam 2×24 jam.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- ============================================================
     MODAL (khusus pelanggan)
============================================================ -->

<!-- Modal: Tambah Kucing -->
<div class="modal-overlay" id="modalAddCat">
  <div class="modal">
    <div class="modal-header"><div class="modal-title">🐱 Tambah Kucing</div><button class="modal-close">✕</button></div>
    <div class="modal-body">
      <form id="addCatForm">
        <div class="form-row">
          <div class="form-group">
            <label class="form-label" for="addCatName">Nama Kucing <span class="required">*</span></label>
            <input class="form-control" id="addCatName" placeholder="Nama kucing">
          </div>
          <div class="form-group">
            <label class="form-label" for="addCatBreed">Ras <span class="required">*</span></label>
            <select class="form-control" id="addCatBreed">
              <option value="">— Pilih ras —</option>
              <option>Persia</option><option>Maine Coon</option><option>Domestic Shorthair</option>
              <option>Domestic Longhair</option><option>Ragdoll</option><option>Scottish Fold</option>
              <option>British Shorthair</option><option>Angora</option><option>Siamese</option><option>Lainnya</option>
            </select>
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label class="form-label" for="addCatAge">Usia (tahun) <span class="required">*</span></label>
            <input class="form-control" id="addCatAge" placeholder="Contoh: 2">
          </div>
          <div class="form-group">
            <label class="form-label" for="addCatGender">Jenis Kelamin <span class="required">*</span></label>
            <select class="form-control" id="addCatGender"><option value="">— Pilih —</option><option>Jantan</option><option>Betina</option></select>
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label class="form-label" for="addCatWeight">Berat Badan (kg) <span class="required">*</span></label>
            <input class="form-control" id="addCatWeight" placeholder="Contoh: 3.5">
          </div>
          <div class="form-group">
            <label class="form-label" for="addCatHealth">Kondisi Kesehatan</label>
            <input class="form-control" id="addCatHealth" placeholder="Opsional">
          </div>
        </div>
        <div class="form-group">
          <label class="form-label" for="addCatNote">Catatan Khusus</label>
          <textarea class="form-control" id="addCatNote" placeholder="Alergi, obat rutin, kebiasaan, dll."></textarea>
        </div>
        <div class="modal-footer" style="padding:0;border:none;margin-top:var(--space-4)">
          <button type="button" class="btn btn-ghost" onclick="closeModal('modalAddCat')">Batal</button>
          <button type="submit" class="btn btn-primary">Simpan Kucing</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal: Edit Kucing -->
<div class="modal-overlay" id="modalEditCat">
  <div class="modal">
    <div class="modal-header"><div class="modal-title">✏️ Edit Kucing</div><button class="modal-close">✕</button></div>
    <div class="modal-body">
      <form id="editCatForm">
        <input type="hidden" id="editCatId">
        <div class="form-row">
          <div class="form-group"><label class="form-label" for="editCatName">Nama Kucing</label><input class="form-control" id="editCatName"></div>
          <div class="form-group"><label class="form-label" for="editCatBreed">Ras</label><input class="form-control" id="editCatBreed"></div>
        </div>
        <div class="form-row">
          <div class="form-group"><label class="form-label" for="editCatAge">Usia</label><input class="form-control" id="editCatAge"></div>
          <div class="form-group"><label class="form-label" for="editCatGender">Jenis Kelamin</label><input class="form-control" id="editCatGender"></div>
        </div>
        <div class="form-group"><label class="form-label" for="editCatWeight">Berat Badan</label><input class="form-control" id="editCatWeight"></div>
        <div class="modal-footer" style="padding:0;border:none;margin-top:var(--space-4)">
          <button type="button" class="btn btn-ghost" onclick="closeModal('modalEditCat')">Batal</button>
          <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- TOAST CONTAINER -->
<div class="toast-container" id="toastContainer"></div>

@endsection