<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;
use App\Models\Lembaga;
use Illuminate\Http\Request;

class DashboardAdminController extends Controller
{
    public function index(Request $request)
    {
        $pengguna = $request->user();
        $lembaga = Lembaga::find($pengguna->id_lembaga);

        $milikLembaga = fn () => Kegiatan::where('id_lembaga', $pengguna->id_lembaga);

        $sekarang = now();
        $terbit = $milikLembaga()->where('status_publikasi', 'Terbit');
        $pendaftaranDibuka = (clone $terbit)->where('batas_pendaftaran', '>=', $sekarang);

        $totalDibuka = (clone $pendaftaranDibuka)->count();
        $ringkasan = [
            'total' => $milikLembaga()->count(),
            'dibuka' => $totalDibuka,
            'ditutup' => $terbit->count() - $totalDibuka,
            'mendekati_deadline' => $pendaftaranDibuka
                ->where('batas_pendaftaran', '<=', $sekarang->copy()->addDays(7))
                ->count(),
        ];

        $kegiatanTerbaru = $milikLembaga()
            ->orderByDesc('updated_at')
            ->orderByDesc('id_kegiatan')
            ->limit(6)
            ->get();

        return view('admin.dashboard', [
            'pengguna' => $pengguna,
            'lembaga' => $lembaga,
            'ringkasan' => $ringkasan,
            'kegiatanTerbaru' => $kegiatanTerbaru,
        ]);
    }
}
