@extends('layouts.master')

@section('title', 'Prijava — Trange Frange')
@section('no_footer', '1')

@section('content')
<div class="tf-auth">
    @include('partials.auth-aside', [
        'title' => 'Dobro došao nazad.',
        'lead'  => 'Prijavi se da vidiš ponude, poruke i oglase koje pratiš.',
    ])

    <main class="tf-auth__main">
        <div class="tf-auth__box">
            <h1>Prijava</h1>
            <p class="tf-auth__lead">Nemaš nalog? <a href="{{ route('register') }}">Napravi ga za minut</a></p>

            @if (session('status'))
                <div class="tf-alert tf-alert--success" role="status" style="margin-bottom:18px"><i class='bx bx-check-circle'></i><span>{{ session('status') }}</span></div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="tf-form" novalidate>
                @csrf

                @if ($errors->any())
                    <div class="tf-alert tf-alert--danger" role="alert">
                        <i class='bx bx-error-circle'></i>
                        <span>{{ $errors->first('email') ?: $errors->first('password') ?: $errors->first() }}</span>
                    </div>
                @endif

                <div class="tf-field">
                    <label class="tf-label" for="email">Email adresa</label>
                    <input class="tf-input @error('email') is-invalid @enderror" type="email" name="email" id="email"
                           value="{{ old('email') }}" required autocomplete="email" autofocus placeholder="ime@primer.rs">
                </div>

                <div class="tf-field">
                    <label class="tf-label" for="password">Lozinka</label>
                    <div class="tf-pass">
                        <input class="tf-input @error('password') is-invalid @enderror" type="password" name="password" id="password"
                               required autocomplete="current-password">
                        <button type="button" class="tf-pass__toggle" data-tf-toggle-pass="password" aria-label="Prikaži lozinku"><i class='bx bx-show'></i></button>
                    </div>
                </div>

                <div class="tf-auth__between">
                    <a class="tf-auth__forgot" href="{{ route('password.request') }}">Zaboravio si lozinku?</a>
                </div>

                <label class="tf-check">
                    <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                    <span>Zapamti me na ovom uređaju</span>
                </label>

                <button type="submit" class="tf-btn tf-btn--forest tf-btn--block">Prijavi se</button>
            </form>
        </div>
    </main>
</div>
@endsection
