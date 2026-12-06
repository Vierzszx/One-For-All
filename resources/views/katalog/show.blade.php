@extends('layouts.halaman')

@section('judul', $kegiatan->judul)
@section('subjudul', $kegiatan->nama_lembaga . ' • ' . $kegiatan->kategori)

@section('isi')
    @php($terbuka = $kegiatan->pendaftaranTerbuka())
    <div class="detail">
        <img class="poster" src="{{ asset('storage/' . $kegiatan->poster) }}" alt="Poster {{ $kegiatan->judul }}">

        <div class="card">
            <p class="price">
                @if ($kegiatan->biaya_pendaftaran === null)
                    Belum dicantumkan
                @elseif ($kegiatan->biaya_pendaftaran == 0)
                    Gratis
                @else
                    Rp {{ number_format($kegiatan->biaya_pendaftaran, 0, ',', '.') }}
                @endif
            </p>
            <p class="price-note">Biaya pendaftaran. Pembayaran, jika ada, dilakukan melalui formulir milik panitia.</p>

            <dl class="info-list" style="margin-top:22px">
                <div><dt>Waktu pelaksanaan</dt><dd>{{ $kegiatan->tanggal_pelaksanaan->translatedFormat('d F Y, H:i') }} WIB</dd></div>
                <div><dt>Lokasi</dt><dd>{{ $kegiatan->lokasi }}</dd></div>
                <div><dt>Batas pendaftaran</dt><dd>{{ $kegiatan->batas_pendaftaran->translatedFormat('d F Y, H:i') }} WIB</dd></div>
                <div><dt>Status pendaftaran</dt><dd><span class="badge {{ $terbuka ? 'aktif' : 'nonaktif' }}">{{ $terbuka ? 'OPEN' : 'CLOSED' }}</span></dd></div>
                <div><dt>Penyelenggara</dt><dd>{{ $kegiatan->nama_lembaga }}</dd></div>
            </dl>

            <h2 class="section-title">Deskripsi Kegiatan</h2>
            <div class="desc">{{ $kegiatan->deskripsi }}</div>

            <div class="actions">
                @if ($terbuka)
                    <a class="btn primary" href="{{ route('pendaftaran.buka', ['id' => $kegiatan->id_kegiatan]) }}">Daftar Sekarang</a>
                @else
                    <span class="btn disabled" aria-disabled="true">Pendaftaran Ditutup</span>
                @endif

                @auth
                    @if (auth()->user()->peran === 'Mahasiswa')
                        @if ($sudahFavorit)
                            <form method="POST" action="{{ route('favorit.destroy', ['id' => $kegiatan->id_kegiatan]) }}">
                                @csrf
                                @method('DELETE')
                                <button class="btn outline" type="submit">♥ Hapus dari Favorit</button>
                            </form>
                        @else
                            <form method="POST" action="{{ route('favorit.store', ['id' => $kegiatan->id_kegiatan]) }}">
                                @csrf
                                <button class="btn outline" type="submit">♡ Simpan ke Favorit</button>
                            </form>
                        @endif
                    @endif
                @endauth

                <a class="btn ghost" href="{{ route('katalog.index') }}">Kembali ke Katalog</a>
            </div>
        </div>
    </div>
@endsection
