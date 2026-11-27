@extends('layouts.master')

@section('title', 'O nama — Trange Frange')

@section('content')
<section class="tf-band">
    <div class="tf-wrap">
        <h1>Stvari zaslužuju drugu šansu.</h1>
        <p>Trange Frange je online platforma za razmenu predmeta. Okupljamo ljude koji žele da štede novac, čuvaju prirodu i grade održivu budućnost.</p>
    </div>
</section>

<div class="tf-page">
    <div class="tf-wrap">
        <div style="display:grid; grid-template-columns:minmax(0,1.1fr) minmax(0,.9fr); gap:40px; align-items:start" class="tf-about-grid">
            <div class="tf-prose">
                <p>Umesto da bacate stvari koje vam više ne trebaju, razmenite ih sa nekim kome mogu koristiti. Bilo da je u pitanju garderoba, knjige, nameštaj, dečije stvari ili tehnologija, sve može dobiti novu svrhu.</p>
                <p>Platforma funkcioniše jednostavno: objavite oglas, pronađite osobu za razmenu i dogovorite preuzimanje. Bez troškova i bez gubljenja vremena.</p>
                <p>Pridruživanjem zajednici postajete deo šire misije. Svaka razmena znači manju potrošnju, manje otpada i više solidarnosti među ljudima.</p>
                <h2>Šta sve možeš da razmeniš?</h2>
                <p>Garderobu, knjige, tehniku, nameštaj, dečiju opremu, stvari za sport i hobi, sitnice za kuću i još mnogo toga.</p>
                <p style="margin-top:24px; display:flex; gap:10px; flex-wrap:wrap">
                    <a href="{{ route('register') }}" class="tf-btn tf-btn--forest" style="text-decoration:none">Napravi nalog</a>
                    <a href="/kakoradi" class="tf-btn tf-btn--line" style="text-decoration:none">Kako radi</a>
                </p>
            </div>

            <div class="tf-info-grid" style="grid-template-columns:1fr">
                <div class="tf-card tf-info">
                    <i class='bx bx-recycle'></i>
                    <h3>Održivost na prvom mestu</h3>
                    <p>Svaka razmena smanjuje količinu otpada i štedi resurse. Na svakom oglasu vidiš koliko struje, vode i CO₂ se štedi.</p>
                </div>
                <div class="tf-card tf-info">
                    <i class='bx bx-time-five'></i>
                    <h3>Jednostavna i brza razmena</h3>
                    <p>Oglas objaviš za par minuta, a ponude za razmenu stižu ti na jedno mesto.</p>
                </div>
                <div class="tf-card tf-info">
                    <i class='bx bx-group'></i>
                    <h3>Zajednica istomišljenika</h3>
                    <p>Poveži se sa ljudima koji dele iste vrednosti i razmenjuj sa komšijama iz svog grada.</p>
                </div>
            </div>
        </div>
    </div>
</div>
<style>@media (max-width: 991.98px) { .tf-about-grid { grid-template-columns: 1fr !important; gap: 28px !important; } }</style>
@endsection
