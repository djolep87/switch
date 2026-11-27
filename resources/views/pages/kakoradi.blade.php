@extends('layouts.master')

@section('title', 'Kako radi — Trange Frange')

@section('content')
<section class="tf-band">
    <div class="tf-wrap">
        <h1>Kod nas se stvari ne kupuju. Menjaju se.</h1>
        <p>Da bi učestvovao u razmeni, postaviš oglas. To je tvoj „token“: kad ti se nešto dopadne, ponudiš svoju stvar, a istovremeno i ti dobijaš ponude za svoj oglas. Ti odlučuješ šta prihvataš.</p>
    </div>
</section>

<div class="tf-page">
    <div class="tf-wrap tf-wrap--text">
        <ol class="tf-steps-list">
            <li>
                <div>
                    <h3>Napravi nalog</h3>
                    <p>Registracija traje manje od minuta i potpuno je besplatna.</p>
                    <p style="margin-top:12px"><a href="{{ route('register') }}" class="tf-btn tf-btn--line tf-btn--sm">Napravi nalog</a></p>
                </div>
            </li>
            <li>
                <div>
                    <h3>Postavi oglas</h3>
                    <p>Fotografiši stvar koju želiš da razmeniš, dodaj opis i objavi.</p>
                    <p style="margin-top:12px"><a href="/postavioglas" class="tf-btn tf-btn--line tf-btn--sm">Kako postaviti oglas</a></p>
                </div>
            </li>
            <li>
                <div>
                    <h3>Pošalji i primaj ponude</h3>
                    <p>Pregledaj oglase drugih, ponudi svoju stvar za ono što ti se dopada i odgovori na ponude koje dobiješ.</p>
                    <p style="margin-top:12px"><a href="/razmena" class="tf-btn tf-btn--line tf-btn--sm">Više o razmeni</a></p>
                </div>
            </li>
            <li>
                <div>
                    <h3>Dogovorite razmenu</h3>
                    <p>Kad se ponuda prihvati, dopisujete se u porukama i dogovarate kada i gde. Razmenu obavite lično ili preko pouzdane dostave.</p>
                </div>
            </li>
        </ol>

        <section class="tf-card tf-card__body" style="margin-top:32px">
            <h2 style="font-size:1.4rem; margin-bottom:12px">Saveti za uspešnu razmenu</h2>
            <div class="tf-prose" style="font-size:1rem">
                <ul>
                    <li>Koristi jasne fotografije, po mogućstvu na dnevnom svetlu.</li>
                    <li>Opiši stanje stvari realno, sa svim manama.</li>
                    <li>Budi ljubazan u komunikaciji i odgovaraj na vreme.</li>
                    <li>Razmenu obavi na javnom mestu ili preko pouzdane dostave.</li>
                </ul>
            </div>
        </section>

        <div class="tf-impact" style="margin-top:16px">
            <h2>Razmena štedi i planetu</h2>
            <p style="margin:0">Svaka uspešna razmena znači manje otpada. Na svakom oglasu i u svom profilu vidiš koliko struje, vode i CO₂ su uštedele tvoje razmene.</p>
        </div>
    </div>
</div>
@endsection
