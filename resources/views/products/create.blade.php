@extends('layouts.master')

@section('title', 'Postavi oglas — Trange Frange')

@section('content')
<div class="tf-page">
    <div class="tf-wrap tf-wrap--narrow">
        <nav class="tf-crumbs" aria-label="Putanja"><a href="/dashboard">Moji oglasi</a><i class='bx bx-chevron-right' aria-hidden="true"></i><span>Novi oglas</span></nav>
        <header class="tf-page-head">
            <div>
                <h1>Postavi oglas</h1>
                <p>Dobre slike i iskren opis donose više ponuda za razmenu.</p>
            </div>
        </header>
        @include('products._form', ['product' => null])
    </div>
</div>
@endsection
