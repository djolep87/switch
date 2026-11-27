@extends('admin.layouts.app')

@section('title', 'Ponude')

@section('content')
@php
    $rows = [
        ['Na čekanju', $pendingOffers, 'pending', '#E0B000'],
        ['Prihvaćene', $acceptedOffers, 'accepted', '#2F6EA8'],
        ['Obavljene razmene', $successfulOffers, 'done', '#1F8A4C'],
        ['Neuspele razmene', $unsuccessfulOffers, 'canceled', '#C0392B'],
        ['Odbijene', $rejectedOffers, 'rejected', '#8E98A0'],
    ];
    $pct = function ($n) use ($totalOffers) { return $totalOffers > 0 ? round($n / $totalOffers * 100, 1) : 0; };
    $closed = $successfulOffers + $unsuccessfulOffers;
@endphp
<header class="tf-page-head">
    <div>
        <h1>Ponude za razmenu</h1>
        <p>Kako se ponude kreću od slanja do obavljene razmene.</p>
    </div>
</header>

<div class="tf-stats">
    <div class="tf-card tf-stat"><span><i class='bx bx-transfer-alt'></i> Ukupno ponuda</span><b>{{ number_format($totalOffers, 0, ',', '.') }}</b></div>
    <div class="tf-card tf-stat"><span><i class='bx bx-time'></i> Aktivne</span><b>{{ number_format($pendingOffers + $acceptedOffers, 0, ',', '.') }}</b><small>na čekanju ili prihvaćene</small></div>
    <div class="tf-card tf-stat"><span><i class='bx bx-check-double'></i> Obavljene razmene</span><b>{{ number_format($successfulOffers, 0, ',', '.') }}</b></div>
    <div class="tf-card tf-stat"><span><i class='bx bx-trending-up'></i> Uspešnost</span><b>{{ $closed > 0 ? number_format($successfulOffers / $closed * 100, 0) : 0 }}%</b><small>obavljene od svih zatvorenih</small></div>
</div>

<section class="tf-card">
    <div class="tf-card__head"><h2>Status ponuda</h2></div>
    <div class="tf-card__body">
        @if ($totalOffers > 0)
            <div style="display:grid; gap:14px">
                @foreach ($rows as [$label, $count, $cls, $color])
                    <div style="display:grid; grid-template-columns:180px 1fr 110px; gap:14px; align-items:center">
                        <span class="tf-status tf-status--{{ $cls }}" style="justify-self:start">{{ $label }}</span>
                        <div style="height:12px; border-radius:999px; background:var(--tf-ground); overflow:hidden" role="img" aria-label="{{ $label }}: {{ $pct($count) }}%">
                            <div style="height:100%; width:{{ $pct($count) }}%; background:{{ $color }}; border-radius:999px"></div>
                        </div>
                        <span class="tf-num" style="text-align:right; font-variant-numeric:tabular-nums"><strong>{{ number_format($count, 0, ',', '.') }}</strong> <span class="tf-hint">({{ $pct($count) }}%)</span></span>
                    </div>
                @endforeach
            </div>
        @else
            <p class="tf-hint" style="margin:0">Još nema ponuda.</p>
        @endif
    </div>
</section>
@endsection
