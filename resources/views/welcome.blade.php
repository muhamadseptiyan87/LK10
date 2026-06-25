<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Produk</title>
</head>
<body class="antialiased">
    <div style="text-align: center; margin-top: 50px;">
        <h1>Selamat Datang di Aplikasi Data Produk</h1>
        @if (Route::has('login'))
            <div>
                @auth
                    <a href="{{ url('/dashboard') }}">Dashboard</a>
                    <a href="{{ route('produk.index') }}" style="margin-left: 10px;">Produk</a>
                @else
                    <a href="{{ route('login') }}">Log in</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" style="margin-left: 10px;">Register</a>
                    @endif
                @endauth
            </div>
        @endif
    </div>
</body>
</html>
