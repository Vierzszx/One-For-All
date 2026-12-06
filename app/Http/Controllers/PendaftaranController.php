<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;
use App\Models\LogAksesPendaftaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PendaftaranController extends Controller
{
    public function buka(Request $request, $id)
    {
        // Klik Daftar wajib memakai sesi mahasiswa (SKF-BR-09).
        if ($request->user()->peran !== 'Mahasiswa') {
            abort(403, 'Pendaftaran kegiatan khusus mahasiswa.');
        }

        $kegiatan = Kegiatan::where('id_kegiatan', $id)
            ->where('status_publikasi', 'Terbit')
            ->firstOrFail();

        // Closed menolak pencatatan log dan pengalihan baru (SKF-BR-06); waktu server dipakai.
        if (! $kegiatan->pendaftaranTerbuka()) {
            return redirect()
                ->route('katalog.show', ['id' => $id])
                ->with('gagal', 'Pendaftaran kegiatan sudah ditutup.');
        }

        // Log disimpan dalam transaksi sebelum tautan dibuka (SKF-F-13).
        try {
            DB::transaction(function () use ($request, $kegiatan) {
                LogAksesPendaftaran::create([
                    'id_pengguna' => $request->user()->id_pengguna,
                    'id_kegiatan' => $kegiatan->id_kegiatan,
                    'waktu_akses' => now(),
                ]);
            });
        } catch (\Throwable $error) {
            report($error);

            return redirect()
                ->route('katalog.show', ['id' => $id])
                ->with('gagal', 'Gagal mencatat akses pendaftaran. Silakan coba lagi.');
        }

        return redirect()->away($kegiatan->tautan_pendaftaran);
    }

    public function riwayat(Request $request, $id)
    {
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
