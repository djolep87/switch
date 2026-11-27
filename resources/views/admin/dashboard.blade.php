@extends('admin.layouts.app')

@section('title', 'Pregled')

@section('content')
@php
    $done = $offers->where('accepted', 3)->count();
    $pending = $offers->where('accepted', 0)->count();
@endphp
<header class="tf-page-head">
    <div>
        <h1>Dobro došao, {{ Auth::user()->firstName }}</h1>
        <p>Pregled stanja na sajtu.</p>
    </div>
    <a href="{{ route('admin.posts.create') }}" class="tf-btn tf-btn--sun"><i class='bx bx-plus'></i> Nova objava</a>
</header>

<div class="tf-stats">
    <a href="{{ route('admin.users') }}" class="tf-card tf-stat" style="color:inherit"><span><i class='bx bx-group'></i> Korisnici</span><b>{{ number_format($userCount, 0, ',', '.') }}</b></a>
    <a href="{{ route('admin.products') }}" class="tf-card tf-stat" style="color:inherit"><span><i class='bx bx-package'></i> Oglasi</span><b>{{ number_format($productCount, 0, ',', '.') }}</b></a>
    <a href="{{ route('admin.offers') }}" class="tf-card tf-stat" style="color:inherit"><span><i class='bx bx-transfer-alt'></i> Ponude</span><b>{{ number_format($offerCount, 0, ',', '.') }}</b><small>{{ $pending }} na čekanju, {{ $done }} obavljenih razmena</small></a>
    <a href="{{ route('admin.posts.index') }}" class="tf-card tf-stat" style="color:inherit"><span><i class='bx bx-news'></i> Blog objave</span><b>{{ number_format($postsCount, 0, ',', '.') }}</b></a>
</div>

<div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(420px, 1fr)); gap:20px">
    <section class="tf-card">
        <div class="tf-card__head"><h2>Najnoviji korisnici</h2><a class="tf-link" href="{{ route('admin.users') }}">Svi korisnici</a></div>
        <div class="tf-table-wrap">
            <table class="tf-table">
                <thead><tr><th>Ime</th><th>Grad</th><th>Registrovan</th></tr></thead>
                <tbody>
                    @forelse ($users->sortByDesc('created_at')->take(8) as $u)
                        <tr>
                            <td><strong>{{ $u->firstName }} {{ $u->lastName }}</strong><br><span class="tf-hint">{{ $u->email }}</span></td>
                            <td>{{ $u->city }}</td>
                            <td>{{ optional($u->created_at)->format('d.m.Y.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="tf-hint">Još nema korisnika.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="tf-card">
        <div class="tf-card__head"><h2>Najnoviji oglasi</h2><a class="tf-link" href="{{ route('admin.products') }}">Svi oglasi</a></div>
        <div class="tf-table-wrap">
            <table class="tf-table">
                <thead><tr><th>Oglas</th><th>Status</th><th class="tf-num">Pregledi</th></tr></thead>
                <tbody>
                    @forelse ($products->sortByDesc('created_at')->take(8) as $p)
                        <tr>
                            <td><a class="tf-link" href="{{ route('products.show', $p->id) }}" style="font-weight:500">{{ \Illuminate\Support\Str::limit($p->name, 40) }}</a></td>
                            <td>@if (($p->status ?? 'active') === 'active')<span class="tf-status tf-status--done">Aktivan</span>@else<span class="tf-status tf-status--muted">Neaktivan</span>@endif</td>
                            <td class="tf-num">{{ number_format($p->views ?? 0, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="tf-hint">Još nema oglasa.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
