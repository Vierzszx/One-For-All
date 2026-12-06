@extends('layouts.halaman')

@section('judul', 'Favorit Saya')
@section('tanpa-banner', '1')

@section('isi')
    @if ($daftarKegiatan->isEmpty())
        <div class="empty card">
            <h2>Belum ada favorit</h2>
            <p>Simpan kegiatan dari halaman detail untuk melihatnya di sini.</p>
            <p><a class="btn" href="{{ route('katalog.index') }}">Buka katalog</a></p>
        </div>
    @else
        <div class="grid">
            @foreach ($daftarKegiatan as $kegiatan)
                @php($terbuka = $kegiatan->batas_pendaftaran && now()->lte(\Illuminate\Support\Carbon::parse($kegiatan->batas_pendaftaran)))
                <article class="item">
                    <img src="{{ asset('storage/' . $kegiatan->poster) }}" alt="Poster {{ $kegiatan->judul }}" loading="lazy">
                    <div class="item-body">
                        <span class="badge {{ $terbuka ? 'aktif' : 'selesai' }}">{{ $terbuka ? 'OPEN' : 'CLOSED' }}</span>
                        <h2>{{ $kegiatan->judul }}</h2>
                        <p>{{ $kegiatan->nama_lembaga }} • {{ $kegiatan->kategori }}</p>
                        <p>{{ \Illuminate\Support\Carbon::parse($kegiatan->tanggal_pelaksanaan)->translatedFormat('d F Y, H:i') }}</p>
                        <div class="item-actions">
                            <a class="btn small" href="{{ route('katalog.show', ['id' => $kegiatan->id_kegiatan]) }}">Lihat Detail</a>
                            <form method="POST" action="{{ route('favorit.destroy', ['id' => $kegiatan->id_kegiatan]) }}">
                                @csrf
                                @method('DELETE')
                                <button class="btn small ghost" type="submit">Hapus dari Favorit</button>
                            </form>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        @if ($daftarKegiatan->hasPages())
            <nav class="pager" aria-label="Halaman favorit">
                @if ($daftarKegiatan->previousPageUrl())<a href="{{ $daftarKegiatan->previousPageUrl() }}">Sebelumnya</a>@endif
                <span>Halaman {{ $daftarKegiatan->currentPage() }} dari {{ $daftarKegiatan->lastPage() }}</span>
                @if ($daftarKegiatan->nextPageUrl())<a href="{{ $daftarKegiatan->nextPageUrl() }}">Berikutnya</a>@endif
            </nav>
        @endif
    @endif
@endsection
