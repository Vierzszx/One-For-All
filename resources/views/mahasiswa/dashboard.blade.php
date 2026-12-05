<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Mahasiswa | SatuTitik</title>
    <style>body{font-family:Arial,sans-serif;padding:32px;color:#171a35}a{color:#4146a3}</style>
</head>
<body>
    @if (auth()->user()->peran === 'Mahasiswa')
        <h1>Dashboard Mahasiswa</h1>
        <p>Halo, {{ auth()->user()->nama_lengkap }}.</p>
        <p><a href="{{ route('katalog.index') }}">Buka katalog kegiatan</a></p>

        <h2>Riwayat Akses Pendaftaran</h2>

        @forelse ($riwayatAkses as $akses)
            <p>
                <strong>{{ $akses->judul }}</strong> — {{ $akses->nama_lembaga }}<br>
                Formulir dibuka pada {{ $akses->waktu_akses }}
            </p>
        @empty
            <p>Kamu belum pernah membuka formulir pendaftaran.</p>
        @endforelse

        {{ $riwayatAkses->links() }}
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
