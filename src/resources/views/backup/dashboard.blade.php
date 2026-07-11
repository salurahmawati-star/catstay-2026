<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Customer</title>

    <link rel="stylesheet" href="{{ asset('assets/template/css/home.css') }}">
</head>
<body>

<div class="container" style="padding:60px">

    <h1>
        Selamat Datang,
        {{ auth()->user()->name }}
        👋
    </h1>

    <p>
        Login berhasil.
    </p>

    <br>

    <a href="{{ route('home') }}" class="btn btn-primary">
        Kembali ke Beranda
    </a>

    <form action="{{ route('logout') }}" method="POST" style="margin-top:20px">

        @csrf

        <button class="btn btn-danger">
            Logout
        </button>

    </form>

</div>

</body>
</html>