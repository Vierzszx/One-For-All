<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul') | SatuTitik</title>
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *{box-sizing:border-box}body{margin:0;min-width:320px;background:#f6f7fa;color:#1b1d38;font-family:'DM Sans',sans-serif}a{color:inherit;text-decoration:none}button{font:inherit}
        .hero{background:linear-gradient(110deg,#141526,#343c70);color:#fff;padding:34px max(4.5vw,32px)}.hero h1{font-size:clamp(30px,4vw,48px);letter-spacing:-1.5px;margin:0 0 10px;font-weight:800}.hero p{margin:0;font-size:17px;line-height:1.5;color:#f0f1f8}
        .content{width:min(1100px,100%);margin:0 auto;padding:32px 24px 64px}
        .alert{border-radius:12px;padding:14px 18px;margin:0 0 24px;font-size:14px;font-weight:600}.alert.success{background:#e0f5e9;color:#17683c}.alert.error{background:#fee8e8;color:#9c2424}.alert ul{margin:6px 0 0;padding-left:20px}
        .card{background:#fff;border-radius:20px;padding:28px;box-shadow:0 8px 22px #10132214}
        .grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(250px,1fr));gap:24px}
        .item{background:#fff;border-radius:20px;overflow:hidden;box-shadow:0 8px 22px #10132214;display:flex;flex-direction:column}.item img{width:100%;aspect-ratio:4/5;object-fit:cover;background:#d8dae6}.item-body{padding:16px 18px 18px;display:flex;flex-direction:column;gap:6px;flex:1}.item-body h2{font-size:17px;margin:0}.item-body p{margin:0;font-size:13px;color:#555b73}.item-actions{display:flex;gap:8px;margin-top:auto;padding-top:10px}
        .badge{display:inline-block;font-size:11px;font-weight:800;letter-spacing:.04em;padding:4px 10px;border-radius:999px;background:#ededf0;width:fit-content}.badge.aktif{background:#e0f5e9;color:#17683c}.badge.selesai{background:#e8e9f8;color:#343cac}.badge.nonaktif{background:#fee8e8;color:#9c2424}
        .btn{border:0;border-radius:10px;background:#1b1d38;color:#fff;padding:11px 18px;font-size:14px;font-weight:700;cursor:pointer;display:inline-block}.btn:hover{background:#292b4a}.btn.ghost{background:#ededf0;color:#1b1d38}.btn.danger{background:#f12c32}.btn.small{padding:9px 14px;font-size:13px}
        .filters{display:flex;gap:10px;flex-wrap:wrap;margin-bottom:24px}.filters a{padding:9px 18px;border-radius:999px;background:#fff;font-weight:700;font-size:14px;box-shadow:0 2px 8px #10132214}.filters a.active{background:#1b1d38;color:#fff}
        .field{display:flex;flex-direction:column;gap:8px;margin-bottom:20px}.field label{font-size:11px;font-weight:700;letter-spacing:.02em;text-transform:uppercase}.field input{height:50px;border:1px solid transparent;border-radius:12px;background:#eceef2;padding:0 16px;font:500 15px 'DM Sans',sans-serif;color:#1b1d38}.field input[readonly]{color:#687087;cursor:not-allowed}.field input:focus{outline:none;border-color:#4146a3;box-shadow:0 0 0 3px #4146a31c}.field small{color:#687087;font-size:12px}.field .err{color:#9c2424;font-size:13px}
        .empty{text-align:center;padding:48px 16px;color:#555b73}.pager{display:flex;gap:16px;align-items:center;justify-content:center;margin-top:28px;font-size:14px}.pager a{font-weight:700;color:#343cac;text-decoration:underline}
        .field textarea{min-height:120px;border:1px solid transparent;border-radius:12px;background:#eceef2;padding:14px 16px;font:500 15px 'DM Sans',sans-serif;color:#1b1d38;resize:vertical}.field textarea:focus{outline:none;border-color:#4146a3;box-shadow:0 0 0 3px #4146a31c}
        .form-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:0 22px}.form-grid .span-2{grid-column:1/-1}
        .btn.primary{background:#f4511e;box-shadow:0 3px 7px rgba(244,81,30,.22)}.btn.primary:hover{background:#dc4014}.btn.outline{background:#fff;border:2px solid #f4511e;color:#d94316}.btn.outline:hover{background:#fff0e9}.btn.disabled{background:#d9dbe6;color:#777d8e;box-shadow:none;pointer-events:none}
        .login-link{background:#1b1d38;color:#fff;padding:10px 20px;border-radius:12px;font-weight:700;font-size:14px}.login-link:hover{background:#292b4a}
        .detail{display:grid;grid-template-columns:minmax(0,360px) minmax(0,1fr);gap:32px;align-items:start}.detail .poster{width:100%;border-radius:24px;box-shadow:0 12px 26px #1b1d381f;background:#d8dae6;aspect-ratio:4/5;object-fit:cover}
        .info-list{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px;margin:0 0 22px}.info-list div{background:#f6f7fa;border-radius:14px;padding:14px 16px}.info-list dt{font-size:11px;font-weight:700;letter-spacing:.03em;text-transform:uppercase;color:#687087;margin:0 0 4px}.info-list dd{margin:0;font-weight:700;font-size:15px}
        .section-title{font-size:16px;margin:22px 0 10px}.desc{white-space:pre-line;line-height:1.65;color:#2c3050}.price{font-size:26px;font-weight:800;margin:0}.price-note{font-size:12px;color:#687087;margin:4px 0 0}
        .actions{display:flex;gap:12px;flex-wrap:wrap;align-items:center;margin-top:26px}.actions form{margin:0}
        .table-wrap{overflow-x:auto;background:#fff;border-radius:20px;box-shadow:0 8px 22px #10132214}.table{width:100%;border-collapse:collapse;font-size:14px}.table th{text-align:left;font-size:11px;letter-spacing:.04em;text-transform:uppercase;color:#687087;padding:16px 20px;background:#f6f7fa}.table td{padding:16px 20px;border-top:1px solid #eceef2}.table td.num{width:64px;color:#687087}
        .note{background:#fff3ee;color:#8a3a1c;border-radius:12px;padding:14px 18px;font-size:14px;line-height:1.5;margin-bottom:22px}
        .rows{display:flex;flex-direction:column;gap:14px}.row{background:#fff;border-radius:18px;padding:18px 22px;box-shadow:0 8px 22px #10132214;display:flex;justify-content:space-between;gap:16px;align-items:center;flex-wrap:wrap}.row h2{font-size:17px;margin:0 0 4px}.row p{margin:0;font-size:13px;color:#555b73}
        .quick{display:flex;gap:12px;flex-wrap:wrap;margin-bottom:26px}
        @media(max-width:860px){.detail{grid-template-columns:1fr}.detail .poster{max-width:360px}}
        @media(max-width:560px){.form-grid{grid-template-columns:1fr}.info-list{grid-template-columns:1fr}.actions .btn{width:100%;text-align:center}}
        @media(max-width:700px){.hero{padding:28px 20px}.content{padding:24px 16px 48px}.card{padding:20px}}
    </style>
    <link rel="stylesheet" href="{{ asset('css/header-halaman.css') }}">
    <link rel="stylesheet" href="{{ asset('css/banner-satutitik.css') }}">
    @stack('styles')
</head>
<body>
@php($pengguna = auth()->user())
    @include('partials.header-halaman')
    <main>
        @unless (View::hasSection('tanpa-banner'))
            <section class="hero greeting-banner"><h1>@yield('judul')</h1><p>@yield('subjudul')</p></section>
        @endunless
        <section class="content">
            @if (session('sukses'))<div class="alert success" role="status">{{ session('sukses') }}</div>@endif
            @if (session('error'))<div class="alert error" role="alert">{{ session('error') }}</div>@endif
            @if (session('gagal'))<div class="alert error" role="alert">{{ session('gagal') }}</div>@endif
            @if (session('pesan_favorit'))<div class="alert success" role="status">{{ session('pesan_favorit') }}</div>@endif
            @yield('isi')
        </section>
    </main>
    @if ($pengguna)@include('partials.logout-confirm')@endif
</body>
</html>
