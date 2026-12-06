<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validasi bersama untuk tambah dan ubah kegiatan (SKF-BR-03, SKF-NF-06).
 * Otorisasi dilakukan oleh middleware PastikanAdminLembaga dan pemeriksaan
 * kepemilikan lembaga di controller.
 */
class KegiatanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $sedangMenambah = $this->isMethod('post');

        return [
            'judul' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'string', 'max:255'],
            'deskripsi' => ['required', 'string'],
            'lokasi' => ['required', 'string', 'max:255'],
            'tanggal_pelaksanaan' => ['required', 'date'],
            'batas_pendaftaran' => ['required', 'date', 'before:tanggal_pelaksanaan'],
            'tautan_pendaftaran' => ['required', 'url:http,https', 'max:2048'],
            'poster' => [
                $sedangMenambah ? 'required' : 'nullable',
                'image',
                'mimes:jpg,jpeg,png',
                'max:2048',
            ],
            'biaya_pendaftaran' => ['nullable', 'integer', 'min:0', 'max:9999999999'],
        ];
    }

    public function messages(): array
    {
        return self::pesan();
    }

    public function attributes(): array
    {
        return self::namaAtribut();
    }

    public static function pesan(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'string' => ':attribute harus berupa teks.',
            'max.string' => ':attribute maksimal :max karakter.',
            'date' => ':attribute harus berupa tanggal dan waktu yang valid.',
            'url' => ':attribute harus berupa tautan http:// atau https:// yang valid.',
            'integer' => ':attribute harus berupa bilangan bulat.',
            'numeric' => ':attribute harus berupa angka.',
            'uploaded' => ':attribute gagal diunggah. Pastikan ukuran file tidak melebihi 2 MB.',

            'batas_pendaftaran.before' => 'Batas pendaftaran harus sebelum waktu mulai kegiatan.',

            'biaya_pendaftaran.integer' => 'Biaya pendaftaran harus berupa bilangan bulat.',
            'biaya_pendaftaran.min' => 'Biaya pendaftaran tidak boleh negatif.',
            'biaya_pendaftaran.max' => 'Nominal biaya pendaftaran terlalu besar.',

            'poster.image' => 'Poster harus berupa gambar.',
            'poster.mimes' => 'Poster harus berformat JPG, JPEG, atau PNG.',
            'poster.max' => 'Ukuran poster maksimal 2 MB.',
        ];
    }

    public static function namaAtribut(): array
    {
        return [
            'judul' => 'Judul kegiatan',
            'kategori' => 'Kategori',
            'deskripsi' => 'Deskripsi',
            'lokasi' => 'Lokasi',
            'tanggal_pelaksanaan' => 'Waktu mulai',
            'batas_pendaftaran' => 'Batas pendaftaran',
            'tautan_pendaftaran' => 'Tautan pendaftaran',
            'poster' => 'Poster',
            'biaya_pendaftaran' => 'Biaya pendaftaran',
        ];
    }
}
