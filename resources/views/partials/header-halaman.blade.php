@php($pengguna = auth()->user())
@php($headerAdminKatalog = $pengguna && $pengguna->peran === 'Admin Lembaga' && request()->routeIs('katalog.*'))
<header @class(['st-header', 'st-header--admin-katalog' => $headerAdminKatalog])>
        <a class="st-header__brand" href="{{ $pengguna && $pengguna->peran === 'Admin Lembaga' ? route('admin.dashboard') : route('katalog.index') }}" aria-label="SatuTitik, beranda"><img src="{{ asset('assets/auth/student-imgVector5.svg') }}" alt=""><span>SatuTitik.</span></a>
        <nav class="st-header__nav" aria-label="Navigasi utama">
            @if ($pengguna && $pengguna->peran === 'Admin Lembaga')
                <a href="{{ route('admin.dashboard') }}" @class(['active' => request()->routeIs('admin.dashboard')])>Dashboard</a>
                <a href="{{ route('kegiatan.index') }}" @class(['active' => request()->routeIs('kegiatan.*') && ! request()->routeIs('kegiatan.riwayat')])>Kelola Kegiatan</a>
            @else
                <a href="{{ route('katalog.index') }}" @class(['active' => request()->routeIs('katalog.*')])>Katalog</a>
                @if ($pengguna)
                    <a href="{{ route('dashboard') }}" @class(['active' => request()->routeIs('dashboard')])>Dashboard Saya</a>
                    <a href="{{ route('favorit.index') }}" @class(['active' => request()->routeIs('favorit.index')])>Favorit Saya</a>
                @endif
            @endif
        </nav>
        <div class="st-header__account">
            @if ($pengguna)
                @if ($headerAdminKatalog)
                    <span class="st-header__avatar" aria-hidden="true">
                        <svg width="19" height="19" viewBox="0 0 24 24" fill="currentColor"><path d="M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm0 2c-4.1 0-7 2.1-7 4.5V21h14v-2.5c0-2.4-2.9-4.5-7-4.5Z"/></svg>
                    </span>
                @endif
                <a class="st-header__account-copy" href="{{ route('profil.edit') }}" title="Profil saya"><strong>{{ $pengguna->nama_lengkap }}</strong><span>{{ $pengguna->peran === 'Admin Lembaga' ? ($pengguna->lembaga->nama_lembaga ?? 'Admin Lembaga') : ($pengguna->nim ?? 'Mahasiswa') }}</span></a>
                <form class="st-header__logout-form logout-form" method="POST" action="{{ route('logout') }}">@csrf<button class="st-header__icon-button" type="submit" aria-label="Keluar" title="Keluar"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M14 4h5a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-5"/><path d="M3 12h11m-4-4 4 4-4 4"/></svg></button></form>
            @else
                <a class="st-header__login-link" href="{{ route('login') }}">Masuk</a>
            @endif
        </div>
    </header>
