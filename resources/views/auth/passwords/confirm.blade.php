@extends('layouts.master')

@section('title', 'Potvrdi lozinku — Trange Frange')
@section('no_footer', '1')

@section('content')
<div class="tf-auth">
    @include('partials.auth-aside', [
        'title' => 'Samo da proverimo.',
        'lead'  => 'Ova radnja je osetljiva, pa te molimo da još jednom upišeš lozinku.',
    ])
    <main class="tf-auth__main">
        <div class="tf-auth__box">
            <h1>Potvrdi lozinku</h1>
            <p class="tf-auth__lead">Upiši lozinku da nastaviš.</p>

            <form method="POST" action="{{ route('password.confirm') }}" class="tf-form" novalidate>
                @csrf
                <div class="tf-field">
                    <label class="tf-label" for="password">Lozinka</label>
                    <div class="tf-pass">
                        <input class="tf-input @error('password') is-invalid @enderror" type="password" name="password" id="password" required autocomplete="current-password" autofocus>
                        <button type="button" class="tf-pass__toggle" data-tf-toggle-pass="password" aria-label="Prikaži lozinku"><i class='bx bx-show'></i></button>
                    </div>
                    @error('password')<span class="tf-error"><i class='bx bx-error-circle'></i>{{ $message }}</span>@enderror
                </div>
                <button type="submit" class="tf-btn tf-btn--forest tf-btn--block">Potvrdi</button>
            </form>
            @if (Route::has('password.request'))
                <p class="tf-auth__switch"><a href="{{ route('password.request') }}">Zaboravio si lozinku?</a></p>
            @endif
        </div>
    </main>
</div>
@endsection
