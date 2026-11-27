@extends('layouts.master')

@section('title', $product->name . ' — Trange Frange')
@section('meta_description', \App\Support\Html::excerpt($product->description, 155))

@section('content')
@php
    $gallery = array_values(array_filter(array_map('trim', explode(',', (string) $product->images)), function ($img) {
        return $img !== '' && $img !== 'noimage.jpg';
    }));
    $owner = $product->user;
    $ownerName = $owner->firstName ?? 'Korisnik';
    $isOwner = Auth::check() && Auth::id() == $product->user_id;
    $isActive = ($product->status ?? 'active') === 'active';
    $category = optional($product->categories)->first();
    $description = \App\Support\Html::clean($product->description);
    $galleryUrls = array_map(function ($i) { return '/storage/Product_images/' . $i; }, $gallery);
@endphp

<div class="tf-page">
    <div class="tf-wrap">
        <nav class="tf-crumbs" aria-label="Putanja">
            <a href="/">Oglasi</a>
            @if ($category)
                <i class='bx bx-chevron-right' aria-hidden="true"></i>
                <a href="{{ route('home.index', ['category' => $category->name]) }}#oglasi">{{ $category->name }}</a>
            @endif
            <i class='bx bx-chevron-right' aria-hidden="true"></i>
            <span aria-current="page">{{ \Illuminate\Support\Str::limit($product->name, 40) }}</span>
        </nav>

        <div class="tf-product">
            {{-- ============ Galerija ============ --}}
            <section aria-label="Slike">
                <div class="tf-gallery" id="tfGallery" data-images='@json($galleryUrls)'>
                    <div class="tf-gallery__main">
                        @if (count($gallery))
                            <img id="tfGalleryMain" src="/storage/Product_images/{{ $gallery[0] }}" alt="{{ $product->name }}">
                            @if (count($gallery) > 1)
                                <button type="button" class="tf-gallery__nav tf-gallery__nav--prev" data-step="-1" aria-label="Prethodna slika"><i class='bx bx-chevron-left'></i></button>
                                <button type="button" class="tf-gallery__nav tf-gallery__nav--next" data-step="1" aria-label="Sledeća slika"><i class='bx bx-chevron-right'></i></button>
                                <span class="tf-gallery__count" id="tfGalleryCount">1 / {{ count($gallery) }}</span>
                            @endif
                        @else
                            <span class="tf-pcard__noimg" style="height:100%"><i class='bx bx-image'></i></span>
                        @endif
                    </div>
                    @if (count($gallery) > 1)
                        <div class="tf-gallery__thumbs" role="tablist" aria-label="Izbor slike">
                            @foreach ($gallery as $i => $img)
                                <button type="button" class="{{ $i === 0 ? 'is-active' : '' }}" data-index="{{ $i }}" aria-label="Slika {{ $i + 1 }}">
                                    <img src="/storage/Product_images/{{ $img }}" alt="" loading="lazy">
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>

                @if ($description)
                    <article class="tf-card" style="margin-top:24px">
                        <div class="tf-card__head"><h2>Opis</h2></div>
                        <div class="tf-card__body tf-prose">{!! $description !!}</div>
                    </article>
                @endif
            </section>

            {{-- ============ Informacije i razmena ============ --}}
            <section class="tf-pinfo" aria-label="Detalji oglasa">
                <div class="tf-pinfo__tags">
                    @if ($product->condition)<span class="tf-tag tf-tag--sun">{{ $product->condition }}</span>@endif
                    @if ($category)<span class="tf-tag">{{ $category->name }}</span>@endif
                    <span class="tf-tag"><i class='bx bx-show'></i> {{ $product->views ?? 0 }}</span>
                    @if ($product->created_at)<span class="tf-tag"><i class='bx bx-calendar'></i> {{ $product->created_at->format('d.m.Y.') }}</span>@endif
                </div>

                <div style="display:flex; gap:12px; align-items:flex-start; justify-content:space-between">
                    <h1>{{ $product->name }}</h1>
                    @if (!$isOwner)
                        @auth
                            @php
                                $isInWishlist = \App\Models\Wishlist::where('user_id', Auth::id())->where('product_id', $product->id)->exists();
                            @endphp
                            <button type="button" class="tf-heart product-wishlist" style="position:static; flex:none" data-product-id="{{ $product->id }}" aria-label="Prati oglas" title="Prati oglas">
                                <i id="wishlist-icon-{{ $product->id }}" class="bx {{ $isInWishlist ? 'bxs-heart' : 'bx-heart' }}"></i>
                            </button>
                        @else
                            <a href="{{ route('login') }}" class="tf-heart" style="position:static; flex:none" aria-label="Prijavi se da pratiš oglas" title="Prijavi se da pratiš oglas"><i class='bx bx-heart'></i></a>
                        @endauth
                    @endif
                </div>

                <div class="tf-card tf-owner">
                    <span class="tf-account-nav__avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($ownerName, 0, 1)) }}</span>
                    <div>
                        <span class="tf-owner__name">{{ $ownerName }}</span>
                        <span class="tf-owner__meta">
                            @if ($owner && $owner->city)<span><i class='bx bx-map'></i> {{ $owner->city }}</span>@endif
                            <span>ID oglasa {{ $product->id }}</span>
                        </span>
                    </div>
                    @if ($owner)
                        <div class="tf-rate" aria-label="Ocene korisnika">
                            <button type="button" class="like-button" data-user-id="{{ $product->user_id }}" disabled title="Pozitivne ocene"><i class='bx bx-like'></i> <span class="like-count">{{ $owner->likes() }}</span></button>
                            <button type="button" class="dislike-button" data-user-id="{{ $product->user_id }}" disabled title="Negativne ocene"><i class='bx bx-dislike'></i> <span class="dislike-count">{{ $owner->dislikes() }}</span></button>
                        </div>
                    @endif
                </div>

                @if ($product->struja || $product->voda || $product->co2)
                    <div class="tf-impact">
                        <h2>Ovom razmenom štediš</h2>
                        <div class="tf-impact__grid">
                            <div><b>{{ $product->struja }}</b><span>kWh struje</span></div>
                            <div><b>{{ $product->voda }}</b><span>litara vode</span></div>
                            <div><b>{{ $product->co2 }}</b><span>kg CO₂</span></div>
                        </div>
                    </div>
                @endif

                {{-- Ponuda za razmenu --}}
                @if (!$isActive)
                    <div class="tf-alert tf-alert--info"><i class='bx bx-info-circle'></i><span>Ovaj oglas je već razmenjen.</span></div>
                @elseif ($isOwner)
                    <div class="tf-card tf-card__body" style="display:flex; gap:10px; flex-wrap:wrap; align-items:center">
                        <span style="flex:1; min-width:180px">Ovo je tvoj oglas.</span>
                        <a href="{{ route('products.edit', $product->id) }}" class="tf-btn tf-btn--line tf-btn--sm"><i class='bx bx-edit-alt'></i> Izmeni oglas</a>
                        <a href="/offers" class="tf-btn tf-btn--forest tf-btn--sm"><i class='bx bx-download'></i> Ponude</a>
                    </div>
                @elseif (!Auth::check())
                    <div class="tf-card tf-card__body">
                        <h2 style="font-size:1.2rem; margin-bottom:6px">Želiš ovu stvar?</h2>
                        <p class="tf-hint" style="margin:0 0 14px">Prijavi se i ponudi neki svoj oglas zauzvrat.</p>
                        <div style="display:flex; gap:8px; flex-wrap:wrap">
                            <a href="{{ route('login') }}" class="tf-btn tf-btn--forest">Prijavi se</a>
                            <a href="{{ route('register') }}" class="tf-btn tf-btn--line">Napravi nalog</a>
                        </div>
                    </div>
                @else
                    <form class="tf-card" action="/" method="POST" id="offerForm">
                        @csrf
                        <input type="hidden" name="user_id" value="{{ Auth::id() }}">
                        <input type="hidden" name="acceptor" value="{{ $product->user_id }}">
                        <input type="hidden" name="acceptorName" value="{{ $ownerName }}">
                        <input type="hidden" name="acceptorNumber" value="{{ optional($owner)->phone }}">
                        <input type="hidden" name="product_id" value="{{ $product->id }}">

                        <div class="tf-card__head"><h2>Ponudi razmenu</h2></div>
                        <div class="tf-card__body tf-form">
                            @if (!empty($product->hasExistingOfferWithUser))
                                <div class="tf-alert tf-alert--info"><i class='bx bx-info-circle'></i><span>Već imaš ponudu na čekanju za ovaj oglas. Pogledaj je u <a href="/sendOffers">Mojim zahtevima</a>.</span></div>
                            @endif

                            @if ($listproducts && $listproducts->count())
                                <span class="tf-label">Šta nudiš zauzvrat?</span>
                                <div class="tf-picker">
                                    @php $currentProductOwnerId = $product->user_id; $currentProductId = $product->id; @endphp
                                    @foreach ($listproducts as $myProduct)
                                        @php
                                            $myImages = $myProduct->images ? array_values(array_filter(array_map('trim', explode(',', $myProduct->images)))) : [];
                                            $myImg = ($myImages && $myImages[0] !== 'noimage.jpg') ? '/storage/Product_images/' . $myImages[0] : null;
                                            $isInvolvedInSwap = DB::table('offers')
                                                ->where(function ($q) use ($myProduct, $currentProductOwnerId, $currentProductId) {
                                                    $q->where('user_id', Auth::id())->where('acceptor', $currentProductOwnerId)
                                                      ->where(function ($s) use ($myProduct) { $s->where('product_id', $myProduct->id)->orWhere('sendproduct_id', $myProduct->id); })
                                                      ->where(function ($s) use ($currentProductId) { $s->where('product_id', $currentProductId)->orWhere('sendproduct_id', $currentProductId); });
                                                })
                                                ->orWhere(function ($q) use ($myProduct, $currentProductOwnerId, $currentProductId) {
                                                    $q->where('user_id', $currentProductOwnerId)->where('acceptor', Auth::id())
                                                      ->where(function ($s) use ($myProduct) { $s->where('product_id', $myProduct->id)->orWhere('sendproduct_id', $myProduct->id); })
                                                      ->where(function ($s) use ($currentProductId) { $s->where('product_id', $currentProductId)->orWhere('sendproduct_id', $currentProductId); });
                                                })
                                                ->where('accepted', 0)
                                                ->exists();
                                        @endphp
                                        <label class="tf-pick {{ $isInvolvedInSwap ? 'is-disabled' : '' }}" for="pick{{ $myProduct->id }}">
                                            <input type="radio" name="sendproduct_id" id="pick{{ $myProduct->id }}" value="{{ $myProduct->id }}" required {{ $isInvolvedInSwap ? 'disabled' : '' }}>
                                            @if ($myImg)<img src="{{ $myImg }}" alt="">@else<span class="tf-pick__noimg"><i class='bx bx-image'></i></span>@endif
                                            <span class="tf-pick__name">
                                                {{ $myProduct->name }}
                                                @if ($isInvolvedInSwap)<small>Već ponuđeno za ovaj oglas</small>@endif
                                            </span>
                                            <i class='bx bx-check tf-pick__check' aria-hidden="true"></i>
                                        </label>
                                    @endforeach
                                </div>
                                <button type="submit" class="tf-btn tf-btn--sun tf-btn--block"><i class='bx bx-send'></i> Pošalji ponudu</button>
                                <span class="tf-hint">{{ $ownerName }} dobija obaveštenje i može da prihvati ili odbije ponudu.</span>
                            @else
                                <p style="margin:0">Da bi ponudio razmenu, potreban ti je bar jedan aktivan oglas.</p>
                                <a href="/products.create" class="tf-btn tf-btn--forest"><i class='bx bx-plus'></i> Postavi oglas</a>
                            @endif
                        </div>
                    </form>
                @endif
            </section>
        </div>

        {{-- ============ Komentari o korisniku ============ --}}
        <section class="tf-card" style="margin-top:32px" aria-labelledby="reviewsTitle">
            <div class="tf-card__head">
                <h2 id="reviewsTitle">Iskustva drugih sa korisnikom {{ $ownerName }}</h2>
                <span class="tf-hint">{{ $comments->count() }}</span>
            </div>
            <div class="tf-card__body">
                @forelse ($comments as $comment)
                    @php $author = optional($comment->user)->firstName ?? 'Korisnik'; @endphp
                    <div class="tf-review">
                        <span class="tf-account-nav__avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($author, 0, 1)) }}</span>
                        <div>
                            <div class="tf-review__head">
                                <strong>{{ $author }}</strong>
                                <time datetime="{{ $comment->created_at->toDateString() }}">{{ $comment->created_at->format('d.m.Y.') }}</time>
                            </div>
                            <p>{{ strip_tags(html_entity_decode($comment->body)) }}</p>
                        </div>
                    </div>
                @empty
                    <p class="tf-hint" style="margin:0">Još niko nije ostavio komentar. Komentar može da ostavi osoba koja je obavila razmenu sa ovim korisnikom.</p>
                @endforelse
            </div>
        </section>
    </div>
</div>

{{-- Pregled slike preko celog ekrana --}}
<div class="tf-lightbox" id="tfLightbox" hidden role="dialog" aria-modal="true" aria-label="Pregled slike">
    <img id="tfLightboxImg" src="" alt="{{ $product->name }}">
    <button type="button" class="tf-lightbox__close" data-close aria-label="Zatvori"><i class='bx bx-x'></i></button>
    @if (count($gallery) > 1)
        <button type="button" class="tf-lightbox__nav tf-lightbox__nav--prev" data-step="-1" aria-label="Prethodna slika"><i class='bx bx-chevron-left'></i></button>
        <button type="button" class="tf-lightbox__nav tf-lightbox__nav--next" data-step="1" aria-label="Sledeća slika"><i class='bx bx-chevron-right'></i></button>
        <span class="tf-lightbox__count" id="tfLightboxCount"></span>
    @endif
</div>

<script>
(function () {
    var gallery = document.getElementById('tfGallery');
    if (!gallery) return;
    var images = JSON.parse(gallery.dataset.images || '[]');
    if (!images.length) return;

    var main = document.getElementById('tfGalleryMain');
    var count = document.getElementById('tfGalleryCount');
    var thumbs = gallery.querySelectorAll('.tf-gallery__thumbs button');
    var box = document.getElementById('tfLightbox');
    var boxImg = document.getElementById('tfLightboxImg');
    var boxCount = document.getElementById('tfLightboxCount');
    var index = 0, lastFocus = null;

    function show(i) {
        index = (i + images.length) % images.length;
        main.src = images[index];
        if (count) count.textContent = (index + 1) + ' / ' + images.length;
        thumbs.forEach(function (t, k) { t.classList.toggle('is-active', k === index); });
        if (!box.hidden) {
            boxImg.src = images[index];
            if (boxCount) boxCount.textContent = (index + 1) + ' / ' + images.length;
        }
    }
    function open() {
        lastFocus = document.activeElement;
        box.hidden = false;
        document.body.style.overflow = 'hidden';
        show(index);
        box.querySelector('[data-close]').focus();
    }
    function close() {
        box.hidden = true;
        document.body.style.overflow = '';
        if (lastFocus) lastFocus.focus();
    }

    gallery.querySelectorAll('[data-step]').forEach(function (b) {
        b.addEventListener('click', function () { show(index + parseInt(b.dataset.step, 10)); });
    });
    thumbs.forEach(function (t) {
        t.addEventListener('click', function () { show(parseInt(t.dataset.index, 10)); });
    });
    main.addEventListener('click', open);
    box.querySelectorAll('[data-step]').forEach(function (b) {
        b.addEventListener('click', function (e) { e.stopPropagation(); show(index + parseInt(b.dataset.step, 10)); });
    });
    box.querySelector('[data-close]').addEventListener('click', close);
    box.addEventListener('click', function (e) { if (e.target === box) close(); });
    document.addEventListener('keydown', function (e) {
        if (box.hidden) return;
        if (e.key === 'Escape') close();
        if (e.key === 'ArrowLeft') show(index - 1);
        if (e.key === 'ArrowRight') show(index + 1);
    });

    // Prevlačenje prstom
    [main, boxImg].forEach(function (el) {
        var x0 = null;
        el.addEventListener('touchstart', function (e) { x0 = e.touches[0].clientX; }, { passive: true });
        el.addEventListener('touchend', function (e) {
            if (x0 === null) return;
            var dx = e.changedTouches[0].clientX - x0;
            if (Math.abs(dx) > 40) show(index + (dx < 0 ? 1 : -1));
            x0 = null;
        });
    });
})();
</script>
@endsection
