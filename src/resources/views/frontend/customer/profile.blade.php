@extends('frontend.layouts.app')

@section('title','Profil Saya')

@section('content')

<section class="section">
    <div class="container">

        <div class="section-header">
            <span class="section-eyebrow">
                Profil
            </span>

            <h2 class="section-title">
                Profil Saya
            </h2>

            <p class="section-desc">
                Kelola informasi akun Anda.
            </p>
        </div>

        @if(session('success'))
            <div style="background:#DCFCE7;color:#166534;padding:15px;border-radius:12px;margin-bottom:20px;">
                {{ session('success') }}
            </div>
        @endif

        <div class="service-card">
            <div class="service-card-body">

                <form method="POST" action="{{ route('customer.profile.update') }}">

                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label>Nama</label>

                        <input
                            type="text"
                            name="name"
                            class="form-control"
                            value="{{ old('name', $user->name) }}">
                    </div>

                    <div class="form-group">
                        <label>Email</label>

                        <input
                            type="email"
                            name="email"
                            class="form-control"
                            value="{{ old('email', $user->email) }}">
                    </div>

                    <hr style="margin:25px 0">

                    <h3>Ganti Password</h3>

                    <div class="form-group">
                        <label>Password Baru</label>

                        <input
                            type="password"
                            name="password"
                            class="form-control">
                    </div>

                    <div class="form-group">
                        <label>Konfirmasi Password</label>

                        <input
                            type="password"
                            name="password_confirmation"
                            class="form-control">
                    </div>

                    <button class="btn btn-primary">
                        Simpan Perubahan
                    </button>

                </form>

            </div>
        </div>

    </div>
</section>

@endsection