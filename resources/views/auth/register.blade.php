@extends('layouts.guest')

@section('title', 'Create account — LayerLab')
@section('auth-content')
    <section class="auth-card panel" aria-labelledby="auth-title">
        <div class="section-kicker"><span class="kicker-dot"></span><span data-i18n="authRegisterEyebrow">START MAKING</span></div>
        <h1 id="auth-title" data-i18n="authRegisterTitle">Create your account</h1>
        <p class="auth-intro" data-i18n="authRegisterDescription">Save your workspace and get print quotes for your region.</p>

        <form method="POST" action="{{ route('register.store') }}" class="auth-form">
            @csrf
            <div class="auth-field">
                <label for="name" data-i18n="nameLabel">Name</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" autocomplete="name" maxlength="255" required autofocus aria-invalid="{{ $errors->has('name') ? 'true' : 'false' }}" @if ($errors->has('name')) aria-describedby="name-error" @endif>
                @error('name')<p class="auth-error" id="name-error">{{ $message }}</p>@enderror
            </div>
            <div class="auth-field">
                <label for="email" data-i18n="emailLabel">Email address</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" maxlength="255" required aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}" @if ($errors->has('email')) aria-describedby="email-error" @endif>
                @error('email')<p class="auth-error" id="email-error">{{ $message }}</p>@enderror
            </div>
            <div class="auth-field">
                <label for="password" data-i18n="passwordLabel">Password</label>
                <input id="password" name="password" type="password" autocomplete="new-password" minlength="8" required aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}" @if ($errors->has('password')) aria-describedby="password-error" @endif>
                <span class="auth-hint" data-i18n="passwordHint">Use at least 8 characters.</span>
                @error('password')<p class="auth-error" id="password-error">{{ $message }}</p>@enderror
            </div>
            <div class="auth-field">
                <label for="password_confirmation" data-i18n="passwordConfirmationLabel">Confirm password</label>
                <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" minlength="8" required>
            </div>
            <button class="button button-primary auth-submit" type="submit" data-i18n="registerSubmit">Create account</button>
        </form>
        <p class="auth-switch"><span data-i18n="alreadyAccount">Already have an account?</span> <a href="{{ route('login') }}" data-i18n="signIn">Sign in</a></p>
    </section>
@endsection
