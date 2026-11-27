@extends('layouts.master')

@section('title', $title . ' — Trange Frange')

@section('content')
<div class="tf-page" style="display:flex; align-items:center; min-height:calc(100vh - 77px)">
    <div class="tf-wrap tf-wrap--text" style="text-align:center">
        <p style="font-family:var(--tf-display); font-weight:800; font-size:clamp(5rem,16vw,9rem); line-height:.9; color:var(--tf-sun); margin:0; letter-spacing:-.04em; -webkit-text-stroke:2px var(--tf-forest)">{{ $code }}</p>
        <h1 style="font-size:clamp(1.8rem,4vw,2.6rem); font-weight:800; margin:18px 0 10px">{{ $title }}</h1>
        <p style="color:var(--tf-muted); max-width:46ch; margin:0 auto 28px">{{ $text }}</p>
        <div style="display:flex; gap:10px; justify-content:center; flex-wrap:wrap">
            <a href="/" class="tf-btn tf-btn--forest">Na početnu</a>
            @isset($back)<a href="{{ url()->previous() }}" class="tf-btn tf-btn--line">Nazad</a>@endisset
        </div>
    </div>
</div>
@endsection
