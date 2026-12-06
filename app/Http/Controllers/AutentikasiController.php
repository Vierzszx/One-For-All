<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AutentikasiController extends Controller
{
    public function tampilkanLogin()
    {
        return view('auth.login');
    }

    public function prosesLogin(Request $request)
    {
        $data = $request->validate([
            'identitas' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'identitas.required' => 'NIM atau email wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $identitas = trim($data['identitas']);

        if (filter_var($identitas, FILTER_VALIDATE_EMAIL)) {
            $kredensial = ['email' => $identitas, 'peran' => 'Admin Lembaga'];
        } else {
            $kredensial = ['nim' => $identitas, 'peran' => 'Mahasiswa'];
        }

        $kredensial['password'] = $data['password'];

        if (! Auth::attempt($kredensial)) {
            return back()
                ->withErrors(['identitas' => 'NIM/email atau kata sandi salah'])
                ->onlyInput('identitas');
        }

        $request->session()->regenerate();

        $pengguna = Auth::user();

        // Admin wajib punya afiliasi lembaga valid sebelum membuka dashboard (SKF-F-01).
        if ($pengguna->peran === 'Admin Lembaga') {
            if ($pengguna->id_lembaga === null) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()
                    ->route('login')
                    ->withErrors(['identitas' => 'Akun admin belum terhubung dengan lembaga.']);
            }

            return redirect()->route('admin.dashboard');
        }

        // Mahasiswa kembali ke halaman asal, atau ke katalog.
        return redirect()->intended(route('katalog.index'));
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('katalog.index');
    }
}
