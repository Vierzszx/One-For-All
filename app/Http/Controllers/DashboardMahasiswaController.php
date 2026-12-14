<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardMahasiswaController extends Controller
{
    public function index(Request $request)
    {
        $pengguna = $request->user();

        if ($pengguna->peran !== 'Mahasiswa') {
            return redirect()->route('admin.dashboard');
        }

        $sekarang = now();
        $filter = $request->validate([
            'bulan' => ['nullable', 'date_format:Y-m', 'regex:/^[1-9][0-9]{3}-(0[1-9]|1[0-2])$/'],
            'tahun' => ['nullable', 'integer', 'min:1000', 'max:9998'],
        ]);

        $bulan = Carbon::createFromFormat('!Y-m', $filter['bulan'] ?? $sekarang->format('Y-m'));
        $tahun = (int) ($filter['tahun'] ?? $sekarang->year);
        $awalTahun = $sekarang->copy()->setDate($tahun, 1, 1)->startOfDay();

        $log = DB::table('log_akses_pendaftaran as log')
            ->where('log.id_pengguna', $pengguna->id_pengguna);

        $logDenganKegiatan = (clone $log)
            ->join('kegiatan', 'kegiatan.id_kegiatan', '=', 'log.id_kegiatan')
            ->join('lembaga', 'lembaga.id_lembaga', '=', 'kegiatan.id_lembaga')
            ->select('kegiatan.judul', 'lembaga.nama_lembaga', 'log.waktu_akses')
            ->orderByDesc('log.waktu_akses')
            ->orderByDesc('log.id_log');

        $aksesPerTanggal = (clone $logDenganKegiatan)
            ->addSelect(
                'log.id_kegiatan',
                'kegiatan.status_publikasi',
                'kegiatan.kategori',
                'kegiatan.lokasi',
                'kegiatan.tanggal_pelaksanaan',
                'kegiatan.batas_pendaftaran',
                'kegiatan.deskripsi'
            )
            ->where('log.waktu_akses', '>=', $bulan)
            ->where('log.waktu_akses', '<', $bulan->copy()->addMonth())
            ->get()
            ->groupBy(fn ($akses) => Carbon::parse($akses->waktu_akses)->toDateString());

        $kalender = [
            'bulanKalender' => $bulan,
            'hariIni' => $sekarang->toDateString(),
            'aksesPerTanggal' => $aksesPerTanggal,
            'tahunGrafik' => $tahun,
        ];

        if ($request->query('bagian') === 'kalender') {
            return response()->view('mahasiswa.partials.kalender', $kalender)
                ->header('Cache-Control', 'private, no-store');
        }

        $aksesTahunan = (clone $log)
            ->where('log.waktu_akses', '>=', $awalTahun)
            ->where('log.waktu_akses', '<', $awalTahun->copy()->addYear())
            ->get(['log.id_kegiatan', 'log.waktu_akses']);

        $jumlahPerBulan = $aksesTahunan
            ->groupBy(fn ($akses) => Carbon::parse($akses->waktu_akses)->month)
            ->map(fn ($akses) => $akses->unique('id_kegiatan')->count());

        $awalAkses = (clone $log)->min('log.waktu_akses');
        $tahunPertama = $awalAkses ? Carbon::parse($awalAkses)->year : $sekarang->year;
        $pilihanTahun = range($sekarang->year, min($tahunPertama, $sekarang->year));

        return view('mahasiswa.dashboard', $kalender + [
            'pilihanTahun' => $pilihanTahun,
            'jumlahPerBulan' => $jumlahPerBulan,
            'puncakBulanan' => max(1, $jumlahPerBulan->max() ?? 0),
            'jumlahKegiatanTahunan' => $aksesTahunan->unique('id_kegiatan')->count(),
            'riwayatAkses' => $logDenganKegiatan->paginate(10)->appends($filter),
        ]);
    }
}
