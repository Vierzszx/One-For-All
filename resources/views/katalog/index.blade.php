<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#ffffff">
    <title>Dashboard Mahasiswa | SatuTitik</title>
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
    <style>
        .back-content .card-bottom{display:flex;flex-direction:column;align-items:stretch;gap:12px;padding-top:12px}
        .back-content .card-bottom>div:first-child{min-width:0}
        .back-content .fee-value{font-size:16px;line-height:1.25;white-space:nowrap}
        .card-actions{display:flex;align-items:center;justify-content:flex-end;gap:10px;width:100%}
        .card-actions .favorite-form{flex:0 0 auto}
        .card-actions .favorite-button,.card-actions .detail-button{min-height:42px;padding:0 15px}
        .card-actions .detail-button{flex:1;justify-content:center}
        .dashboard-link{display:inline-flex;align-items:center;justify-content:center;padding:11px 18px;border-radius:12px;background:#f0f1fa;color:#4146a3;font-size:14px;font-weight:700;white-space:nowrap;transition:background-color .18s ease,color .18s ease,transform .18s ease}
        .dashboard-link:hover{background:#4146a3;color:#fff}
        .dashboard-link:active{transform:scale(.97)}
        .dashboard-link:focus-visible{outline:2px solid #777ce0;outline-offset:3px}
        @media(max-width:380px){.card-actions{gap:7px}.card-actions .favorite-button,.card-actions .detail-button{padding:0 10px;font-size:12px}}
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
        #event-modal .primary-button.is-closed,
        #event-modal .primary-button.is-closed:hover,
        #event-modal .primary-button.is-closed:active {
            background: #bfc2ca;
            color: #fff;
            box-shadow: none;
            transform: none;
            cursor: not-allowed;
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
        .favorite-form{margin:0}.favorite-button{border:1px solid #4146a3;border-radius:9px;background:#fff;color:#4146a3;padding:10px 12px;font-size:12px;font-weight:700;cursor:pointer;white-space:nowrap}.favorite-button.is-saved{background:#eef0ff}.favorite-button:hover{background:#4146a3;color:#fff}.catalog-flash{max-width:1500px;margin:18px auto 0;padding:12px 18px;border-radius:12px;background:#eaf7ee;color:#176b31;font-weight:600}.modal-actions [hidden]{display:none}
    </style>
    <link rel="stylesheet" href="{{ asset('css/user-header.css') }}">
    <style>.modal-backdrop{z-index:200}</style>
</head>
<body>
    @php
        $mahasiswa = auth()->user();
        $favoritIds = $favoritIds ?? [];
        $modalData = $daftarKegiatan->map(function ($kegiatan) use ($favoritIds) {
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
                'deadlineIso' => $deadline ? $deadline->toDateString() : null,
                'fee' => $kegiatan->biaya_pendaftaran === null
                    ? 'Belum dicantumkan'
                    : ($kegiatan->biaya_pendaftaran == 0
                        ? 'Gratis'
                        : 'Rp ' . number_format($kegiatan->biaya_pendaftaran, 0, ',', '.')),
                'location' => $kegiatan->lokasi,
                'org' => $kegiatan->nama_lembaga,
                'open' => $deadline && now()->lte($deadline),
                'favorited' => in_array((int) $kegiatan->id_kegiatan, $favoritIds, true),
                'favoriteAdd' => route('katalog.favorit.simpan', ['id' => $kegiatan->id_kegiatan]),
                'favoriteRemove' => route('katalog.favorit.hapus', ['id' => $kegiatan->id_kegiatan]),
                'register' => route('pendaftaran.buka', ['id' => $kegiatan->id_kegiatan]),
            ];
        })->values();
    @endphp
    @include('partials.user-header', ['headerLinkLabel' => 'Dashboard', 'headerLinkUrl' => route('dashboard'), 'headerLinkTone' => 'user-header-link--blue'])
    <main>
        <section class="hero"><div class="hero-inner">
            <h1>Halo, Mahasiswa FILKOM!</h1>
            <p>Satu titik dua koma, info kegiatan lembaga FILKOM nggak lagi ke mana-mana. Tinggal pilih dan daftar aja!</p>
            <form class="filters" method="GET" action="{{ route('katalog.index') }}" id="filters">
                <label class="sr-only" for="cari">Cari kegiatan</label>
                <input class="search" id="cari" name="cari" type="search" value="{{ $cari }}" placeholder="Cari lomba, penyelenggara, atau kata kunci..." maxlength="100">
                <label class="sr-only" for="category-filter">Pilih kategori</label>
                <div class="custom-select" data-custom-select data-target="category-filter">
                    <button class="custom-select-trigger" type="button" data-select-trigger aria-label="Pilih kategori" aria-haspopup="listbox" aria-expanded="false"><span data-select-label>Semua Kategori</span><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg></button>
                    <div class="custom-select-menu" role="listbox" aria-label="Kategori kegiatan">
                        <button class="custom-select-option" type="button" role="option" data-value="" aria-selected="true">Semua Kategori</button>
                        @foreach($daftarKegiatan->pluck('kategori')->filter()->unique()->sort() as $kategori)
                            <button class="custom-select-option" type="button" role="option" data-value="{{ $kategori }}" aria-selected="false">{{ $kategori }}</button>
                        @endforeach
                    </div>
                    <select id="category-filter" hidden aria-hidden="true"><option value="">Semua Kategori</option>@foreach($daftarKegiatan->pluck('kategori')->filter()->unique()->sort() as $kategori)<option value="{{ $kategori }}">{{ $kategori }}</option>@endforeach</select>
                </div>
                <label class="sr-only" for="status-filter">Pilih status pendaftaran</label>
                @php
                    $pilihanStatus = [
                        '' => 'Semua Status',
                        'open' => 'Pendaftaran dibuka',
                        'closed' => 'Pendaftaran ditutup',
                    ];
                @endphp
                <div class="custom-select" data-custom-select data-target="status-filter">
                    <button class="custom-select-trigger" type="button" data-select-trigger aria-label="Pilih status pendaftaran" aria-haspopup="listbox" aria-expanded="false"><span data-select-label>{{ $pilihanStatus[$status] }}</span><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg></button>
                    <div class="custom-select-menu" role="listbox" aria-label="Status pendaftaran">
                        @foreach ($pilihanStatus as $nilai => $label)
                            <button class="custom-select-option"
                                    type="button"
                                    role="option"
                                    data-value="{{ $nilai }}"
                                    aria-selected="{{ $status === $nilai ? 'true' : 'false' }}">
                                {{ $label }}
                            </button>
                        @endforeach
                    </div>

                    <select id="status-filter" name="status" hidden aria-hidden="true">
                        @foreach ($pilihanStatus as $nilai => $label)
                            <option value="{{ $nilai }}" @selected($status === $nilai)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <label class="sr-only" for="org-filter">Pilih lembaga</label>
                <div class="custom-select" data-custom-select data-target="org-filter">
                    <button class="custom-select-trigger" type="button" data-select-trigger aria-label="Pilih lembaga" aria-haspopup="listbox" aria-expanded="false"><span data-select-label>{{ $lembaga === '' ? 'Semua Lembaga' : $lembaga }}</span><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg></button>
                    <div class="custom-select-menu" role="listbox" aria-label="Lembaga penyelenggara">
                        <button class="custom-select-option" type="button" role="option" data-value="" aria-selected="{{ $lembaga === '' ? 'true' : 'false' }}">Semua Lembaga</button>
                        @foreach ($daftarLembaga as $namaLembaga)
                            <button class="custom-select-option"
                                    type="button"
                                    role="option"
                                    data-value="{{ $namaLembaga }}"
                                    aria-selected="{{ $lembaga === $namaLembaga ? 'true' : 'false' }}">
                                {{ $namaLembaga }}
                            </button>
                        @endforeach
                    </div>
                    <select id="org-filter" name="lembaga" hidden aria-hidden="true">
                        <option value="">Semua Lembaga</option>
                    
                        @foreach ($daftarLembaga as $namaLembaga)
                            <option value="{{ $namaLembaga }}" @selected($lembaga === $namaLembaga)>{{ $namaLembaga }}</option>
                        @endforeach
                    </select>
                </div>
            </form>
            @error('cari')<p role="alert">{{ $message }}</p>@enderror
        </div></section>
        @if (session('sukses'))<p class="catalog-flash" role="status">{{ session('sukses') }}</p>@endif
        <section class="content" aria-label="Daftar kegiatan">
            <div class="results-head"><h2>Kegiatan untukmu</h2><span class="result-count" id="result-count"></span></div>
            <div class="cards" id="cards">
                @forelse($daftarKegiatan as $kegiatan)
                    @php
                        $mulai = $kegiatan->tanggal_pelaksanaan ? \Illuminate\Support\Carbon::parse($kegiatan->tanggal_pelaksanaan) : null;
                        $deadline = $kegiatan->batas_pendaftaran ? \Illuminate\Support\Carbon::parse($kegiatan->batas_pendaftaran) : null;
                        $isOpen = $deadline && now()->lte($deadline);
                        $orgName = $kegiatan->nama_lembaga;
                    @endphp
                    <article class="event-card" tabindex="0" aria-label="{{ $kegiatan->judul }}. Arahkan kursor, tekan Enter, atau ketuk untuk membalik kartu." data-category="{{ mb_strtolower($kegiatan->kategori ?? '') }}" data-org="{{ mb_strtolower($orgName) }}" data-status="{{ $isOpen ? 'open' : 'closed' }}" data-search="{{ mb_strtolower(($kegiatan->judul ?? '').' '.($kegiatan->kategori ?? '').' '.$orgName) }}">
                        <div class="card-inner">
                            <div class="card-face card-front">
                                @if($kegiatan->poster)
                                    <img src="{{ asset('storage/'.$kegiatan->poster) }}" alt="Poster {{ $kegiatan->judul }}" class="poster-zoomable" data-poster-title="{{ $kegiatan->judul }}" tabindex="0" role="button" loading="lazy">
                                @else
                                    <div class="poster-placeholder">Poster kegiatan</div>
                                @endif
                                <span class="tag">{{ $kegiatan->kategori ?? 'Kegiatan' }}</span>
                                <span class="status {{ $isOpen ? '' : 'closed' }}">{{ $isOpen ? 'OPEN' : 'CLOSE' }}</span>
                            </div>
                            <div class="card-face card-back">
                                <div class="back-poster">
                                    @if($kegiatan->poster)
                                        <img src="{{ asset('storage/'.$kegiatan->poster) }}" alt="Poster {{ $kegiatan->judul }}" class="poster-zoomable" data-poster-title="{{ $kegiatan->judul }}" tabindex="0" role="button" loading="lazy">
                                    @else
                                        <div class="poster-placeholder">Poster kegiatan</div>
                                    @endif
                                    <span class="tag">{{ $kegiatan->kategori ?? 'Kegiatan' }}</span>
                                </div>
                                <div class="back-content">
                                    <p class="org-line">{{ $orgName }} <span class="dept">• {{ $kegiatan->kategori ?? 'Kegiatan' }}</span></p>
                                    <h3 class="card-title">{{ $kegiatan->judul }}</h3>
                                    <div class="meta">
                                        <p><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/></svg>{{ $mulai ? $mulai->translatedFormat('d M Y, H:i') : 'Jadwal menyusul' }}</p>
                                        <p class="deadline"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>Batas: {{ $deadline ? $deadline->translatedFormat('d M Y, H:i') : 'Belum ditentukan' }}</p>
                                        <p><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg>{{ $kegiatan->lokasi ?: 'Lokasi menyusul' }}</p>
                                    </div>
                                    <div class="card-bottom">
                                        <div><span class="fee-label">Biaya Registrasi</span><strong class="fee-value">
                                                @if ($kegiatan->biaya_pendaftaran === null)
                                                    Belum dicantumkan
                                                @elseif ($kegiatan->biaya_pendaftaran == 0)
                                                    Gratis
                                                @else
                                                    Rp {{ number_format($kegiatan->biaya_pendaftaran, 0, ',', '.') }}
                                                @endif
                                            </strong></div>
                                        <div class="card-actions">
                                            @if (auth()->check() && auth()->user()->peran === 'Mahasiswa')
                                                @php($isFavorit = in_array((int) $kegiatan->id_kegiatan, $favoritIds ?? [], true))
                                                <form class="favorite-form" method="POST" action="{{ $isFavorit ? route('katalog.favorit.hapus', ['id' => $kegiatan->id_kegiatan]) : route('katalog.favorit.simpan', ['id' => $kegiatan->id_kegiatan]) }}">
                                                    @csrf
                                                    @if ($isFavorit) @method('DELETE') @endif
                                                    <button class="favorite-button {{ $isFavorit ? 'is-saved' : '' }}" type="submit">{{ $isFavorit ? 'Hapus' : 'Favorit' }}</button>
                                                </form>
                                            @endif
                                            <button class="detail-button" type="button" data-open-modal data-id="{{ $kegiatan->id_kegiatan }}">Lihat Detail <span aria-hidden="true">→</span></button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="empty"><h2>Tidak ada kegiatan yang sesuai dengan filter.</h2><p>Coba ubah kata pencarian atau pilihan filter.</p></div>
                @endforelse
            </div>
            <p class="empty" id="no-filter-results" hidden>Tidak ada kegiatan yang sesuai dengan filter.</p>
        </section>
    </main>
    <div class="modal-backdrop" id="event-modal" aria-hidden="true">
        <section class="event-modal" role="dialog" aria-modal="true" aria-labelledby="modal-title">
            <div class="modal-head"><h2 id="modal-title"></h2><button class="modal-close" type="button" aria-label="Tutup detail">×</button></div>
            <div class="modal-content">
                <div class="modal-poster" id="modal-poster" tabindex="0" role="button" aria-label="Buka poster ukuran penuh"><span class="modal-tag" id="modal-tag"></span></div>
                <div class="price-bar"><div><span class="fee-label">Biaya Registrasi</span><strong class="fee-value" id="modal-fee"></strong></div><span class="remaining" id="modal-remaining"></span></div>
                <h3 class="section-title"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/></svg>Periode Pendaftaran</h3>
                <div class="period"><div class="period-row"><span>Tanggal Pelaksanaan:</span><strong id="modal-start"></strong></div><div class="period-row deadline-row"><span>Batas Akhir (Deadline):</span><strong id="modal-deadline"></strong></div></div>
                <h3 class="section-title"><svg viewBox="0 0 24 24" fill="currentColor"><circle cx="12" cy="12" r="10"/><path d="M12 10v7m0-10h.01" stroke="white" stroke-width="2" stroke-linecap="round"/></svg>Deskripsi &amp; Informasi Kegiatan</h3>
                <div class="description" id="modal-description"></div>
                <p class="modal-empty" id="modal-extra"></p>
                <div class="modal-actions">
                    @if (auth()->check() && auth()->user()->peran === 'Mahasiswa')
                        <form method="POST" id="modal-favorite-form" action="#">
                            @csrf
                            <input type="hidden" name="_method" id="modal-favorite-method" value="">
                            <button class="favorite-button" id="modal-favorite-button" type="submit">Favorit</button>
                        </form>
                    @endif
                    <a class="primary-button" id="modal-register" href="#">Daftar Sekarang</a>
                    <button class="back-link modal-back" type="button">Kembali ke Daftar Kegiatan</button>
                </div>
            </div>
        </section>
    </div>
    <div class="poster-lightbox" id="poster-lightbox" aria-hidden="true">
        <button class="poster-lightbox-close" id="poster-lightbox-close" type="button" aria-label="Tutup poster">×</button>
        <img id="poster-lightbox-image" alt="Poster kegiatan ukuran penuh">
    </div>

    <script>
        const modal = document.getElementById('event-modal');
        const registerButton = document.getElementById('modal-register');
        registerButton.addEventListener('click', event => {
            if (registerButton.getAttribute('aria-disabled') === 'true') event.preventDefault();
        });
        const posterLightbox = document.getElementById('poster-lightbox');
        const posterLightboxImage = document.getElementById('poster-lightbox-image');
        let posterOpener = null;
        const cards = [...document.querySelectorAll('.event-card')];
        const esc = (value) => String(value ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
        const showModal = (card) => {
            const item = @json($modalData);
            const data = item.find(entry => String(entry.id) === card.querySelector('[data-open-modal]').dataset.id);
            if (!data) return;
            document.getElementById('modal-title').textContent = data.title;
            document.getElementById('modal-tag').textContent = data.category || 'Kegiatan';
            document.getElementById('modal-fee').textContent = data.fee;
            document.getElementById('modal-start').textContent = data.start;
            document.getElementById('modal-deadline').textContent = data.deadline;
            document.getElementById('modal-description').textContent = data.description || 'Informasi kegiatan belum tersedia.';
            document.getElementById('modal-extra').textContent = [data.org, data.location].filter(Boolean).join(' • ');
            registerButton.href = data.open ? data.register : '#';
            registerButton.hidden = false;
            registerButton.classList.toggle('is-closed', !data.open);
            registerButton.setAttribute('aria-disabled', String(!data.open));
            registerButton.tabIndex = data.open ? 0 : -1;
            registerButton.textContent = data.open ? 'Daftar Sekarang' : 'Pendaftaran Ditutup';
            const favoriteForm = document.getElementById('modal-favorite-form');
            if (favoriteForm) {
                favoriteForm.action = data.favorited ? data.favoriteRemove : data.favoriteAdd;
                document.getElementById('modal-favorite-method').value = data.favorited ? 'DELETE' : '';
                document.getElementById('modal-favorite-button').textContent = data.favorited ? 'Hapus' : 'Favorit';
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
        const closeModal = () => { modal.classList.remove('open'); modal.setAttribute('aria-hidden','true'); document.body.classList.remove('modal-open'); };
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
        document.querySelectorAll('.event-card').forEach(card => {
            card.addEventListener('click', event => {
                if (event.target.closest('button, a, form')) return;
                if (window.matchMedia('(hover: none)').matches) card.classList.toggle('is-flipped');
            });
            card.addEventListener('keydown', event => {
                if ((event.key === 'Enter' || event.key === ' ') && !event.target.closest('button, a, form')) {
                    event.preventDefault();
                    card.classList.toggle('is-flipped');
                }
            });
        });
        document.querySelectorAll('[data-open-modal]').forEach(button => button.addEventListener('click', () => showModal(button.closest('.event-card'))));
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
        document.querySelectorAll('[data-custom-select]').forEach(control => {
            const select = document.getElementById(control.dataset.target);
            const trigger = control.querySelector('[data-select-trigger]');
            const label = trigger.querySelector('[data-select-label]');
            const menu = control.querySelector('[role="listbox"]');
            const options = [...menu.querySelectorAll('[role="option"]')];
            const close = () => { control.classList.remove('is-open'); trigger.setAttribute('aria-expanded', 'false'); };
            const open = () => { control.classList.add('is-open'); trigger.setAttribute('aria-expanded', 'true'); };
            const choose = option => {
                select.value = option.dataset.value;
                label.textContent = option.textContent.trim();
                options.forEach(item => item.setAttribute('aria-selected', String(item === option)));
                close();
                select.dispatchEvent(new Event('change', { bubbles: true }));
                trigger.focus();
            };
            trigger.addEventListener('click', () => control.classList.contains('is-open') ? close() : open());
            trigger.addEventListener('keydown', event => {
                if (event.key === 'Escape' && control.classList.contains('is-open')) {
                    event.preventDefault(); close(); return;
                }
                if (['ArrowDown', 'Enter', ' '].includes(event.key)) {
                    event.preventDefault(); open();
                    const selected = options.findIndex(option => option.dataset.value === select.value);
                    options[Math.max(0, selected)].focus();
                }
            });
            options.forEach((option, index) => {
                option.addEventListener('click', () => choose(option));
                option.addEventListener('keydown', event => {
                    if (event.key === 'Escape') { event.preventDefault(); close(); trigger.focus(); }
                    else if (event.key === 'ArrowDown' || event.key === 'ArrowUp' || event.key === 'Home' || event.key === 'End') {
                        event.preventDefault();
                        const next = event.key === 'Home' ? 0 : event.key === 'End' ? options.length - 1 : (index + (event.key === 'ArrowDown' ? 1 : options.length - 1)) % options.length;
                        options[next].focus();
                    } else if (event.key === 'Enter' || event.key === ' ') { event.preventDefault(); choose(option); }
                });
            });
            document.addEventListener('click', event => { if (!control.contains(event.target)) close(); });
        });
        const category = document.getElementById('category-filter'), status = document.getElementById('status-filter'), org = document.getElementById('org-filter'), search = document.getElementById('cari');
        const filterCards = () => {
            let visible = 0; const term = search.value.trim().toLocaleLowerCase('id');
            cards.forEach(card => {
                const matches = (!category.value || card.dataset.category === category.value.toLocaleLowerCase('id')) && (!status.value || card.dataset.status === status.value) && (!org.value || card.dataset.org === org.value.toLocaleLowerCase('id')) && (!term || card.dataset.search.includes(term));
                card.hidden = !matches; if(matches) visible++;
            });
            document.getElementById('result-count').textContent = visible + ' kegiatan';
            document.getElementById('no-filter-results').hidden = visible !== 0;
        };
        function terapkanFilterKatalog() {
            const url = new URL(window.location.href);
        
            function aturParameter(nama, nilai) {
                if (nilai === '') {
                    url.searchParams.delete(nama);
                } else {
                    url.searchParams.set(nama, nilai);
                }
            }
        
            aturParameter('cari', search.value.trim());
            aturParameter('lembaga', org.value);
            aturParameter('status', status.value);
        
            window.location.assign(url.toString());
        }
        
        org.addEventListener('change', terapkanFilterKatalog);
        status.addEventListener('change', terapkanFilterKatalog);
        search.addEventListener('input',filterCards); filterCards();
        </script>
    @include('partials.logout-confirm')
</body>
</html>
