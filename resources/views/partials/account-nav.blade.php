@php
    $tfUser = Auth::user();
    $tfName = $tfUser->firstName ?? $tfUser->firstname ?? 'Korisnik';
    $tfActive = $active ?? '';
    $tfPendingOffers = \App\Models\Offer::where('acceptor', $tfUser->id)
        ->where('accepted', 0)->where('offer_archived', 0)->count();
    $tfUnreadMsgs = $tfUser->unreadConversationsCount();
    $tfUnreadNotifs = $tfUser->unreadNotifications()->count();
    $tfItems = [
        ['dashboard', '/dashboard', 'bx-grid-alt', 'Moji oglasi', 0],
        ['offers', '/offers', 'bx-download', 'Primljene ponude', $tfPendingOffers],
        ['sendOffers', '/sendOffers', 'bx-upload', 'Moji zahtevi', 0],
        ['messages', '/messages', 'bx-message-rounded', 'Poruke', $tfUnreadMsgs],
        ['notifications', '/notifications', 'bx-bell', 'Obaveštenja', $tfUnreadNotifs],
        ['wishlist', '/wishlist', 'bx-heart', 'Oglasi koje pratim', 0],
        ['profile', '/auth.edit/' . $tfUser->id, 'bx-user', 'Moj profil', 0],
    ];
@endphp
<aside class="tf-card tf-account-nav" aria-label="Moj nalog">
    <div class="tf-account-nav__user">
        <span class="tf-account-nav__avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($tfName, 0, 1)) }}</span>
        <div>
            <strong>{{ $tfName }} {{ $tfUser->lastName }}</strong>
            <span>{{ $tfUser->city }}</span>
        </div>
    </div>
    <nav>
        @foreach ($tfItems as [$key, $href, $icon, $label, $count])
            <a href="{{ $href }}" class="{{ $tfActive === $key ? 'is-active' : '' }}" @if($tfActive === $key) aria-current="page" @endif>
                <i class='bx {{ $icon }}' aria-hidden="true"></i> {{ $label }}
                @if ($count > 0)
                    <span class="tf-account-nav__count">{{ $count }}</span>
                @endif
            </a>
        @endforeach
        <hr>
        <button type="button" onclick="document.getElementById('logout-form').submit();">
            <i class='bx bx-log-out' aria-hidden="true"></i> Odjavi se
        </button>
    </nav>
    @if (($tfUser->struja ?? 0) > 0 || ($tfUser->voda ?? 0) > 0 || ($tfUser->co2 ?? 0) > 0)
        <div class="tf-account-impact">
            <strong>Tvoje razmene su uštedele</strong>
            <ul>
                <li><span>Struje</span> <b>{{ number_format($tfUser->struja, 0, ',', '.') }} kWh</b></li>
                <li><span>Vode</span> <b>{{ number_format($tfUser->voda, 0, ',', '.') }} l</b></li>
                <li><span>CO₂</span> <b>{{ number_format($tfUser->co2, 0, ',', '.') }} kg</b></li>
            </ul>
        </div>
    @endif
</aside>
