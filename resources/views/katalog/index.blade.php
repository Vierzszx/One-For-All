<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Katalog Kegiatan | SatuTitik</title>
    <style>html{scrollbar-width:none;-ms-overflow-style:none}html::-webkit-scrollbar{display:none;width:0;height:0}</style>
</head>
<body>
    <h1>Katalog Kegiatan FILKOM</h1>

    <label for="kategori">Kategori</label>

    <select id="kategori" name="kategori">
        <option value="">Semua kategori</option>
    
        @foreach ($daftarKategori as $namaKategori)
            <option value="{{ $namaKategori }}" @selected($kategori === $namaKategori)>
                {{ $namaKategori }}
            </option>
        @endforeach
    </select>

    <form method="GET" action="{{ route('katalog.index') }}">
        <label for="cari">Cari judul kegiatan</label>

        <input
            id="cari"
            name="cari"
            type="search"
            value="{{ $cari }}"
            placeholder="Contoh: seminar"
            maxlength="100"
        >

        <button type="submit">Cari</button>

        <a href="{{ route('katalog.index') }}">Reset</a>
    </form>

    @error('cari')
        <p>{{ $message }}</p>
    @enderror

    @if ($cari !== '')
        <p>Hasil pencarian untuk: "{{ $cari }}"</p>
    @endif

    @forelse ($daftarKegiatan as $kegiatan)
        <p>
            <a href="{{ route('katalog.show', [
                'id' => $kegiatan->id_kegiatan,
            ]) }}">
                Lihat Detail
            </a>
        </p>

        <article>
            <h2>{{ $kegiatan->judul }}</h2>
            <p>Kategori: {{ $kegiatan->kategori }}</p>
            <p>Waktu pelaksanaan: {{ $kegiatan->tanggal_pelaksanaan }}</p>
            <p>Lokasi: {{ $kegiatan->lokasi }}</p>

            <img
                src="{{ asset('storage/' . $kegiatan->poster) }}"
                alt="Poster {{ $kegiatan->judul }}"
                width="200"
            >
        </article>
    @empty
        @if ($cari !== '' || $kategori !== '')
            <p>Tidak ada kegiatan yang sesuai dengan pencarianmu.</p>
        @else
            <p>Belum ada kegiatan yang diterbitkan.</p>
        @endif
    @endforelse
</body>
</html>