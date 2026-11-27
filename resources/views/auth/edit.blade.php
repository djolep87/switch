@extends('layouts.master')

@section('title', 'Moj profil — Trange Frange')

@section('content')
@php $u = auth()->user(); @endphp
<div class="tf-page">
    <div class="tf-wrap tf-account">
        @include('partials.account-nav', ['active' => 'profile'])

        <main>
            <header class="tf-page-head">
                <div>
                    <h1>Moj profil</h1>
                    <p>Ime, grad i telefon vide ljudi sa kojima dogovoriš razmenu.</p>
                </div>
            </header>

            <form class="tf-card" method="POST" action="{{ route('user.update', ['id' => $u->id]) }}" novalidate>
                @csrf
                <div class="tf-card__head"><h2>Lični podaci</h2></div>
                <div class="tf-card__body tf-form">
                    @if ($errors->any())
                        <div class="tf-alert tf-alert--danger" role="alert">
                            <i class='bx bx-error-circle'></i>
                            <span>Proveri označena polja.</span>
                        </div>
                    @endif

                    <div class="tf-form__row">
                        <div class="tf-field">
                            <label class="tf-label" for="firstName">Ime</label>
                            <input class="tf-input @error('firstName') is-invalid @enderror" type="text" name="firstName" id="firstName" required autocomplete="given-name" value="{{ old('firstName', $u->firstName) }}">
                            @error('firstName')<span class="tf-error"><i class='bx bx-error-circle'></i>{{ $message }}</span>@enderror
                        </div>
                        <div class="tf-field">
                            <label class="tf-label" for="lastName">Prezime</label>
                            <input class="tf-input @error('lastName') is-invalid @enderror" type="text" name="lastName" id="lastName" required autocomplete="family-name" value="{{ old('lastName', $u->lastName) }}">
                            @error('lastName')<span class="tf-error"><i class='bx bx-error-circle'></i>{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div class="tf-field">
                        <label class="tf-label" for="email">Email adresa</label>
                        <input class="tf-input @error('email') is-invalid @enderror" type="email" name="email" id="email" required autocomplete="email" value="{{ old('email', $u->email) }}">
                        @error('email')<span class="tf-error"><i class='bx bx-error-circle'></i>{{ $message }}</span>@enderror
                    </div>

                    <div class="tf-form__row">
                        <div class="tf-field">
                            <label class="tf-label" for="phone">Telefon</label>
                            <input class="tf-input @error('phone') is-invalid @enderror" type="tel" name="phone" id="phone" required autocomplete="tel" value="{{ old('phone', $u->phone) }}">
                            @error('phone')<span class="tf-error"><i class='bx bx-error-circle'></i>{{ $message }}</span>@enderror
                        </div>
                        <div class="tf-field">
                            <label class="tf-label" for="country">Zemlja</label>
                            <select class="tf-select" name="country" id="country">
                                <option selected>Srbija</option>
                            </select>
                        </div>
                    </div>

                    <div class="tf-form__row">
                        <div class="tf-field">
                            <label class="tf-label" for="city">Grad</label>
                            <input class="tf-input @error('city') is-invalid @enderror" type="text" name="city" id="city" required autocomplete="address-level2" value="{{ old('city', $u->city) }}">
                            @error('city')<span class="tf-error"><i class='bx bx-error-circle'></i>{{ $message }}</span>@enderror
                        </div>
                        <div class="tf-field">
                            <label class="tf-label" for="address">Adresa</label>
                            <input class="tf-input @error('address') is-invalid @enderror" type="text" name="address" id="address" required autocomplete="street-address" value="{{ old('address', $u->address) }}">
                            @error('address')<span class="tf-error"><i class='bx bx-error-circle'></i>{{ $message }}</span>@enderror
                        </div>
                    </div>
                </div>
                <div class="tf-deal__foot" style="margin-top:0">
                    <span class="tf-hint">Lozinku menjaš preko <a class="tf-link" href="{{ route('password.request') }}">resetovanja lozinke</a>.</span>
                    <button type="submit" class="tf-btn tf-btn--forest"><i class='bx bx-save'></i> Sačuvaj izmene</button>
                </div>
            </form>
        </main>
    </div>
</div>
@endsection
