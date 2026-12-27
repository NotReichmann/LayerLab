<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#111016">
    <title>@yield('title', 'LayerLab account')</title>
    @vite(['resources/css/app.css', 'resources/js/auth.js'])
</head>
<body class="auth-page">
    <header class="auth-header">
        <a class="brand" href="{{ route('home') }}" aria-label="LayerLab home">
            <span class="brand-mark" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none"><path d="m12 3 8 4.5v9L12 21l-8-4.5v-9L12 3Z" fill="currentColor"/><path d="m7.5 9 4.5 2.5L16.5 9M7.5 12l4.5 2.5 4.5-2.5M7.5 15l4.5 2.5 4.5-2.5" stroke="#111016" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </span>
            <span>Layer<span class="brand-light">Lab</span></span>
        </a>
        <label class="auth-language-label">
            <span class="sr-only">Language</span>
            <select id="auth-language-select" aria-label="Language">
                <option value="en">EN</option>
                <option value="id">ID</option>
                <option value="es">ES</option>
            </select>
        </label>
    </header>
    <main class="auth-shell">
        @yield('auth-content')
    </main>
    <footer class="auth-footer"><a href="{{ route('home') }}">LayerLab</a><span data-i18n="authFooter">/ 3D print studio for curious makers</span></footer>
</body>
</html>
