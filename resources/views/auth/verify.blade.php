@extends('layouts.master')

@section('title', 'Potvrdi email — Trange Frange')
@section('no_footer', '1')

@section('content')
<div class="tf-auth">
    @include('partials.auth-aside', [
        'title' => 'Proveri svoj email.',
        'lead'  => 'Poslali smo ti link da potvrdiš adresu. Posle toga nalog je spreman.',
    ])
    <main class="tf-auth__main">
        <div class="tf-auth__box">
            <h1>Potvrdi email adresu</h1>
            <p class="tf-auth__lead">Pre nego što nastaviš, otvori link koji smo poslali na tvoj email.</p>

            @if (session('resent'))
                <div class="tf-alert tf-alert--success" role="status" style="margin-bottom:18px">
                    <i class='bx bx-check-circle'></i><span>Poslali smo ti novi link za potvrdu.</span>
                </div>
            @endif

            <form method="POST" action="{{ route('verification.resend') }}">
                @csrf
                <p class="tf-hint" style="margin-bottom:12px">Nije stigao email? Proveri folder za neželjenu poštu ili zatraži novi link.</p>
                <button type="submit" class="tf-btn tf-btn--line tf-btn--block"><i class='bx bx-envelope'></i> Pošalji link ponovo</button>
            </form>
        </div>
    </main>
</div>
@endsection
