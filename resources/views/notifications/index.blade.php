@extends('layouts.master')

@section('title', 'Obaveštenja — Trange Frange')

@section('content')
<div class="tf-page">
    <div class="tf-wrap tf-account">
        @include('partials.account-nav', ['active' => 'notifications'])

        <main>
            <header class="tf-page-head">
                <div>
                    <h1>Obaveštenja</h1>
                    <p>Ponude, poruke i sve što se dešava sa tvojim razmenama.</p>
                </div>
                <div style="display:flex; gap:8px; flex-wrap:wrap">
                    @if ($unreadCount > 0)
                        <form method="POST" action="{{ route('notifications.read-all') }}">
                            @csrf
                            <button type="submit" class="tf-btn tf-btn--line tf-btn--sm"><i class='bx bx-check-double'></i> Označi sve kao pročitano</button>
                        </form>
                    @endif
                    @if ($totalCount > $unreadCount)
                        <form method="POST" action="{{ route('notifications.destroy-read') }}"
                              data-tf-confirm="Sva pročitana obaveštenja će biti obrisana." data-tf-confirm-title="Obrisati pročitana?" data-tf-confirm-button="Obriši">
                            @csrf @method('DELETE')
                            <button type="submit" class="tf-btn tf-btn--ghost tf-btn--sm"><i class='bx bx-trash'></i> Obriši pročitana</button>
                        </form>
                    @endif
                </div>
            </header>

            <div class="tf-tabs" style="margin-bottom:16px">
                <a href="{{ route('notifications.index') }}" class="{{ $filter === 'all' ? 'is-active' : '' }}">Sva <span class="tf-tabs__n">{{ $totalCount }}</span></a>
                <a href="{{ route('notifications.index', ['filter' => 'unread']) }}" class="{{ $filter === 'unread' ? 'is-active' : '' }}">Nepročitana <span class="tf-tabs__n">{{ $unreadCount }}</span></a>
            </div>

            @if (count($items))
                @php
                    $groups = [];
                    foreach ($items as $n) {
                        $d = $n['at'] ? \Carbon\Carbon::parse($n['at']) : null;
                        $label = !$d ? 'Ranije' : ($d->isToday() ? 'Danas' : ($d->isYesterday() ? 'Juče' : ($d->greaterThan(now()->subDays(7)) ? 'Ove nedelje' : 'Ranije')));
                        $groups[$label][] = $n;
                    }
                @endphp
                <div class="tf-card tfn-page">
                    @foreach ($groups as $label => $group)
                        <h2 class="tfn-page__group">{{ $label }}</h2>
                        @foreach ($group as $n)
                            <div class="tfn-page__row">
                                @include('partials.notification-item', ['n' => $n])
                                <div class="tfn-page__actions">
                                    @unless ($n['read'])
                                        <form method="POST" action="{{ route('notifications.read', $n['id']) }}">
                                            @csrf
                                            <button type="submit" class="tf-icon-btn" title="Označi kao pročitano" aria-label="Označi kao pročitano"><i class='bx bx-check'></i></button>
                                        </form>
                                    @endunless
                                    <form method="POST" action="{{ route('notifications.destroy', $n['id']) }}">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="tf-icon-btn tf-icon-btn--danger" title="Obriši" aria-label="Obriši obaveštenje"><i class='bx bx-x'></i></button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    @endforeach
                </div>

                @if ($page->hasPages())
                    <div class="tf-pagination">{{ $page->onEachSide(1)->links('pagination::bootstrap-4') }}</div>
                @endif
            @else
                <div class="tf-empty">
                    <i class='bx bx-bell'></i>
                    <h3>{{ $filter === 'unread' ? 'Nemaš nepročitanih obaveštenja' : 'Još nemaš obaveštenja' }}</h3>
                    <p>Ovde stižu nove ponude, odgovori na tvoje zahteve, poruke i komentari.</p>
                    @if ($filter === 'unread')
                        <a href="{{ route('notifications.index') }}" class="tf-btn tf-btn--line">Prikaži sva obaveštenja</a>
                    @endif
                </div>
            @endif
        </main>
    </div>
</div>
@endsection
