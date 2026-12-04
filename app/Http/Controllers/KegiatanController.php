<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use App\Models\Kegiatan;

class KegiatanController extends Controller
{
    public function index(Request $request) 
    {
        $idLembaga = $request->user()->id_lembaga;
        $lembaga = DB::table('lembaga')
            ->where('id_lembaga', $idLembaga)
            ->first();

        $queryLembaga = Kegiatan::where('id_lembaga', $idLembaga);

        $daftarKegiatan = (clone $queryLembaga)
            ->orderByDesc('created_at')
            ->get();
        $totalKegiatan = (clone $queryLembaga)->count();
        $jumlahDraft = (clone $queryLembaga)
            ->where('status_publikasi', 'Draft')
            ->count();

        return view('kegiatan.index', [
            'daftarKegiatan' => $daftarKegiatan,
            'lembaga' => $lembaga,
            'totalKegiatan' => $totalKegiatan,
            'jumlahDraft' => $jumlahDraft,
        ]);
    }

    public function create()
    {
        return view('kegiatan.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'string', 'max:255'],
            'deskripsi' => ['required', 'string'],
            'tanggal_pelaksanaan' => ['required', 'date'],
            'lokasi' => ['required', 'string', 'max:255'],
            'batas_pendaftaran' => [
                'required',
                'date',
                'before_or_equal:tanggal_pelaksanaan',
            ],
            'tautan_pendaftaran' => ['required', 'url:http,https'],
            'poster' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png',
                'max:2048',
            ],
                'biaya_pendaftaran' => [
                'nullable',
                'integer',
                'min:0',
                'max:999999999999',
            ],

            'nomor_rekening' => ['nullable', 'string', 'max:100'],

            'qris' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png',
                'max:2048',
            ],
        ]);

        $lokasiPoster = null;
        $lokasiQris = null;

        try {
            $lokasiPoster = $request->file('poster')
                ->store('poster', 'public');

            if ($lokasiPoster === false) {
                throw new \RuntimeException('Poster gagal disimpan.');
            }

            // QRIS hanya disimpan jika pengguna mengunggahnya.
            if ($request->hasFile('qris')) {
                $lokasiQris = $request->file('qris')
                    ->store('qris', 'public');

                if ($lokasiQris === false) {
                    throw new \RuntimeException('Gambar QRIS gagal disimpan.');
                }
            }

        // menyimpan data kegiatan baru
        $kegiatan = new Kegiatan();

        $kegiatan->id_lembaga = $request->user()->id_lembaga;
        $kegiatan->judul = $data['judul'];
        $kegiatan->kategori = $data['kategori'];
        $kegiatan->deskripsi = $data['deskripsi'];

        $kegiatan->tanggal_pelaksanaan = Carbon::parse(
            $data['tanggal_pelaksanaan']
        );

        $kegiatan->lokasi = $data['lokasi'];

        $kegiatan->batas_pendaftaran = Carbon::parse(
            $data['batas_pendaftaran']
        );

        $kegiatan->tautan_pendaftaran = $data['tautan_pendaftaran'];
        $kegiatan->poster = $lokasiPoster;
        $kegiatan->biaya_pendaftaran = $data['biaya_pendaftaran'] ?? null;
        $kegiatan->nomor_rekening = $data['nomor_rekening'] ?? null;
        $kegiatan->qris = $lokasiQris;
        $kegiatan->status_publikasi = 'Draft';

        $kegiatan->save();
        } catch (\Throwable $error) {
            // Membersihkan file jika proses penyimpanan gagal.
            if ($lokasiPoster) {
                Storage::disk('public')->delete($lokasiPoster);
            }
    
            if ($lokasiQris) {
                Storage::disk('public')->delete($lokasiQris);
            }
    
            throw $error;
        }
    
        return redirect()
            ->route('kegiatan.index')
            ->with('sukses', 'Kegiatan berhasil disimpan sebagai Draft.');
    }

    public function edit(Request $request, $id)
    {
        $kegiatan = Kegiatan::where('id_kegiatan', $id)
            ->where('id_lembaga', $request->user()->id_lembaga)
            ->firstOrFail();

        return view('kegiatan.edit', [
            'kegiatan' => $kegiatan,
        ]);
    }

    public function update(Request $request, $id)
    {
        $kegiatan = Kegiatan::where('id_kegiatan', $id)
            ->where('id_lembaga', $request->user()->id_lembaga)
            ->firstOrFail();

        $data = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'string', 'max:255'],
            'deskripsi' => ['required', 'string'],
            'tanggal_pelaksanaan' => ['required', 'date'],
            'lokasi' => ['required', 'string', 'max:255'],

            'batas_pendaftaran' => [
                'required',
                'date',
                'before_or_equal:tanggal_pelaksanaan',
            ],

            'tautan_pendaftaran' => ['required', 'url:http,https'],

            'poster' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png',
                'max:2048',
            ],

            'biaya_pendaftaran' => [
                'nullable',
                'integer',
                'min:0',
                'max:9999999999999',
            ],

            'nomor_rekening' => ['nullable', 'string', 'max:100'],

            'qris' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png',
                'max:2048',
            ],
        ], [
            // Pesan umum per aturan (bahasa Indonesia, karena APP_LOCALE=en dan tidak ada folder lang/).
            'required' => ':attribute wajib diisi.',
            'string' => ':attribute harus berupa teks.',
            'max.string' => ':attribute maksimal :max karakter.',
            'date' => ':attribute harus berupa tanggal dan waktu yang valid.',
            'url' => ':attribute harus berupa tautan http:// atau https:// yang valid.',
            'integer' => ':attribute harus berupa bilangan bulat.',
            'uploaded' => ':attribute gagal diunggah. Pastikan ukuran file tidak melebihi 2 MB.',

            'batas_pendaftaran.before_or_equal' => 'Batas pendaftaran tidak boleh melewati waktu pelaksanaan.',

            'biaya_pendaftaran.integer' => 'Biaya pendaftaran harus berupa bilangan bulat.',

            'biaya_pendaftaran.min' => 'Biaya pendaftaran tidak boleh negatif.',

            'biaya_pendaftaran.max' => 'Nominal biaya pendaftaran terlalu besar.',

            'poster.image' => 'Poster harus berupa gambar.',
            'poster.mimes' => 'Poster harus berformat JPG, JPEG, atau PNG.',
            'poster.max' => 'Ukuran poster maksimal 2 MB.',

            'qris.image' => 'QRIS harus berupa gambar.',
            'qris.mimes' => 'QRIS harus berformat JPG, JPEG, atau PNG.',
            'qris.max' => 'Ukuran gambar QRIS maksimal 2 MB.',
        ], [
            'judul' => 'Judul kegiatan',
            'kategori' => 'Kategori',
            'deskripsi' => 'Deskripsi',
            'tanggal_pelaksanaan' => 'Tanggal pelaksanaan',
            'lokasi' => 'Lokasi',
            'batas_pendaftaran' => 'Batas pendaftaran',
            'tautan_pendaftaran' => 'Tautan pendaftaran',
            'poster' => 'Poster',
            'biaya_pendaftaran' => 'Biaya pendaftaran',
            'nomor_rekening' => 'Nomor rekening',
            'qris' => 'Gambar QRIS',
        ]);

        // menyimpan jalur gambar lama sebelum ada perubahan
        $posterLama = $kegiatan->poster;
        $qrisLama = $kegiatan->qris;

        $posterBaru = null;
        $qrisBaru = null;

        try {
            if ($request->hasFile('poster')) {
                $posterBaru = $request->file('poster')
                    ->store('poster', 'public');

                if ($posterBaru === false) {
                    throw new \RuntimeException('Poster baru gagal disimpan');
                }

                $kegiatan->poster = $posterBaru;
            }

            if ($request->hasFile('qris')) {
                $qrisBaru = $request->file('qris')
                    ->store('qris', 'public');

                if ($qrisBaru === false) {
                    throw new \RuntimeException('QRIS baru gagal disimpan');
                }

                $kegiatan->qris = $qrisBaru;
            }

            $kegiatan->judul = $data['judul'];
            $kegiatan->kategori = $data['kategori'];
            $kegiatan->deskripsi = $data['deskripsi'];

            $kegiatan->tanggal_pelaksanaan = Carbon::parse($data['tanggal_pelaksanaan']);
            $kegiatan->lokasi = $data['lokasi'];
            $kegiatan->batas_pendaftaran = Carbon::parse($data['batas_pendaftaran']);

            $kegiatan->tautan_pendaftaran = $data['tautan_pendaftaran'];
            $kegiatan->biaya_pendaftaran = $data['biaya_pendaftaran'] ?? null;
            $kegiatan->nomor_rekening = $data['nomor_rekening'] ?? null;

            $kegiatan->save();
        } catch (\Throwable $error){
            // jika gagal, hapus hanya gambar baru
            if ($posterBaru) {
                Storage::disk('public')->delete($posterBaru);
            }

            if ($qrisBaru) {
                Storage::disk('public')->delete($qrisBaru);
            }

            throw $error;
        }

        // gambar lama dihapus setelah pembaruan database berhasil
        if ($posterBaru && $posterLama) {
            Storage::disk('public')->delete($posterLama);
        }

        if ($qrisBaru && $qrisLama) {
            Storage::disk('public')->delete($qrisLama);
        }

        $pesan = 'Kegiatan berhasil diperbarui.';

        // Permintaan dari modal edit (fetch + Accept: application/json).
        // Jangan mengembalikan redirect: fetch akan mengikutinya, halaman daftar
        // dirender di balik layar, dan flash 'sukses' habis terbaca di sana
        // sebelum browser sempat memuat halaman yang dilihat admin.
        if ($request->expectsJson()) {
            // Flash tetap tersimpan untuk satu request berikutnya,
            // yaitu saat JS membuka halaman daftar.
            $request->session()->flash('sukses', $pesan);

            return response()->json([
                'message' => $pesan,
                'redirect' => route('kegiatan.index'),
            ]);
        }

        // Form biasa (halaman edit mandiri) tetap memakai redirect.
        return redirect()
            ->route('kegiatan.index')
            ->with('sukses', $pesan);
    }

    public function terbitkan(Request $request, $id)
    {
        // Mencari kegiatan milik lembaga admin yang sedang login.
        $kegiatan = Kegiatan::where('id_kegiatan', $id)
            ->where('id_lembaga', $request->user()->id_lembaga)
            ->firstOrFail();

        // Hanya kegiatan Draft yang dapat diterbitkan melalui tombol ini.
        if ($kegiatan->status_publikasi !== 'Draft') {
            return redirect()
                ->route('kegiatan.index')
                ->with('sukses', 'Kegiatan ini sudah bukan berstatus Draft.');
        }

        $kegiatan->status_publikasi = 'Terbit';
        $kegiatan->save();

        return redirect()
            ->route('kegiatan.index')
            ->with('sukses', 'Kegiatan berhasil diterbitkan.');
    }

    public function nonaktifkan(Request $request, $id)
    {
        $kegiatan = Kegiatan::where('id_kegiatan', $id)
            ->where('id_lembaga', $request->user()->id_lembaga)
            ->firstOrFail();
    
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