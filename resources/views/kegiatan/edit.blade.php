@extends('layouts.halaman')

@section('judul', 'Edit Kegiatan')
@section('subjudul', 'Perbarui informasi kegiatan lembagamu.')

@section('isi')
    @php
        $format = fn ($nilai) => \Illuminate\Support\Carbon::parse($nilai)->format('Y-m-d\TH:i');
    @endphp
    <div class="card" style="max-width:980px;margin:0 auto">
        @if ($errors->any())
            <div class="alert error" role="alert"><strong>Periksa kembali isian berikut:</strong><ul>@foreach ($errors->all() as $galat)<li>{{ $galat }}</li>@endforeach</ul></div>
        @endif

        <form method="POST" action="{{ route('kegiatan.update', ['id' => $kegiatan->id_kegiatan]) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-grid">
                <div class="field"><label for="judul">Judul kegiatan</label><input id="judul" name="judul" type="text" value="{{ old('judul', $kegiatan->judul) }}" maxlength="255" required></div>
                <div class="field"><label for="kategori">Kategori</label><input id="kategori" name="kategori" type="text" value="{{ old('kategori', $kegiatan->kategori) }}" maxlength="255" required></div>
                <div class="field span-2"><label for="deskripsi">Deskripsi</label><textarea id="deskripsi" name="deskripsi" rows="5" required>{{ old('deskripsi', $kegiatan->deskripsi) }}</textarea></div>
                <div class="field"><label for="tanggal_pelaksanaan">Waktu pelaksanaan</label><input id="tanggal_pelaksanaan" name="tanggal_pelaksanaan" type="datetime-local" value="{{ old('tanggal_pelaksanaan', $format($kegiatan->tanggal_pelaksanaan)) }}" required></div>
                <div class="field"><label for="lokasi">Lokasi</label><input id="lokasi" name="lokasi" type="text" value="{{ old('lokasi', $kegiatan->lokasi) }}" maxlength="255" required></div>
                <div class="field"><label for="batas_pendaftaran">Batas pendaftaran</label><input id="batas_pendaftaran" name="batas_pendaftaran" type="datetime-local" value="{{ old('batas_pendaftaran', $format($kegiatan->batas_pendaftaran)) }}" required><small>Harus sebelum waktu mulai.</small></div>
                <div class="field span-2"><label for="tautan_pendaftaran">Tautan pendaftaran</label><input id="tautan_pendaftaran" name="tautan_pendaftaran" type="url" value="{{ old('tautan_pendaftaran', $kegiatan->tautan_pendaftaran) }}" placeholder="https://" required></div>
                <div class="field"><label for="biaya_pendaftaran">Biaya pendaftaran (Rp)</label><input id="biaya_pendaftaran" name="biaya_pendaftaran" type="number" min="0" max="9999999999" step="1" value="{{ old('biaya_pendaftaran', $kegiatan->biaya_pendaftaran) }}"><small>Boleh kosong. Isi 0 untuk kegiatan gratis. Pembayaran lewat formulir eksternal.</small></div>
                <div class="field">
                    <label for="poster">Ganti poster</label>
                    <input id="poster" name="poster" type="file" accept=".jpg,.jpeg,.png" style="height:auto;padding:12px;background:#fff;border:1px dashed #c4cada">
                    <small>Kosongkan jika tetap memakai poster lama. JPG/PNG, maksimal 2 MB.</small>
                </div>
                <div class="field span-2"><label>Poster saat ini</label><img src="{{ asset('storage/' . $kegiatan->poster) }}" alt="Poster {{ $kegiatan->judul }}" style="width:200px;border-radius:14px"></div>
            </div>

            <div class="actions">
                <button class="btn" type="submit">Simpan Perubahan</button>
                <a class="btn ghost" href="{{ route('kegiatan.index') }}">Kembali ke Daftar Kegiatan</a>
            </div>
        </form>
    </div>
@endsection
