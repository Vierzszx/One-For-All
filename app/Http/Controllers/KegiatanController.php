<?php

namespace App\Http\Controllers;

use App\Http\Requests\KegiatanRequest;
use App\Models\Kegiatan;
use App\Models\Lembaga;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

class KegiatanController extends Controller
{
    /** Kegiatan milik lembaga admin yang login; kegiatan lembaga lain menghasilkan 404. */
    private function kegiatanMilikLembaga(Request $request, $id): Kegiatan
    {
        return Kegiatan::where('id_kegiatan', $id)
            ->where('id_lembaga', $request->user()->id_lembaga)
            ->firstOrFail();
    }

    public function index(Request $request)
    {
        $idLembaga = $request->user()->id_lembaga;
        $lembaga = Lembaga::find($idLembaga);

        $data = $request->validate([
            'q' => ['nullable', 'string', 'max:150'],
        ]);
        $pencarian = trim($data['q'] ?? '');
        $queryLembaga = Kegiatan::where('id_lembaga', $idLembaga);

        if ($pencarian !== '') {
            $kataKunci = strtr($pencarian, ['!' => '!!', '%' => '!%', '_' => '!_']);
            $queryLembaga->whereRaw("judul LIKE ? ESCAPE '!'", ['%' . $kataKunci . '%']);
        }

        return view('kegiatan.index', [
            'daftarKegiatan' => $queryLembaga->orderByDesc('created_at')->get(),
            'lembaga' => $lembaga,
            'pencarian' => $pencarian,
        ]);
    }

    /** SKF-F-17: riwayat kegiatan lembaga yang pernah terbit, dengan filter Aktif/Selesai/Nonaktif. */
    public function riwayat(Request $request)
    {
        $data = $request->validate([
            'status' => ['nullable', 'in:aktif,selesai,nonaktif'],
        ]);
        $status = $data['status'] ?? '';

        $query = Kegiatan::where('id_lembaga', $request->user()->id_lembaga)
            ->whereIn('status_publikasi', ['Terbit', 'Nonaktif']);

        match ($status) {
            'aktif' => $query->aktif(),
            'selesai' => $query->selesai(),
            'nonaktif' => $query->where('status_publikasi', 'Nonaktif'),
            default => null,
        };

        $daftarKegiatan = $query
            ->orderByDesc('waktu_terbit_pertama')
            ->orderByDesc('id_kegiatan')
            ->paginate(12)
            ->withQueryString();

        return view('kegiatan.riwayat', [
            'daftarKegiatan' => $daftarKegiatan,
            'lembaga' => Lembaga::find($request->user()->id_lembaga),
            'status' => $status,
        ]);
    }

    public function create()
    {
        return view('kegiatan.create');
    }

    public function store(KegiatanRequest $request)
    {
        $data = $request->validated();
        $lokasiPoster = null;

        try {
            $lokasiPoster = $request->file('poster')->store('poster', 'public');

            if ($lokasiPoster === false) {
                throw new \RuntimeException('Poster gagal disimpan.');
            }

            $kegiatan = new Kegiatan();

            // Lembaga selalu berasal dari sesi, bukan dari input browser (SKF-BR-02).
            $kegiatan->id_lembaga = $request->user()->id_lembaga;
            $kegiatan->judul = $data['judul'];
            $kegiatan->kategori = $data['kategori'];
            $kegiatan->deskripsi = $data['deskripsi'];
            $kegiatan->tanggal_pelaksanaan = Carbon::parse($data['tanggal_pelaksanaan']);
            $kegiatan->lokasi = $data['lokasi'];
            $kegiatan->batas_pendaftaran = Carbon::parse($data['batas_pendaftaran']);
            $kegiatan->tautan_pendaftaran = $data['tautan_pendaftaran'];
            $kegiatan->poster = $lokasiPoster;
            $kegiatan->biaya_pendaftaran = $data['biaya_pendaftaran'] ?? null;
            $kegiatan->status_publikasi = 'Draft';

            $kegiatan->save();
        } catch (\Throwable $error) {
            if ($lokasiPoster) {
                Storage::disk('public')->delete($lokasiPoster);
            }

            throw $error;
        }

        return redirect()
            ->route('kegiatan.index')
            ->with('sukses', 'Kegiatan berhasil disimpan sebagai Draft.');
    }

    public function edit(Request $request, $id)
    {
        return view('kegiatan.edit', [
            'kegiatan' => $this->kegiatanMilikLembaga($request, $id),
        ]);
    }

    public function update(KegiatanRequest $request, $id)
    {
        $kegiatan = $this->kegiatanMilikLembaga($request, $id);
        $data = $request->validated();

        $posterLama = $kegiatan->poster;
        $posterBaru = null;

        try {
            if ($request->hasFile('poster')) {
                $posterBaru = $request->file('poster')->store('poster', 'public');

                if ($posterBaru === false) {
                    throw new \RuntimeException('Poster baru gagal disimpan');
                }

                $kegiatan->poster = $posterBaru;
            }

            // Lembaga, status publikasi, dan waktu terbit pertama tidak berasal dari isian bebas.
            $kegiatan->judul = $data['judul'];
            $kegiatan->kategori = $data['kategori'];
            $kegiatan->deskripsi = $data['deskripsi'];
            $kegiatan->tanggal_pelaksanaan = Carbon::parse($data['tanggal_pelaksanaan']);
            $kegiatan->lokasi = $data['lokasi'];
            $kegiatan->batas_pendaftaran = Carbon::parse($data['batas_pendaftaran']);
            $kegiatan->tautan_pendaftaran = $data['tautan_pendaftaran'];
            $kegiatan->biaya_pendaftaran = $data['biaya_pendaftaran'] ?? null;

            $kegiatan->save();
        } catch (\Throwable $error) {
            if ($posterBaru) {
                Storage::disk('public')->delete($posterBaru);
            }

            throw $error;
        }

        // Poster lama dihapus setelah pembaruan database berhasil.
        if ($posterBaru && $posterLama) {
            Storage::disk('public')->delete($posterLama);
        }

        $pesan = 'Kegiatan berhasil diperbarui.';

        // Permintaan dari modal edit (fetch + Accept: application/json).
        if ($request->expectsJson()) {
            $request->session()->flash('sukses', $pesan);

            return response()->json([
                'message' => $pesan,
                'redirect' => route('kegiatan.index'),
            ]);
        }

        return redirect()
            ->route('kegiatan.index')
            ->with('sukses', $pesan);
    }

    /**
     * SKF-F-07 / SKF-BR-07: Draft dapat diterbitkan setelah
     * validasi yang sama dengan penyimpanan. Waktu terbit pertama dicatat
     * hanya saat pertama kali Terbit.
     */
    public function terbitkan(Request $request, $id)
    {
        $kegiatan = $this->kegiatanMilikLembaga($request, $id);

        if ($kegiatan->status_publikasi !== 'Draft') {
            return redirect()
                ->route('kegiatan.index')
                ->with('sukses', 'Hanya draf yang dapat diterbitkan.');
        }

        $galat = $kegiatan->galatSebelumTerbit();

        if ($galat !== []) {
            return redirect()
                ->route('kegiatan.index')
                ->with('error', 'Kegiatan belum dapat diterbitkan: ' . implode(' ', array_merge(...array_values($galat))));
        }

        Kegiatan::whereKey($kegiatan->getKey())
            ->where('id_lembaga', $request->user()->id_lembaga)
            ->where('status_publikasi', 'Draft')
            ->update([
                'status_publikasi' => 'Terbit',
                'waktu_terbit_pertama' => now(),
            ]);

        return redirect()
            ->route('kegiatan.index')
            ->with('sukses', 'Kegiatan berhasil diterbitkan.');
    }

    public function nonaktifkan(Request $request, $id)
    {
        $kegiatan = $this->kegiatanMilikLembaga($request, $id);

        if ($kegiatan->status_publikasi !== 'Terbit') {
            return redirect()
                ->route('kegiatan.index')
                ->with('sukses', 'Hanya kegiatan Terbit yang dapat dinonaktifkan.');
        }

        $kegiatan->status_publikasi = 'Nonaktif';
        $kegiatan->save();

        return redirect()
            ->route('kegiatan.index')
            ->with('sukses', 'Kegiatan berhasil dinonaktifkan.');
    }

}
