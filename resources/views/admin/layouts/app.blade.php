<!DOCTYPE html>
<html lang="sr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex">
    <title>@yield('title', 'Admin') — Trange Frange</title>
    <link rel="icon" href="/assets/images/logo.svg">
    <link href="{{ asset('/assets/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('/assets/css/icons.css') }}" rel="stylesheet">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Rubik:wght@400;500;600;700&family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,800&display=swap" rel="stylesheet">
    <link href="{{ asset('/assets/css/tf.css') }}?v=1" rel="stylesheet">
    <style>
        :root {
            --tf-forest: #1E4A2C; --tf-forest-deep: #153821; --tf-sun: #FFD333; --tf-sun-deep: #F2C200;
            --tf-ground: #F4F6F0; --tf-sage: #DCE7D3; --tf-ink: #17261B; --tf-muted: #5B6A5F; --tf-line: #E1E7DB;
            --tf-display: 'Bricolage Grotesque', 'Rubik', system-ui, sans-serif;
            --tf-body: 'Rubik', system-ui, -apple-system, 'Segoe UI', sans-serif;
        }
        body { margin: 0; background: var(--tf-ground); font-family: var(--tf-body); color: var(--tf-ink); }
        .tfa { display: grid; grid-template-columns: 248px 1fr; min-height: 100vh; }
        .tfa-side {
            position: sticky; top: 0; height: 100vh; overflow-y: auto;
            background: var(--tf-forest-deep); color: #fff; display: flex; flex-direction: column; padding: 20px 14px;
        }
        .tfa-brand { display: flex; align-items: center; gap: 10px; color: #fff; text-decoration: none; padding: 4px 8px 20px; }
        .tfa-brand img { width: 40px; height: 40px; border-radius: 10px; }
        .tfa-brand span { font-family: var(--tf-display); font-weight: 800; font-size: 1.15rem; line-height: 1.05; }
        .tfa-brand small { display: block; font-family: var(--tf-body); font-weight: 500; font-size: .75rem; color: var(--tf-sun); }
        .tfa-nav { display: flex; flex-direction: column; gap: 2px; }
        .tfa-nav a {
            display: flex; align-items: center; gap: 12px; padding: .65rem .8rem; border-radius: 12px;
            color: rgba(255,255,255,.78); text-decoration: none; font-weight: 500;
        }
        .tfa-nav a i { font-size: 1.3rem; }
        .tfa-nav a:hover { background: rgba(255,255,255,.08); color: #fff; }
        .tfa-nav a.is-active { background: var(--tf-sun); color: var(--tf-ink); }
        .tfa-nav__label { margin: 18px 10px 6px; font-size: .75rem; color: rgba(255,255,255,.5); }
        .tfa-side__foot { margin-top: auto; padding-top: 16px; border-top: 1px solid rgba(255,255,255,.12); display: flex; align-items: center; gap: 10px; padding-left: 8px; }
        .tfa-side__foot .tf-account-nav__avatar { width: 36px; height: 36px; font-size: .95rem; background: var(--tf-sun); color: var(--tf-ink); }
        .tfa-side__foot strong { display: block; font-size: .92rem; }
        .tfa-side__foot span { font-size: .78rem; color: rgba(255,255,255,.6); word-break: break-all; }
        .tfa-main { min-width: 0; }
        .tfa-top { display: none; }
        .tfa-content { padding: 32px; max-width: 1280px; }
        .tf-stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); gap: 16px; margin-bottom: 24px; }
        .tf-stat { padding: 18px 20px; }
        .tf-stat span { color: var(--tf-muted); font-size: .88rem; display: flex; align-items: center; gap: 6px; }
        .tf-stat span i { font-size: 1.15rem; color: var(--tf-forest); }
        .tf-stat b { display: block; font-family: var(--tf-display); font-weight: 800; font-size: 2rem; margin-top: 6px; letter-spacing: -.02em; }
        .tf-stat small { color: var(--tf-muted); }
        .tf-table-wrap { overflow-x: auto; }
        .tf-table { width: 100%; border-collapse: collapse; font-size: .93rem; }
        .tf-table th { text-align: left; font-weight: 600; color: var(--tf-muted); font-size: .82rem; padding: 12px 16px; border-bottom: 1px solid var(--tf-line); background: #FBFCF9; white-space: nowrap; }
        .tf-table td { padding: 12px 16px; border-bottom: 1px solid var(--tf-line); vertical-align: middle; }
        .tf-table tr:last-child td { border-bottom: 0; }
        .tf-table tbody tr:hover { background: #FBFCF9; }
        .tf-table img { width: 44px; height: 44px; border-radius: 10px; object-fit: cover; background: var(--tf-sage); }
        .tf-table .tf-num { text-align: right; font-variant-numeric: tabular-nums; }
        .tf-filters { display: flex; gap: 10px; flex-wrap: wrap; align-items: end; padding: 16px 20px; border-bottom: 1px solid var(--tf-line); }
        .tf-filters .tf-field { min-width: 160px; }
        .tf-filters .tf-field--grow { flex: 1; min-width: 220px; }
        .tf-filters .tf-input, .tf-filters .tf-select { min-height: 42px; padding-top: .5rem; padding-bottom: .5rem; }
        .tf-table-foot { display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; padding: 14px 20px; border-top: 1px solid var(--tf-line); color: var(--tf-muted); font-size: .88rem; }
        .tf-table-foot .tf-pagination { margin: 0; }
        @media (max-width: 991.98px) {
            .tfa { grid-template-columns: 1fr; }
            .tfa-side { position: fixed; z-index: 1050; left: 0; top: 0; width: 260px; transform: translateX(-100%); transition: transform .25s; }
            .tfa.is-open .tfa-side { transform: none; }
            .tfa-top { display: flex; align-items: center; gap: 10px; padding: 10px 16px; background: #fff; border-bottom: 1px solid var(--tf-line); position: sticky; top: 0; z-index: 1000; }
            .tfa-top strong { font-family: var(--tf-display); }
            .tfa-content { padding: 20px 16px 40px; }
        }
    </style>
</head>
<body>
@php
    $tfaName = Auth::user()->firstName ?? 'Admin';
    $tfaNav = [
        ['admin.dashboard', 'bx-grid-alt', 'Pregled'],
        ['admin.users', 'bx-group', 'Korisnici'],
        ['admin.products', 'bx-package', 'Oglasi'],
        ['admin.offers', 'bx-transfer-alt', 'Ponude'],
        ['admin.posts.index', 'bx-news', 'Blog'],
    ];
@endphp
<div class="tfa" id="tfa">
    <aside class="tfa-side" aria-label="Admin meni">
        <a href="{{ route('admin.dashboard') }}" class="tfa-brand">
            <img src="/assets/images/logo.svg" alt="">
            <span>Trange Frange<small>Administracija</small></span>
        </a>
        <nav class="tfa-nav">
            @foreach ($tfaNav as [$route, $icon, $label])
                @php $isActive = request()->routeIs($route) || ($route === 'admin.posts.index' && request()->routeIs('admin.posts.*')); @endphp
                <a href="{{ route($route) }}" class="{{ $isActive ? 'is-active' : '' }}" @if($isActive) aria-current="page" @endif><i class='bx {{ $icon }}'></i> {{ $label }}</a>
            @endforeach
            <p class="tfa-nav__label">Sajt</p>
            <a href="/"><i class='bx bx-home-alt'></i> Nazad na sajt</a>
            <a href="#" onclick="event.preventDefault(); document.getElementById('admin-logout').submit();"><i class='bx bx-log-out'></i> Odjavi se</a>
        </nav>
        <div class="tfa-side__foot">
            <span class="tf-account-nav__avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($tfaName, 0, 1)) }}</span>
            <div><strong>{{ $tfaName }} {{ Auth::user()->lastName }}</strong><span>{{ Auth::user()->email }}</span></div>
        </div>
        <form id="admin-logout" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
    </aside>

    <div class="tfa-main">
        <div class="tfa-top">
            <button type="button" class="tf-icon-btn" onclick="document.getElementById('tfa').classList.toggle('is-open')" aria-label="Meni"><i class='bx bx-menu'></i></button>
            <strong>Administracija</strong>
        </div>
        <main class="tfa-content tf-page" style="padding-top:32px; background:transparent; min-height:0">
            @if (session('success'))
                <div class="tf-alert tf-alert--success" role="status" style="margin-bottom:20px"><i class='bx bx-check-circle'></i><span>{{ session('success') }}</span></div>
            @endif
            @yield('content')
        </main>
    </div>
</div>

<script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('submit', function (e) {
    var form = e.target;
    if (!form.matches('form[data-tf-confirm]') || form.dataset.tfConfirmed) return;
    e.preventDefault();
    var go = function () { form.dataset.tfConfirmed = '1'; form.submit(); };
    var title = form.getAttribute('data-tf-confirm-title') || 'Da li si siguran?';
    if (window.Swal) {
        Swal.fire({ title: title, text: form.getAttribute('data-tf-confirm'), icon: 'warning', showCancelButton: true, reverseButtons: true,
            confirmButtonText: 'Obriši', cancelButtonText: 'Otkaži', confirmButtonColor: '#B3261E' })
            .then(function (r) { if (r.isConfirmed) go(); });
    } else if (confirm(title)) { go(); }
}, true);

// CKEditor za tekst bloga
var content = document.getElementById('content');
if (content && content.tagName === 'TEXTAREA') {
    var s = document.createElement('script');
    s.src = 'https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js';
    s.onload = function () {
        ClassicEditor.create(content).then(function (editor) {
            var form = content.closest('form');
            if (form) form.addEventListener('submit', function () { content.value = editor.getData(); }, true);
        });
    };
    document.head.appendChild(s);
}
</script>
@include('sweetalert::alert')
</body>
</html>
