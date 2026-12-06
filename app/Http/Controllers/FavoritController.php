<?php

namespace App\Http\Controllers;

use App\Models\Favorit;
use App\Models\Kegiatan;
use Illuminate\Http\Request;

class FavoritController extends Controller
{
    private function pastikanMahasiswa(Request $request)
    {
        if ($request->user()->peran !== 'Mahasiswa') {
            abort(403, 'Favorit khusus mahasiswa.');
        }

        return $request->user();
    }

    /** SKF-F-15: daftar favorit milik mahasiswa yang login (hanya kegiatan Terbit). */
    public function index(Request $request)
    {
        $pengguna = $this->pastikanMahasiswa($request);

        $daftarKegiatan = Kegiatan::query()
            ->join('favorit', 'favorit.id_kegiatan', '=', 'kegiatan.id_kegiatan')
            ->join('lembaga', 'kegiatan.id_lembaga', '=', 'lembaga.id_lembaga')
            ->where('favorit.id_pengguna', $pengguna->id_pengguna)
            ->where('kegiatan.status_publikasi', 'Terbit')
            ->select('kegiatan.*', 'lembaga.nama_lembaga', 'favorit.created_at as waktu_ditandai')
            ->orderByDesc('favorit.created_at')
            ->orderByDesc('favorit.id_favorit')
            ->paginate(12);

        return view('favorit.index', [
            'daftarKegiatan' => $daftarKegiatan,
        ]);
    }

    public function store(Request $request, $id)
    {
        $pengguna = $this->pastikanMahasiswa($request);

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

    /** Hanya menghapus favorit milik akun yang login (SKF-BR-10). */
    public function destroy(Request $request, $id)
    {
        $pengguna = $this->pastikanMahasiswa($request);

        $dihapus = Favorit::where('id_pengguna', $pengguna->id_pengguna)
            ->where('id_kegiatan', $id)
            ->delete();

        $pesan = $dihapus > 0
            ? 'Kegiatan dihapus dari favorit.'
            : 'Kegiatan tidak ada di favoritmu.';

        return back()->with('pesan_favorit', $pesan);
    }
}
