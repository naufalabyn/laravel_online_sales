<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Ruang Belanja</title>
</head>
<body>

    <h1>Selamat Datang di Ruang Belanja</h1>

    @auth

        <p>Halo, {{ auth()->user()->name }}</p>
        <p>Role: {{ auth()->user()->role }}</p>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Logout</button>
        </form>

    @else

        <a href="{{ route('login') }}">Login</a>
        <a href="{{ route('register') }}">Daftar</a>

    @endauth

</body>
</html>