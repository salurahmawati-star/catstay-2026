<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - CatStay</title>

    <link rel="stylesheet" href="{{ asset('assets/template/css/style.css') }}">
</head>
<body>

<div class="auth-page">

    <div class="auth-card">

        <h2>Daftar Akun</h2>

        @if ($errors->any())
            <div class="alert">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('register') }}" method="POST">

            @csrf

            <div class="form-group">
                <label>Nama</label>

                <input
                    type="text"
                    name="name"
                    class="form-control"
                    value="{{ old('name') }}"
                    required>
            </div>

            <div class="form-group">
                <label>Email</label>

                <input
                    type="email"
                    name="email"
                    class="form-control"
                    value="{{ old('email') }}"
                    required>
            </div>

            <div class="form-group">
                <label>Password</label>

                <input
                    type="password"
                    name="password"
                    class="form-control"
                    required>
            </div>

            <div class="form-group">
                <label>Konfirmasi Password</label>

                <input
                    type="password"
                    name="password_confirmation"
                    class="form-control"
                    required>
            </div>

            <button
                type="submit"
                class="btn btn-primary btn-block">

                Daftar

            </button>

        </form>

        <div style="margin-top:20px;text-align:center">

            Sudah punya akun?

            <a href="{{ route('login') }}">

                Masuk

            </a>

        </div>

        <div style="margin-top:10px;text-align:center">

            <a href="{{ route('home') }}">

                ← Kembali ke Beranda

            </a>

        </div>

    </div>

</div>

</body>
</html>