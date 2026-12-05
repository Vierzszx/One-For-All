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

        return view('katalog.index', [
            'daftarKegiatan' => $daftarKegiatan,
            'cari' => $cari,
            'kategori' => $kategori,
            'daftarKategori' => $daftarKategori,
            'daftarLembaga' => $daftarLembaga,
            'lembaga' => $lembaga,
            'status' => $status,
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
