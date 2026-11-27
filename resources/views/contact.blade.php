@extends('layouts.master')

@section('title', 'Kontakt — Trange Frange')

@section('content')
<section class="tf-band">
    <div class="tf-wrap">
        <h1>Kontakt</h1>
        <p>Imaš pitanje, predlog ili problem sa nalogom? Piši nam i odgovorićemo što pre.</p>
    </div>
</section>

<div class="tf-page">
    <div class="tf-wrap">
        <div class="tf-info-grid">
            <div class="tf-card tf-info">
                <i class='bx bx-envelope'></i>
                <h3>Opšta pitanja</h3>
                <p>Saradnja, predlozi i sve ostalo.</p>
                <p style="margin-top:10px"><a href="mailto:info@trange-frange.rs">info@trange-frange.rs</a></p>
            </div>
            <div class="tf-card tf-info">
                <i class='bx bx-support'></i>
                <h3>Podrška</h3>
                <p>Problemi sa nalogom, oglasom ili razmenom.</p>
                <p style="margin-top:10px"><a href="mailto:support@trange-frange.rs">support@trange-frange.rs</a></p>
            </div>
            <div class="tf-card tf-info">
                <i class='bx bxl-instagram'></i>
                <h3>Instagram</h3>
                <p>Novosti, saveti i najzanimljivije razmene.</p>
                <p style="margin-top:10px"><a href="https://www.instagram.com/trange.frange.rs/" target="_blank" rel="noopener">@trange.frange.rs</a></p>
            </div>
        </div>

        <div class="tf-card tf-card__body" style="margin-top:24px; display:flex; gap:16px; align-items:center; flex-wrap:wrap">
            <div style="flex:1; min-width:240px">
                <h2 style="font-size:1.25rem; margin-bottom:4px">Pre nego što pišeš</h2>
                <p class="tf-hint" style="margin:0">Odgovore na najčešća pitanja o ponudama i razmeni naći ćeš u uputstvima.</p>
            </div>
            <a href="/razmena" class="tf-btn tf-btn--line">Uputstvo za razmenu</a>
            <a href="/postavioglas" class="tf-btn tf-btn--line">Kako postaviti oglas</a>
        </div>
    </div>
</div>
@endsection
