<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardMahasiswaController extends Controller
{
    public function index(Request $request)
    {
        $pengguna = $request->user();

        if ($pengguna->peran !== 'Mahasiswa') {
            return redirect()->route('admin.dashboard');
        }

        $riwayatAkses = DB::table('log_akses_pendaftaran as log')
            ->join('kegiatan', 'kegiatan.id_kegiatan', '=', 'log.id_kegiatan')
            ->join('lembaga', 'lembaga.id_lembaga', '=', 'kegiatan.id_lembaga')
            ->where('log.id_pengguna', $pengguna->id_pengguna)
            ->select(
                'kegiatan.judul',
                'lembaga.nama_lembaga',
                'log.waktu_akses'
            )
            ->orderByDesc('log.waktu_akses')
            ->orderByDesc('log.id_log')
            ->paginate(10);

        $kegiatanFavorit = DB::table('favorit_kegiatan as favorit')
            ->join('kegiatan', 'kegiatan.id_kegiatan', '=', 'favorit.id_kegiatan')
            ->join('lembaga', 'lembaga.id_lembaga', '=', 'kegiatan.id_lembaga')
            ->where('favorit.id_pengguna', $pengguna->id_pengguna)
            ->select('kegiatan.*', 'lembaga.nama_lembaga')
            ->orderByDesc('favorit.created_at')
            ->get();

        return view('mahasiswa.dashboard', [
            'riwayatAkses' => $riwayatAkses,
            'kegiatanFavorit' => $kegiatanFavorit,
        ]);
    }
}
