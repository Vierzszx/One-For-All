<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfilRequest;
use Illuminate\Http\Request;

class ProfilController extends Controller
{
    /** SKF-F-19: tampilkan identitas akun milik pengguna yang login. */
    public function edit(Request $request)
    {
        $pengguna = $request->user();
        $pengguna->loadMissing('lembaga');

        return view('profil.edit', ['pengguna' => $pengguna]);
    }

    /** Hanya nama lengkap yang disimpan; NIM, email, peran, dan lembaga tidak berubah. */
    public function update(ProfilRequest $request)
    {
        $pengguna = $request->user();
        $pengguna->nama_lengkap = trim($request->validated()['nama_lengkap']);
        $pengguna->save();

        return redirect()
            ->route('profil.edit')
            ->with('sukses', 'Profil berhasil diperbarui.');
    }
}
