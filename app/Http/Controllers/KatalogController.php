<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Favorit;
use App\Models\Kegiatan;

class KatalogController extends Controller
{
    public function index(Request $request, ?string $id = null)
    {
        $data = $id === null ? $request->validate([
            'cari' => ['nullable', 'string', 'max:100'],
            'kategori' => ['nullable', 'string', 'max:255'],
            'lembaga' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', 'string', 'in:open,closed'],
        ], [
            'cari.string' => 'Kata pencarian harus berupa teks.',
            'cari.max' => 'Kata pencarian maksimal 100 karakter.',
        ]) : [];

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
            $query->where('kegiatan.kategori', $kategori);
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

        // Daftar lembaga mencakup seluruh lembaga yang punya kegiatan Terbit,
        // bukan hanya yang lolos filter, agar pilihan filter tidak menyusut.
        $daftarLembaga = Kegiatan::query()
            ->join('lembaga', 'kegiatan.id_lembaga', '=', 'lembaga.id_lembaga')
            ->where('kegiatan.status_publikasi', 'Terbit')
            ->distinct()
            ->orderBy('lembaga.nama_lembaga')
            ->pluck('lembaga.nama_lembaga')
            ->map(fn ($nama) => trim($nama))
            ->unique()
            ->values();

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
            ->paginate(6)
            ->withPath(route('katalog.index'))
            ->appends($data);

        $kegiatanModal = $daftarKegiatan->getCollection();
        if ($id !== null && ! $kegiatanModal->contains('id_kegiatan', $id)) {
            $detail = (clone $query)->reorder()->offset(0)->where('kegiatan.id_kegiatan', $id)->firstOrFail();
            $kegiatanModal = $kegiatanModal->concat([$detail]);
        }

        // ID kegiatan favorit milik mahasiswa yang login (untuk tombol favorit di popup detail).
        $pengguna = $request->user();
        $idFavorit = $pengguna && $pengguna->peran === 'Mahasiswa'
            ? Favorit::where('id_pengguna', $pengguna->id_pengguna)->pluck('id_kegiatan')->all()
            : [];

        return view('katalog.index', [
            'idFavorit' => $idFavorit,
            'kegiatanModal' => $kegiatanModal,
            'daftarKegiatan' => $daftarKegiatan,
            'cari' => $cari,
            'kategori' => $kategori,
            'daftarKategori' => $daftarKategori,
            'daftarLembaga' => $daftarLembaga,
            'lembaga' => $lembaga,
            'status' => $status,
        ]);
    }
}
