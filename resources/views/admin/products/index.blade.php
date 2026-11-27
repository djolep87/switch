@extends('admin.layouts.app')

@section('title', 'Oglasi')

@section('content')
<header class="tf-page-head">
    <div>
        <h1>Oglasi</h1>
        <p>Svi oglasi na sajtu, sa pretragom i filterima.</p>
    </div>
</header>

<div class="tf-stats">
    <div class="tf-card tf-stat"><span><i class='bx bx-package'></i> Ukupno</span><b>{{ number_format($productCount, 0, ',', '.') }}</b></div>
    <div class="tf-card tf-stat"><span><i class='bx bx-check-circle'></i> Aktivni</span><b>{{ number_format($activeCount, 0, ',', '.') }}</b></div>
    <div class="tf-card tf-stat"><span><i class='bx bx-archive'></i> Razmenjeni</span><b>{{ number_format($inactiveCount, 0, ',', '.') }}</b></div>
    <div class="tf-card tf-stat"><span><i class='bx bx-show'></i> Ukupno pregleda</span><b>{{ number_format($totalViews, 0, ',', '.') }}</b></div>
</div>

<section class="tf-card">
    <form class="tf-filters" method="GET" action="{{ route('admin.products') }}">
        <div class="tf-field tf-field--grow">
            <label class="tf-label" for="search">Pretraga</label>
            <input class="tf-input" type="search" id="search" name="search" value="{{ request('search') }}" placeholder="Naziv, opis ili stanje">
        </div>
        <div class="tf-field">
            <label class="tf-label" for="status">Status</label>
            <select class="tf-select" id="status" name="status">
                <option value="">Svi</option>
                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Aktivni</option>
                <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Razmenjeni</option>
            </select>
        </div>
        <div class="tf-field">
            <label class="tf-label" for="category_id">Kategorija</label>
            <select class="tf-select" id="category_id" name="category_id">
                <option value="">Sve</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="tf-field">
            <label class="tf-label" for="condition">Stanje</label>
            <select class="tf-select" id="condition" name="condition">
                <option value="">Sva</option>
                <option value="Novo" {{ request('condition') == 'Novo' ? 'selected' : '' }}>Novo</option>
                <option value="Polovno" {{ request('condition') == 'Polovno' ? 'selected' : '' }}>Polovno</option>
            </select>
        </div>
        <button type="submit" class="tf-btn tf-btn--forest">Primeni</button>
        @if (request()->hasAny(['search', 'status', 'category_id', 'condition']))
            <a href="{{ route('admin.products') }}" class="tf-btn tf-btn--ghost">Poništi</a>
        @endif
    </form>

    <div class="tf-table-wrap">
        <table class="tf-table">
            <thead>
                <tr><th></th><th>Oglas</th><th>Kategorija</th><th>Stanje</th><th>Status</th><th class="tf-num">Pregledi</th><th>Postavljen</th><th></th></tr>
            </thead>
            <tbody>
                @forelse ($products as $product)
                    @php
                        $imgs = array_values(array_filter(array_map('trim', explode(',', (string) $product->images))));
                        $img = ($imgs && $imgs[0] !== 'noimage.jpg') ? asset('storage/Product_images/' . $imgs[0]) : null;
                    @endphp
                    <tr>
                        <td>@if ($img)<img src="{{ $img }}" alt="" loading="lazy">@else<span class="tf-row__img" style="width:44px;height:44px;font-size:1.1rem"><i class='bx bx-image'></i></span>@endif</td>
                        <td>
                            <a class="tf-link" href="{{ route('products.show', $product->id) }}" style="font-weight:500">{{ \Illuminate\Support\Str::limit($product->name, 50) }}</a>
                            <br><span class="tf-hint">#{{ $product->id }}, {{ optional($product->user)->firstName ?? 'korisnik #' . $product->user_id }}</span>
                        </td>
                        <td>{{ optional($categories->firstWhere('id', $product->category_id))->name ?? '—' }}</td>
                        <td>{{ $product->condition }}</td>
                        <td>@if (($product->status ?? 'active') === 'active')<span class="tf-status tf-status--done">Aktivan</span>@else<span class="tf-status tf-status--muted">Razmenjen</span>@endif</td>
                        <td class="tf-num">{{ number_format($product->views ?? 0, 0, ',', '.') }}</td>
                        <td>{{ optional($product->created_at)->format('d.m.Y.') }}</td>
                        <td>
                            <form action="{{ route('product.destroy', $product->id) }}" method="POST" data-tf-confirm="Oglas „{{ $product->name }}“ će biti trajno obrisan." data-tf-confirm-title="Obrisati oglas?">
                                @csrf @method('DELETE')
                                <button type="submit" class="tf-icon-btn tf-icon-btn--danger" title="Obriši oglas" aria-label="Obriši oglas"><i class='bx bx-trash'></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="tf-hint" style="padding:32px; text-align:center">Nema oglasa koji odgovaraju filterima.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="tf-table-foot">
        <span>Prikazano {{ $products->firstItem() ?? 0 }}–{{ $products->lastItem() ?? 0 }} od {{ $products->total() }}</span>
        @if ($products->hasPages())<div class="tf-pagination">{{ $products->onEachSide(1)->links('pagination::bootstrap-4') }}</div>@endif
    </div>
</section>
@endsection
