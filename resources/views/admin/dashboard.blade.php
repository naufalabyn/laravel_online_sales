<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
</head>
<body>

    <h1>Dashboard Administrator</h1>

    <p>
        Selamat datang,
        {{ auth()->user()->name }}
    </p>

    <p>
        Anda berhasil login sebagai administrator.
    </p>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Logout</button>
    </form>

</body>
</html>