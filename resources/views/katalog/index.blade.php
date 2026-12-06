<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#ffffff">
    <title>Katalog Kegiatan | SatuTitik</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root{font-family:"DM Sans",sans-serif;color:#171a35;background:#f7f8fc;font-synthesis:none;text-rendering:optimizeLegibility;font-optical-sizing:auto;--navy:#171a35;--blue:#4146a3;--orange:#f4511e;--muted:#777d8e;--line:#e7e8ee}*{box-sizing:border-box}body{margin:0;min-width:320px;background:#f7f8fc}body.modal-open{overflow:hidden}a{color:inherit;text-decoration:none}button,input,select{font:inherit}.topbar{height:80px;background:#fff;display:flex;align-items:center;padding:0 clamp(18px,3vw,44px);gap:28px;box-shadow:0 1px 0 #e8e8ed;position:relative;z-index:2}.brand{display:flex;align-items:center;gap:12px;font-size:25px;font-weight:800;letter-spacing:-1px;white-space:nowrap}.brand-mark{width:38px;height:38px;display:grid;place-items:center;transform:rotate(45deg);border-radius:10px;background:var(--navy);box-shadow:3px -3px 0 #fb654a}.brand-mark span{transform:rotate(-45deg);color:#fff;font-size:17px}.nav{display:flex;align-items:center;justify-content:center;gap:8px;flex:1}.nav a{font-size:14px;font-weight:700;padding:11px 18px;border-radius:12px;color:#555a6d}.nav a.active,.nav a:hover{background:#f0f1fa;color:var(--blue)}.account{display:flex;align-items:center;gap:12px;margin-left:auto}.avatar,.icon-button{width:42px;height:42px;border-radius:50%;background:#ededf1;display:grid;place-items:center;color:var(--navy);flex:none}.avatar svg,.icon-button svg{width:20px;height:20px}.account-copy{display:flex;flex-direction:column;line-height:1.3;min-width:100px}.account-copy strong{font-size:13px}.account-copy span{font-size:12px;color:var(--muted)}.logout-form{margin:0}.icon-button{border:0;border-radius:50%;cursor:pointer}.icon-button:hover{background:#dedfe6}.hero{color:#fff;background:linear-gradient(112deg,#131629,#343c70);padding:44px max(4.2vw,24px) 60px;min-height:310px}.hero-inner{max-width:1400px;margin:auto}.hero h1{font-size:clamp(38px,5vw,70px);line-height:1.05;letter-spacing:-2px;margin:0 0 12px;font-weight:800}.hero p{font-size:clamp(16px,1.7vw,23px);line-height:1.5;max-width:960px;margin:0;color:#f0f1f8}.filters{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px;margin-top:38px}.filters input,.filters select{width:100%;height:52px;border:0;border-radius:11px;background:#fff;color:#373b4b;padding:0 18px;outline:none}.filters input:focus,.filters select:focus{box-shadow:0 0 0 3px #9297ef}.filters .search{grid-column:1/-1}.content{max-width:1500px;margin:auto;padding:36px clamp(20px,3vw,46px) 72px}.results-head{display:flex;align-items:center;justify-content:space-between;gap:16px;margin:0 0 22px}.results-head h2{font-size:22px;margin:0}.result-count{font-size:13px;color:var(--muted)}.cards{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:28px}.event-card{min-width:0;border-radius:26px;overflow:hidden;background:#fff;box-shadow:0 9px 22px #1b1d381b;transition:transform .2s ease,box-shadow .2s ease}.event-card:hover{background: transparent; box-shadow: none; transform: none;}.poster{height:245px;background:#d8d9dd;position:relative;overflow:hidden}.poster img{display:block;width:100%;height:100%;object-fit:cover}.poster-placeholder{width:100%;height:100%;display:grid;place-items:center;color:#9295a0;font-size:15px;background:linear-gradient(135deg,#e2e3e7,#d4d5da)}.tag,.status{position:absolute;top:17px;display:flex;align-items:center;gap:8px;padding:9px 14px;border-radius:999px;background:var(--blue);color:#fff;font-size:13px;font-weight:700;box-shadow:0 4px 8px #1112}.tag{left:16px;border-radius:10px}.status{right:16px}.status::before{content:"";width:10px;height:10px;border-radius:50%;background:#20c94a}.status.closed::before{background:#f12c32}.card-body{padding:18px 20px 20px}.org-line{font-size:11px;color:#20233d;font-weight:700;margin:0 0 8px}.org-line .dept{font-weight:400;color:#74798a}.card-title{font-size:18px;line-height:1.35;letter-spacing:-.2px;margin:0 0 13px;color:#171717}.meta{display:grid;gap:7px;margin-bottom:16px}.meta p{display:flex;align-items:flex-start;gap:8px;font-size:12px;line-height:1.4;margin:0;color:#343640}.meta svg{width:15px;height:15px;flex:none}.deadline{color:#343cac!important}.card-bottom{border-top:1px solid #ececf1;padding-top:13px;display:flex;align-items:flex-end;justify-content:space-between;gap:12px}.fee-label{display:block;font-size:11px;font-weight:700;color:#343640}.fee-value{display:block;font-size:17px;line-height:1.3;color:#111;font-weight:700}.detail-button,.primary-button{border:0;border-radius:10px;background:var(--orange);color:#fff;font-size:13px;font-weight:700;padding:11px 15px;cursor:pointer;display:inline-flex;align-items:center;gap:8px;white-space:nowrap}.detail-button:hover,.primary-button:hover{background:#dc4014}.empty{grid-column:1/-1;padding:54px 24px;text-align:center;border:1px dashed #c8cad4;background:#fff;border-radius:22px;color:#676b7b}.empty h2{margin:0 0 8px;color:var(--navy)}.empty p{margin:0}.modal-backdrop{position:fixed;inset:0;z-index:20;background:rgba(17,19,35,.53);display:none;align-items:center;justify-content:center;padding:20px}.modal-backdrop.open{display:flex}.event-modal{width:min(980px,100%);max-height:min(92vh,1100px);overflow:auto;background:#fff;border-radius:28px;box-shadow:0 24px 70px #090a1880;position:relative}.modal-head{padding:26px 34px 20px;border-bottom:1px solid #d9d9df;display:flex;align-items:flex-start;justify-content:space-between;gap:20px}.modal-head h2{font-size:clamp(23px,3vw,36px);line-height:1.3;letter-spacing:-.7px;color:#080808;margin:0}.modal-close{width:42px;height:42px;flex:none;border:0;border-radius:50%;background:#f0f1f4;font-size:25px;line-height:1;cursor:pointer;color:#333}.modal-close:hover{background:#e3e4e9}.modal-content{padding:22px 34px 28px}.modal-poster{height:310px;background:#d9d9d9;border-radius:20px;position:relative;overflow:hidden;margin-bottom:18px}.modal-poster img{width:100%;height:100%;object-fit:cover;display:block}.modal-poster .poster-placeholder{border-radius:20px}.modal-tag{position:absolute;top:14px;left:14px;border-radius:10px;background:var(--blue);color:#fff;padding:10px 18px;font-weight:700;font-size:14px}.price-bar{background:#e4eaf3;border-radius:20px;padding:14px 22px;display:flex;align-items:center;justify-content:space-between;gap:14px;margin-bottom:16px}.price-bar .fee-label{color:#091c86;font-size:17px}.price-bar .fee-value{font-size:28px;color:var(--orange)}.remaining{background:var(--blue);color:#fff;border-radius:11px;padding:12px 16px;font-weight:700;display:flex;align-items:center;gap:9px;white-space:nowrap}.section-title{font-size:18px;color:#4d5058;margin:18px 0 9px;display:flex;align-items:center;gap:10px}.section-title svg{width:22px;height:22px}.period{border-top:1px solid #aaa;padding-top:10px}.period-row{display:flex;justify-content:space-between;gap:18px;padding:4px 0 12px;color:#8a8d97;font-size:14px}.period-row strong{font-size:17px;color:#111;text-align:right}.period-row.deadline-row strong{color:var(--orange)}.description{white-space:pre-line;background:#dedede;border-radius:12px;padding:20px 22px;min-height:145px;color:#171717;font-size:16px;line-height:1.55}.modal-actions{display:flex;justify-content:flex-end;align-items:center;gap:20px;margin-top:20px}.back-link{color:#d43d12;text-decoration:underline;font-size:14px;font-weight:700}.modal-empty{color:#4b5060;text-align:center;padding:28px}.sr-only{position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0}
        @media(max-width:1050px){.cards{grid-template-columns:repeat(2,minmax(0,1fr))}.topbar{gap:14px}.nav a{padding:10px 12px}.poster{height:220px}}
        @media(max-width:720px){.topbar{height:auto;min-height:72px;flex-wrap:wrap;padding:12px 18px}.brand{font-size:22px}.nav{order:3;flex-basis:100%;justify-content:flex-start}.account{margin-left:auto}.avatar,.account-copy span{display:none}.hero{padding:34px 22px 38px;min-height:0}.hero h1{letter-spacing:-1.3px}.filters{grid-template-columns:1fr;gap:10px;margin-top:26px}.filters .search{grid-column:auto}.filters input,.filters select{height:48px}.content{padding:26px 18px 50px}.cards{grid-template-columns:1fr;gap:20px}.poster{height:250px}.event-modal{max-height:94vh;border-radius:22px}.modal-head{padding:22px 20px 16px}.modal-content{padding:18px 20px 22px}.modal-poster{height:240px}.price-bar{align-items:flex-start;flex-direction:column}.modal-actions{justify-content:space-between;gap:12px}}
        @media(max-width:420px){.account-copy strong{max-width:120px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}.poster{height:215px}.modal-poster{height:190px}.modal-head h2{font-size:22px}.period-row{font-size:12px}.period-row strong{font-size:14px}.description{font-size:14px;padding:16px}.modal-actions{align-items:flex-end;flex-direction:column}.back-link{align-self:flex-end}}
        @media(prefers-reduced-motion:reduce){*,*::before,*::after{scroll-behavior:auto!important;transition:none!important}}
        .event-card{height:auto;aspect-ratio:4/5;perspective:1200px;outline:none;cursor:pointer;overflow:visible;background:transparent;box-shadow:none;transition:none}
        .card-inner{height:100%;width:100%;position:relative;transform-style:preserve-3d;border-radius:26px;box-shadow:0 12px 24px #1b1d3824;transition:transform .75s cubic-bezier(.23,1,.32,1),box-shadow .25s ease}
        .card-face{position:absolute;inset:0;border-radius:26px;overflow:hidden;backface-visibility:hidden;-webkit-backface-visibility:hidden;}
        .card-front{background:#d8d8d8}.card-front>img{display:block;width:100%;height:100%;object-fit:cover}
        .card-back{transform:rotateY(180deg);padding:0;display:flex;flex-direction:column}
        .back-poster{height:34%;flex:none;position:relative;background:#d8d8d8;overflow:hidden}
        .back-poster>img{width:100%;height:100%;object-fit:cover;display:block}.back-poster .poster-placeholder{height:100%}
        .back-content{padding:15px 18px 18px;display:flex;flex:1;min-height:0;flex-direction:column}
        .back-content .card-title{font-size:clamp(16px,1.2vw,19px);margin:0 0 10px}
        .back-content .meta{gap:6px;margin-bottom:12px}.back-content .meta p{font-size:12px}
        .back-content .card-bottom{margin-top:auto;padding-top:12px}.back-content .fee-value{font-size:16px}
        @media(hover:hover){.event-card:hover .card-inner,.event-card:focus-within .card-inner,.event-card:focus .card-inner{transform:rotateY(180deg);box-shadow:0 18px 34px #1b1d3830}}
        @media(hover:none){.event-card:hover .card-inner{transform:none}}
        .event-card.is-flipped .card-inner{transform:rotateY(180deg)}
        .event-card:focus-visible{outline:3px solid #777ce0;outline-offset:5px;border-radius:26px}
        @media(max-width:1050px){.back-content{padding:14px 16px 16px}.back-poster{height:32%}}
        @media(max-width:720px){.back-content{padding:17px 19px 19px}.back-poster{height:35%}}
        @media(prefers-reduced-motion:reduce){.card-inner{transition:none}}
        /* Sembunyikan scrollbar halaman tanpa mematikan scroll */
        html, body {
            scrollbar-width: none;
            -ms-overflow-style: none;
        }
        html::-webkit-scrollbar,
        body::-webkit-scrollbar,
        .event-modal::-webkit-scrollbar {
            display: none;
            width: 0;
            height: 0;
        }
        /* Popup tetap bisa digulir, scrollbar-nya saja yang disembunyikan */
        .event-modal {
            scrollbar-width: none;
            -ms-overflow-style: none;
        }
        .brand-logo {
            width: 40px;
            height: 40px;
            display: block;
            object-fit: contain;
            flex: none;
        }
        @media (max-width: 800px) {
            .brand-logo {
                width: 36px;
                height: 36px;
            }
        }
        /* Profil dan tombol keluar mengikuti gaya header dashboard admin. */
        .topbar .account { display: flex; align-items: center; gap: 12px; margin-left: auto; }
        .topbar .account-copy { display: flex; flex-direction: column; line-height: 1.25; min-width: 150px; }
        .topbar .account-copy strong { font-size: 13px; }
        .topbar .account-copy span { font-size: 12px; color: #666b80; }
        .topbar .account .avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #ededf0;
            display: grid;
            place-items: center;
            color: #1b1d38;
            flex: none;
        }
        .topbar .account .icon-button {
            width: 40px;
            height: 40px;
            border: 0;
            border-radius: 14px;
            background: #ededf0;
            color: #1b1d38;
            display: grid;
            place-items: center;
            flex: none;
            cursor: pointer;
            transition: background .18s ease, color .18s ease, transform .18s ease;
        }
        .topbar .account .avatar svg,
        .topbar .account .icon-button svg {
            width: 19px;
            height: 19px;
        }
        .topbar .account .icon-button:hover { background: #ceced0; color: #4146a3; }
        .topbar .account .icon-button:active { background: #bdbdc2; transform: scale(.96); }
        .topbar .account .icon-button:focus-visible { outline: 3px solid #777ce0; outline-offset: 3px; }
        @media (max-width: 1024px) { .topbar .account .avatar { display: none; } }
        @media (max-width: 800px) {
            .topbar .account-copy { min-width: 0; }
            .topbar .account-copy strong { max-width: 130px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        }
        @media (max-width: 500px) {
            .topbar .account-copy span { display: none; }
            .topbar .account-copy strong { max-width: 100px; font-size: 11px; }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/ukuran.css') }}">
    <style>
        /* Panah dropdown diberi jarak yang konsisten dari tepi kanan. */
        .filters select {
            appearance: none;
            -webkit-appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%23171a35' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 22px center;
            background-size: 14px 14px;
            padding-right: 52px;
            cursor: pointer;
        }
    </style>
    <style>
        /* Tombol popup user mengikuti sistem tombol pada gambar; warna utama tetap oranye. */
        #event-modal .modal-actions { gap: 12px; }
        #event-modal .primary-button,
        #event-modal .modal-back {
            min-height: 48px;
            padding: 0 20px;
            border: 0;
            border-radius: 11px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            transition: background-color .18s ease, color .18s ease, transform .15s ease, box-shadow .18s ease;
        }
        #event-modal .primary-button {
            background: #f4511e;
            color: #fff;
            box-shadow: 0 3px 7px rgba(244,81,30,.22);
        }
        #event-modal .primary-button:hover {
            background: #dc4014;
            box-shadow: 0 5px 12px rgba(220,64,20,.28);
            transform: translateY(-1px);
        }
        #event-modal .modal-back {
            background: #fff0e9;
            color: #d94316;
        }
        #event-modal .modal-back:hover {
            background: #ffe0d3;
            color: #bb3510;
            transform: translateY(-1px);
        }
        #event-modal .primary-button:active,
        #event-modal .modal-back:active { transform: scale(.97); }
        #event-modal .modal-close {
            width: 44px;
            height: 44px;
            border: 0;
            border-radius: 50%;
            background: #fff0e9;
            color: #d94316;
            display: grid;
            place-items: center;
            flex: none;
            cursor: pointer;
            transition: background-color .18s ease, color .18s ease, transform .15s ease;
        }
        #event-modal .modal-close:hover { background: #f4511e; color: #fff; transform: translateY(-1px); }
        #event-modal .modal-close:active { transform: scale(.97); }
        #event-modal .modal-close:focus-visible { outline: 3px solid #ff9c79; outline-offset: 3px; }
        #event-modal .primary-button:focus-visible,
        #event-modal .modal-back:focus-visible { outline: 3px solid #ff9c79; outline-offset: 3px; }
        @media (max-width: 600px) {
            #event-modal .primary-button,
            #event-modal .modal-back { min-height: 48px; font-size: 14px; padding: 0 20px; }
        }
    </style>
    <style>
        .poster-zoomable, .modal-poster img { cursor: zoom-in; }
        .poster-lightbox {
            position: fixed; inset: 0; z-index: 1100; display: none;
            align-items: center; justify-content: center; padding: 24px;
            background: rgba(8, 9, 20, .94); cursor: zoom-out;
        }
        .poster-lightbox.is-open { display: flex; }
        .poster-lightbox img {
            display: block; max-width: 96vw; max-height: 92vh;
            width: auto; height: auto; object-fit: contain; border-radius: 8px;
            cursor: default; box-shadow: 0 18px 60px rgba(0,0,0,.4);
        }
        .poster-lightbox-close {
            position: absolute; top: 20px; right: 20px; width: 44px; height: 44px;
            display: grid; place-items: center; border: 0; border-radius: 50%;
            background: #fff0e9; color: #d94316; font-size: 25px; line-height: 1;
            cursor: pointer; transition: background-color .18s ease, color .18s ease, transform .15s ease;
        }
        .poster-lightbox-close:hover { background: #f4511e; color: #fff; transform: translateY(-1px); }
        .poster-lightbox-close:active { transform: scale(.97); }
        .poster-lightbox-close:focus-visible { outline: 3px solid #ff9c79; outline-offset: 3px; }
        body.poster-lightbox-open { overflow: hidden; }
    </style>
    <style>
        .custom-select { position: relative; min-width: 0; }
        .custom-select-trigger {
            width: 100%; height: var(--field-h, 56px); padding: 0 18px 0 var(--field-pad-x, 16px);
            border: 0; border-radius: 11px; background: #fff; color: #373b4b;
            display: flex; align-items: center; justify-content: space-between; gap: 14px;
            text-align: left; font-size: var(--field-font, 16px); cursor: pointer;
            transition: box-shadow .18s ease, border-radius .18s ease;
        }
        .custom-select-trigger:hover { background: #fff; }
        .custom-select-trigger:focus-visible { outline: 0; box-shadow: 0 0 0 3px #9297ef; }
        .custom-select-trigger svg { width: 16px; height: 16px; flex: none; fill: none; stroke: currentColor; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; transition: transform .18s ease; }
        .custom-select.is-open { z-index: 15; }
        .custom-select.is-open .custom-select-trigger { border-radius: 11px 11px 0 0; box-shadow: 0 0 0 2px #9297ef; }
        .custom-select.is-open .custom-select-trigger svg { transform: rotate(180deg); }
        .custom-select-menu {
            position: absolute; top: calc(100% + 1px); left: 0; right: 0; z-index: 20;
            display: none; max-height: 240px; overflow-y: auto; padding: 5px;
            border: 1px solid #d8dbe5; border-radius: 0 0 11px 11px; background: #fff;
            box-shadow: 0 12px 22px rgba(20,24,50,.16);
        }
        .custom-select.is-open .custom-select-menu { display: block; }
        .custom-select-option {
            display: block; width: 100%; min-height: 40px; padding: 9px 13px;
            border: 0; border-radius: 7px; background: transparent; color: #252943;
            text-align: left; font-size: 15px; cursor: pointer;
            transition: background-color .15s ease, color .15s ease;
        }
        .custom-select-option:hover,
        .custom-select-option:focus-visible { outline: 0; background: #fff0e9; color: #d94316; }
        .custom-select-option[aria-selected="true"] { background: #f1f2f8; color: #252943; font-weight: 700; }
        .custom-select-option[aria-selected="true"]:hover,
        .custom-select-option[aria-selected="true"]:focus-visible { background: #fff0e9; color: #d94316; }
        @media(max-width:720px) { .custom-select-trigger { height: 48px; } }
    </style>
    <style>
        .flash{border-radius:12px;padding:14px 18px;margin:0 0 22px;font-size:14px;font-weight:600}.flash.ok{background:#e0f5e9;color:#17683c}.flash.error{background:#fee8e8;color:#9c2424}
        #event-modal .primary-button.is-disabled{background:#d9dbe6;color:#777d8e;box-shadow:none;pointer-events:none;transform:none}
        #event-modal .fav-form{margin:0}
        #event-modal .fav-button{min-height:48px;padding:0 20px;border:2px solid #f4511e;border-radius:11px;background:#fff;color:#d94316;font-size:16px;font-weight:700;cursor:pointer;transition:background-color .18s ease,color .18s ease,transform .15s ease}
        #event-modal .fav-button:hover{background:#fff0e9;transform:translateY(-1px)}#event-modal .fav-button:active{transform:scale(.97)}#event-modal .fav-button:focus-visible{outline:3px solid #ff9c79;outline-offset:3px}
        #event-modal .fav-form.is-saved .fav-button{background:#f4511e;color:#fff}
        .topbar .account .login-link{background:#171a35;color:#fff;padding:10px 20px;border-radius:12px;font-weight:700;font-size:14px;transition:background-color .18s ease}.topbar .account .login-link:hover{background:#292b4a}
        @media(max-width:720px){#event-modal .fav-button{min-height:48px;font-size:14px}}
    </style>
    <link rel="stylesheet" href="{{ asset('css/header-halaman.css') }}">
    <link rel="stylesheet" href="{{ asset('css/katalog-kegiatan.css') }}">
    <link rel="stylesheet" href="{{ asset('css/banner-satutitik.css') }}">
</head>
<body>
    @php
        $mahasiswa = auth()->user();
        $modalData = $kegiatanModal->map(function ($kegiatan) use ($idFavorit) {
            $deadline = $kegiatan->batas_pendaftaran
                ? \Illuminate\Support\Carbon::parse($kegiatan->batas_pendaftaran)
                : null;

            return [
                'id' => $kegiatan->id_kegiatan,
                'title' => $kegiatan->judul,
                'category' => $kegiatan->kategori,
                'poster' => $kegiatan->poster ? asset('storage/' . $kegiatan->poster) : null,
                'description' => $kegiatan->deskripsi,
                'start' => $kegiatan->tanggal_pelaksanaan
                    ? \Illuminate\Support\Carbon::parse($kegiatan->tanggal_pelaksanaan)->translatedFormat('d F Y, H:i')
                    : 'Belum ditentukan',
                'deadline' => $deadline ? $deadline->translatedFormat('d F Y, H:i') : 'Belum ditentukan',
                'favorit' => in_array($kegiatan->id_kegiatan, $idFavorit ?? []),
                'favoritUrl' => route('favorit.store', ['id' => $kegiatan->id_kegiatan]),
                'deadlineIso' => $deadline ? $deadline->toDateString() : null,
                'fee' => $kegiatan->biaya_pendaftaran === null
                    ? 'Belum dicantumkan'
                    : ($kegiatan->biaya_pendaftaran == 0
                        ? 'Gratis'
                        : 'Rp ' . number_format($kegiatan->biaya_pendaftaran, 0, ',', '.')),
                'location' => $kegiatan->lokasi,
                'org' => $kegiatan->nama_lembaga,
                'open' => $deadline && now()->lte($deadline),
                'register' => route('pendaftaran.buka', ['id' => $kegiatan->id_kegiatan]),
            ];
        })->values();
    @endphp
    @include('partials.header-halaman')
    <main class="catalog-page">
        <section class="catalog-banner greeting-banner">
            <div><h1>Katalog Kegiatan</h1><p>Temukan kegiatan mahasiswa FILKOM yang sesuai dengan minatmu.</p></div>
        </section>
        <form class="catalog-search" id="filters" method="GET" action="{{ route('katalog.index') }}">
            <label class="keyword"><span aria-hidden="true">⚲</span><input type="search" name="cari" value="{{ $cari }}" maxlength="100" aria-label="Cari kegiatan" placeholder="Cari judul kegiatan..."></label>
            <select name="kategori" aria-label="Kategori">
                <option value="">Semua kategori</option>
                @foreach ($daftarKategori as $nama)<option @selected($nama === $kategori)>{{ $nama }}</option>@endforeach
            </select>
            <select name="lembaga" aria-label="Lembaga">
                <option value="">Semua lembaga</option>
                @foreach ($daftarLembaga as $nama)<option @selected($nama === $lembaga)>{{ $nama }}</option>@endforeach
            </select>
            <select name="status" aria-label="Status pendaftaran">
                <option value="">Semua status</option>
                <option value="open" @selected($status === 'open')>Dibuka</option>
                <option value="closed" @selected($status === 'closed')>Ditutup</option>
            </select>
            <button class="catalog-cta" type="submit">Cari</button>
        </form>
        @if ($errors->any())<p class="flash error" role="alert">{{ $errors->first() }}</p>@endif
        @if (session('gagal'))<p class="flash error" role="alert">{{ session('gagal') }}</p>@endif
        @if (session('pesan_favorit'))<p class="flash ok" role="status">{{ session('pesan_favorit') }}</p>@endif
        <section class="catalog-grid" aria-label="Daftar kegiatan">
            @forelse ($daftarKegiatan as $kegiatan)
                <article class="catalog-card">
                    <button class="catalog-hit" type="button" data-open-modal data-id="{{ $kegiatan->id_kegiatan }}" aria-label="Lihat detail {{ $kegiatan->judul }}" aria-haspopup="dialog"></button>
                    <div class="catalog-turn">
                    <div class="catalog-front">
                    <div class="catalog-cover">
                        <div class="cover-type" aria-hidden="true">
                            <small>{{ $kegiatan->nama_lembaga }}</small><strong>{{ $kegiatan->judul }}</strong><span>{{ $kegiatan->tanggal_pelaksanaan->format('d / m') }}</span>
                        </div>
                        @if ($kegiatan->poster)
                            <img src="{{ asset('storage/'.$kegiatan->poster) }}" alt="Poster {{ $kegiatan->judul }}" loading="lazy">
                        @endif
                    </div>
                        <div class="catalog-front-caption">
                            <span>{{ $kegiatan->nama_lembaga }} · {{ $kegiatan->kategori }}</span>
                            <h2>{{ $kegiatan->judul }}</h2>
                            <span class="catalog-detail-label">Lihat detail →</span>
                        </div>
                    </div>
                    <div class="catalog-info">
                        <div class="organizer"><strong>{{ $kegiatan->nama_lembaga }}</strong><span>{{ $kegiatan->pendaftaranTerbuka() ? 'Dibuka' : 'Ditutup' }}</span></div>
                        <h2>{{ $kegiatan->judul }}</h2><p>{{ $kegiatan->kategori }}</p>
                        <ul><li><i aria-hidden="true">▦</i>{{ $kegiatan->tanggal_pelaksanaan->translatedFormat('j F Y, H:i') }} WIB</li>
                            <li><i aria-hidden="true">◷</i>Batas: {{ $kegiatan->batas_pendaftaran->translatedFormat('j F Y, H:i') }} WIB</li>
                            <li><i aria-hidden="true">⌖</i>{{ $kegiatan->lokasi }}</li></ul>
                        <div class="catalog-actions"><div><small>Biaya pendaftaran</small><strong>{{ $kegiatan->biaya_pendaftaran === null ? 'Belum dicantumkan' : ($kegiatan->biaya_pendaftaran == 0 ? 'Gratis' : 'Rp'.number_format($kegiatan->biaya_pendaftaran, 0, ',', '.')) }}</strong></div>
                            <span class="catalog-cta">Lihat detail →</span></div>
                    </div>
                    </div>
                </article>
            @empty
                <div class="catalog-empty"><p>Belum ada kegiatan yang sesuai.</p><a href="{{ route('katalog.index') }}">Lihat semua kegiatan</a></div>
            @endforelse
        </section>
        <div class="catalog-pages">
            <span>Menampilkan {{ $daftarKegiatan->count() }} dari {{ $daftarKegiatan->total() }} kegiatan</span>
            @if ($daftarKegiatan->hasPages())
                <nav aria-label="Halaman katalog">
                    @if ($daftarKegiatan->previousPageUrl())<a href="{{ $daftarKegiatan->previousPageUrl() }}">Sebelumnya</a>@endif
                    @foreach ($daftarKegiatan->getUrlRange(max(1,$daftarKegiatan->currentPage()-1), min($daftarKegiatan->lastPage(),$daftarKegiatan->currentPage()+1)) as $nomor => $url)
                        <a href="{{ $url }}" @if ($nomor === $daftarKegiatan->currentPage()) aria-current="page" @endif>{{ $nomor }}</a>
                    @endforeach
                    @if ($daftarKegiatan->nextPageUrl())<a href="{{ $daftarKegiatan->nextPageUrl() }}">Berikutnya</a>@endif
                </nav>
            @endif
        </div>
    </main>
    <footer class="catalog-footer"><strong>SatuTitik.</strong><span>Katalog Kegiatan Mahasiswa FILKOM UB</span><span>{{ now()->year }}</span></footer>
    <div class="modal-backdrop" id="event-modal" aria-hidden="true">
        <section class="event-modal" role="dialog" aria-modal="true" aria-labelledby="modal-title">
            <div class="modal-head"><h2 id="modal-title"></h2><button class="modal-close" type="button" aria-label="Tutup detail">×</button></div>
            <div class="modal-content">
                @if (request()->routeIs('katalog.show') && session('gagal'))
                    <div class="flash error" role="alert">{{ session('gagal') }}</div>
                @endif
                <div class="modal-poster" id="modal-poster" tabindex="0" role="button" aria-label="Buka poster ukuran penuh"><span class="modal-tag" id="modal-tag"></span></div>
                <div class="price-bar"><div><span class="fee-label">Biaya Registrasi</span><strong class="fee-value" id="modal-fee"></strong></div><span class="remaining" id="modal-remaining"></span></div>
                <h3 class="section-title"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/></svg>Periode Pendaftaran</h3>
                <div class="period"><div class="period-row"><span>Waktu pelaksanaan:</span><strong id="modal-start"></strong></div><div class="period-row deadline-row"><span>Batas Akhir (Deadline):</span><strong id="modal-deadline"></strong></div></div>
                <h3 class="section-title"><svg viewBox="0 0 24 24" fill="currentColor"><circle cx="12" cy="12" r="10"/><path d="M12 10v7m0-10h.01" stroke="white" stroke-width="2" stroke-linecap="round"/></svg>Deskripsi &amp; Informasi Kegiatan</h3>
                <div class="description" id="modal-description"></div>
                <p class="modal-empty" id="modal-extra"></p>
                <div class="modal-actions"><a class="primary-button" id="modal-register" href="#">Daftar Sekarang</a>@auth @if (auth()->user()->peran === 'Mahasiswa')<form class="fav-form" id="modal-favorit-form" method="POST">@csrf<input type="hidden" name="_method" id="modal-favorit-method" value="POST"><button class="fav-button" id="modal-favorit-button" type="submit"></button></form>@endif @endauth<button class="back-link modal-back" type="button">Kembali ke Daftar Kegiatan</button></div>
            </div>
        </section>
    </div>
    <div class="poster-lightbox" id="poster-lightbox" aria-hidden="true">
        <button class="poster-lightbox-close" id="poster-lightbox-close" type="button" aria-label="Tutup poster">×</button>
        <img id="poster-lightbox-image" alt="Poster kegiatan ukuran penuh">
    </div>

    <script>
        const modal = document.getElementById('event-modal');
        const posterLightbox = document.getElementById('poster-lightbox');
        const posterLightboxImage = document.getElementById('poster-lightbox-image');
        let posterOpener = null;
        const detailAwal = @json(request()->route('id'));
        const detailPath = window.location.pathname;
        let tombolDetailAktif = null;
        const items = @json($modalData);
        const showModal = (id, button = null) => {
            tombolDetailAktif = button;
            const data = items.find(entry => String(entry.id) === String(id));
            if (!data) return;
            document.getElementById('modal-title').textContent = data.title;
            document.getElementById('modal-tag').textContent = data.category || 'Kegiatan';
            document.getElementById('modal-fee').textContent = data.fee;
            document.getElementById('modal-start').textContent = data.start;
            document.getElementById('modal-deadline').textContent = data.deadline;
            document.getElementById('modal-description').textContent = data.description || 'Informasi kegiatan belum tersedia.';
            document.getElementById('modal-extra').textContent = [data.org, data.location].filter(Boolean).join(' • ');
            const register = document.getElementById('modal-register');
            if (data.open) {
                register.href = data.register; register.textContent = 'Daftar Sekarang';
                register.classList.remove('is-disabled'); register.removeAttribute('aria-disabled');
            } else {
                register.removeAttribute('href'); register.textContent = 'Pendaftaran Ditutup';
                register.classList.add('is-disabled'); register.setAttribute('aria-disabled', 'true');
            }
            const favForm = document.getElementById('modal-favorit-form');
            if (favForm) {
                favForm.action = data.favoritUrl;
                document.getElementById('modal-favorit-method').value = data.favorit ? 'DELETE' : 'POST';
                document.getElementById('modal-favorit-button').textContent = data.favorit ? '♥ Hapus dari Favorit' : '♡ Simpan ke Favorit';
                favForm.classList.toggle('is-saved', !!data.favorit);
            }
            const remain = document.getElementById('modal-remaining');
            if (data.open && data.deadline !== 'Belum ditentukan') {
                const deadline = new Date(data.deadlineIso + 'T00:00:00');
                const today = new Date(); today.setHours(0,0,0,0);
                const days = Math.max(0, Math.ceil((deadline - today) / 86400000));
                remain.textContent = days ? `◷ Tersisa ${days} hari` : '◷ Batas hari ini';
            } else remain.textContent = 'Pendaftaran ditutup';
            const poster = document.getElementById('modal-poster');
            poster.querySelector('img')?.remove();
            if (data.poster) { const img = document.createElement('img'); img.src = data.poster; img.alt = 'Poster ' + data.title; poster.prepend(img); }
            modal.classList.add('open'); modal.setAttribute('aria-hidden','false'); document.body.classList.add('modal-open'); document.querySelector('.modal-close').focus();
        };
        const closeModal = () => {
            modal.classList.remove('open');
            modal.setAttribute('aria-hidden', 'true');
            document.body.classList.remove('modal-open');
            if (detailAwal && window.location.pathname === detailPath) {
                history.replaceState(null, '', document.getElementById('filters').action);
            }
            if (tombolDetailAktif) tombolDetailAktif.focus();
        };
        const openPosterLightbox = (src, alt, opener) => {
            if (!src) return;
            posterOpener = opener || null;
            posterLightboxImage.src = src;
            posterLightboxImage.alt = alt || 'Poster kegiatan ukuran penuh';
            posterLightbox.classList.add('is-open');
            posterLightbox.setAttribute('aria-hidden', 'false');
            document.body.classList.add('poster-lightbox-open');
            document.getElementById('poster-lightbox-close').focus();
        };
        const closePosterLightbox = () => {
            posterLightbox.classList.remove('is-open');
            posterLightbox.setAttribute('aria-hidden', 'true');
            document.body.classList.remove('poster-lightbox-open');
            posterLightboxImage.removeAttribute('src');
            if (posterOpener && posterOpener.isConnected) posterOpener.focus();
            posterOpener = null;
        };
        document.querySelectorAll('[data-open-modal]').forEach(button => {
            button.addEventListener('click', () => showModal(button.dataset.id, button));
        });
        for (const image of document.querySelectorAll('.catalog-cover img')) {
            image.addEventListener('error', () => image.remove(), {once: true});
            if (image.complete && !image.naturalWidth) image.remove();
        }
        document.querySelectorAll('.modal-close,.modal-back').forEach(button => button.addEventListener('click',closeModal));
        modal.addEventListener('click',event => { if(event.target === modal) closeModal(); });
        document.querySelectorAll('.poster-zoomable').forEach(image => {
            image.addEventListener('click', event => {
                event.stopPropagation();
                openPosterLightbox(image.currentSrc || image.src, image.dataset.posterTitle || image.alt, image);
            });
            image.addEventListener('keydown', event => {
                if (event.key === 'Enter' || event.key === ' ') {
                    event.preventDefault();
                    event.stopPropagation();
                    openPosterLightbox(image.currentSrc || image.src, image.dataset.posterTitle || image.alt, image);
                }
            });
        });
        const modalPoster = document.getElementById('modal-poster');
        modalPoster.addEventListener('click', event => {
            const image = modalPoster.querySelector('img');
            if (image && event.target.closest('img')) openPosterLightbox(image.currentSrc || image.src, image.alt, modalPoster);
        });
        modalPoster.addEventListener('keydown', event => {
            if ((event.key === 'Enter' || event.key === ' ') && modalPoster.querySelector('img')) {
                event.preventDefault();
                const image = modalPoster.querySelector('img');
                openPosterLightbox(image.currentSrc || image.src, image.alt, modalPoster);
            }
        });
        document.getElementById('poster-lightbox-close').addEventListener('click', closePosterLightbox);
        posterLightbox.addEventListener('click', event => { if (event.target === posterLightbox) closePosterLightbox(); });
        document.addEventListener('keydown', event => {
            if (event.key !== 'Escape') return;
            if (posterLightbox.classList.contains('is-open')) { closePosterLightbox(); return; }
            if (modal.classList.contains('open')) closeModal();
        });
        if (detailAwal !== null) showModal(detailAwal);
        </script>
    @include('partials.logout-confirm')
</body>
</html>