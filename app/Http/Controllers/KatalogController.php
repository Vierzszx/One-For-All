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
            'lembaga' => ['nullable', 'string', 'max:255'],
        ], [
            'cari.string' => 'Kata pencarian harus berupa teks.',
            'cari.max' => 'Kata pencarian maksimal 100 karakter.',
        ]);

        $cari = trim($data['cari'] ?? '');
        $kategori = trim($data['kategori'] ?? '');
        $lembaga = trim($data['lembaga'] ?? '');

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

        $daftarKategori = Kegiatan::where('status_publikasi', 'Terbit')
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori');

        $daftarKegiatan = $query
            ->orderByDesc('Kegiatan.created_at')
            ->get();

        $daftarLembaga = $daftarKegiatan
            ->pluck('nama_lembaga')
            ->map(fn ($nama) => trim($nama))
            ->unique()
            ->sort()
            ->values();

        return view('katalog.index', [
            'daftarLembaga' => $daftarLembaga,
            'daftarKegiatan' => $daftarKegiatan,
            'cari' => $cari,
            'kategori' => $kategori,
            'daftarKategori' => $daftarKategori,
            'lembaga' => $lembaga,
        ]);
    }

    public function show($id)
    {
        $kegiatan = Kegiatan::query()
            ->join('lembaga', 'kegiatan.id_lembaga', '=', 'lembaga.id_lembaga')
            ->select('kegiatan.*', 'lembaga.nama_lembaga')
            ->where('kegiatan.id_kegiatan', $id)
            ->where('kegiatan.status_publikasi', 'Terbit')
            ->firstOrFail();
    
        return view('katalog.show', [
            'kegiatan' => $kegiatan,
        ]);
    }
}
