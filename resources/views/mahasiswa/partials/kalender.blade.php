<section class="card aktivitas-panel" id="kalender" aria-labelledby="judul-kalender" data-bulan="{{ $bulanKalender->format('Y-m') }}">
    <h2 id="judul-kalender">Kalender Akses</h2>
    <nav class="aktivitas-kalender-nav" aria-label="Navigasi bulan kalender">
        <a class="btn ghost" href="{{ route('dashboard', ['bulan' => $bulanKalender->copy()->subMonth()->format('Y-m'), 'tahun' => $tahunGrafik]) }}#kalender" data-pindah-bulan="sebelumnya" aria-label="Bulan sebelumnya">‹</a>
        <strong aria-live="polite">{{ $bulanKalender->locale('id')->translatedFormat('F Y') }}</strong>
        <a class="btn ghost" href="{{ route('dashboard', ['bulan' => $bulanKalender->copy()->addMonth()->format('Y-m'), 'tahun' => $tahunGrafik]) }}#kalender" data-pindah-bulan="berikutnya" aria-label="Bulan berikutnya">›</a>
    </nav>
    <div class="aktivitas-kalender">
        @foreach (['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'] as $namaHari)
            <span class="aktivitas-hari">{{ $namaHari }}</span>
        @endforeach
        @for ($offset = 1; $offset < $bulanKalender->dayOfWeekIso; $offset++)
            <span aria-hidden="true"></span>
        @endfor
        @for ($nomorHari = 1; $nomorHari <= $bulanKalender->daysInMonth; $nomorHari++)
            @php($tanggalKalender = $bulanKalender->copy()->day($nomorHari)->toDateString())
            @if ($aksesPerTanggal->has($tanggalKalender))
                <button class="aktivitas-tanggal aktivitas-bertanda" type="button"
                    data-dialog-akses="akses-{{ $tanggalKalender }}" aria-haspopup="dialog"
                    aria-label="{{ $nomorHari }} {{ $bulanKalender->translatedFormat('F Y') }}, lihat kegiatan"
                    @if ($tanggalKalender === $hariIni) aria-current="date" @endif>
                    {{ $nomorHari }}
                </button>
            @else
                <span class="aktivitas-tanggal" @if ($tanggalKalender === $hariIni) aria-current="date" @endif>{{ $nomorHari }}</span>
            @endif
        @endfor
    </div>
    @if ($aksesPerTanggal->isEmpty())
        <p class="aktivitas-kosong">Belum ada akses pada bulan ini.</p>
    @else
        <p class="aktivitas-kosong">Pilih tanggal bertitik hijau untuk melihat kegiatan.</p>
    @endif
    <p data-galat-kalender role="status" hidden></p>

    @foreach ($aksesPerTanggal as $tanggalKalender => $daftarAkses)
        <dialog class="aktivitas-dialog" id="akses-{{ $tanggalKalender }}" aria-labelledby="judul-akses-{{ $tanggalKalender }}">
            <header class="aktivitas-dialog-header">
                <h2 id="judul-akses-{{ $tanggalKalender }}">{{ \Illuminate\Support\Carbon::parse($tanggalKalender)->locale('id')->translatedFormat('d F Y') }}</h2>
                <form method="dialog">
                    <button class="btn ghost" type="submit" aria-label="Tutup rincian kalender" autofocus>Tutup</button>
                </form>
            </header>
            <ul class="aktivitas-dialog-list" data-daftar-akses>
                @foreach ($daftarAkses->unique('id_kegiatan') as $akses)
                    <li class="aktivitas-dialog-item">
                        <div class="aktivitas-dialog-info">
                            <strong>{{ $akses->judul }}</strong>
                            <span>{{ $akses->nama_lembaga }} · Akses terakhir hari itu {{ \Illuminate\Support\Carbon::parse($akses->waktu_akses)->format('H:i') }} WIB</span>
                        </div>
                        @if ($akses->status_publikasi === 'Terbit')
                            <button class="btn primary aktivitas-dialog-link" type="button" data-buka-rincian aria-label="Rincian {{ $akses->judul }}">Rincian</button>
                            <template>
                                <h3>{{ $akses->judul }}</h3>
                                <dl>
                                    <dt>Penyelenggara</dt><dd>{{ $akses->nama_lembaga }}</dd>
                                    <dt>Kategori</dt><dd>{{ $akses->kategori ?: 'Belum dicantumkan' }}</dd>
                                    <dt>Lokasi</dt><dd>{{ $akses->lokasi ?: 'Belum dicantumkan' }}</dd>
                                    <dt>Pelaksanaan</dt>
                                    <dd>{{ $akses->tanggal_pelaksanaan ? \Illuminate\Support\Carbon::parse($akses->tanggal_pelaksanaan)->locale('id')->translatedFormat('d F Y, H:i') . ' WIB' : 'Belum ditentukan' }}</dd>
                                    <dt>Batas pendaftaran</dt>
                                    <dd>{{ $akses->batas_pendaftaran ? \Illuminate\Support\Carbon::parse($akses->batas_pendaftaran)->locale('id')->translatedFormat('d F Y, H:i') . ' WIB' : 'Belum ditentukan' }}</dd>
                                </dl>
                                @if ($akses->deskripsi)
                                    <h4>Deskripsi</h4>
                                    <p class="aktivitas-deskripsi">{{ $akses->deskripsi }}</p>
                                @endif
                            </template>
                        @else
                            <span class="aktivitas-dialog-status">Rincian tidak tersedia</span>
                        @endif
                    </li>
                @endforeach
            </ul>
            <div data-panel-rincian hidden>
                <button type="button" class="btn ghost" data-kembali-akses>Kembali ke daftar</button>
                <div class="aktivitas-rincian-kegiatan" data-isi-rincian></div>
            </div>
        </dialog>
    @endforeach
</section>
