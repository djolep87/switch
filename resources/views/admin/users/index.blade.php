@extends('admin.layouts.app')

@section('title', 'Korisnici')

@section('content')
<header class="tf-page-head">
    <div>
        <h1>Korisnici</h1>
        <p>Svi registrovani korisnici.</p>
    </div>
</header>

<div class="tf-stats">
    <div class="tf-card tf-stat"><span><i class='bx bx-group'></i> Ukupno</span><b>{{ number_format($userCount, 0, ',', '.') }}</b></div>
    <div class="tf-card tf-stat"><span><i class='bx bx-user'></i> Korisnici</span><b>{{ number_format($regularUserCount, 0, ',', '.') }}</b></div>
    <div class="tf-card tf-stat"><span><i class='bx bx-shield-quarter'></i> Administratori</span><b>{{ number_format($adminCount, 0, ',', '.') }}</b></div>
    <div class="tf-card tf-stat"><span><i class='bx bx-check-circle'></i> Prihvatili uslove</span><b>{{ number_format($acceptedCount, 0, ',', '.') }}</b></div>
</div>

<section class="tf-card">
    <form class="tf-filters" method="GET" action="{{ route('admin.users') }}">
        <div class="tf-field tf-field--grow">
            <label class="tf-label" for="search">Pretraga</label>
            <input class="tf-input" type="search" id="search" name="search" value="{{ request('search') }}" placeholder="Ime, email, telefon ili grad">
        </div>
        <div class="tf-field">
            <label class="tf-label" for="role">Uloga</label>
            <select class="tf-select" id="role" name="role">
                <option value="">Sve</option>
                <option value="user" {{ request('role') == 'user' ? 'selected' : '' }}>Korisnici</option>
                <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Administratori</option>
            </select>
        </div>
        <div class="tf-field">
            <label class="tf-label" for="status">Uslovi</label>
            <select class="tf-select" id="status" name="status">
                <option value="">Svi</option>
                <option value="accepted" {{ request('status') == 'accepted' ? 'selected' : '' }}>Prihvatili</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Nisu prihvatili</option>
            </select>
        </div>
        <button type="submit" class="tf-btn tf-btn--forest">Primeni</button>
        @if (request()->hasAny(['search', 'role', 'status']))
            <a href="{{ route('admin.users') }}" class="tf-btn tf-btn--ghost">Poništi</a>
        @endif
    </form>

    <div class="tf-table-wrap">
        <table class="tf-table">
            <thead><tr><th>Korisnik</th><th>Telefon</th><th>Grad</th><th>Adresa</th><th>Uloga</th><th>Registrovan</th></tr></thead>
            <tbody>
                @forelse ($users as $user)
                    <tr>
                        <td>
                            <div style="display:flex; align-items:center; gap:10px">
                                <span class="tf-account-nav__avatar" style="width:36px;height:36px;font-size:.85rem;background:var(--tf-sage);color:var(--tf-forest)" aria-hidden="true">{{ mb_strtoupper(mb_substr($user->firstName, 0, 1) . mb_substr($user->lastName, 0, 1)) }}</span>
                                <div><strong>{{ $user->firstName }} {{ $user->lastName }}</strong><br><a class="tf-hint" href="mailto:{{ $user->email }}">{{ $user->email }}</a></div>
                            </div>
                        </td>
                        <td>{{ $user->phone ?: '—' }}</td>
                        <td>{{ $user->city ?: '—' }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($user->address ?: '—', 30) }}</td>
                        <td>@if ($user->is_admin)<span class="tf-status tf-status--accepted">Admin</span>@else<span class="tf-status tf-status--muted">Korisnik</span>@endif</td>
                        <td>{{ optional($user->created_at)->format('d.m.Y.') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="tf-hint" style="padding:32px; text-align:center">Nema korisnika koji odgovaraju filterima.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="tf-table-foot">
        <span>Prikazano {{ $users->firstItem() ?? 0 }}–{{ $users->lastItem() ?? 0 }} od {{ $users->total() }}</span>
        @if ($users->hasPages())<div class="tf-pagination">{{ $users->onEachSide(1)->links('pagination::bootstrap-4') }}</div>@endif
    </div>
</section>
@endsection
