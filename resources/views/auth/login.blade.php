@extends('layouts.guest')

@section('title', 'Sign in — LayerLab')
@section('auth-content')
    <section class="auth-card panel" aria-labelledby="auth-title">
        <div class="section-kicker"><span class="kicker-dot"></span><span data-i18n="authLoginEyebrow">WELCOME BACK</span></div>
        <h1 id="auth-title" data-i18n="authLoginTitle">Sign in to LayerLab</h1>
        <p class="auth-intro" data-i18n="authLoginDescription">Open your workspace and pick up where you left off.</p>

        <form method="POST" action="{{ route('login.store') }}" class="auth-form">
            @csrf
            <div class="auth-field">
                <label for="email" data-i18n="emailLabel">Email address</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required autofocus aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}" @if ($errors->has('email')) aria-describedby="email-error" @endif>
                @error('email')<p class="auth-error" id="email-error">{{ $message }}</p>@enderror
            </div>
            <div class="auth-field">
                <label for="password" data-i18n="passwordLabel">Password</label>
                <input id="password" name="password" type="password" autocomplete="current-password" required aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}" @if ($errors->has('password')) aria-describedby="password-error" @endif>
                @error('password')<p class="auth-error" id="password-error">{{ $message }}</p>@enderror
            </div>
            <label class="remember-field"><input name="remember" type="checkbox" value="1" @checked(old('remember'))><span data-i18n="rememberMe">Remember me</span></label>
            <button class="button button-primary auth-submit" type="submit" data-i18n="loginSubmit">Sign in</button>
        </form>
        <p class="auth-switch"><span data-i18n="noAccount">New to LayerLab?</span> <a href="{{ route('register') }}" data-i18n="registerLink">Create an account</a></p>
    </section>
@endsection
