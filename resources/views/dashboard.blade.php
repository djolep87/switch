@extends('layouts.master')

@section('title', 'Moji oglasi — Trange Frange')

@section('content')
<div class="tf-page">
    <div class="tf-wrap tf-account">
        @include('partials.account-nav', ['active' => 'dashboard'])

        <main>
            <header class="tf-page-head">
                <div>
                    <h1>Moji oglasi</h1>
                    <p>Stvari koje si ponudio za razmenu.</p>
                </div>
                <a href="/products.create" class="tf-btn tf-btn--sun"><i class='bx bx-plus'></i> Postavi oglas</a>
            </header>

            @if ($products->count() > 0)
                <div class="tf-card">
                    <div class="tf-rows">
                        @foreach ($products as $product)
                            @php
                                $images = $product->images ? array_values(array_filter(array_map('trim', explode(',', $product->images)))) : [];
                                $isActive = ($product->status ?? 'active') === 'active';
                            @endphp
                            <div class="tf-row">
                                @if (!empty($images) && $images[0] !== 'noimage.jpg')
                                    <img class="tf-row__img" src="/storage/Product_images/{{ $images[0] }}" alt="" loading="lazy">
                                @else
                                    <span class="tf-row__img"><i class='bx bx-image'></i></span>
                                @endif

                                <div class="tf-row__main">
                                    <a class="tf-row__title" href="{{ route('products.show', $product->id) }}">{{ $product->name }}</a>
                                    <div class="tf-row__meta">
                                        @if ($isActive)
                                            <span class="tf-status tf-status--done">Aktivan</span>
                                        @else
                                            <span class="tf-status tf-status--muted">Razmenjen</span>
                                        @endif
                                        <span><i class='bx bx-show'></i> {{ $product->views ?? 0 }} pregleda</span>
                                        @if ($product->created_at)
                                            <span><i class='bx bx-calendar'></i> {{ $product->created_at->format('d.m.Y.') }}</span>
                                        @endif
                                    </div>
                                </div>

                                <div class="tf-row__actions">
                                    <a class="tf-icon-btn" href="{{ route('products.show', $product->id) }}" title="Pogledaj oglas" aria-label="Pogledaj oglas {{ $product->name }}"><i class='bx bx-show'></i></a>
                                    <a class="tf-icon-btn" href="{{ route('products.edit', $product->id) }}" title="Izmeni oglas" aria-label="Izmeni oglas {{ $product->name }}"><i class='bx bx-edit-alt'></i></a>
                                    <form action="{{ route('product.destroy', $product->id) }}" method="POST"
                                          data-tf-confirm="Oglas „{{ $product->name }}“ će biti trajno obrisan, zajedno sa slikama."
                                          data-tf-confirm-title="Obrisati oglas?" data-tf-confirm-button="Obriši oglas">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="tf-icon-btn tf-icon-btn--danger" title="Obriši oglas" aria-label="Obriši oglas {{ $product->name }}"><i class='bx bx-trash'></i></button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @else
                <div class="tf-empty">
                    <i class='bx bx-package'></i>
                    <h3>Još nemaš nijedan oglas</h3>
                    <p>Slikaj stvar koju više ne koristiš i ponudi je za razmenu. Postavljanje traje par minuta.</p>
                    <a href="/products.create" class="tf-btn tf-btn--forest"><i class='bx bx-plus'></i> Postavi prvi oglas</a>
                </div>
            @endif
        </main>
    </div>
</div>
@endsection
