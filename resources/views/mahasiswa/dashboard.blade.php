@extends('layouts.halaman')

@section('judul', 'Dashboard Saya')
@section('subjudul', 'Halo, ' . auth()->user()->nama_lengkap . '. Pantau kegiatan yang formulirnya pernah kamu buka.')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/dashboard-mahasiswa.css') }}">
@endpush

@section('isi')
    <p class="note">Kalender, grafik, dan riwayat memakai waktu saat kamu membuka formulir pendaftaran. SatuTitik mencatat akses ke formulir eksternal saja.</p>

    <div class="aktivitas-dashboard">
        @include('mahasiswa.partials.kalender')

        <section class="card aktivitas-panel" id="grafik" aria-labelledby="judul-grafik">
            <h2 id="judul-grafik">Aktivitas per Tahun</h2>
            <form class="aktivitas-filter" method="get" action="{{ route('dashboard') }}#grafik">
                <input type="hidden" name="bulan" data-bulan-grafik value="{{ $bulanKalender->format('Y-m') }}">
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
            <nav class="pager" data-halaman-riwayat aria-label="Halaman riwayat akses">
                @if ($riwayatAkses->previousPageUrl())<a href="{{ $riwayatAkses->previousPageUrl() }}">Sebelumnya</a>@endif
                <span>Halaman {{ $riwayatAkses->currentPage() }} dari {{ $riwayatAkses->lastPage() }}</span>
                @if ($riwayatAkses->nextPageUrl())<a href="{{ $riwayatAkses->nextPageUrl() }}">Berikutnya</a>@endif
            </nav>
        @endif
    @endif
    <script src="{{ asset('js/dashboard-mahasiswa.js') }}" defer></script>
@endsection
