<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Mahasiswa | SatuTitik</title>
    @if (auth()->user()->peran === 'Mahasiswa')
        <meta http-equiv="refresh" content="0;url={{ route('katalog.index') }}">
    @endif
    <style>body{font-family:Arial,sans-serif;padding:32px;color:#171a35}a{color:#4146a3}</style>
</head>
<body>
    @if (auth()->user()->peran === 'Mahasiswa')
        <h1>Dashboard Mahasiswa</h1>
        <p>Membuka daftar kegiatan mahasiswa…</p>
        <p><a href="{{ route('katalog.index') }}">Lanjut ke dashboard kegiatan</a></p>
    @elseif (auth()->user()->peran === 'Admin Lembaga')
        <h1>Dashboard Admin Lembaga</h1>
        <p>Halo, {{ auth()->user()->nama_lengkap }}.</p>
        <p><a href="{{ route('admin.dashboard') }}">Buka dashboard admin</a></p>
    @endif
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Keluar</button>
    </form>
</body>
</html>
