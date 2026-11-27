@extends('layouts.master')

@section('title', 'Uputstvo za razmenu — Trange Frange')

@section('content')
@php
    // [naslov, tekst, stavke, slike [[fajl, opis]]]
    $steps = [
        [
            'Pronađi oglas koji ti se dopada',
            'Na početnoj strani pretraži oglase ili ih filtriraj po kategoriji. Otvori oglas da vidiš sve slike, opis i ocene vlasnika.',
            ['Izaberi stvar koja ti odgovara', 'Pogledaj detaljan opis i slike'],
            [['razmenah', 'Lista oglasa']],
        ],
        [
            'Ponudi razmenu',
            'Kad pronađeš oglas koji ti se sviđa, klikni „Ponudi razmenu“, izaberi koju svoju stvar nudiš zauzvrat i pošalji.',
            ['Vlasnik dobija obaveštenje', 'Može da prihvati ili odbije tvoju ponudu'],
            [['razmena', 'Izbor stvari za razmenu']],
        ],
        [
            'Prati zahteve i ponude',
            'U svom nalogu vidiš sve što si poslao i primio, na jednom mestu.',
            ['Moji zahtevi: koje si ponude poslao i da li su prihvaćene', 'Primljene ponude: šta drugi nude za tvoje oglase, pa odlučiš da li ti odgovara'],
            [['razmena3.1', 'Moji zahtevi'], ['razmena3', 'Primljene ponude']],
        ],
        [
            'Dogovorite detalje',
            'Kada se obe strane slože, razmena može da se obavi. Posle prihvatanja vidiš broj telefona druge strane i otvara se razgovor u porukama.',
            ['Dogovorite vreme i mesto', 'Razmenu obavite lično ili preko pouzdane dostave'],
            [['razmena4', 'Kontakt posle prihvatanja']],
        ],
        [
            'Potvrdi i oceni',
            'Posle razmene označi da je obavljena i ostavi ocenu i kratak komentar o iskustvu.',
            ['Ocene grade poverenje u zajednici', 'Komentar se vidi na oglasima tog korisnika'],
            [['razmena5', 'Potvrda razmene'], ['razmena6', 'Komentar o korisniku']],
        ],
        [
            'Ako razmena ne uspe',
            'Ako razmena nije obavljena, označi je kao neuspešnu kako bi tvoji oglasi ponovo bili aktivni.',
            ['Ako druga strana nije poštovala dogovor, možeš ostaviti negativnu ocenu'],
            [['razmena7', 'Neuspešna razmena'], ['razmena8', 'Komentar posle neuspešne razmene']],
        ],
    ];
@endphp

<section class="tf-band">
    <div class="tf-wrap">
        <h1>Kako funkcioniše razmena</h1>
        <p>Od pronalaska oglasa do ocene posle razmene, korak po korak i sa slikama ekrana.</p>
    </div>
</section>

<div class="tf-page">
    <div class="tf-wrap">
        <ol class="tf-guide">
            @foreach ($steps as $i => [$title, $text, $points, $shots])
                <li class="tf-guide__step {{ $i % 2 ? 'is-flipped' : '' }}">
                    <div class="tf-guide__text">
                        <span class="tf-guide__n" aria-hidden="true">{{ $i + 1 }}</span>
                        <h2>{{ $title }}</h2>
                        <p>{{ $text }}</p>
                        <ul>
                            @foreach ($points as $point)
                                <li><i class='bx bx-check' aria-hidden="true"></i><span>{{ $point }}</span></li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="tf-guide__visual {{ count($shots) > 1 ? 'is-pair' : '' }}">
                        @foreach ($shots as [$file, $caption])
                            <figure>
                                <button type="button" class="tf-guide__phone" data-full="/assets/images/razmena/{{ $file }}.png" data-caption="{{ $caption }}" aria-label="Uvećaj sliku: {{ $caption }}">
                                    <picture>
                                        <source srcset="/assets/images/razmena/web/{{ $file }}.webp" type="image/webp">
                                        <img src="/assets/images/razmena/{{ $file }}.png" alt="{{ $caption }}" loading="lazy" width="600" height="1182">
                                    </picture>
                                </button>
                                <figcaption>{{ $caption }}</figcaption>
                            </figure>
                        @endforeach
                    </div>
                </li>
            @endforeach
        </ol>

        <section class="tf-impact tf-guide__outro">
            <div>
                <h2>Pametna razmena, pametan izbor</h2>
                <p>Produžavanjem veka trajanja stvarima zajedno štedimo resurse, smanjujemo otpad i čuvamo planetu.</p>
            </div>
            <div class="tf-guide__cta">
                @guest
                    <a href="{{ route('register') }}" class="tf-btn tf-btn--forest">Napravi nalog</a>
                @endguest
                <a href="/" class="tf-btn tf-btn--line">Pogledaj oglase</a>
            </div>
        </section>
    </div>
</div>

<div class="tf-lightbox" id="tfGuideBox" hidden role="dialog" aria-modal="true" aria-label="Uvećana slika">
    <img id="tfGuideImg" src="" alt="">
    <button type="button" class="tf-lightbox__close" id="tfGuideClose" aria-label="Zatvori"><i class='bx bx-x'></i></button>
    <span class="tf-lightbox__count" id="tfGuideCaption"></span>
</div>

<style>
.tf-guide { list-style: none; margin: 0; padding: 0; display: grid; gap: 28px; }
.tf-guide__step {
    display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
    background: #fff; border: 1px solid var(--tf-line); border-radius: 24px; overflow: hidden;
}
.tf-guide__step.is-flipped .tf-guide__text { order: 2; }
.tf-guide__text { padding: 44px 48px; display: flex; flex-direction: column; justify-content: center; }
.tf-guide__n {
    width: 52px; height: 52px; border-radius: 50%; margin-bottom: 18px;
    display: grid; place-items: center; background: var(--tf-sun); color: var(--tf-ink);
    font-family: var(--tf-display); font-weight: 800; font-size: 1.4rem;
}
.tf-guide__text h2 { font-size: clamp(1.5rem, 2.6vw, 2rem); font-weight: 800; line-height: 1.1; letter-spacing: -.02em; }
.tf-guide__text p { margin: 12px 0 0; color: #3D4A40; font-size: 1.05rem; line-height: 1.6; max-width: 46ch; }
.tf-guide__text ul { list-style: none; padding: 0; margin: 18px 0 0; display: grid; gap: 10px; }
.tf-guide__text li { display: flex; gap: 10px; align-items: flex-start; color: var(--tf-ink); }
.tf-guide__text li i {
    flex: none; width: 24px; height: 24px; border-radius: 50%; margin-top: 1px;
    display: grid; place-items: center; background: var(--tf-sage); color: var(--tf-forest); font-size: 1rem;
}

.tf-guide__visual {
    position: relative; background: #fff;
    display: flex; justify-content: center; align-items: flex-start; gap: 16px;
    padding: 36px 32px 0; height: 460px; overflow: hidden;
}
.tf-guide__visual figure { position: relative; margin: 0; display: flex; flex-direction: column; align-items: center; }
.tf-guide__visual figcaption {
    order: -1; margin-bottom: 12px; padding: .3rem .8rem; border-radius: 999px;
    background: var(--tf-ground); color: var(--tf-forest); font-size: .82rem; font-weight: 600; white-space: nowrap;
}
.tf-guide__phone {
    display: block; padding: 0; border: 0; background: transparent; cursor: zoom-in;
    width: 230px; filter: drop-shadow(0 18px 28px rgba(23,38,27,.22)) drop-shadow(0 4px 8px rgba(23,38,27,.10));
    transition: transform .25s ease;
}
.tf-guide__phone:hover { transform: translateY(-6px); }
.tf-guide__phone img { width: 100%; height: auto; display: block; }
.tf-guide__visual.is-pair .tf-guide__phone { width: 200px; }
.tf-guide__visual.is-pair figure:last-child { margin-top: 36px; }

.tf-guide__outro { margin-top: 28px; display: flex; gap: 20px; align-items: center; justify-content: space-between; flex-wrap: wrap; padding: 28px 32px; border-radius: 24px; }
.tf-guide__outro h2 { font-size: 1.4rem; margin-bottom: 6px; }
.tf-guide__outro p { margin: 0; max-width: 56ch; }
.tf-guide__cta { display: flex; gap: 10px; flex-wrap: wrap; }

@media (max-width: 991.98px) {
    .tf-guide__step { grid-template-columns: 1fr; }
    .tf-guide__step.is-flipped .tf-guide__text { order: 0; }
    .tf-guide__text { padding: 28px 24px 24px; }
    .tf-guide__visual { height: 400px; padding: 24px 16px 0; }
    .tf-guide__phone { width: 210px; }
    .tf-guide__visual.is-pair { gap: 12px; }
    .tf-guide__visual.is-pair .tf-guide__phone { width: 155px; }
    .tf-guide__visual.is-pair figure:last-child { margin-top: 28px; }
    .tf-guide__visual figcaption { font-size: .75rem; white-space: normal; text-align: center; max-width: 150px; }
}
@media (max-width: 380px) {
    .tf-guide__visual.is-pair .tf-guide__phone { width: 136px; }
}
@media (prefers-reduced-motion: reduce) { .tf-guide__phone { transition: none; } }
</style>

<script>
(function () {
    var box = document.getElementById('tfGuideBox');
    var img = document.getElementById('tfGuideImg');
    var cap = document.getElementById('tfGuideCaption');
    var closeBtn = document.getElementById('tfGuideClose');
    var last = null;
    function close() { box.hidden = true; document.body.style.overflow = ''; if (last) last.focus(); }
    document.querySelectorAll('.tf-guide__phone').forEach(function (b) {
        b.addEventListener('click', function () {
            last = b;
            img.src = b.dataset.full;
            img.alt = b.dataset.caption;
            cap.textContent = b.dataset.caption;
            box.hidden = false;
            document.body.style.overflow = 'hidden';
            closeBtn.focus();
        });
    });
    closeBtn.addEventListener('click', close);
    box.addEventListener('click', function (e) { if (e.target === box) close(); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !box.hidden) close(); });
})();
</script>
@endsection
