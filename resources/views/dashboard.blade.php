<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard | Satu Titik</title>
    <style>html{scrollbar-width:none;-ms-overflow-style:none}html::-webkit-scrollbar{display:none;width:0;height:0}</style>
</head>
<body>
    @if (auth()->user()->peran === 'Mahasiswa')
    <h1>Dashboard Mahasiswa</h1>
    <p>Halo, {{ auth()->user()->nama_lengkap }}.</p>
    <p>NIM: {{ auth()->user()->nim }}</p>
    @elseif (auth()->user()->peran === 'Admin Lembaga')
    <h1>Dashboard Admin Lembaga</h1>
    <p>Halo, {{ auth()->user()->nama_lengkap }}.</p>
    <p><a href="{{ route('kegiatan.index') }}">Lihat kegiatan lembaga</a></p>
    @endif

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Keluar</button>
    </form>
</body>
</html>