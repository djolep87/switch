@extends('layouts.master')

@section('title', 'Kako postaviti oglas — Trange Frange')

@section('content')
<section class="tf-band">
    <div class="tf-wrap">
        <h1>Kako postaviti oglas</h1>
        <p>Postavljanje oglasa je jednostavno, brzo i potpuno besplatno. Prati korake i objavi oglas za manje od 5 minuta.</p>
    </div>
</section>

<div class="tf-page">
    <div class="tf-wrap tf-wrap--text">
        <ol class="tf-steps-list">
            <li>
                <div>
                    <h3>Prijavi se ili napravi nalog</h3>
                    <p>Za postavljanje oglasa potreban ti je nalog. Ako si nov, <a class="tf-link" href="{{ route('register') }}">registruj se</a>; ako već imaš nalog, <a class="tf-link" href="{{ route('login') }}">prijavi se</a>.</p>
                </div>
            </li>
            <li>
                <div>
                    <h3>Popuni osnovne podatke</h3>
                    <p>Klikni „Postavi oglas“ i unesi naziv, stanje i kategoriju. Kategorija određuje koliko se resursa štedi razmenom.</p>
                </div>
            </li>
            <li>
                <div>
                    <h3>Napiši opis</h3>
                    <p>Opiši stanje, veličinu i zašto menjaš stvar. Ako ne znaš odakle da počneš, dugme „Predloži opis“ napiše predlog koji posle doteraš.</p>
                </div>
            </li>
            <li>
                <div>
                    <h3>Dodaj slike</h3>
                    <p>Kvalitetne fotografije povećavaju šansu za razmenu. Preporučujemo bar 2–3 jasne slike; prva je naslovna.</p>
                </div>
            </li>
            <li>
                <div>
                    <h3>Objavi</h3>
                    <p>Klikni „Objavi oglas“ i oglas je odmah vidljiv ostalima. Možeš ga izmeniti ili obrisati u svakom trenutku u odeljku Moji oglasi.</p>
                </div>
            </li>
        </ol>

        <div class="tf-card tf-card__body" style="margin-top:28px; display:flex; gap:16px; align-items:center; flex-wrap:wrap">
            <div style="flex:1; min-width:220px">
                <h2 style="font-size:1.3rem; margin-bottom:4px">Spreman?</h2>
                <p class="tf-hint" style="margin:0">Oglašavanje je besplatno, a oglas možeš menjati kad god želiš.</p>
            </div>
            <a href="/products.create" class="tf-btn tf-btn--sun"><i class='bx bx-plus'></i> Postavi oglas</a>
        </div>
    </div>
</div>
@endsection
