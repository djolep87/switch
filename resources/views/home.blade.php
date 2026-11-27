@extends('layouts.master')

@section('title', 'Trange Frange — razmena stvari bez novca')

@section('content')
<link rel="stylesheet" href="{{ asset('assets/css/tf-listing.css') }}?v=2">
@php

    // Stvari za animirani "swap" u heroju — prave fotografije iz aktuelnih oglasa
    $swapItems = collect($products->items())
        ->filter(function ($p) { return !empty($p->images); })
        ->take(10)
        ->map(function ($p) {
            $img = trim(explode(',', $p->images)[0]);
            return [
                'img'  => '/storage/Product_images/' . $img,
                'name' => \Illuminate\Support\Str::limit($p->name, 32),
                'city' => $p->users_city,
                'url'  => route('products.show', $p->productid),
            ];
        })
        ->values();

    $totalAds = $products->total();
    $activeCategory = $categoryName ?? '';
@endphp

<div class="tf">

    {{-- ============ HERO ============ --}}
    <section class="tf-hero">
        <div class="tf-container tf-hero__grid">
            <div class="tf-hero__copy">
                <p class="tf-hero__count">
                    <span class="tf-dot" aria-hidden="true"></span>
                    {{ number_format($totalAds, 0, ',', '.') }} {{ $totalAds % 10 == 1 && $totalAds % 100 != 11 ? 'oglas čeka' : 'oglasa čeka' }} novog vlasnika
                </p>
                <h1 class="tf-hero__title">Stvari koje tebi stoje, nekom trebaju.</h1>
                <p class="tf-hero__lead">
                    Trange Frange je mesto za razmenu bez novca. Postavi oglas, pronađi nešto što ti se dopada
                    i ponudi svoju stvar zauzvrat.
                </p>
                <div class="tf-hero__actions">
                    <a href="/products.create" class="tf-btn tf-btn--sun">
                        <i class='bx bx-plus'></i> Postavi oglas
                    </a>
                    <a href="#oglasi" class="tf-btn tf-btn--ghost">Pogledaj oglase</a>
                </div>
            </div>

            <div class="tf-stage" id="tfStage" data-items="{{ $swapItems->toJson() }}" aria-label="Primeri stvari iz oglasa">
                @if ($swapItems->count() >= 2)
                    @foreach ([0, 1] as $i)
                        <a class="tf-polaroid tf-polaroid--{{ $i === 0 ? 'a' : 'b' }}" href="{{ $swapItems[$i]['url'] }}">
                            <span class="tf-polaroid__img"><img src="{{ $swapItems[$i]['img'] }}" alt=""></span>
                            <span class="tf-polaroid__name">{{ $swapItems[$i]['name'] }}</span>
                            <span class="tf-polaroid__city"><i class='bx bx-map'></i> {{ $swapItems[$i]['city'] }}</span>
                        </a>
                    @endforeach
                @else
                    <div class="tf-polaroid tf-polaroid--a tf-polaroid--empty">
                        <span class="tf-polaroid__img"><i class='bx bx-cycling'></i></span>
                        <span class="tf-polaroid__name">Bicikl</span>
                    </div>
                    <div class="tf-polaroid tf-polaroid--b tf-polaroid--empty">
                        <span class="tf-polaroid__img"><i class='bx bx-guitar'></i></span>
                        <span class="tf-polaroid__name">Gitara</span>
                    </div>
                @endif
                <span class="tf-stage__swap" aria-hidden="true"><i class='bx bx-transfer-alt'></i></span>
            </div>
        </div>

        <div class="tf-container">
            <ol class="tf-steps">
                <li>
                    <span class="tf-steps__n">1</span>
                    <div>
                        <strong>Postavi oglas</strong>
                        <span>Slikaj stvar i dodaj kratak opis.</span>
                    </div>
                </li>
                <li>
                    <span class="tf-steps__n">2</span>
                    <div>
                        <strong>Ponudi razmenu</strong>
                        <span>Izaberi tuđi oglas i ponudi svoju stvar.</span>
                    </div>
                </li>
                <li>
                    <span class="tf-steps__n">3</span>
                    <div>
                        <strong>Dogovorite se</strong>
                        <span>Kad ponuda bude prihvaćena, javite se jedno drugom.</span>
                    </div>
                </li>
            </ol>
        </div>
    </section>

    <div class="tf-browse">
    {{-- ============ KATEGORIJE ============ --}}
    <nav class="tf-cats" aria-label="Kategorije">
        <div class="tf-container">
            <div class="tf-cats__scroll">
                <a href="{{ route('home.index') }}#oglasi"
                   class="tf-chip {{ $activeCategory === '' ? 'is-active' : '' }}">Sve</a>
                @foreach ($categories as $category)
                    <a href="{{ route('home.index', ['category' => $category->name]) }}#oglasi"
                       class="tf-chip {{ $activeCategory === $category->name ? 'is-active' : '' }}">
                        {{ $category->name }}
                    </a>
                @endforeach
            </div>
        </div>
    </nav>

    {{-- ============ OGLASI ============ --}}
    <section class="tf-listing" id="oglasi">
        <div class="tf-container">
            <header class="tf-listing__head">
                <h2>{{ $activeCategory !== '' ? $activeCategory : 'Najnoviji oglasi' }}</h2>
                @if ($activeCategory !== '')
                    <a href="{{ route('home.index') }}#oglasi" class="tf-link"><i class='bx bx-x'></i> Poništi filter</a>
                @endif
            </header>

            <div class="tf-grid">
                @forelse ($products as $product)
                    @include('partials.product-card', ['product' => $product])

                @empty
                    <div class="tf-empty">
                        <i class='bx bx-package'></i>
                        <h3>{{ $activeCategory !== '' ? 'U ovoj kategoriji još nema oglasa' : 'Još nema oglasa' }}</h3>
                        <p>Budi prvi i postavi stvar koju više ne koristiš.</p>
                        <a href="/products.create" class="tf-btn tf-btn--forest"><i class='bx bx-plus'></i> Postavi oglas</a>
                    </div>
                @endforelse
            </div>

            @if ($products->hasPages())
                <div class="tf-pagination">
                    {{ $products->onEachSide(1)->fragment('oglasi')->links('pagination::bootstrap-4') }}
                </div>
            @endif
        </div>
    </section>

    </div>

    {{-- ============ ZAŠTO RAZMENA ============ --}}
    <section class="tf-why">
        <div class="tf-container tf-why__grid">
            <div class="tf-why__copy">
                <h2>Imaš nešto što samo skuplja prašinu?</h2>
                <p>Daj mu drugu šansu. Svaka razmena znači jednu stvar manje na otpadu i jednu kupovinu manje.</p>
                <a href="/products.create" class="tf-btn tf-btn--sun"><i class='bx bx-plus'></i> Postavi oglas</a>
            </div>
            <ul class="tf-why__list">
                <li>
                    <i class='bx bx-recycle'></i>
                    <div><strong>Manje otpada</strong><span>Stvari ostaju u upotrebi umesto u kontejneru.</span></div>
                </li>
                <li>
                    <i class='bx bx-wallet'></i>
                    <div><strong>Bez novca</strong><span>Plaćaš stvarima koje ti više ne trebaju.</span></div>
                </li>
                <li>
                    <i class='bx bx-group'></i>
                    <div><strong>Ljudi iz tvog grada</strong><span>Razmenjuješ sa komšijama, ne sa magacinom.</span></div>
                </li>
            </ul>
        </div>
    </section>
</div>



<script>
(function () {
    var stage = document.getElementById('tfStage');
    if (!stage) return;
    var items = [];
    try { items = JSON.parse(stage.dataset.items || '[]'); } catch (e) {}
    if (items.length < 3) return;
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    // Učitaj slike unapred da izmena bude glatka
    items.forEach(function (it) { var i = new Image(); i.src = it.img; });

    var cards = [stage.querySelector('.tf-polaroid--a'), stage.querySelector('.tf-polaroid--b')];
    var badge = stage.querySelector('.tf-stage__swap');
    var idx = 2, turn = 0, paused = false;

    function fill(card, it) {
        card.href = it.url;
        card.querySelector('img').src = it.img;
        card.querySelector('.tf-polaroid__name').textContent = it.name;
        card.querySelector('.tf-polaroid__city').innerHTML = "<i class='bx bx-map'></i> " + (it.city || '');
    }

    function cycle() {
        if (paused || document.hidden) return;
        turn++;
        badge.style.transform = 'rotate(' + (turn * 180) + 'deg)';
        stage.classList.add('is-swapping');
        setTimeout(function () {
            fill(cards[0], items[idx % items.length]);
            fill(cards[1], items[(idx + 1) % items.length]);
            idx += 2;
            stage.classList.remove('is-swapping');
        }, 560);
    }

    stage.addEventListener('mouseenter', function () { paused = true; });
    stage.addEventListener('mouseleave', function () { paused = false; });
    setInterval(cycle, 3800);
})();
</script>
@endsection
