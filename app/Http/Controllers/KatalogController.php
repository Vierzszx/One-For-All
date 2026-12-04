<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kegiatan;

class KatalogController extends Controller
{
    public function index(Request $request)
    {
        $data = $request->validate([
            'cari' => ['nullable', 'string', 'max:100'],
            'kategori' => ['nullable', 'string', 'max:255'],
        ], [
            'cari.string' => 'Kata pencarian harus berupa teks.',
            'cari.max' => 'Kata pencarian maksimal 100 karakter.',
        ]);

        $cari = trim($data['cari'] ?? '');
        $kategori = trim($data['kategori'] ?? '');

        $query = Kegiatan::where('status_publikasi', 'Terbit');

        if ($cari !== '') {
            $query->where('judul', 'like', '%' . $cari . '%');
        }

        if ($kategori !== '') {
            $query->where('kategori', $kategori);
        }

        $daftarKategori = Kegiatan::where('status_publikasi', 'Terbit')
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori');

        $daftarKegiatan = $query
            ->orderByDesc('created_at')
            ->get();

        return view('katalog.index', [
            'daftarKegiatan' => $daftarKegiatan,
            'cari' => $cari,
            'kategori' => $kategori,
            'daftarKategori' => $daftarKategori,
        ]);
    }

    public function show($id)
    {
        $kegiatan = Kegiatan::where('id_kegiatan', $id)
            ->where('status_publikasi', 'Terbit')
            ->firstOrFail();
    
        return view('katalog.show', [
            'kegiatan' => $kegiatan,
        ]);
    }
}
