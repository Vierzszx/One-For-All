<?php

namespace App\Http\Controllers;

use App\Models\Favorit;
use App\Models\Kegiatan;
use Illuminate\Http\Request;

class FavoritController extends Controller
{
    public function store(Request $request, $id)
    {
        $pengguna = $request->user();

        if ($pengguna->peran !== 'Mahasiswa') {
            abort(403, 'Favorit khusus mahasiswa.');
        }

        $kegiatan = Kegiatan::where('id_kegiatan', $id)
            ->where('status_publikasi', 'Terbit')
            ->firstOrFail();

        $favorit = Favorit::firstOrCreate([
            'id_pengguna' => $pengguna->id_pengguna,
            'id_kegiatan' => $kegiatan->id_kegiatan,
        ]);

        $pesan = $favorit->wasRecentlyCreated
            ? 'Kegiatan berhasil disimpan ke favorit.'
            : 'Kegiatan sudah ada di favoritmu.';

        return back()->with('pesan_favorit', $pesan);
    }
}