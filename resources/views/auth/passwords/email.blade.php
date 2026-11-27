@extends('layouts.master')

@section('title', 'Zaboravljena lozinka — Trange Frange')
@section('no_footer', '1')

@section('content')
<div class="tf-auth">
    @include('partials.auth-aside', [
        'title' => 'Desi se svakome.',
        'lead'  => 'Upiši email adresu naloga i poslaćemo ti link za novu lozinku.',
    ])
    <main class="tf-auth__main">
        <div class="tf-auth__box">
            <h1>Nova lozinka</h1>
            <p class="tf-auth__lead">Poslaćemo ti link za postavljanje nove lozinke.</p>

            @if (session('status'))
                <div class="tf-alert tf-alert--success" role="status" style="margin-bottom:18px">
                    <i class='bx bx-check-circle'></i><span>{{ session('status') }} Proveri i folder za neželjenu poštu.</span>
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}" class="tf-form" novalidate>
                @csrf
                <div class="tf-field">
                    <label class="tf-label" for="email">Email adresa</label>
                    <input class="tf-input @error('email') is-invalid @enderror" type="email" name="email" id="email" value="{{ old('email') }}" required autocomplete="email" autofocus placeholder="ime@primer.rs">
                    @error('email')<span class="tf-error"><i class='bx bx-error-circle'></i>{{ $message }}</span>@enderror
                </div>
                <button type="submit" class="tf-btn tf-btn--forest tf-btn--block">Pošalji link</button>
            </form>
            <p class="tf-auth__switch">Setio si se? <a href="{{ route('login') }}">Nazad na prijavu</a></p>
        </div>
    </main>
</div>
@endsection
