@extends('layouts.master')

@section('title', 'Oglasi koje pratim — Trange Frange')

@section('content')
<div class="tf-page">
    <div class="tf-wrap tf-account">
        @include('partials.account-nav', ['active' => 'wishlist'])

        <main>
            <header class="tf-page-head">
                <div>
                    <h1>Oglasi koje pratim</h1>
                    <p>Stvari koje si sačuvao srcem. Ovde ih lako pronađeš kad budeš spreman za razmenu.</p>
                </div>
            </header>

            @if ($wishlists->count())
                <div class="tf-pgrid">
                    @foreach ($wishlists as $item)
                        @php
                            $p = $item->products;
                            $imgs = ($p && $p->images) ? array_values(array_filter(array_map('trim', explode(',', $p->images)))) : [];
                            $img = ($imgs && $imgs[0] !== 'noimage.jpg') ? '/storage/Product_images/' . $imgs[0] : null;
                        @endphp
                        <article class="tf-pcard">
                            @if ($p)
                                <a class="tf-pcard__media" href="{{ route('products.show', $p->id) }}">
                                    @if ($img)<img src="{{ $img }}" alt="{{ $p->name }}" loading="lazy">@else<span class="tf-pcard__noimg"><i class='bx bx-image'></i></span>@endif
                                    @if ($p->condition)<span class="tf-pcard__cond">{{ $p->condition }}</span>@endif
                                </a>
                            @else
                                <span class="tf-pcard__media"><span class="tf-pcard__noimg"><i class='bx bx-block'></i></span></span>
                            @endif

                            <form action="{{ route('wishlist.destroy', $item->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="tf-heart" title="Prestani da pratiš" aria-label="Prestani da pratiš oglas">
                                    <i class='bx bxs-heart'></i>
                                </button>
                            </form>

                            <div class="tf-pcard__body">
                                @if ($p)
                                    <a class="tf-pcard__title" href="{{ route('products.show', $p->id) }}">{{ $p->name }}</a>
                                    <div class="tf-pcard__meta">
                                        @if ($p->user)<span><i class='bx bx-map'></i> {{ $p->user->city }}</span>@endif
                                        @if (($p->status ?? 'active') !== 'active')<span class="tf-status tf-status--muted">Razmenjen</span>@endif
                                    </div>
                                @else
                                    <span class="tf-pcard__title">Oglas više ne postoji</span>
                                    <span class="tf-hint">Vlasnik je uklonio oglas.</span>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="tf-empty">
                    <i class='bx bx-heart'></i>
                    <h3>Još ne pratiš nijedan oglas</h3>
                    <p>Klikni na srce na oglasu koji ti se dopada i on će se sačuvati ovde.</p>
                    <a href="/" class="tf-btn tf-btn--forest"><i class='bx bx-search'></i> Pogledaj oglase</a>
                </div>
            @endif
        </main>
    </div>
</div>
@endsection
