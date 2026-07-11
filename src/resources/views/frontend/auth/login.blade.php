<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - CatStay</title>

    <link rel="stylesheet" href="{{ asset('assets/template/css/style.css') }}">
</head>
<body>

<div class="auth-page">

    <div class="auth-card">

        <div class="text-center">

            <h2>Masuk</h2>

            <p>Silakan masuk ke akun CatStay</p>

        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST">

            @csrf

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

            <div style="margin-top:20px">

                <button
                    type="submit"
                    class="btn btn-primary btn-block">

                    Masuk

                </button>

            </div>

        </form>

        <div style="margin-top:20px;text-align:center">

            Belum punya akun?

            <a href="{{ route('register') }}">

                Daftar Sekarang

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