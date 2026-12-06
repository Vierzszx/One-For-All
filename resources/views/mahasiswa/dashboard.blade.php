@extends('layouts.halaman')

@section('judul', 'Dashboard Saya')
@section('subjudul', 'Halo, ' . auth()->user()->nama_lengkap . '. Pantau kegiatan yang formulirnya pernah kamu buka.')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/dashboard-mahasiswa.css') }}">
@endpush

@section('isi')
    <p class="note">Kalender, grafik, dan riwayat memakai waktu saat kamu membuka formulir pendaftaran. SatuTitik mencatat akses ke formulir eksternal saja.</p>

    <div class="aktivitas-dashboard">
        <section class="card aktivitas-panel" id="kalender" aria-labelledby="judul-kalender">
            <h2 id="judul-kalender">Kalender Akses</h2>
            <nav class="aktivitas-kalender-nav" aria-label="Navigasi bulan kalender">
                <a class="btn ghost" href="{{ route('dashboard', ['bulan' => $bulanKalender->copy()->subMonth()->format('Y-m'), 'tahun' => $tahunGrafik]) }}#kalender" aria-label="Bulan sebelumnya">‹</a>
                <strong>{{ $bulanKalender->locale('id')->translatedFormat('F Y') }}</strong>
                <a class="btn ghost" href="{{ route('dashboard', ['bulan' => $bulanKalender->copy()->addMonth()->format('Y-m'), 'tahun' => $tahunGrafik]) }}#kalender" aria-label="Bulan berikutnya">›</a>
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
        </section>

        <section class="card aktivitas-panel" id="grafik" aria-labelledby="judul-grafik">
            <h2 id="judul-grafik">Aktivitas per Tahun</h2>
            <form class="aktivitas-filter" method="get" action="{{ route('dashboard') }}#grafik">
                <input type="hidden" name="bulan" value="{{ $bulanKalender->format('Y-m') }}">
                <label for="tahun-grafik">Tahun</label>
                <select id="tahun-grafik" name="tahun">
                    @foreach ($pilihanTahun as $tahun)
                        <option value="{{ $tahun }}" @selected($tahunGrafik === $tahun)>{{ $tahun }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn ghost">Tampilkan</button>
            </form>
            <p><strong>{{ $jumlahKegiatanTahunan }}</strong> kegiatan unik dibuka pada {{ $tahunGrafik }}.</p>
            <ul class="aktivitas-grafik" aria-label="Jumlah kegiatan unik per bulan">
                @foreach (['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'] as $namaBulan)
                    @php($jumlah = $jumlahPerBulan->get($loop->iteration, 0))
                    <li>
                        <span>{{ $namaBulan }}</span>
                        <span class="aktivitas-grafik-lajur" aria-hidden="true"><span style="width: {{ 100 * $jumlah / $puncakBulanan }}%"></span></span>
                        <strong>{{ $jumlah }}</strong>
                    </li>
                @endforeach
            </ul>
        </section>
    </div>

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

    <h2 class="section-title">Riwayat Akses Pendaftaran</h2>

    @if ($riwayatAkses->isEmpty())
        <div class="empty card"><h2>Belum ada riwayat</h2><p>Kamu belum pernah membuka formulir pendaftaran kegiatan.</p></div>
    @else
        <div class="rows">
            @foreach ($riwayatAkses as $akses)
                <div class="row">
                    <div>
                        <h2>{{ $akses->judul }}</h2>
                        <p>{{ $akses->nama_lembaga }}</p>
                    </div>
                    <p>Dibuka {{ \Illuminate\Support\Carbon::parse($akses->waktu_akses)->translatedFormat('d F Y, H:i') }} WIB</p>
                </div>
            @endforeach
        </div>

        @if ($riwayatAkses->hasPages())
            <nav class="pager" aria-label="Halaman riwayat akses">
                @if ($riwayatAkses->previousPageUrl())<a href="{{ $riwayatAkses->previousPageUrl() }}">Sebelumnya</a>@endif
                <span>Halaman {{ $riwayatAkses->currentPage() }} dari {{ $riwayatAkses->lastPage() }}</span>
                @if ($riwayatAkses->nextPageUrl())<a href="{{ $riwayatAkses->nextPageUrl() }}">Berikutnya</a>@endif
            </nav>
        @endif
    @endif
    <script>
        document.querySelectorAll('[data-dialog-akses]').forEach((tombol) => {
            tombol.addEventListener('click', () => {
                document.getElementById(tombol.dataset.dialogAkses).showModal();
            });
        });

        document.querySelectorAll('.aktivitas-dialog').forEach((dialog) => {
            const daftar = dialog.querySelector('[data-daftar-akses]');
            const panel = dialog.querySelector('[data-panel-rincian]');
            const isi = panel.querySelector('[data-isi-rincian]');
            const kembali = panel.querySelector('[data-kembali-akses]');
            let tombolRincian;

            daftar.querySelectorAll('[data-buka-rincian]').forEach((tombol) => {
                tombol.addEventListener('click', () => {
                    const template = tombol.closest('li').querySelector('template');
                    tombolRincian = tombol;
                    isi.replaceChildren(template.content.cloneNode(true));
                    daftar.hidden = true;
                    panel.hidden = false;
                    dialog.scrollTop = 0;
                    kembali.focus();
                });
            });

            function tampilkanDaftar() {
                panel.hidden = true;
                daftar.hidden = false;
                isi.replaceChildren();
            }

            kembali.addEventListener('click', () => {
                tampilkanDaftar();
                tombolRincian.focus();
            });
            dialog.addEventListener('close', tampilkanDaftar);
        });
    </script>
@endsection
