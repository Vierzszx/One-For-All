<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Riwayat Akses Pendaftaran | SatuTitik</title>
</head>
<body>
    <h1>Riwayat Akses Pendaftaran</h1>

    <h2>{{ $kegiatan->judul }}</h2>

    <p>Total akses: {{ $daftarLog->total() }}</p>

    <p>
        Catatan ini menunjukkan akses menuju formulir eksternal.
        Satu mahasiswa dapat memiliki beberapa catatan akses.
        Catatan ini bukan bukti telah menyelesaikan pendaftaran.
    </p>

    <table border="1" cellpadding="8">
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
                    <td>{{ $daftarLog->firstItem() + $loop->index }}</td>
                    <td>{{ $log->nama_lengkap }}</td>
                    <td>{{ $log->nim }}</td>
                    <td>{{ $log->waktu_akses }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">
                        Belum ada akses pendaftaran untuk kegiatan ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <nav aria-label="Halaman riwayat akses">
        @if ($daftarLog->previousPageUrl())
            <a href="{{ $daftarLog->previousPageUrl() }}">
                Sebelumnya
            </a>
        @endif

        <span>
            Halaman {{ $daftarLog->currentPage() }}
            dari {{ $daftarLog->lastPage() }}
        </span>

        @if ($daftarLog->nextPageUrl())
            <a href="{{ $daftarLog->nextPageUrl() }}">
                Berikutnya
            </a>
        @endif
    </nav>

    <p>
        <a href="{{ route('kegiatan.index') }}">
            Kembali ke Daftar Kegiatan
        </a>
    </p>
</body>
</html>