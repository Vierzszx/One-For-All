<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facedes\DB;

class PendaftaranController extends Controller
{
    public function buka(Request $request, $id)
    {
        // Route sudah memastikan pengguna login.
        if ($request->user()->peran !== 'Mahasiswa') {
            abort(403, 'Pendaftaran kegiatan khusus mahasiswa.');
        }

        // Kegiatan harus sudah diterbitkan.
        $kegiatan = Kegiatan::where('id_kegiatan', $id)
            ->where('status_publikasi', 'Terbit')
            ->firstOrFail();

        // Periksa batas pendaftaran menggunakan waktu server.
        $batasPendaftaran = Carbon::parse(
            $kegiatan->batas_pendaftaran
        );

        if (now()->greaterThan($batasPendaftaran)) {
            return redirect()
                ->route('katalog.show', ['id' => $id])
                ->with('gagal', 'Pendaftaran kegiatan sudah ditutup.');
        }

        DB:table('log_akses_pendaftaran')->insert([
            'id_pengguna' => $request->user()->id_pengguna,
            'id_kegiatan' => $kegiatan->id_kegiatan,
            'waktu_akses' => now(),
        ]);

        return redirect()->away($kegiatan->tautan_pendaftaran);
    }

    public function riwayat(Request $request, $id)
    {
        // Pastikan kegiatan merupakan milik lembaga admin yang login.
        $kegiatan = Kegiatan::where('id_kegiatan', $id)
            ->where('id_lembaga', $request->user()->id_lembaga)
            ->firstOrFail();
    
        $daftarLog = DB::table('log_akses_pendaftaran as log')
            ->join('pengguna', 'log.id_pengguna', '=', 'pengguna.id_pengguna')
            ->where('log.id_kegiatan', $kegiatan->id_kegiatan)
            ->select(
                'log.id_log',
                'pengguna.nama_lengkap',
                'pengguna.nim',
                'log.waktu_akses'
            )
            ->orderByDesc('log.waktu_akses')
            ->orderByDesc('log.id_log')
            ->paginate(20);
    
        return view('kegiatan.log-akses', [
            'kegiatan' => $kegiatan,
            'daftarLog' => $daftarLog,
        ]);
    }
}