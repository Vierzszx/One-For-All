<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Mahasiswa | SatuTitik</title>
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
         *{box-sizing:border-box}body{margin:0;background:#f7f8fc;color:#171a35;font-family:'DM Sans',sans-serif}a{color:inherit;text-decoration:none}button{font:inherit}.topbar{height:78px;background:#fff;display:flex;align-items:center;padding:0 clamp(18px,4vw,56px);box-shadow:0 1px 0 #e8e8ed}.brand{display:flex;align-items:center;gap:11px;font-size:24px;font-weight:800;letter-spacing:-.7px}.brand img{width:40px;height:40px;object-fit:contain}.account{display:flex;align-items:center;gap:12px;margin-left:auto}.avatar,.logout{width:40px;height:40px;border-radius:50%;display:grid;place-items:center;background:#ededf0;color:#1b1d38}.avatar svg,.logout svg{width:19px;height:19px}.account-copy{display:flex;flex-direction:column;line-height:1.25;min-width:150px}.account-copy strong{font-size:13px}.account-copy span{font-size:12px;color:#666b80}.logout-form{margin:0}.logout{border:0;border-radius:14px;cursor:pointer;transition:.18s}.logout:hover{background:#ceced0;color:#4146a3}.hero{padding:42px max(5vw,24px);background:linear-gradient(112deg,#131629,#343c70);color:#fff}.hero-inner{max-width:1320px;margin:auto}.hero h1{margin:0 0 10px;font-size:clamp(34px,5vw,58px);line-height:1.08;letter-spacing:-1.8px}.hero p{margin:0;color:#eff0f8;font-size:17px}.hero a{display:inline-block;margin-top:22px;padding:12px 18px;border-radius:10px;background:#f4511e;color:#fff;font-weight:700}.main{max-width:1320px;margin:auto;padding:34px 24px 70px}.section{margin-bottom:38px}.section-head{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:16px}.section h2{font-size:22px;margin:0}.muted{color:#777d8e;font-size:13px}.favorites{display:grid;grid-template-columns:repeat(auto-fill,minmax(min(100%,270px),1fr));gap:20px}.favorite-card{overflow:hidden;background:#fff;border-radius:18px;box-shadow:0 8px 22px #1b1d3818}.favorite-card img,.poster-empty{display:block;width:100%;height:190px;object-fit:cover;background:#dedfe4}.poster-empty{display:grid;place-items:center;color:#74798a}.favorite-body{padding:16px}.favorite-org{font-size:12px;color:#666b80;margin:0 0 6px}.favorite-title{font-size:17px;line-height:1.35;margin:0 0 14px}.favorite-actions{display:flex;align-items:center;justify-content:space-between;gap:10px}.detail-link,.remove-button{border:0;border-radius:9px;padding:10px 12px;font-size:12px;font-weight:700}.detail-link{background:#4146a3;color:#fff}.remove-button{background:#fff0e9;color:#d94316;cursor:pointer}.history{background:#fff;border:1px solid #eaebf0;border-radius:16px;overflow:hidden}.history-row{padding:16px 18px;border-bottom:1px solid #eaebf0;display:flex;justify-content:space-between;gap:20px}.history-row:last-child{border-bottom:0}.history-row strong{display:block;margin-bottom:4px}.history-time{text-align:right;color:#666b80;font-size:13px;white-space:nowrap}.empty{background:#fff;border:1px dashed #c8cad4;border-radius:16px;padding:26px;text-align:center;color:#666b80}.empty p{margin:0 0 12px}.empty a{font-weight:700;color:#4146a3;text-decoration:underline}.flash{max-width:1320px;margin:18px auto 0;padding:12px 18px;border-radius:10px;background:#eaf7ee;color:#176b31;font-weight:700}@media(max-width:620px){.topbar{height:70px;padding:0 16px}.brand{font-size:21px}.brand img{width:34px;height:34px}.account-copy{min-width:0}.account-copy strong{max-width:130px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}.avatar{display:none}.hero{padding:34px 20px}.main{padding:26px 16px 50px}.history-row{display:block}.history-time{text-align:left;margin-top:6px;white-space:normal}}
    </style>
    <style>
        .favorite-details{display:grid;gap:8px;margin:12px 0 18px;color:#454953;font-size:13px}.favorite-details p{margin:0;line-height:1.4}.favorite-footer{display:flex;align-items:flex-end;justify-content:space-between;gap:10px;border-top:1px solid #ececf1;padding-top:12px}.favorite-footer span,.favorite-footer strong{display:block}.favorite-footer span{font-size:11px;color:#666b80;font-weight:600}.favorite-footer strong{font-size:14px;color:#171a35;margin-top:3px}.remove-button{background:#fff0e9;color:#d94316;cursor:pointer}.remove-button:hover{background:#f4511e;color:#fff}.catalog-link{display:inline-flex;align-items:center;justify-content:center;padding:11px 18px;border-radius:12px;background:#f0f1fa;color:#4146a3;font-size:14px;font-weight:700;white-space:nowrap;transition:background-color .18s ease,color .18s ease,transform .18s ease}.catalog-link:hover{background:#4146a3;color:#fff}.catalog-link:active{transform:scale(.97)}.catalog-link:focus-visible{outline:2px solid #777ce0;outline-offset:3px}
    </style>
    <style>
        .topbar{height:80px;padding:0 clamp(18px,3vw,44px);gap:28px}
        .brand{gap:12px;font-size:25px;letter-spacing:-1px;white-space:nowrap}
        .brand img{width:40px;height:40px;flex:none}
        .account{gap:12px}
        .account-copy{min-width:150px;line-height:1.25}
        .account-copy strong{font-size:13px}
        .account-copy span{font-size:12px;color:#666b80}
        .avatar,.logout{width:42px;height:42px}
        .avatar svg,.logout svg{width:20px;height:20px}
        .logout{border-radius:50%;background:#ededf1}
        .logout:hover{background:#dedfe6;color:#4146a3}
        .catalog-link{min-height:42px;padding:0 18px;background:#f4511e;color:#fff}
        .catalog-link:hover{background:#f4511e;color:#fff;box-shadow:0 4px 10px rgba(244,81,30,.22)}
        @media(max-width:800px){.topbar{height:auto;min-height:72px;padding:14px 20px;gap:15px}.brand{font-size:22px}.account-copy{min-width:0}.avatar{display:none}}
        @media(max-width:620px){.topbar{min-height:70px;padding:12px 16px}.account-copy strong{max-width:130px;font-size:13px}.account-copy span{display:none}}
    </style>
    <link rel="stylesheet" href="{{ asset('css/user-header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/favorite-details.css') }}">
    <style>html{scrollbar-width:none;-ms-overflow-style:none}html::-webkit-scrollbar{display:none;width:0;height:0}</style>
</head>
<body>
    @include('partials.user-header', ['headerLinkLabel' => 'Jelajahi Katalog', 'headerLinkUrl' => route('katalog.index'), 'headerLinkTone' => 'user-header-link--orange'])
    <section class="hero"><div class="hero-inner"><h1>Halo, {{ auth()->user()->nama_lengkap }}!</h1><p>Temukan kegiatan kampus dan simpan yang ingin kamu ikuti.</p></div></section>
    @if (session('sukses'))<p class="flash" role="status">{{ session('sukses') }}</p>@endif
    <main class="main">
        <section class="section" aria-labelledby="favorites-title">
            <div class="section-head"><h2 id="favorites-title">Kegiatan Favorit</h2><span class="muted">{{ $kegiatanFavorit->count() }} kegiatan</span></div>
            @if ($kegiatanFavorit->isEmpty())
                <div class="empty"><p>Belum ada kegiatan yang disimpan.</p><a href="{{ route('katalog.index') }}">Jelajahi Katalog</a></div>
            @else
                <div class="favorites">
                    @foreach ($kegiatanFavorit as $kegiatan)
                        <article class="favorite-card">
                            @if ($kegiatan->poster)<img src="{{ asset('storage/' . $kegiatan->poster) }}" alt="Poster {{ $kegiatan->judul }}" loading="lazy">@else<div class="poster-empty">Poster belum tersedia</div>@endif
                            <div class="favorite-body">
                                <p class="favorite-org">{{ $kegiatan->nama_lembaga }} · {{ $kegiatan->kategori }}</p>
                                <h3 class="favorite-title">{{ $kegiatan->judul }}</h3>
                                <div class="favorite-details">
                                    <p>◷ {{ $kegiatan->tanggal_pelaksanaan ? \Illuminate\Support\Carbon::parse($kegiatan->tanggal_pelaksanaan)->translatedFormat('d M Y, H:i') : 'Jadwal menyusul' }}</p>
                                    <p>◴ Batas: {{ $kegiatan->batas_pendaftaran ? \Illuminate\Support\Carbon::parse($kegiatan->batas_pendaftaran)->translatedFormat('d M Y, H:i') : 'Belum ditentukan' }}</p>
                                    <p>⌖ {{ $kegiatan->lokasi ?: 'Lokasi menyusul' }}</p>
                                </div>
                                <div class="favorite-footer">
                                    <div><span>Biaya Registrasi</span><strong>@if ($kegiatan->biaya_pendaftaran === null)Belum dicantumkan @elseif ($kegiatan->biaya_pendaftaran == 0)Gratis @else Rp {{ number_format($kegiatan->biaya_pendaftaran, 0, ',', '.') }} @endif</strong></div>
                                    <div class="favorite-actions">
                                        <button class="favorite-detail-button" type="button" data-favorite-detail="{{ base64_encode(json_encode([
                                            'title' => $kegiatan->judul,
                                            'category' => $kegiatan->kategori,
                                            'poster' => $kegiatan->poster ? asset('storage/' . $kegiatan->poster) : null,
                                            'description' => $kegiatan->deskripsi,
                                            'start' => $kegiatan->tanggal_pelaksanaan ? \Illuminate\Support\Carbon::parse($kegiatan->tanggal_pelaksanaan)->translatedFormat('d F Y, H:i') : 'Belum ditentukan',
                                            'deadline' => $kegiatan->batas_pendaftaran ? \Illuminate\Support\Carbon::parse($kegiatan->batas_pendaftaran)->translatedFormat('d F Y, H:i') : 'Belum ditentukan',
                                            'deadlineIso' => $kegiatan->batas_pendaftaran ? \Illuminate\Support\Carbon::parse($kegiatan->batas_pendaftaran)->toIso8601String() : null,
                                            'fee' => $kegiatan->biaya_pendaftaran === null ? 'Belum dicantumkan' : ($kegiatan->biaya_pendaftaran == 0 ? 'Gratis' : 'Rp ' . number_format($kegiatan->biaya_pendaftaran, 0, ',', '.')),
                                            'location' => $kegiatan->lokasi ?: 'Lokasi menyusul',
                                            'org' => $kegiatan->nama_lembaga,
                                            'open' => $kegiatan->status_publikasi === 'Terbit' && $kegiatan->batas_pendaftaran && now()->lte(\Illuminate\Support\Carbon::parse($kegiatan->batas_pendaftaran)),
                                            'register' => route('pendaftaran.buka', ['id' => $kegiatan->id_kegiatan]),
                                            'removeFavorite' => route('katalog.favorit.hapus', ['id' => $kegiatan->id_kegiatan]),
                                        ])) }}">Lihat Detail</button>
                                        <form method="POST" action="{{ route('katalog.favorit.hapus', ['id' => $kegiatan->id_kegiatan]) }}">@csrf @method('DELETE')<button class="remove-button" type="submit">Hapus</button></form>
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>
        <section class="section" aria-labelledby="history-title">
            <div class="section-head"><h2 id="history-title">Riwayat Akses Pendaftaran</h2><span class="muted">Formulir dibuka</span></div>
            <div class="history">
                @forelse ($riwayatAkses as $akses)
                    <article class="history-row"><div><strong>{{ $akses->judul }}</strong><span class="muted">{{ $akses->nama_lembaga }}</span></div><time class="history-time" datetime="{{ \Illuminate\Support\Carbon::parse($akses->waktu_akses)->toIso8601String() }}">Formulir dibuka · {{ \Illuminate\Support\Carbon::parse($akses->waktu_akses)->translatedFormat('d F Y, H:i') }}</time></article>
                @empty
                    <div class="empty">Kamu belum pernah membuka formulir pendaftaran.</div>
                @endforelse
            </div>
            {{ $riwayatAkses->links() }}
        </section>
    </main>
    <div class="favorite-detail-backdrop" id="favorite-detail-modal" aria-hidden="true">
        <section class="favorite-detail-modal" role="dialog" aria-modal="true" aria-labelledby="favorite-detail-title">
            <div class="favorite-detail-head"><h2 id="favorite-detail-title"></h2><button class="favorite-detail-close" type="button" aria-label="Tutup detail">×</button></div>
            <div class="favorite-detail-content">
                <div class="favorite-detail-poster" id="favorite-detail-poster" tabindex="0" role="button" aria-label="Buka poster ukuran penuh"><span class="favorite-detail-tag" id="favorite-detail-category"></span></div>
                <div class="favorite-price-bar"><div><span>Biaya Registrasi</span><strong id="favorite-detail-fee"></strong></div><span class="favorite-detail-status" id="favorite-detail-status"></span></div>
                <h3 class="favorite-detail-title"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/></svg>Periode Pendaftaran</h3>
                <div class="favorite-period"><div class="favorite-period-row"><span>Tanggal Pelaksanaan:</span><strong id="favorite-detail-start"></strong></div><div class="favorite-period-row deadline"><span>Batas Akhir (Deadline):</span><strong id="favorite-detail-deadline"></strong></div></div>
                <h3 class="favorite-detail-title"><svg viewBox="0 0 24 24" fill="currentColor"><circle cx="12" cy="12" r="10"/><path d="M12 10v7m0-10h.01" stroke="white" stroke-width="2" stroke-linecap="round"/></svg>Deskripsi &amp; Informasi Kegiatan</h3>
                <div class="favorite-description" id="favorite-detail-description"></div>
                <p class="favorite-detail-org" id="favorite-detail-org"></p>
                <div class="favorite-detail-actions"><form method="POST" id="favorite-modal-remove-form" action="#">@csrf @method('DELETE')<button class="favorite-modal-remove" type="submit">Hapus Favorit</button></form><a class="favorite-register" id="favorite-detail-register" href="#">Daftar Sekarang</a><button class="favorite-detail-back" type="button">Kembali ke Daftar Kegiatan</button></div>
            </div>
        </section>
    </div>
    <div class="favorite-lightbox" id="favorite-lightbox" aria-hidden="true"><button class="favorite-lightbox-close" type="button" aria-label="Tutup poster">×</button><img id="favorite-lightbox-image" alt="Poster kegiatan ukuran penuh"></div>
    <script>
        (function(){
            const modal=document.getElementById('favorite-detail-modal');const lightbox=document.getElementById('favorite-lightbox');const lightboxImage=document.getElementById('favorite-lightbox-image');let opener=null;let posterOpener=null;
            const close=()=>{modal.classList.remove('is-open');modal.setAttribute('aria-hidden','true');document.body.classList.remove('favorite-detail-open');if(opener)opener.focus()};
            document.querySelectorAll('[data-favorite-detail]').forEach(button=>button.addEventListener('click',()=>{
                const binary=atob(button.dataset.favoriteDetail);const bytes=Uint8Array.from(binary,c=>c.charCodeAt(0));const data=JSON.parse(new TextDecoder().decode(bytes));opener=button;
                document.getElementById('favorite-detail-title').textContent=data.title;document.getElementById('favorite-detail-category').textContent=data.category||'Kegiatan';document.getElementById('favorite-detail-fee').textContent=data.fee;document.getElementById('favorite-detail-start').textContent=data.start;document.getElementById('favorite-detail-deadline').textContent=data.deadline;document.getElementById('favorite-detail-description').textContent=data.description||'Informasi kegiatan belum tersedia.';document.getElementById('favorite-detail-org').textContent=[data.org,data.location].filter(Boolean).join(' • ');
                const poster=document.getElementById('favorite-detail-poster');poster.querySelector('img')?.remove();if(data.poster){const image=document.createElement('img');image.src=data.poster;image.alt='Poster '+data.title;poster.prepend(image)}
                const status=document.getElementById('favorite-detail-status');const register=document.getElementById('favorite-detail-register');if(data.open){const end=new Date(data.deadlineIso.slice(0,10)+'T00:00:00');const today=new Date();today.setHours(0,0,0,0);const days=Math.max(0,Math.ceil((end-today)/86400000));status.textContent=days?`◷ Tersisa ${days} hari`:'◷ Batas hari ini';register.href=data.register;register.classList.remove('is-closed');register.removeAttribute('aria-disabled')}else{status.textContent='Pendaftaran ditutup';register.href='#';register.classList.add('is-closed');register.setAttribute('aria-disabled','true')}
                document.getElementById('favorite-modal-remove-form').action=data.removeFavorite;
                modal.classList.add('is-open');modal.setAttribute('aria-hidden','false');document.body.classList.add('favorite-detail-open');modal.querySelector('.favorite-detail-close').focus();
            }));
            const poster=document.getElementById('favorite-detail-poster');const openPoster=()=>{const image=poster.querySelector('img');if(!image)return;posterOpener=poster;lightboxImage.src=image.currentSrc||image.src;lightboxImage.alt=image.alt;lightbox.classList.add('is-open');lightbox.setAttribute('aria-hidden','false');document.body.classList.add('favorite-detail-open');lightbox.querySelector('button').focus()};
            const closePoster=()=>{lightbox.classList.remove('is-open');lightbox.setAttribute('aria-hidden','true');lightboxImage.removeAttribute('src');if(posterOpener)posterOpener.focus();posterOpener=null};poster.addEventListener('click',openPoster);poster.addEventListener('keydown',event=>{if(event.key==='Enter'||event.key===' '){event.preventDefault();openPoster()}});lightbox.addEventListener('click',event=>{if(event.target===lightbox||event.target.closest('.favorite-lightbox-close'))closePoster()});
            document.getElementById('favorite-detail-register').addEventListener('click',event=>{if(event.currentTarget.getAttribute('aria-disabled')==='true')event.preventDefault()});modal.querySelectorAll('.favorite-detail-close,.favorite-detail-back').forEach(button=>button.addEventListener('click',close));modal.addEventListener('click',event=>{if(event.target===modal)close()});document.addEventListener('keydown',event=>{if(event.key==='Escape'&&lightbox.classList.contains('is-open'))closePoster();else if(event.key==='Escape'&&modal.classList.contains('is-open'))close()});
        })();
    </script>
    @include('partials.logout-confirm')
</body>
</html>
