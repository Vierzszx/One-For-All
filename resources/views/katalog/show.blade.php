<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $kegiatan->judul }} | SatuTitik</title>
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *{box-sizing:border-box}body{margin:0;background:#f7f8fc;color:#171a35;font-family:'DM Sans',sans-serif}a{color:inherit;text-decoration:none}.topbar{height:76px;background:#fff;display:flex;align-items:center;padding:0 clamp(18px,4vw,56px);box-shadow:0 1px 0 #e8e8ed}.brand{display:flex;align-items:center;gap:11px;font-size:24px;font-weight:800}.brand img{width:40px;height:40px;object-fit:contain}.back{margin-left:auto;color:#4146a3;font-weight:700}.wrap{max-width:1050px;margin:34px auto;padding:0 20px}.panel{overflow:hidden;background:#fff;border-radius:24px;box-shadow:0 12px 34px #171a3520}.title{padding:24px 30px 18px;border-bottom:1px solid #e3e4e9}.title h1{font-size:clamp(24px,3vw,36px);line-height:1.2;margin:0;color:#111}.content{padding:22px 30px 30px}.poster{height:clamp(220px,36vw,390px);position:relative;overflow:hidden;border-radius:18px;background:#d9d9d9;margin-bottom:18px}.poster img{width:100%;height:100%;object-fit:cover;display:block}.tag{position:absolute;top:14px;left:14px;padding:9px 16px;border-radius:10px;background:#4146a3;color:#fff;font-size:13px;font-weight:700}.fee{background:#e4eaf3;border-radius:18px;padding:14px 20px;display:flex;align-items:center;justify-content:space-between;gap:14px;margin-bottom:20px}.fee-label{display:block;color:#091c86;font-weight:700}.fee strong{display:block;margin-top:2px;color:#f4511e;font-size:25px}.status{background:#4146a3;color:#fff;border-radius:10px;padding:11px 15px;font-weight:700;white-space:nowrap}.status.closed{background:#707586}.section-title{margin:20px 0 10px;font-size:18px;color:#454953}.period{border-top:1px solid #aaa;padding-top:8px}.row{display:flex;justify-content:space-between;gap:18px;padding:8px 0;color:#777d8e;font-size:14px}.row strong{text-align:right;color:#111;font-size:16px}.deadline strong{color:#f4511e}.description{white-space:pre-line;background:#dedede;border-radius:12px;padding:18px 20px;min-height:100px;color:#171717;line-height:1.55}.extras{display:flex;flex-wrap:wrap;gap:8px 22px;color:#555d71;font-size:14px;margin-top:16px}.actions{display:flex;align-items:center;justify-content:flex-end;flex-wrap:wrap;gap:12px;margin-top:22px}.primary,.secondary,.favorite{min-height:46px;padding:0 18px;border:0;border-radius:10px;display:inline-flex;align-items:center;justify-content:center;font-weight:700;cursor:pointer}.primary{background:#f4511e;color:white}.primary:hover{background:#dc4014}.secondary{background:#fff0e9;color:#d94316}.favorite{background:#4146a3;color:#fff}.flash{padding:12px 16px;border-radius:10px;background:#fff0e9;color:#b33411;margin-bottom:16px}@media(max-width:600px){.topbar{height:68px;padding:0 16px}.brand{font-size:21px}.brand img{width:34px;height:34px}.wrap{margin:18px auto;padding:0 12px}.panel{border-radius:18px}.title{padding:20px 18px 15px}.content{padding:16px 18px 22px}.fee{align-items:flex-start;flex-direction:column}.row{font-size:12px}.row strong{font-size:14px}.actions{justify-content:stretch}.actions>*{flex:1}}
    </style>
</head>
<body>
    <header class="topbar"><a class="brand" href="{{ route('katalog.index') }}"><img src="{{ asset('assets/auth/student-imgVector5.svg') }}" alt=""><span>SatuTitik.</span></a><a class="back" href="{{ route('katalog.index') }}">← Kembali ke Katalog</a></header>
    <main class="wrap">
        @if (session('gagal'))<p class="flash" role="alert">{{ session('gagal') }}</p>@endif
        @php($deadline = $kegiatan->batas_pendaftaran ? \Illuminate\Support\Carbon::parse($kegiatan->batas_pendaftaran) : null)
        @php($mulai = $kegiatan->tanggal_pelaksanaan ? \Illuminate\Support\Carbon::parse($kegiatan->tanggal_pelaksanaan) : null)
        @php($pendaftaranTerbuka = $deadline && now()->lte($deadline))
        <article class="panel">
            <header class="title"><h1>{{ $kegiatan->judul }}</h1></header>
            <div class="content">
                <div class="poster">@if($kegiatan->poster)<img src="{{ asset('storage/' . $kegiatan->poster) }}" alt="Poster {{ $kegiatan->judul }}">@endif<span class="tag">{{ $kegiatan->kategori }}</span></div>
                <div class="fee"><div><span class="fee-label">Biaya Registrasi</span><strong>@if($kegiatan->biaya_pendaftaran === null)Belum dicantumkan @elseif($kegiatan->biaya_pendaftaran == 0)Gratis @else Rp {{ number_format($kegiatan->biaya_pendaftaran, 0, ',', '.') }} @endif</strong></div><span class="status {{ $pendaftaranTerbuka ? '' : 'closed' }}">{{ $pendaftaranTerbuka ? 'Pendaftaran dibuka' : 'Pendaftaran ditutup' }}</span></div>
                <h2 class="section-title">Periode Pendaftaran</h2>
                <div class="period"><div class="row"><span>Tanggal Pelaksanaan:</span><strong>{{ $mulai ? $mulai->translatedFormat('d F Y, H:i') : 'Belum ditentukan' }}</strong></div><div class="row deadline"><span>Batas Akhir (Deadline):</span><strong>{{ $deadline ? $deadline->translatedFormat('d F Y, H:i') : 'Belum ditentukan' }}</strong></div></div>
                <h2 class="section-title">Deskripsi &amp; Informasi Kegiatan</h2><div class="description">{{ $kegiatan->deskripsi }}</div>
                <div class="extras"><span>Penyelenggara: <strong>{{ $kegiatan->nama_lembaga }}</strong></span><span>Lokasi: <strong>{{ $kegiatan->lokasi }}</strong></span></div>
                @if ($kegiatan->nomor_rekening)<p>Nomor rekening: {{ $kegiatan->nomor_rekening }}</p>@endif
                @if ($kegiatan->qris)<p>QRIS pembayaran:</p><img src="{{ asset('storage/' . $kegiatan->qris) }}" alt="QRIS pembayaran {{ $kegiatan->judul }}" style="width:min(220px,100%);height:auto">@endif
                <div class="actions">
                    @if (auth()->check() && auth()->user()->peran === 'Mahasiswa')
                        <form method="POST" action="{{ $favorit ? route('katalog.favorit.hapus', ['id' => $kegiatan->id_kegiatan]) : route('katalog.favorit.simpan', ['id' => $kegiatan->id_kegiatan]) }}">@csrf @if($favorit) @method('DELETE') @endif<button class="favorite" type="submit">{{ $favorit ? 'Unfavorit' : 'Favorit' }}</button></form>
                    @endif
                    @if ($pendaftaranTerbuka)<a class="primary" href="{{ route('pendaftaran.buka', ['id' => $kegiatan->id_kegiatan]) }}">Daftar Sekarang</a>@else<span class="secondary" aria-disabled="true">Pendaftaran ditutup</span>@endif
                </div>
            </div>
        </article>
    </main>
</body>
</html>
