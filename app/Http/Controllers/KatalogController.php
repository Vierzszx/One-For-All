<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kegiatan;
use Illuminate\Support\Facades\DB;

class KatalogController extends Controller
{
    public function index(Request $request)
    {
        $data = $request->validate([
            'cari' => ['nullable', 'string', 'max:100'],
            'kategori' => ['nullable', 'string', 'max:255'],
            'lembaga' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', 'string', 'in:open,closed'],
        ], [
            'cari.string' => 'Kata pencarian harus berupa teks.',
            'cari.max' => 'Kata pencarian maksimal 100 karakter.',
        ]);

        $cari = trim($data['cari'] ?? '');
        $kategori = trim($data['kategori'] ?? '');
        $lembaga = trim($data['lembaga'] ?? '');
        $status = $data['status'] ?? '';

        $query = Kegiatan::query()
            ->join('lembaga', 'kegiatan.id_lembaga', '=', 'lembaga.id_lembaga')
            ->select('kegiatan.*', 'lembaga.nama_lembaga')
            ->where('kegiatan.status_publikasi', 'Terbit');

        if ($cari !== '') {
            $kataKunci = '%' . $cari . '%';
        
            $query->where(function ($pencarian) use ($kataKunci) {
                $pencarian->where('kegiatan.judul', 'like', $kataKunci)
                    ->orWhere('lembaga.nama_lembaga', 'like', $kataKunci);
            });
        }
        
        if ($kategori !== '') {
            $query->where('kategori', $kategori);
        }

        if ($lembaga !== '') {
            $query->where('lembaga.nama_lembaga', $lembaga);
        }

        if ($status === 'open') {
            $query->where('kegiatan.batas_pendaftaran', '>=', now());
        } elseif ($status === 'closed') {
            $query->where('kegiatan.batas_pendaftaran', '<', now());
        }

        $daftarKategori = Kegiatan::where('status_publikasi', 'Terbit')
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori');

        $sekarang = now();

        $daftarKegiatan = $query
            ->orderByRaw(
                'CASE WHEN kegiatan.tanggal_pelaksanaan >= ? THEN 0 ELSE 1 END',
                [$sekarang]
            )
            ->orderByRaw(
                'CASE WHEN kegiatan.tanggal_pelaksanaan >= ? THEN kegiatan.tanggal_pelaksanaan END ASC',
                [$sekarang]
            )
            ->orderByDesc('kegiatan.tanggal_pelaksanaan')
            ->orderBy('kegiatan.id_kegiatan')
            ->get();

        $daftarLembaga = $daftarKegiatan
            ->pluck('nama_lembaga')
            ->map(fn ($nama) => trim($nama))
            ->unique()
            ->sort()
            ->values();

        $favoritIds = [];
        if ($request->user()?->peran === 'Mahasiswa') {
            $favoritIds = \Illuminate\Support\Facades\DB::table('favorit_kegiatan')
                ->where('id_pengguna', $request->user()->id_pengguna)
                ->pluck('id_kegiatan')
                ->map(fn ($id) => (int) $id)
                ->all();
        }

        return view('katalog.index', [
            'daftarKegiatan' => $daftarKegiatan,
            'cari' => $cari,
            'kategori' => $kategori,
            'daftarKategori' => $daftarKategori,
            'daftarLembaga' => $daftarLembaga,
            'lembaga' => $lembaga,
            'status' => $status,
            'favoritIds' => $favoritIds,
        ]);
    }

    public function simpanFavorit(Request $request, $id)
    {
        abort_unless($request->user()->peran === 'Mahasiswa', 403);

        $kegiatan = Kegiatan::where('id_kegiatan', $id)
            ->where('status_publikasi', 'Terbit')
            ->firstOrFail();

        DB::table('favorit_kegiatan')->insertOrIgnore([
            'id_pengguna' => $request->user()->id_pengguna,
            'id_kegiatan' => $kegiatan->id_kegiatan,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('sukses', 'Kegiatan ditambahkan ke Favorit.');
    }

    public function hapusFavorit(Request $request, $id)
    {
        abort_unless($request->user()->peran === 'Mahasiswa', 403);

        DB::table('favorit_kegiatan')
            ->where('id_pengguna', $request->user()->id_pengguna)
            ->where('id_kegiatan', $id)
            ->delete();

        return back()->with('sukses', 'Kegiatan dihapus dari Favorit.');
    }
}
