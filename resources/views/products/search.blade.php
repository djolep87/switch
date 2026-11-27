@extends('layouts.master')

@php $q = trim((string) request('query', '')); @endphp
@section('title', ($q !== '' ? '„' . $q . '“ — ' : '') . 'Pretraga — Trange Frange')

@section('content')
<link rel="stylesheet" href="{{ asset('assets/css/tf-listing.css') }}?v=2">
<div class="tf">
    <section class="tf-band">
        <div class="tf-container">
            <nav class="tf-crumbs" aria-label="Putanja"><a href="/">Oglasi</a><i class='bx bx-chevron-right' aria-hidden="true"></i><span>Pretraga</span></nav>
            <h1>{{ $q !== '' ? '„' . $q . '“' : 'Pretraga' }}</h1>
            <p>
                @if ($products->total() > 0)
                    {{ $products->total() }} {{ $products->total() % 10 == 1 && $products->total() % 100 != 11 ? 'oglas odgovara' : 'oglasa odgovara' }} pretrazi{{ $categoryName ? ' u kategoriji ' . $categoryName : '' }}.
                @else
                    Nema oglasa koji odgovaraju pretrazi{{ $categoryName ? ' u kategoriji ' . $categoryName : '' }}.
                @endif
            </p>
        </div>
    </section>

    <div class="tf-browse">
        <nav class="tf-cats" aria-label="Kategorije">
            <div class="tf-container">
                <div class="tf-cats__scroll">
                    <a href="{{ url('/search') . '?' . http_build_query(['query' => $q]) }}" class="tf-chip {{ $categoryName === '' ? 'is-active' : '' }}">Sve kategorije</a>
                    @foreach ($categories as $category)
                        <a href="{{ url('/search') . '?' . http_build_query(['query' => $q, 'category' => $category->name]) }}"
                           class="tf-chip {{ $categoryName === $category->name ? 'is-active' : '' }}">{{ $category->name }}</a>
                    @endforeach
                </div>
            </div>
        </nav>

        <section class="tf-listing" id="oglasi">
            <div class="tf-container">
                <div class="tf-grid">
                    @forelse ($products as $product)
                        @include('partials.product-card', ['product' => $product])
                    @empty
                        <div class="tf-empty">
                            <i class='bx bx-search-alt'></i>
                            <h3>Ništa nije pronađeno</h3>
                            <p>Probaj sa kraćom ili drugačijom reči, ili pogledaj sve oglase.</p>
                            <a href="/" class="tf-btn tf-btn--forest">Svi oglasi</a>
                        </div>
                    @endforelse
                </div>

                @if ($products->hasPages())
                    <div class="tf-pagination">
                        {{ $products->appends(request()->only('query', 'category'))->onEachSide(1)->links('pagination::bootstrap-4') }}
                    </div>
                @endif
            </div>
        </section>
    </div>
</div>
@endsection
