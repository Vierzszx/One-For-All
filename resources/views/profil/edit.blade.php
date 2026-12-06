@extends('layouts.halaman')

@section('judul', 'Profil Saya')
@section('subjudul', 'Lihat identitas akunmu dan perbarui nama lengkap.')

@section('isi')
    <div class="card" style="max-width:640px">
        @if ($errors->any())
            <div class="alert error" role="alert"><strong>Periksa kembali isian berikut:</strong><ul>@foreach ($errors->all() as $galat)<li>{{ $galat }}</li>@endforeach</ul></div>
        @endif

        <form method="POST" action="{{ route('profil.update') }}">
            @csrf
            @method('PUT')

            <div class="field">
                <label for="nama_lengkap">Nama lengkap</label>
                <input id="nama_lengkap" name="nama_lengkap" type="text" maxlength="100" value="{{ old('nama_lengkap', $pengguna->nama_lengkap) }}" required>
            </div>

            <div class="field">
                <label for="peran">Peran</label>
                <input id="peran" type="text" value="{{ $pengguna->peran }}" readonly tabindex="-1">
            </div>

            @if ($pengguna->peran === 'Mahasiswa')
                <div class="field">
                    <label for="nim">NIM</label>
                    <input id="nim" type="text" value="{{ $pengguna->nim }}" readonly tabindex="-1">
                    <small>NIM tidak dapat diubah dari profil.</small>
                </div>
            @else
                <div class="field">
                    <label for="email">Email login</label>
                    <input id="email" type="text" value="{{ $pengguna->email }}" readonly tabindex="-1">
                </div>
                <div class="field">
                    <label for="lembaga">Lembaga</label>
                    <input id="lembaga" type="text" value="{{ $pengguna->lembaga->nama_lembaga ?? '-' }}" readonly tabindex="-1">
                    <small>Email dan afiliasi lembaga tidak dapat diubah dari profil.</small>
                </div>
            @endif

            <button class="btn" type="submit">Simpan Perubahan</button>
        </form>
    </div>
@endsection
