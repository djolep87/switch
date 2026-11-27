@extends('layouts.master')

@section('title', 'Registracija — Trange Frange')
@section('no_footer', '1')

@section('content')
<div class="tf-auth">
    @include('partials.auth-aside', [
        'title' => 'Tvoje stvari zaslužuju drugu šansu.',
        'lead'  => 'Napravi nalog, postavi prvi oglas i ponudi razmenu ljudima iz svog grada.',
    ])

    <main class="tf-auth__main">
        <div class="tf-auth__box tf-auth__box--wide">
            <h1>Napravi nalog</h1>
            <p class="tf-auth__lead">Već imaš nalog? <a href="{{ route('login') }}">Prijavi se</a></p>

            <form method="POST" action="{{ route('register') }}" class="tf-form" id="registerForm" novalidate>
                @csrf

                @if ($errors->any())
                    <div class="tf-alert tf-alert--danger" role="alert">
                        <i class='bx bx-error-circle'></i>
                        <span>
                            Proveri označena polja.
                            @error('email') @if (str_contains($message, 'već') || str_contains($message, 'taken') || str_contains($message, 'zauzet')) Ako već imaš nalog, <a href="{{ route('login') }}">prijavi se</a>. @endif @enderror
                        </span>
                    </div>
                @endif

                <div class="tf-form__row">
                    <div class="tf-field">
                        <label class="tf-label" for="firstName">Ime</label>
                        <input class="tf-input @error('firstName') is-invalid @enderror" type="text" name="firstName" id="firstName" required autocomplete="given-name" value="{{ old('firstName') }}">
                        @error('firstName')<span class="tf-error"><i class='bx bx-error-circle'></i>{{ $message }}</span>@enderror
                    </div>
                    <div class="tf-field">
                        <label class="tf-label" for="lastName">Prezime</label>
                        <input class="tf-input @error('lastName') is-invalid @enderror" type="text" name="lastName" id="lastName" required autocomplete="family-name" value="{{ old('lastName') }}">
                        @error('lastName')<span class="tf-error"><i class='bx bx-error-circle'></i>{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="tf-field">
                    <label class="tf-label" for="email">Email adresa</label>
                    <input class="tf-input @error('email') is-invalid @enderror" type="email" name="email" id="email" required autocomplete="email" placeholder="ime@primer.rs" value="{{ old('email') }}">
                    @error('email')<span class="tf-error"><i class='bx bx-error-circle'></i>{{ $message }}</span>@enderror
                </div>

                <div class="tf-form__row">
                    <div class="tf-field">
                        <label class="tf-label" for="password">Lozinka <small>(najmanje 8 karaktera)</small></label>
                        <div class="tf-pass">
                            <input class="tf-input @error('password') is-invalid @enderror" type="password" name="password" id="password" required autocomplete="new-password" minlength="8">
                            <button type="button" class="tf-pass__toggle" data-tf-toggle-pass="password" aria-label="Prikaži lozinku"><i class='bx bx-show'></i></button>
                        </div>
                    </div>
                    <div class="tf-field">
                        <label class="tf-label" for="password_confirmation">Ponovi lozinku</label>
                        <div class="tf-pass">
                            <input class="tf-input @error('password') is-invalid @enderror" type="password" name="password_confirmation" id="password_confirmation" required autocomplete="new-password">
                            <button type="button" class="tf-pass__toggle" data-tf-toggle-pass="password_confirmation" aria-label="Prikaži lozinku"><i class='bx bx-show'></i></button>
                        </div>
                    </div>
                </div>
                @error('password')<span class="tf-error" style="margin-top:-10px"><i class='bx bx-error-circle'></i>{{ $message }}</span>@enderror

                <p class="tf-auth__section">Kontakt za razmenu</p>
                <span class="tf-hint" style="margin-top:-12px">Grad i telefon vidi samo osoba sa kojom dogovoriš razmenu.</span>

                <div class="tf-form__row">
                    <div class="tf-field">
                        <label class="tf-label" for="phone">Telefon</label>
                        <input class="tf-input @error('phone') is-invalid @enderror" type="tel" name="phone" id="phone" required autocomplete="tel" placeholder="06x xxx xxxx" value="{{ old('phone') }}">
                        @error('phone')<span class="tf-error"><i class='bx bx-error-circle'></i>{{ $message }}</span>@enderror
                    </div>
                    <div class="tf-field">
                        <label class="tf-label" for="country">Zemlja</label>
                        <select class="tf-select" id="country" name="country">
                            <option selected>Srbija</option>
                        </select>
                    </div>
                </div>

                <div class="tf-form__row">
                    <div class="tf-field">
                        <label class="tf-label" for="city">Grad</label>
                        <input class="tf-input @error('city') is-invalid @enderror" type="text" name="city" id="city" required autocomplete="address-level2" value="{{ old('city') }}">
                        @error('city')<span class="tf-error"><i class='bx bx-error-circle'></i>{{ $message }}</span>@enderror
                    </div>
                    <div class="tf-field">
                        <label class="tf-label" for="address">Adresa</label>
                        <input class="tf-input @error('address') is-invalid @enderror" type="text" name="address" id="address" required autocomplete="street-address" value="{{ old('address') }}">
                        @error('address')<span class="tf-error"><i class='bx bx-error-circle'></i>{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="tf-field">
                    <label class="tf-check">
                        <input type="checkbox" name="accepted" id="accepted" value="1" required {{ old('accepted') ? 'checked' : '' }}>
                        <span>Slažem se sa <a href="/uslovi" target="_blank" rel="noopener">uslovima korišćenja</a></span>
                    </label>
                    <span class="tf-error" id="acceptedError" @if (!$errors->has('accepted')) hidden @endif><i class='bx bx-error-circle'></i>Da bi napravio nalog, potrebno je da prihvatiš uslove korišćenja.</span>
                </div>

                <button type="submit" class="tf-btn tf-btn--forest tf-btn--block">Napravi nalog</button>
            </form>
        </div>
    </main>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var form = document.getElementById('registerForm');
    var terms = document.getElementById('accepted');
    var err = document.getElementById('acceptedError');
    form.addEventListener('submit', function (e) {
        if (!terms.checked) {
            e.preventDefault();
            err.hidden = false;
            terms.focus();
        }
    });
    terms.addEventListener('change', function () { if (terms.checked) err.hidden = true; });
});
</script>
@endsection
