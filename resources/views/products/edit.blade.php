@extends('layouts.master')

@section('title', 'Izmeni oglas — Trange Frange')

@section('content')
<div class="tf-page">
    <div class="tf-wrap tf-wrap--narrow">
        <nav class="tf-crumbs" aria-label="Putanja">
            <a href="/dashboard">Moji oglasi</a><i class='bx bx-chevron-right' aria-hidden="true"></i>
            <a href="{{ route('products.show', $product->id) }}">{{ \Illuminate\Support\Str::limit($product->name, 40) }}</a><i class='bx bx-chevron-right' aria-hidden="true"></i>
            <span>Izmena</span>
        </nav>
        <header class="tf-page-head">
            <div>
                <h1>Izmeni oglas</h1>
                <p>{{ $product->name }}</p>
            </div>
        </header>
        @include('products._form', ['product' => $product])
    </div>
</div>
@endsection
