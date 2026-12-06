<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $kegiatan->judul }} | SatuTitik</title>
    <style>html{scrollbar-width:none;-ms-overflow-style:none}html::-webkit-scrollbar{display:none;width:0;height:0}</style>
</head>
<body>
    <h1>{{ $kegiatan->judul }}</h1>

    @auth
        @if (auth()->user()->peran === 'Mahasiswa')
            <form method="POST" action="{{ route('favorit.store', ['id' => $kegiatan->id_kegiatan]) }}">
                @csrf
                <button type="submit">Simpan ke Favorit</button>
            </form>
    
            @if (session('pesan_favorit'))
                <p role="status">{{ session('pesan_favorit') }}</p>
            @endif
        @endif
    @endauth

    <img
        src="{{ asset('storage/' . $kegiatan->poster) }}"
        alt="Poster {{ $kegiatan->judul }}"
        width="300"
    >

    <p>Penyelenggara: {{ $kegiatan->nama_lembaga }}</p>
    <p>Kategori: {{ $kegiatan->kategori }}</p>
    <p>Waktu pelaksanaan: {{ $kegiatan->tanggal_pelaksanaan }}</p>
    <p>Lokasi: {{ $kegiatan->lokasi }}</p>
    <p>Batas pendaftaran: {{ $kegiatan->batas_pendaftaran }}</p>

    <h2>Deskripsi Kegiatan</h2>

    <div style="white-space: pre-line;">{{ $kegiatan->deskripsi }}</div>

    <h2>Informasi Pembayaran</h2>

    <p>
        Biaya pendaftaran:

        @if ($kegiatan->biaya_pendaftaran === null)
            Belum dicantumkan
        @elseif ($kegiatan->biaya_pendaftaran == 0)
            Gratis
        @else
            Rp {{ number_format($kegiatan->biaya_pendaftaran, 0, ',', '.') }}
        @endif
    </p>

    @if ($kegiatan->nomor_rekening)
        <p>Nomor rekening: {{ $kegiatan->nomor_rekening }}</p>
    @endif

    @if ($kegiatan->qris)
        <div>
            <p>QRIS pembayaran:</p>

            <img
                src="{{ asset('storage/' . $kegiatan->qris) }}"
                alt="QRIS pembayaran {{ $kegiatan->judul }}"
                width="200"
            >
        </div>
    @endif

    @if (session('gagal'))
        <p role="alert">{{ session('gagal') }}</p>
    @endif

    <p>
        <a href="{{ route('pendaftaran.buka', [
            'id' => $kegiatan->id_kegiatan,
        ]) }}">
            Daftar Kegiatan
        </a>
    </p>

    <p>
        <a href="{{ route('katalog.index') }}">
            Kembali ke Katalog
        </a>
    </p>
</body>
</html>