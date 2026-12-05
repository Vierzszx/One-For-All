<header class="topbar" id="user-header">
    <a class="brand" href="{{ route('katalog.index') }}" aria-label="SatuTitik, beranda">
        <img src="{{ asset('assets/auth/student-imgVector5.svg') }}" alt="" class="brand-logo">
        <span>SatuTitik.</span>
    </a>
    <div class="account">
        <span class="avatar" aria-hidden="true"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm0 2c-4.1 0-7 2.1-7 4.5V21h14v-2.5c0-2.4-2.9-4.5-7-4.5Z"/></svg></span>
        <span class="account-copy"><strong>{{ auth()->user()->nama_lengkap ?? 'Mahasiswa FILKOM' }}</strong><span>{{ auth()->user()->nim ?? 'Temukan kegiatanmu' }}</span></span>
        @if (auth()->check() && auth()->user()->peran === 'Mahasiswa')
            <a class="user-header-link {{ $headerLinkTone ?? 'user-header-link--blue' }}" href="{{ $headerLinkUrl }}">{{ $headerLinkLabel }}</a>
        @endif
        @auth
            <form class="logout-form" method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="icon-button" type="submit" aria-label="Keluar" title="Keluar"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M14 4h5a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-5"/><path d="M3 12h11m-4-4 4 4-4 4"/></svg></button>
            </form>
        @endauth
    </div>
</header>
