{{-- Jedno obaveštenje. $n dolazi iz App\Support\NotificationPresenter. --}}
<a class="tfn-item {{ $n['read'] ? '' : 'is-unread' }}" href="{{ $n['open_url'] }}" data-id="{{ $n['id'] }}">
    <span class="tfn-item__icon tfn-tone--{{ $n['tone'] }}" aria-hidden="true"><i class="bx {{ $n['icon'] }}"></i></span>
    <span class="tfn-item__body">
        <strong class="tfn-item__title">{{ $n['title'] }}</strong>
        @if ($n['message'])<span class="tfn-item__msg">{{ $n['message'] }}</span>@endif
        <time class="tfn-item__time" datetime="{{ $n['at'] }}">{{ $n['time'] }}</time>
    </span>
    @unless ($n['read'])<span class="tfn-item__dot"><span class="visually-hidden">Nepročitano</span></span>@endunless
</a>
