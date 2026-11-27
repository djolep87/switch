@extends('layouts.master')

@section('title', 'Nova lozinka — Trange Frange')
@section('no_footer', '1')

@section('content')
<div class="tf-auth">
    @include('partials.auth-aside', [
        'title' => 'Još samo jedan korak.',
        'lead'  => 'Izaberi novu lozinku i odmah se vraćaš razmenama.',
    ])
    <main class="tf-auth__main">
        <div class="tf-auth__box">
            <h1>Postavi novu lozinku</h1>
            <p class="tf-auth__lead">Lozinka treba da ima najmanje 8 karaktera.</p>

            <form method="POST" action="{{ route('password.update') }}" class="tf-form" novalidate>
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">

                <div class="tf-field">
                    <label class="tf-label" for="email">Email adresa</label>
                    <input class="tf-input @error('email') is-invalid @enderror" type="email" name="email" id="email" value="{{ $email ?? old('email') }}" required autocomplete="email">
                    @error('email')<span class="tf-error"><i class='bx bx-error-circle'></i>{{ $message }}</span>@enderror
                </div>

                <div class="tf-field">
                    <label class="tf-label" for="password">Nova lozinka</label>
                    <div class="tf-pass">
                        <input class="tf-input @error('password') is-invalid @enderror" type="password" name="password" id="password" required autocomplete="new-password" autofocus>
                        <button type="button" class="tf-pass__toggle" data-tf-toggle-pass="password" aria-label="Prikaži lozinku"><i class='bx bx-show'></i></button>
                    </div>
                    @error('password')<span class="tf-error"><i class='bx bx-error-circle'></i>{{ $message }}</span>@enderror
                </div>

                <div class="tf-field">
                    <label class="tf-label" for="password_confirmation">Ponovi novu lozinku</label>
                    <div class="tf-pass">
                        <input class="tf-input" type="password" name="password_confirmation" id="password_confirmation" required autocomplete="new-password">
                        <button type="button" class="tf-pass__toggle" data-tf-toggle-pass="password_confirmation" aria-label="Prikaži lozinku"><i class='bx bx-show'></i></button>
                    </div>
                </div>

                <button type="submit" class="tf-btn tf-btn--forest tf-btn--block">Sačuvaj novu lozinku</button>
            </form>
        </div>
    </main>
</div>
@endsection
