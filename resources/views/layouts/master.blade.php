<!DOCTYPE html>
<html lang="sr">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=9" />
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="@yield('meta_description', 'Naša misija je da povežemo ljude širom zemlje kako bi zajedno stvarali održiviji svet. Trange Frange je online platforma koja vam omogućava da delite stvari koje vam više nisu potrebne i pronađete ono što vam treba, umesto da ih bacate. Verujemo da svaki predmet zaslužuje drugu šansu, a naša zajednica pomaže da se stvori novi život za vaše resurse.')">

    <link rel="icon" href="/assets/images/logo.svg" type="" />

   

    <!--plugins-->

    <link href="{{ asset('/assets/css/bootstrap.min.css') }}" rel="stylesheet">
    {{-- <link href="{{asset('/assets/css/bootstrap.min')}}" rel="stylesheet"> --}}
    <link href="{{ asset('/assets/css/app.css') }}" rel="stylesheet">
    <link href="{{ asset('/assets/css/tf.css') }}?v=1" rel="stylesheet">
    <link href="{{ asset('/assets/css/icons.css') }}" rel="stylesheet">
    <link href="{{ asset('/assets/plugins/OwlCarousel/css/owl.carousel.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('/assets/plugins/simplebar/css/simplebar.css') }}" rel="stylesheet" />
    <link href="{{ asset('/assets/plugins/perfect-scrollbar/css/perfect-scrollbar.css') }}" rel="stylesheet" />
    <link href="{{ asset('/assets/plugins/metismenu/css/metisMenu.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('/assets/plugins/nouislider/nouislider.min.css') }}" rel="stylesheet" />
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.4.2/css/fontawesome.min.css" integrity="sha384-BY+fdrpOd3gfeRvTSMT+VUZmA728cfF9Z2G42xpaRkUGu2i3DyzpTURDo5A6CaLK" crossorigin="anonymous">
    
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
	<!-- loader-->
	<link href="{{ asset('/assets/css/pace.min.css') }}" rel="stylesheet" />
	<script src="{{ asset('/assets/js/pace.min.js') }}"></script>
	<!-- Bootstrap CSS -->
	<link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Rubik:ital,wght@0,300..900;1,300..900&display=swap" rel="stylesheet">
	<link href='https://cdn.jsdelivr.net/npm/froala-editor@latest/css/froala_editor.pkgd.min.css' rel='stylesheet' type='text/css' />

<!-- Animacije (Animate.css) -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
	<title>@yield('title')</title>

	<style>
		.disabled-exchange {
			position: relative;
		}
		
		.disabled-exchange .opacity-50 {
			opacity: 0.5 !important;
			pointer-events: none;
		}
		
		.disabled-exchange .product-card {
			background-color: #f8f9fa;
			border: 2px dashed #6c757d;
		}
		
		.disabled-exchange .alert-warning {
			background-color: #fff3cd;
			border-color: #ffeaa7;
			color: #856404;
		}
		
		.disabled-exchange .alert-info {
			background-color: #d1ecf1;
			border-color: #bee5eb;
			color: #0c5460;
		}
		
		/* Fix mobile dropdown visibility */
		@media (max-width: 991.98px) {
			.submenu.dropdown-menu {
				position: static !important;
				transform: none !important;
				width: 100% !important;
				box-shadow: none !important;
				border: none !important;
				background-color: #f8f9fa !important;
				margin-top: 0.5rem;
				padding-left: 1rem;
			}
			
			.submenu.dropdown-menu .dropdown-item {
				padding: 0.5rem 1rem;
				border-bottom: 1px solid #e9ecef;
			}
			
			.submenu.dropdown-menu .dropdown-item:last-child {
				border-bottom: none;
			}
			
			.submenu.dropdown-menu .dropdown-item:hover {
				background-color: #e9ecef;
			}
		}
		
		/* Ensure dropdown is visible on all screen sizes */
		.dropdown-menu.show {
			display: block !important;
		}
		
		.submenu.dropdown-menu.show {
			display: block !important;
		}
		
	</style>
	
	<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
	{{-- <script src="http://unpkg.com/turbolinks"></script> --}}
	
	<!-- PWA  -->
    <meta name="theme-color" content="#1a1a1a"/>
    <link rel="apple-touch-icon" href="{{ asset('logo.png') }}">
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    {{-- @laravelPWA --}}

	<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,700;12..96,800&display=swap" rel="stylesheet">
	<style>
		/* ===== Trange Frange — header i footer ===== */
		:root {
			--tf-forest: #1E4A2C;
			--tf-forest-deep: #153821;
			--tf-sun: #FFD333;
			--tf-sun-deep: #F2C200;
			--tf-ground: #F4F6F0;
			--tf-sage: #DCE7D3;
			--tf-ink: #17261B;
			--tf-muted: #5B6A5F;
			--tf-line: #E1E7DB;
			--tf-display: 'Bricolage Grotesque', 'Rubik', system-ui, sans-serif;
			--tf-body: 'Rubik', system-ui, -apple-system, 'Segoe UI', sans-serif;
		}

		.tfh {
			background: #fff;
			border-bottom: 1px solid var(--tf-line);
			font-family: var(--tf-body);
			position: relative;
			z-index: 1030;
		}
		.tfh a { text-decoration: none; }
		.tfh__bar {
			max-width: 1240px; margin: 0 auto; padding: 0 24px;
			height: 76px;
			display: flex; align-items: center; gap: 20px;
		}
		.tfh__brand {
			display: inline-flex; align-items: center; gap: 10px;
			color: var(--tf-forest); flex: none;
		}
		.tfh__brand img { width: 44px; height: 44px; border-radius: 12px; }
		.tfh__brand span {
			font-family: var(--tf-display); font-weight: 800; font-size: 1.3rem;
			letter-spacing: -.02em; line-height: 1;
		}
		.tfh__brand:hover { color: var(--tf-forest-deep); }

		.tfh__nav { display: flex; gap: 2px; flex: none; }
		.tfh__nav a {
			padding: .5rem .8rem; border-radius: 999px;
			color: var(--tf-ink); font-weight: 500; font-size: .95rem;
		}
		.tfh__nav a:hover { background: var(--tf-ground); color: var(--tf-forest); }
		.tfh__nav a.is-active { color: var(--tf-forest); background: var(--tf-sage); }

		.tfh__search {
			position: relative; display: flex; align-items: center;
		}
		.tfh__search--bar { flex: 1; min-width: 160px; max-width: 420px; margin-left: auto; }
		.tfh__search i {
			position: absolute; left: 16px; font-size: 1.2rem; color: var(--tf-muted); pointer-events: none;
		}
		.tfh__search input {
			width: 100%; height: 46px;
			padding: 0 18px 0 44px;
			border-radius: 999px; border: 1px solid var(--tf-line);
			background: var(--tf-ground); color: var(--tf-ink);
			font-family: var(--tf-body); font-size: .95rem;
			transition: border-color .15s, background-color .15s;
		}
		.tfh__search input::placeholder { color: var(--tf-muted); }
		.tfh__search input:focus { outline: none; border-color: var(--tf-forest); background: #fff; box-shadow: 0 0 0 3px rgba(30,74,44,.12); }
		.tfh__search--mobile { display: none; }

		.tfh__actions { display: flex; align-items: center; gap: 4px; flex: none; }
		.tfh__icon {
			position: relative;
			width: 44px; height: 44px; border-radius: 50%;
			display: inline-grid; place-items: center;
			background: transparent; border: 0;
			color: var(--tf-ink); font-size: 1.45rem; cursor: pointer;
			transition: background-color .15s, color .15s;
		}
		.tfh__icon i { display: block; line-height: 1; }
		.tfh__icon:hover, .tfh__icon[aria-expanded="true"] { background: var(--tf-ground); color: var(--tf-forest); }
		.tfh__icon .alert-count {
			position: absolute; top: 3px; right: 1px; left: auto;
			width: auto; min-width: 12px; height: 16px; padding: 0 4px;
			display: grid; place-items: center;
			border-radius: 999px; border: 2px solid #fff;
			background: #D6336C; color: #fff;
			font-size: .65rem; font-weight: 700; line-height: 1;
			box-sizing: content-box;
		}
		.tfh__burger { display: none; }
		.tfh__avatar {
			width: 40px; height: 40px; margin-left: 4px; border-radius: 50%;
			display: inline-grid; place-items: center; flex: none;
			background: var(--tf-forest); color: #fff; border: 0;
			font-family: var(--tf-display); font-weight: 700; font-size: 1.05rem;
			cursor: pointer;
		}
		.tfh__avatar:hover, .tfh__avatar[aria-expanded="true"] { box-shadow: 0 0 0 3px var(--tf-sage); }
		.tfh__menu {
			min-width: 250px; padding: 8px !important;
			border: 1px solid var(--tf-line) !important; border-radius: 16px !important;
			box-shadow: 0 20px 50px -12px rgba(23,38,27,.3) !important;
			margin-top: 10px !important;
		}
		.tfh__menu-head { padding: 8px 12px 10px; border-bottom: 1px solid var(--tf-line); margin-bottom: 6px; }
		.tfh__menu-head strong { display: block; color: var(--tf-ink); }
		.tfh__menu-head span { font-size: .85rem; color: var(--tf-muted); word-break: break-all; }
		.tfh__menu .dropdown-item {
			display: flex; align-items: center; gap: 10px;
			padding: .55rem .75rem; border-radius: 10px;
			color: var(--tf-ink); font-size: .95rem;
		}
		.tfh__menu .dropdown-item i { font-size: 1.2rem; color: var(--tf-forest); }
		.tfh__menu .dropdown-item:hover, .tfh__menu .dropdown-item:focus { background: var(--tf-ground); color: var(--tf-forest); }

		.tfh__login {
			display: inline-flex; align-items: center; height: 44px; padding: 0 1rem;
			border-radius: 999px; color: var(--tf-forest); font-weight: 600;
		}
		.tfh__login:hover { background: var(--tf-ground); color: var(--tf-forest-deep); }
		.tfh__cta {
			display: inline-flex; align-items: center; gap: .4rem;
			height: 46px; padding: 0 1.2rem; margin-left: 8px;
			border-radius: 999px; background: var(--tf-sun); color: var(--tf-ink);
			font-weight: 600; white-space: nowrap;
			transition: background-color .15s;
		}
		.tfh__cta i { font-size: 1.3rem; }
		.tfh__cta:hover { background: var(--tf-sun-deep); color: var(--tf-ink); }
		.tfh a:focus-visible, .tfh button:focus-visible, .tfh-drawer a:focus-visible, .tfh-drawer button:focus-visible,
		.tff a:focus-visible {
			outline: 3px solid var(--tf-sun); outline-offset: 2px;
		}

		/* Mobilni meni */
		.tfh-overlay {
			position: fixed; inset: 0; z-index: 1060;
			background: rgba(21,56,33,.45);
		}
		.tfh-drawer {
			position: fixed; top: 0; left: 0; bottom: 0; z-index: 1070;
			width: min(340px, 88vw);
			display: flex; flex-direction: column; gap: 8px;
			padding: 16px 20px 24px;
			background: #fff; overflow-y: auto;
			font-family: var(--tf-body);
			transform: translateX(-100%); visibility: hidden;
			transition: transform .3s cubic-bezier(.4,0,.2,1), visibility 0s .3s;
		}
		.tfh-drawer.is-open { transform: none; visibility: visible; transition: transform .3s cubic-bezier(.4,0,.2,1); }
		.tfh-drawer a { text-decoration: none; }
		.tfh-drawer__head { display: flex; align-items: center; justify-content: space-between; margin-bottom: 8px; }
		.tfh-drawer__user {
			display: flex; align-items: center; gap: 12px;
			padding: 12px; border-radius: 14px; background: var(--tf-ground);
		}
		.tfh-drawer__user .tfh__avatar { margin: 0; cursor: default; }
		.tfh-drawer__user strong { display: block; color: var(--tf-ink); }
		.tfh-drawer__user div span { font-size: .82rem; color: var(--tf-muted); word-break: break-all; }
		.tfh-drawer__nav { display: flex; flex-direction: column; }
		.tfh-drawer__nav a {
			padding: .7rem .25rem; color: var(--tf-ink);
			font-family: var(--tf-display); font-weight: 700; font-size: 1.35rem; letter-spacing: -.01em;
			border-bottom: 1px solid var(--tf-line);
		}
		.tfh-drawer__nav a.is-active { color: var(--tf-forest); }
		.tfh-drawer__nav--small a {
			display: flex; align-items: center; gap: 12px;
			font-family: var(--tf-body); font-weight: 500; font-size: 1rem;
			border-bottom: 0; padding: .6rem .25rem;
		}
		.tfh-drawer__nav--small i { font-size: 1.25rem; color: var(--tf-forest); }
		.tfh-drawer__label { margin: 16px 0 0; color: var(--tf-muted); font-size: .85rem; }
		.tfh-drawer__guest { display: flex; gap: 8px; margin-top: 16px; }
		.tfh-drawer__guest .tfh__login { border: 2px solid var(--tf-line); }
		.tfh-drawer__register {
			display: inline-flex; align-items: center; height: 44px; padding: 0 1rem;
			border-radius: 999px; background: var(--tf-forest); color: #fff; font-weight: 600;
		}
		.tfh-drawer__register:hover { background: var(--tf-forest-deep); color: #fff; }
		.tfh-drawer__cta { margin: auto 0 0; justify-content: center; height: 52px; }
		body.tfh-locked { overflow: hidden; }

		@media (max-width: 1199.98px) {
			.tfh__nav { display: none; }
			.tfh__burger { display: inline-grid; margin-left: -10px; }
			.tfh__bar { gap: 12px; }
		}
		@media (max-width: 767.98px) {
			.tfh__bar { height: 64px; padding: 0 12px 0 16px; gap: 4px; }
			.tfh__brand img { width: 38px; height: 38px; }
			.tfh__brand span { font-size: 1.1rem; }
			.tfh__search--bar { display: none; }
			.tfh__search--mobile { display: flex; padding: 0 16px 12px; }
			.tfh__search--mobile i { left: 32px; }
			.tfh__actions { margin-left: auto; }
			.tfh__hide-sm { display: none !important; }
			.tfh__cta { width: 44px; height: 44px; padding: 0; margin-left: 4px; justify-content: center; }
			.tfh__cta span { display: none; }
			.tfh-drawer .tfh__cta { width: auto; height: 52px; padding: 0 1.2rem; margin-left: 0; }
			.tfh-drawer .tfh__cta span { display: inline; }
			.tfh__login { padding: 0 .75rem; }
		}
		@media (max-width: 380px) {
			.tfh__brand span { display: none; }
		}

		/* Footer */
		.tff {
			background: var(--tf-forest-deep); color: rgba(255,255,255,.78);
			font-family: var(--tf-body); overflow: hidden;
		}
		.tff a { text-decoration: none; }
		.tff__inner { max-width: 1240px; margin: 0 auto; padding: 72px 24px 28px; }
		.tff__top {
			display: grid; grid-template-columns: 1.6fr 1fr 1fr 1.2fr; gap: 40px;
		}
		.tff__brand { display: inline-flex; align-items: center; gap: 12px; color: #fff; }
		.tff__brand img { width: 52px; height: 52px; border-radius: 14px; }
		.tff__brand span { font-family: var(--tf-display); font-weight: 800; font-size: 1.5rem; letter-spacing: -.02em; }
		.tff__about p { margin: 18px 0 20px; max-width: 34ch; line-height: 1.6; }
		.tff__social { display: flex; gap: 8px; }
		.tff__social a {
			width: 44px; height: 44px; border-radius: 50%;
			display: grid; place-items: center;
			border: 1px solid rgba(255,255,255,.22); color: #fff; font-size: 1.35rem;
			transition: background-color .15s, color .15s, border-color .15s;
		}
		.tff__social a:hover { background: var(--tf-sun); border-color: var(--tf-sun); color: var(--tf-ink); }
		.tff__col { display: flex; flex-direction: column; gap: 10px; }
		.tff__col h2 {
			margin: 6px 0 6px; color: #fff;
			font-family: var(--tf-display); font-weight: 700; font-size: 1.05rem;
		}
		.tff__col a { color: rgba(255,255,255,.78); width: fit-content; overflow-wrap: anywhere; }
		.tff__col a:hover { color: var(--tf-sun); }
		.tff__wordmark {
			margin: 64px 0 0; color: var(--tf-sun);
			font-family: var(--tf-display); font-weight: 800;
			font-size: clamp(3rem, 9vw, 8.6rem); line-height: .9; letter-spacing: -.045em;
			white-space: nowrap;
		}
		.tff__bottom {
			display: flex; justify-content: space-between; gap: 16px; flex-wrap: wrap;
			margin-top: 28px; padding-top: 20px;
			border-top: 1px solid rgba(255,255,255,.14);
			font-size: .9rem; color: rgba(255,255,255,.6);
		}
		@media (max-width: 991.98px) {
			.tff__top { grid-template-columns: 1fr 1fr; }
			.tff__about { grid-column: 1 / -1; }
		}
		@media (max-width: 575.98px) {
			.tff__inner { padding: 56px 16px 24px; }
			.tff__top { grid-template-columns: 1fr; gap: 28px; }
			.tff__wordmark { white-space: normal; font-size: 3.4rem; margin-top: 48px; }
		}
		@media (prefers-reduced-motion: reduce) {
			.tfh-drawer, .tfh-drawer.is-open { transition: none; }
		}
	</style>
</head>
<body>
    @php
        $tfWishlistCount = isset($wishlists)
            ? $wishlists->count()
            : (Auth::check() ? \App\Models\Wishlist::where('user_id', Auth::id())->count() : 0);
        $tfPath = request()->path();
        $tfNav = [
            ['/', 'Početna', $tfPath === '/'],
            ['/kakoradi', 'Kako radi', $tfPath === 'kakoradi'],
            ['/about', 'O nama', $tfPath === 'about'],
            ['/blog', 'Blog', \Illuminate\Support\Str::startsWith($tfPath, 'blog')],
        ];
    @endphp

    <header class="tfh">
        <div class="tfh__bar">
            <button type="button" class="tfh__icon tfh__burger" id="tfhOpen" aria-label="Otvori meni" aria-controls="tfhDrawer" aria-expanded="false">
                <i class='bx bx-menu'></i>
            </button>

            <a href="/" class="tfh__brand" aria-label="Trange Frange, početna">
                <img src="/assets/images/logo.svg" alt="">
                <span>Trange Frange</span>
            </a>

            <nav class="tfh__nav" aria-label="Glavni meni">
                @foreach ($tfNav as [$href, $label, $active])
                    <a href="{{ $href }}" class="{{ $active ? 'is-active' : '' }}" @if($active) aria-current="page" @endif>{{ $label }}</a>
                @endforeach
            </nav>

            <form class="tfh__search tfh__search--bar" action="{{ url('/search') }}" method="get" role="search">
                <i class='bx bx-search'></i>
                <input type="search" name="query" value="{{ request('query') }}" placeholder="Šta tražiš?" aria-label="Pretraži oglase">
            </form>

            <div class="tfh__actions">
                @auth
                    @php $tfUnreadMsgs = auth()->user()->unreadConversationsCount(); @endphp
                    <a href="/messages" class="tfh__icon" aria-label="Poruke">
                        <i class="bx bx-message-rounded"></i>
                        <span class="alert-count" id="tfh-msg-count" style="{{ $tfUnreadMsgs > 0 ? '' : 'display: none;' }}">{{ $tfUnreadMsgs }}</span>
                    </a>
                    <a href="/wishlist" class="tfh__icon tfh__hide-sm" aria-label="Oglasi koje pratim">
                        <i class="bx bx-heart"></i>
                        <span class="alert-count" id="wishlist-count" style="{{ $tfWishlistCount > 0 ? '' : 'display: none;' }}">{{ $tfWishlistCount }}</span>
                    </a>

                    {{-- Obaveštenja --}}
                    @php
                        $tfNotifUnread = auth()->user()->unreadNotifications()->count();
                        $tfNotifItems = \App\Support\NotificationPresenter::presentMany(auth()->user()->notifications()->take(8)->get());
                    @endphp
                    <div class="dropdown tfh__notif" id="tfnDropdown">
                        <button type="button" class="tfh__icon" id="tfnToggle" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false" aria-label="Obaveštenja">
                            <i class='bx bx-bell'></i>
                            <span class="alert-count" id="tfh-notif-count" style="{{ $tfNotifUnread > 0 ? '' : 'display: none;' }}">{{ $tfNotifUnread > 99 ? '99+' : $tfNotifUnread }}</span>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end tfn-menu" aria-labelledby="tfnToggle">
                            <div class="tfn-menu__head">
                                <strong>Obaveštenja</strong>
                                <button type="button" id="tfnMarkAll" @if ($tfNotifUnread === 0) hidden @endif>Označi sve kao pročitano</button>
                            </div>
                            <div class="tfn-menu__list" id="tfnList">
                                @forelse ($tfNotifItems as $n)
                                    @include('partials.notification-item', ['n' => $n])
                                @empty
                                    <div class="tfn-menu__empty"><i class='bx bx-bell'></i>Još nemaš obaveštenja.</div>
                                @endforelse
                            </div>
                            <a class="tfn-menu__foot" href="{{ route('notifications.index') }}">Sva obaveštenja</a>
                        </div>
                    </div>

                    {{-- Nalog --}}
                    <div class="dropdown tfh__account tfh__hide-sm">
                        <button type="button" class="tfh__avatar" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Moj nalog">
                            {{ mb_strtoupper(mb_substr(Auth::user()->firstName ?? Auth::user()->firstname ?? 'T', 0, 1)) }}
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end tfh__menu">
                            <li class="tfh__menu-head">
                                <strong>{{ Auth::user()->firstName ?? Auth::user()->firstname }}</strong>
                                <span>{{ Auth::user()->email }}</span>
                            </li>
                            <li><a class="dropdown-item" href="/dashboard"><i class='bx bx-grid-alt'></i> Moji oglasi</a></li>
                            <li><a class="dropdown-item" href="/offers"><i class='bx bx-transfer-alt'></i> Ponude</a></li>
                            <li><a class="dropdown-item" href="/sendOffers"><i class='bx bx-send'></i> Moji zahtevi</a></li>
                            <li><a class="dropdown-item" href="/messages"><i class='bx bx-message-rounded'></i> Poruke</a></li>
                            <li><a class="dropdown-item" href="/notifications"><i class='bx bx-bell'></i> Obaveštenja</a></li>
                            <li><a class="dropdown-item" href="/wishlist"><i class='bx bx-heart'></i> Oglasi koje pratim</a></li>
                            @if (Auth::user()->is_admin)
                                <li><a class="dropdown-item" href="/admin/dashboard"><i class='bx bx-shield-quarter'></i> Admin panel</a></li>
                            @endif
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item" href="{{ route('logout') }}"
                                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    <i class='bx bx-log-out'></i> Odjavi se
                                </a>
                            </li>
                        </ul>
                    </div>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
                @else
                    <a href="{{ route('login') }}" class="tfh__login">Prijavi se</a>
                @endauth

                <a href="/products.create" class="tfh__cta">
                    <i class='bx bx-plus'></i><span>Postavi oglas</span>
                </a>
            </div>
        </div>

        <form class="tfh__search tfh__search--mobile" action="{{ url('/search') }}" method="get" role="search">
            <i class='bx bx-search'></i>
            <input type="search" name="query" value="{{ request('query') }}" placeholder="Šta tražiš?" aria-label="Pretraži oglase">
        </form>
    </header>

    {{-- Mobilni meni --}}
    <div class="tfh-overlay" id="tfhOverlay" hidden></div>
    <aside class="tfh-drawer" id="tfhDrawer" aria-label="Meni" aria-hidden="true">
        <div class="tfh-drawer__head">
            <a href="/" class="tfh__brand">
                <img src="/assets/images/logo.svg" alt="">
                <span>Trange Frange</span>
            </a>
            <button type="button" class="tfh__icon" id="tfhClose" aria-label="Zatvori meni"><i class='bx bx-x'></i></button>
        </div>

        @auth
            <div class="tfh-drawer__user">
                <span class="tfh__avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr(Auth::user()->firstName ?? Auth::user()->firstname ?? 'T', 0, 1)) }}</span>
                <div>
                    <strong>{{ Auth::user()->firstName ?? Auth::user()->firstname }}</strong>
                    <span>{{ Auth::user()->email }}</span>
                </div>
            </div>
        @endauth

        <nav class="tfh-drawer__nav">
            @foreach ($tfNav as [$href, $label, $active])
                <a href="{{ $href }}" class="{{ $active ? 'is-active' : '' }}">{{ $label }}</a>
            @endforeach
        </nav>

        @auth
            <p class="tfh-drawer__label">Moj nalog</p>
            <nav class="tfh-drawer__nav tfh-drawer__nav--small">
                <a href="/dashboard"><i class='bx bx-grid-alt'></i> Moji oglasi</a>
                <a href="/offers"><i class='bx bx-transfer-alt'></i> Ponude</a>
                <a href="/sendOffers"><i class='bx bx-send'></i> Moji zahtevi</a>
                <a href="/messages"><i class='bx bx-message-rounded'></i> Poruke</a>
                <a href="/notifications"><i class='bx bx-bell'></i> Obaveštenja</a>
                <a href="/wishlist"><i class='bx bx-heart'></i> Oglasi koje pratim</a>
                @if (Auth::user()->is_admin)
                    <a href="/admin/dashboard"><i class='bx bx-shield-quarter'></i> Admin panel</a>
                @endif
                <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><i class='bx bx-log-out'></i> Odjavi se</a>
            </nav>
        @else
            <div class="tfh-drawer__guest">
                <a href="{{ route('login') }}" class="tfh__login">Prijavi se</a>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="tfh-drawer__register">Napravi nalog</a>
                @endif
            </div>
        @endauth

        <a href="/products.create" class="tfh__cta tfh-drawer__cta"><i class='bx bx-plus'></i><span>Postavi oglas</span></a>
    </aside>
    <main class="">
        @yield('content')
    </main>


    {{-- <footer class="sticky-footer">
		<section class="py-4 border-top bg-light">
			<div class="container">
				<div class="row row-cols-1 row-cols-md-2 align-items-center">
					<div class="col">
						<p class="mb-0">Copyright © {{ date('Y') }}. All right reserved.</p>
					</div>
				</div>
			</div>
		</section>
	</footer> --}}

    @unless (View::hasSection('no_footer'))
    <footer class="tff">
        <div class="tff__inner">
            <div class="tff__top">
                <div class="tff__about">
                    <a href="/" class="tff__brand">
                        <img src="/assets/images/logo.svg" alt="">
                        <span>Trange Frange</span>
                    </a>
                    <p>Platforma za razmenu stvari bez novca. Ono što tebi više ne treba, nekom drugom može da posluži.</p>
                    <div class="tff__social">
                        <a href="https://www.instagram.com/trange.frange.rs/" target="_blank" rel="noopener" aria-label="Instagram">
                            <i class='bx bxl-instagram'></i>
                        </a>
                        <a href="mailto:info@trange-frange.rs" aria-label="Pošalji email">
                            <i class='bx bx-envelope'></i>
                        </a>
                    </div>
                </div>

                <nav class="tff__col" aria-label="Razmena">
                    <h2>Razmena</h2>
                    <a href="/">Svi oglasi</a>
                    <a href="/products.create">Postavi oglas</a>
                    <a href="/kakoradi">Kako radi</a>
                    <a href="/postavioglas">Kako postaviti oglas</a>
                    <a href="/razmena">Uputstvo za razmenu</a>
                </nav>

                <nav class="tff__col" aria-label="Trange Frange">
                    <h2>Trange Frange</h2>
                    <a href="/about">O nama</a>
                    <a href="/blog">Blog</a>
                    <a href="/contact">Kontakt</a>
                    <a href="/uslovi">Uslovi korišćenja</a>
                </nav>

                <div class="tff__col">
                    <h2>Pišite nam</h2>
                    <a href="mailto:info@trange-frange.rs">info@trange-frange.rs</a>
                    <a href="mailto:support@trange-frange.rs">support@trange-frange.rs</a>
                </div>
            </div>

            <p class="tff__wordmark" aria-hidden="true">Razmeni, ne bacaj.</p>

            <div class="tff__bottom">
                <span>© {{ date('Y') }} Trange Frange</span>
                <span>Razmena stvari bez novca</span>
            </div>
        </div>
    </footer>
    @endunless




    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script type='text/javascript'>
        $('.like-button').click(function() {
            var likedUserId = $(this).data('user-id');
            var likeCount = $(this).data('like-count');
            $('.dislike-button').prop('disabled', true);
            $('.like-button').prop('disabled', true);
            $('.like-count').html('Loading...');
            $.ajax({
                method: 'POST',
                url: '{{ route('like') }}',
                data: {
                    liked_user_id: likedUserId,
                    _token: '{{ csrf_token() }}'
                },
                success: function(html) {
                    $('.like-count').html(html.liked);
                    $('.dislike-count').html(html.disliked);
                    // Handle success response
                    // location.reload();
                },
                error: function(xhr) {
                    $('.like-count').html(likeCount);

                }
            });
            $('.dislike-button').prop('disabled', false);
            $('.like-button').prop('disabled', false);
        });
    </script>

    <script>
    /* ===== Zajedničko ponašanje (Trange Frange) ===== */
    (function () {
        // Prikaži / sakrij lozinku: <button data-tf-toggle-pass="idPolja">
        document.addEventListener('click', function (e) {
            var btn = e.target.closest('[data-tf-toggle-pass]');
            if (!btn) return;
            var input = document.getElementById(btn.getAttribute('data-tf-toggle-pass'));
            if (!input) return;
            var show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            btn.setAttribute('aria-label', show ? 'Sakrij lozinku' : 'Prikaži lozinku');
            var icon = btn.querySelector('i');
            if (icon) icon.className = 'bx ' + (show ? 'bx-hide' : 'bx-show');
        });

        // Potvrda pre slanja forme: <form data-tf-confirm="Tekst" data-tf-confirm-title="Naslov">
        document.addEventListener('submit', function (e) {
            var form = e.target;
            if (!form.matches || !form.matches('form[data-tf-confirm]') || form.dataset.tfConfirmed) return;
            e.preventDefault();
            var title = form.getAttribute('data-tf-confirm-title') || 'Da li si siguran?';
            var text = form.getAttribute('data-tf-confirm');
            var confirmText = form.getAttribute('data-tf-confirm-button') || 'Potvrdi';
            var go = function () { form.dataset.tfConfirmed = '1'; form.submit(); };
            if (window.Swal) {
                Swal.fire({
                    title: title, text: text, icon: 'warning',
                    showCancelButton: true, reverseButtons: true,
                    confirmButtonText: confirmText, cancelButtonText: 'Otkaži',
                    confirmButtonColor: '#B3261E'
                }).then(function (r) { if (r.isConfirmed) go(); });
            } else if (window.confirm(title + '\n\n' + text)) {
                go();
            }
        }, true);

        // Filter tabova: <div class="tf-tabs" data-tf-filter="#lista"> + stavke sa data-status
        document.querySelectorAll('[data-tf-filter]').forEach(function (tabs) {
            var list = document.querySelector(tabs.getAttribute('data-tf-filter'));
            if (!list) return;
            var empty = list.querySelector('[data-tf-filter-empty]');
            tabs.addEventListener('click', function (e) {
                var b = e.target.closest('[data-filter]');
                if (!b) return;
                tabs.querySelectorAll('[data-filter]').forEach(function (x) { x.classList.toggle('is-active', x === b); });
                var f = b.getAttribute('data-filter'), shown = 0;
                list.querySelectorAll('[data-status]').forEach(function (item) {
                    var ok = f === 'all' || item.getAttribute('data-status') === f;
                    item.hidden = !ok;
                    if (ok) shown++;
                });
                if (empty) empty.hidden = shown > 0;
            });
        });

        // CKEditor samo na stranicama koje imaju polje za opis
        var desc = document.getElementById('description');
        if (desc && desc.tagName === 'TEXTAREA') {
            var s = document.createElement('script');
            s.src = 'https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js';
            s.onload = function () {
                ClassicEditor.create(desc, {
                    toolbar: ['heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList', '|', 'undo', 'redo']
                }).then(function (editor) {
                    window.editorInstance = editor;
                    // CKEditor ne popunjava textarea sam pre validacije forme
                    var form = desc.closest('form');
                    if (form) form.addEventListener('submit', function () { desc.value = editor.getData(); }, true);
                }).catch(function (err) { console.error(err); });
            };
            document.head.appendChild(s);
        }
    })();
    </script>

    {{-- <script>
		$(document).ready(function() {
			// Handle click event on each wishlist icon
			$('.product-wishlist').on('click', function(e) {
				e.preventDefault();
				
				// Get the product ID from the data attribute
				let productId = $(this).data('product-id');
				let icon = $('#wishlist-icon-' + productId);
		
				$.ajax({
					url: '/add/to-wishlist/' + productId, // This route should handle both add and remove actions
					method: 'GET',
					success: function(response) {
						// Toggle the icon class based on current state
						if (icon.hasClass('bx-heart')) {
							icon.removeClass('bx-heart').addClass('bxs-heart'); // Filled heart icon for added
						} else {
							icon.removeClass('bxs-heart').addClass('bx-heart'); // Outline heart icon for removed
						}
					},
					error: function(xhr) {
						console.log('Error:', xhr.responseText);
					}
				});
			});
		});
	</script> --}}


    <script>
        // Proveri da li je jQuery učitano
        if (typeof jQuery === 'undefined') {
            console.error('jQuery is not loaded!');
        } else {
            console.log('jQuery version:', jQuery.fn.jquery);
        }

        $(document).ready(function() {
            console.log('Wishlist script loaded and ready');
            
            // Test da li postoje wishlist elementi
            var wishlistElements = $('.product-wishlist');
            console.log('Found wishlist elements:', wishlistElements.length);
            
            // Obrada klika na wishlist ikonu - koristi event delegation za dinamički sadržaj
            $(document).on('click', '.product-wishlist', function(e) {
                e.preventDefault();
                e.stopPropagation();

                // Uzmi ID proizvoda iz data atributa
                let productId = $(this).data('product-id');
                console.log('Wishlist clicked for product:', productId);
                
                if (!productId) {
                    console.error('Product ID not found');
                    return false;
                }

                let icon = $('#wishlist-icon-' + productId);
                let wishlistContainer = $(this);

                if (icon.length === 0) {
                    console.error('Icon not found for product:', productId, 'Selector:', '#wishlist-icon-' + productId);
                    return false;
                }

                // Optimističko ažuriranje - promeni ikonu odmah
                let isCurrentlyFilled = icon.hasClass('bxs-heart');
                console.log('Current state - isFilled:', isCurrentlyFilled);
                
                // Promeni ikonu ODMAH
                if (isCurrentlyFilled) {
                    // Ako je trenutno popunjeno, promeni u prazno odmah
                    icon.removeClass('bxs-heart').addClass('bx-heart');
                    console.log('Changed to empty heart immediately');
                } else {
                    // Ako je trenutno prazno, promeni u popunjeno odmah
                    icon.removeClass('bx-heart').addClass('bxs-heart');
                    console.log('Changed to filled heart immediately');
                }

                // Onemogući klik dok se ne završi AJAX poziv
                wishlistContainer.css('pointer-events', 'none');

                $.ajax({
                    url: '/add/to-wishlist/' + productId,
                    method: 'GET',
                    dataType: 'json',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    success: function(response) {
                        console.log('AJAX success:', response);
                        
                        // Ikona je već promenjena optimistički, samo potvrdi da je sve OK
                        if (response.status !== 'success') {
                            // Ako nije success, vrati na prethodno stanje
                            console.log('Response status is not success, reverting icon');
                            if (isCurrentlyFilled) {
                                icon.removeClass('bx-heart').addClass('bxs-heart');
                            } else {
                                icon.removeClass('bxs-heart').addClass('bx-heart');
                            }
                        } else {
                            console.log('Icon state confirmed by server');
                        }

                        // Ažuriraj broj stavki u wishlistu
                        if (response.wishlist_count !== undefined) {
                            var countElement = $('#wishlist-count');
                            if (countElement.length) {
                                countElement.text(response.wishlist_count);
                                if (response.wishlist_count > 0) {
                                    countElement.show();
                                } else {
                                    countElement.hide();
                                }
                            }
                        }

                        // Prikazivanje toast obaveštenja
                        if (response.toast_message) {
                            if (typeof toastr !== 'undefined') {
                                toastr.success(response.toast_message);
                            } else {
                                console.log('Toast message:', response.toast_message);
                            }
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('AJAX error:', status, error);
                        console.error('Response:', xhr.responseText);
                        console.error('Status code:', xhr.status);
                        
                        // Vrati ikonu na prethodno stanje ako je došlo do greške
                        console.log('Reverting icon due to error');
                        if (isCurrentlyFilled) {
                            icon.removeClass('bx-heart').addClass('bxs-heart');
                        } else {
                            icon.removeClass('bxs-heart').addClass('bx-heart');
                        }
                        
                        if (typeof toastr !== 'undefined') {
                            toastr.error('Došlo je do greške. Molimo pokušajte ponovo.');
                        } else {
                            alert('Došlo je do greške. Molimo pokušajte ponovo.');
                        }
                    },
                    complete: function() {
                        // Omogući klik ponovo nakon završetka
                        wishlistContainer.css('pointer-events', 'auto');
                        console.log('AJAX request completed');
                    }
                });
                
                return false;
            });
        });
    </script>


    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-0KBNKD08G6"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());

        gtag('config', 'G-0KBNKD08G6');
    </script>




    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script>
        if (window.toastr) toastr.options = {
            "closeButton": true,
            "progressBar": true,
            "positionClass": "toast-top-right", // Pozicija obaveštenja
            "timeOut": "5000", // Vreme trajanja obaveštenja
            "extendedTimeOut": "1000"
        };
    </script>
    <!-- Bootstrap JS -->
    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
    <!--plugins-->

    {{-- <script src="{{asset('assets/js/jquery.min.js')}}"></script> --}}
    <script src="{{ asset('/assets/plugins/simplebar/js/simplebar.min.js') }}"></script>
    <script src="{{ asset('/assets/plugins/OwlCarousel/js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('/assets/plugins/OwlCarousel/js/owl.carousel2.thumbs.min.js') }}"></script>
    <script src="{{ asset('/assets/plugins/metismenu/js/metisMenu.min.js') }}"></script>
    <script src="{{ asset('/assets/plugins/perfect-scrollbar/js/perfect-scrollbar.js') }}"></script>
    <script src="{{ asset('/assets/plugins/nouislider/nouislider.min.js') }}"></script>
    <script src="{{ asset('/assets/js/price-slider.js') }}"></script>
    <script src="{{ asset('/assets/js/product-gallery.js') }}"></script>
    <!--app JS-->
    <script src="{{ asset('/assets/js/app.js') }}"></script>
    @include('sweetalert::alert')
    
    
    <script>
    (function () {
        var drawer = document.getElementById('tfhDrawer');
        var overlay = document.getElementById('tfhOverlay');
        var openBtn = document.getElementById('tfhOpen');
        var closeBtn = document.getElementById('tfhClose');
        if (!drawer || !openBtn) return;
        function setOpen(open) {
            drawer.classList.toggle('is-open', open);
            drawer.setAttribute('aria-hidden', open ? 'false' : 'true');
            openBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
            overlay.hidden = !open;
            document.body.classList.toggle('tfh-locked', open);
            if (open) { closeBtn.focus(); } else { openBtn.focus(); }
        }
        openBtn.addEventListener('click', function () { setOpen(true); });
        closeBtn.addEventListener('click', function () { setOpen(false); });
        overlay.addEventListener('click', function () { setOpen(false); });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && drawer.classList.contains('is-open')) setOpen(false);
        });
    })();
    </script>
    @auth
    <script>
    /* ===== Obaveštenja i brojači u headeru ===== */
    (function () {
        var msgBadge = document.getElementById('tfh-msg-count');
        var notifBadge = document.getElementById('tfh-notif-count');
        var list = document.getElementById('tfnList');
        var markAll = document.getElementById('tfnMarkAll');
        var dropdown = document.getElementById('tfnDropdown');
        var csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        var lastUnread = notifBadge ? parseInt(notifBadge.textContent, 10) || 0 : 0;
        var knownIds = {};
        if (list) list.querySelectorAll('[data-id]').forEach(function (el) { knownIds[el.getAttribute('data-id')] = true; });

        function setBadge(el, n) {
            if (!el || typeof n !== 'number') return;
            el.textContent = n > 99 ? '99+' : n;
            el.style.display = n > 0 ? '' : 'none';
        }
        window.tfSetMessageBadge = function (n) { setBadge(msgBadge, n); };

        function item(n) {
            var a = document.createElement('a');
            a.className = 'tfn-item' + (n.read ? '' : ' is-unread');
            a.href = n.open_url;
            a.setAttribute('data-id', n.id);
            var ic = document.createElement('span');
            ic.className = 'tfn-item__icon tfn-tone--' + n.tone;
            ic.setAttribute('aria-hidden', 'true');
            var i = document.createElement('i'); i.className = 'bx ' + n.icon; ic.appendChild(i);
            var body = document.createElement('span'); body.className = 'tfn-item__body';
            var t = document.createElement('strong'); t.className = 'tfn-item__title'; t.textContent = n.title; body.appendChild(t);
            if (n.message) { var m = document.createElement('span'); m.className = 'tfn-item__msg'; m.textContent = n.message; body.appendChild(m); }
            var tm = document.createElement('time'); tm.className = 'tfn-item__time'; tm.textContent = n.time; if (n.at) tm.setAttribute('datetime', n.at); body.appendChild(tm);
            a.appendChild(ic); a.appendChild(body);
            if (!n.read) { var d = document.createElement('span'); d.className = 'tfn-item__dot'; a.appendChild(d); }
            return a;
        }

        function render(items) {
            if (!list) return;
            list.textContent = '';
            if (!items.length) {
                var e = document.createElement('div'); e.className = 'tfn-menu__empty';
                var ei = document.createElement('i'); ei.className = 'bx bx-bell'; e.appendChild(ei);
                e.appendChild(document.createTextNode('Još nemaš obaveštenja.'));
                list.appendChild(e);
                return;
            }
            items.forEach(function (n) { list.appendChild(item(n)); });
        }

        function apply(d, announce) {
            setBadge(notifBadge, d.unread);
            setBadge(msgBadge, d.messages_unread);
            if (markAll) markAll.hidden = d.unread === 0;
            var menuOpen = dropdown && dropdown.querySelector('.dropdown-menu.show');
            if (!menuOpen) render(d.items || []);
            if (announce && window.toastr) {
                (d.items || []).forEach(function (n) {
                    if (!n.read && !knownIds[n.id]) {
                        toastr.info(n.message || '', n.title, { onclick: function () { location.href = n.open_url; } });
                    }
                });
            }
            (d.items || []).forEach(function (n) { knownIds[n.id] = true; });
            lastUnread = d.unread;
        }

        function poll() {
            if (document.hidden) return;
            fetch('/notifications/summary', { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }, credentials: 'same-origin' })
                .then(function (r) { return r.ok ? r.json() : null; })
                .then(function (d) { if (d) apply(d, true); })
                .catch(function () {});
        }

        if (markAll) markAll.addEventListener('click', function () {
            markAll.disabled = true;
            fetch('/notifications/mark-all-read', {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf, 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin'
            }).then(function () {
                setBadge(notifBadge, 0);
                markAll.hidden = true;
                if (list) list.querySelectorAll('.tfn-item.is-unread').forEach(function (el) {
                    el.classList.remove('is-unread');
                    var dot = el.querySelector('.tfn-item__dot'); if (dot) dot.remove();
                });
            }).catch(function () {}).then(function () { markAll.disabled = false; });
        });

        // Čim se meni otvori, osveži ga
        if (dropdown) dropdown.addEventListener('show.bs.dropdown', function () {
            fetch('/notifications/summary', { headers: { 'Accept': 'application/json' }, credentials: 'same-origin' })
                .then(function (r) { return r.ok ? r.json() : null; })
                .then(function (d) { if (d) { render(d.items || []); setBadge(notifBadge, d.unread); if (markAll) markAll.hidden = d.unread === 0; } })
                .catch(function () {});
        });

        setInterval(poll, 30000);
        document.addEventListener('visibilitychange', poll);
    })();
    </script>
    @endauth
    </body>

</html>
