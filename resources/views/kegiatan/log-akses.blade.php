@extends('layouts.halaman')

@section('judul', 'Riwayat Akses Pendaftaran')
@section('subjudul', $kegiatan->judul)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin-kegiatan.css') }}">
@endpush

@section('isi')
    <div class="quick">
        <span class="badge">Total akses: {{ $daftarLog->total() }}</span>
    </div>

    <p class="note">
        Catatan ini menunjukkan akses menuju formulir eksternal. Satu mahasiswa dapat memiliki beberapa catatan akses.
        Catatan ini bukan bukti telah menyelesaikan pendaftaran.
    </p>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">No.</th>
                    <th scope="col">Nama mahasiswa</th>
                    <th scope="col">NIM</th>
                    <th scope="col">Waktu akses</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($daftarLog as $log)
                    <tr>
                        <td class="num">{{ $daftarLog->firstItem() + $loop->index }}</td>
                        <td>{{ $log->nama_lengkap }}</td>
                        <td>{{ $log->nim }}</td>
                        <td>{{ \Illuminate\Support\Carbon::parse($log->waktu_akses)->translatedFormat('d F Y, H:i') }} WIB</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="empty">Belum ada akses pendaftaran untuk kegiatan ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($daftarLog->hasPages())
        <nav class="pager" aria-label="Halaman riwayat akses">
            @if ($daftarLog->previousPageUrl())<a href="{{ $daftarLog->previousPageUrl() }}">Sebelumnya</a>@endif
            <span>Halaman {{ $daftarLog->currentPage() }} dari {{ $daftarLog->lastPage() }}</span>
            @if ($daftarLog->nextPageUrl())<a href="{{ $daftarLog->nextPageUrl() }}">Berikutnya</a>@endif
        </nav>
    @endif

    <div class="actions"><a class="btn ghost" href="{{ route('kegiatan.index') }}">Kembali ke Daftar Kegiatan</a></div>
@endsection
