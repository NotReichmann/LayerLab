<header class="site-header">
    <a class="brand" href="{{ route('home') }}" aria-label="LayerLab home">
        <span class="brand-mark" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none"><path d="m12 3 8 4.5v9L12 21l-8-4.5v-9L12 3Z" fill="currentColor"/><path d="m7.5 9 4.5 2.5L16.5 9M7.5 12l4.5 2.5 4.5-2.5M7.5 15l4.5 2.5 4.5-2.5" stroke="#111016" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </span>
        <span>Layer<span class="brand-light">Lab</span></span>
    </a>

    <nav class="main-nav" aria-label="Main navigation">
        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}" @if (request()->routeIs('home')) aria-current="page" @endif data-i18n="navHome"><span>⌂</span> Home</a>
        <a class="nav-link {{ request()->routeIs('workspace') ? 'active' : '' }}" href="{{ route('workspace') }}" @if (request()->routeIs('workspace')) aria-current="page" @endif data-i18n="navWorkspace"><span>⬡</span> Workspace</a>
        <a class="nav-link {{ request()->routeIs('models') ? 'active' : '' }}" href="{{ route('models') }}" @if (request()->routeIs('models')) aria-current="page" @endif data-i18n="navModels"><span>▦</span> Model library</a>
        <a class="nav-link {{ request()->routeIs('guide') ? 'active' : '' }}" href="{{ route('guide') }}" @if (request()->routeIs('guide')) aria-current="page" @endif data-i18n="navGuide"><span>▤</span> Print guide</a>
        <a class="nav-link {{ request()->routeIs('printers') ? 'active' : '' }}" href="{{ route('printers') }}" @if (request()->routeIs('printers')) aria-current="page" @endif data-i18n="navPrinters"><span>▧</span> Compare printers</a>
    </nav>

    <div class="header-actions">
        <label class="select-wrap region-select">
            <span class="sr-only">Region and currency</span>
            <span class="select-icon" aria-hidden="true">◎</span>
            <select id="region-select" aria-label="Region and currency">
                @foreach ($regions as $region)
                    <option value="{{ $region->code }}" @selected($region->code === 'us')>{{ $region->name }} · {{ $region->currency }}</option>
                @endforeach
            </select>
        </label>
        <label class="select-wrap language-select">
            <span class="sr-only">Language</span>
            <select id="language-select" aria-label="Language">
                <option value="en">EN</option>
                <option value="id">ID</option>
                <option value="es">ES</option>
            </select>
        </label>
        <button class="icon-button theme-toggle" type="button" aria-label="Toggle color theme" title="Toggle color theme">☼</button>
        <button class="button button-primary header-order" type="button" data-open-dialog="order-dialog"><span aria-hidden="true">▣</span> <span data-i18n="orderPrint">Order a print</span></button>
        @guest
            <div class="auth-links">
                <a class="auth-link" href="{{ route('login') }}"><span class="auth-link-icon">↪</span><span class="auth-link-label" data-i18n="signIn">Sign in</span></a>
                <a class="auth-link auth-register" href="{{ route('register') }}"><span class="auth-link-icon">＋</span><span class="auth-link-label" data-i18n="createAccount">Create account</span></a>
            </div>
        @endguest
        @auth
            <span class="header-user">{{ Auth::user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}" class="header-logout-form">
                @csrf
                <button class="auth-link header-logout" type="submit"><span class="auth-link-icon">↪</span><span class="auth-link-label" data-i18n="signOut">Sign out</span></button>
            </form>
        @endauth
    </div>
</header>
