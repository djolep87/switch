@extends('layouts.master')

@section('title', 'Poruke — Trange Frange')
@section('no_footer', '1')

@section('content')
<div class="tfc {{ $activeConversation ? 'is-thread-open' : '' }}" id="tfc"
     data-me="{{ Auth::id() }}">

    {{-- ============ LISTA RAZGOVORA ============ --}}
    <aside class="tfc-list" aria-label="Razgovori">
        <div class="tfc-list__head">
            <h1>Poruke</h1>
            <label class="tfc-list__search">
                <i class='bx bx-search' aria-hidden="true"></i>
                <input type="search" id="tfcFilter" placeholder="Pretraži razgovore" aria-label="Pretraži razgovore" autocomplete="off">
            </label>
        </div>
        <div class="tfc-list__items" id="tfcList" role="list"></div>
        <div class="tfc-list__empty" id="tfcListEmpty" hidden>
            <i class='bx bx-message-rounded-dots' aria-hidden="true"></i>
            <h2>Još nemaš razgovora</h2>
            <p>Razgovor se otvara kada neko prihvati tvoju ponudu za razmenu ili ti prihvatiš tuđu.</p>
            <a href="/offers" class="tfc-btn tfc-btn--forest">Pogledaj ponude</a>
        </div>
        <p class="tfc-list__nomatch" id="tfcNoMatch" hidden>Nema razgovora koji odgovaraju pretrazi.</p>
    </aside>

    {{-- ============ RAZGOVOR ============ --}}
    <section class="tfc-thread" id="tfcThread" aria-label="Razgovor">
        <div class="tfc-thread__placeholder" id="tfcPlaceholder">
            <span class="tfc-thread__placeholder-icon"><i class='bx bx-transfer-alt'></i></span>
            <h2>Izaberi razgovor</h2>
            <p>Ovde dogovaraš detalje razmene: gde i kada se nalazite.</p>
        </div>

        <div class="tfc-thread__inner" id="tfcThreadInner" hidden>
            <header class="tfc-top">
                <button type="button" class="tfc-icon tfc-top__back" id="tfcBack" aria-label="Nazad na razgovore">
                    <i class='bx bx-arrow-back'></i>
                </button>
                <span class="tfc-avatar" id="tfcAvatar" aria-hidden="true"></span>
                <div class="tfc-top__who">
                    <strong id="tfcName"></strong>
                    <span id="tfcMeta"></span>
                </div>
                <a class="tfc-icon" id="tfcCall" href="#" aria-label="Pozovi" hidden><i class='bx bx-phone'></i></a>
                <div class="dropdown">
                    <button type="button" class="tfc-icon" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Još opcija">
                        <i class='bx bx-dots-vertical-rounded'></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end tfc-menu">
                        <li><a class="dropdown-item" href="/offers"><i class='bx bx-transfer-alt'></i> Moje ponude</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><button type="button" class="dropdown-item tfc-menu__danger" id="tfcDelete"><i class='bx bx-trash'></i> Obriši razgovor</button></li>
                    </ul>
                </div>
            </header>

            <div class="tfc-swap" id="tfcSwap"></div>

            <div class="tfc-scroll" id="tfcScroll">
                <div class="tfc-older" id="tfcOlder" hidden><span class="tfc-spinner"></span></div>
                <div class="tfc-msgs" id="tfcMsgs" aria-live="polite"></div>
                <div class="tfc-start" id="tfcStart" hidden>
                    <span class="tfc-start__icon"><i class='bx bx-conversation'></i></span>
                    <h3>Dogovorite razmenu</h3>
                    <p>Javi se i predloži gde i kada da se nađete.</p>
                    <div class="tfc-chips" id="tfcChips">
                        <button type="button">Zdravo! Kada ti odgovara da se nađemo?</button>
                        <button type="button">Gde bi ti bilo najlakše da se nađemo?</button>
                        <button type="button">Da li je stvar i dalje u istom stanju kao na slikama?</button>
                    </div>
                </div>
            </div>

            <button type="button" class="tfc-jump" id="tfcJump" hidden>
                <i class='bx bx-down-arrow-alt'></i> Nove poruke
            </button>

            <form class="tfc-composer" id="tfcComposer" autocomplete="off">
                <div class="tfc-composer__box">
                    <textarea id="tfcInput" rows="1" maxlength="2000" placeholder="Napiši poruku…" aria-label="Poruka"></textarea>
                    <span class="tfc-composer__count" id="tfcCount" hidden></span>
                </div>
                <button type="submit" class="tfc-send" id="tfcSend" aria-label="Pošalji" disabled>
                    <i class='bx bxs-send'></i>
                </button>
            </form>
            <div class="tfc-locked" id="tfcLocked" hidden>
                <i class='bx bx-lock-alt'></i> <span id="tfcLockedText"></span>
            </div>
        </div>
    </section>
</div>

<script id="tfcData" type="application/json">{!! json_encode([
    'conversations' => $conversations,
    'active'        => $activeConversation,
], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) !!}</script>

<style>
/* ===== Chat ===== */
.tfc {
    --tfc-h: calc(100vh - 77px);
    display: grid; grid-template-columns: 360px 1fr;
    height: var(--tfc-h);
    max-width: 1240px; margin: 0 auto;
    background: #fff;
    border-left: 1px solid var(--tf-line); border-right: 1px solid var(--tf-line);
    font-family: var(--tf-body); color: var(--tf-ink);
}
@supports (height: 100dvh) { .tfc { --tfc-h: calc(100dvh - 77px); } }
.tfc *, .tfc *::before, .tfc *::after { box-sizing: border-box; }
.tfc a { text-decoration: none; }
.tfc h1, .tfc h2, .tfc h3 { font-family: var(--tf-display); margin: 0; color: var(--tf-ink); }
.tfc button { font-family: inherit; }
.tfc :focus-visible { outline: 3px solid var(--tf-sun); outline-offset: 2px; }

.tfc-icon {
    flex: none; width: 42px; height: 42px; border-radius: 50%;
    display: inline-grid; place-items: center;
    border: 0; background: transparent; color: var(--tf-ink); font-size: 1.4rem; cursor: pointer;
}
.tfc-icon:hover, .tfc-icon[aria-expanded="true"] { background: var(--tf-ground); color: var(--tf-forest); }
.tfc-btn {
    display: inline-flex; align-items: center; justify-content: center; gap: .4rem;
    height: 44px; padding: 0 1.2rem; border-radius: 999px; font-weight: 600; border: 0;
}
.tfc-btn--forest { background: var(--tf-forest); color: #fff; }
.tfc-btn--forest:hover { background: var(--tf-forest-deep); color: #fff; }
.tfc-avatar {
    flex: none; width: 44px; height: 44px; border-radius: 50%;
    display: grid; place-items: center;
    background: var(--tf-sage); color: var(--tf-forest);
    font-family: var(--tf-display); font-weight: 700; font-size: 1.1rem;
}

/* ----- Lista ----- */
.tfc-list { display: flex; flex-direction: column; min-height: 0; border-right: 1px solid var(--tf-line); }
.tfc-list__head { padding: 22px 20px 12px; }
.tfc-list__head h1 { font-size: 1.75rem; font-weight: 800; letter-spacing: -.02em; margin-bottom: 14px; }
.tfc-list__search { position: relative; display: block; margin: 0; }
.tfc-list__search i { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: var(--tf-muted); font-size: 1.15rem; }
.tfc-list__search input {
    width: 100%; height: 42px; padding: 0 14px 0 40px;
    border: 1px solid var(--tf-line); border-radius: 999px; background: var(--tf-ground);
    font-size: .95rem; color: var(--tf-ink);
}
.tfc-list__search input:focus { outline: none; border-color: var(--tf-forest); background: #fff; }
.tfc-list__items { flex: 1; overflow-y: auto; padding: 4px 10px 16px; }
.tfc-item {
    display: grid; grid-template-columns: 52px 1fr auto; gap: 12px; align-items: center;
    padding: 10px; border-radius: 14px; color: var(--tf-ink); position: relative;
}
.tfc-item:hover { background: var(--tf-ground); color: var(--tf-ink); }
.tfc-item.is-active { background: #EAF1E4; }
.tfc-item__pic { position: relative; width: 52px; height: 52px; }
.tfc-item__pic img, .tfc-item__pic .tfc-item__noimg {
    width: 52px; height: 52px; border-radius: 12px; object-fit: cover; display: grid; place-items: center;
    background: var(--tf-sage); color: var(--tf-forest); font-size: 1.4rem;
}
.tfc-item__pic .tfc-avatar {
    position: absolute; right: -6px; bottom: -6px;
    width: 26px; height: 26px; font-size: .75rem; border: 2px solid #fff; background: var(--tf-forest); color: #fff;
}
.tfc-item:hover .tfc-item__pic .tfc-avatar { border-color: var(--tf-ground); }
.tfc-item.is-active .tfc-item__pic .tfc-avatar { border-color: #EAF1E4; }
.tfc-item__main { min-width: 0; }
.tfc-item__row { display: flex; align-items: baseline; gap: 8px; }
.tfc-item__name { font-weight: 600; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.tfc-item__time { margin-left: auto; flex: none; font-size: .78rem; color: var(--tf-muted); }
.tfc-item__swap { display: block; font-size: .8rem; color: var(--tf-forest); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.tfc-item__preview {
    display: block; font-size: .88rem; color: var(--tf-muted);
    white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
}
.tfc-item__preview i { vertical-align: -2px; }
.tfc-item__preview .is-read { color: #1F8A4C; }
.tfc-item.is-unread .tfc-item__name, .tfc-item.is-unread .tfc-item__preview { color: var(--tf-ink); font-weight: 600; }
.tfc-item.is-unread .tfc-item__time { color: var(--tf-forest); font-weight: 600; }
.tfc-badge {
    min-width: 22px; height: 22px; padding: 0 6px; border-radius: 999px;
    display: grid; place-items: center;
    background: var(--tf-forest); color: #fff; font-size: .75rem; font-weight: 700;
}
.tfc-list__empty { padding: 32px 28px; text-align: center; color: var(--tf-muted); }
.tfc-list__empty > i { font-size: 2.6rem; color: var(--tf-forest); }
.tfc-list__empty h2 { font-size: 1.25rem; margin: 10px 0 6px; }
.tfc-list__empty p { margin: 0 0 18px; }
.tfc-list__nomatch { padding: 8px 24px; color: var(--tf-muted); }

/* ----- Razgovor ----- */
.tfc-thread { position: relative; display: flex; flex-direction: column; min-height: 0; min-width: 0; background: var(--tf-ground); }
.tfc-thread__placeholder { margin: auto; text-align: center; padding: 24px; color: var(--tf-muted); max-width: 340px; }
.tfc-thread__placeholder-icon {
    width: 76px; height: 76px; margin: 0 auto 16px; border-radius: 50%;
    display: grid; place-items: center; background: var(--tf-sun); color: var(--tf-ink); font-size: 2.2rem;
}
.tfc-thread__placeholder h2 { font-size: 1.4rem; margin-bottom: 6px; }
.tfc-thread__inner { display: flex; flex-direction: column; flex: 1; min-height: 0; position: relative; }
.tfc-thread__inner[hidden] { display: none; }

.tfc-top {
    display: flex; align-items: center; gap: 12px;
    padding: 12px 16px; background: #fff; border-bottom: 1px solid var(--tf-line);
}
.tfc-top__back { display: none; margin-left: -6px; }
.tfc-top__who { min-width: 0; flex: 1; display: flex; flex-direction: column; line-height: 1.25; }
.tfc-top__who strong { font-size: 1.05rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.tfc-top__who span { font-size: .85rem; color: var(--tf-muted); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.tfc-menu { padding: 6px !important; border-radius: 14px !important; border: 1px solid var(--tf-line) !important; box-shadow: 0 16px 40px -12px rgba(23,38,27,.3) !important; }
.tfc-menu .dropdown-item { display: flex; align-items: center; gap: 10px; padding: .55rem .75rem; border-radius: 10px; font-size: .95rem; }
.tfc-menu .dropdown-item i { font-size: 1.15rem; }
.tfc-menu__danger { color: #C0392B; }
.tfc-menu__danger:hover { background: #FBECEA; color: #C0392B; }

.tfc-swap {
    display: flex; align-items: center; gap: 10px;
    padding: 10px 16px; background: #fff; border-bottom: 1px solid var(--tf-line);
    font-size: .88rem; overflow-x: auto;
}
.tfc-swap:empty { display: none; }
.tfc-swap__item { display: flex; align-items: center; gap: 8px; min-width: 0; color: var(--tf-ink); flex: 0 1 auto; }
.tfc-swap__item:hover { color: var(--tf-forest); }
.tfc-swap__item img, .tfc-swap__item .tfc-swap__noimg {
    width: 38px; height: 38px; border-radius: 9px; object-fit: cover; flex: none;
    background: var(--tf-sage); display: grid; place-items: center; color: var(--tf-forest);
}
.tfc-swap__txt { display: flex; flex-direction: column; min-width: 0; line-height: 1.2; }
.tfc-swap__txt small { color: var(--tf-muted); font-size: .75rem; }
.tfc-swap__txt span { font-weight: 600; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.tfc-swap__arrow {
    flex: none; width: 30px; height: 30px; border-radius: 50%;
    display: grid; place-items: center; background: var(--tf-sun); font-size: 1.05rem;
}

.tfc-scroll { flex: 1; overflow-y: auto; padding: 16px 20px 8px; overscroll-behavior: contain; }
.tfc-msgs { display: flex; flex-direction: column; max-width: 760px; margin: 0 auto; }
.tfc-older { display: grid; place-items: center; padding: 8px 0 12px; }
.tfc-spinner {
    width: 22px; height: 22px; border-radius: 50%;
    border: 3px solid var(--tf-sage); border-top-color: var(--tf-forest);
    animation: tfc-spin .8s linear infinite;
}
@keyframes tfc-spin { to { transform: rotate(360deg); } }

.tfc-day { align-self: center; margin: 14px 0 10px; padding: 4px 12px; border-radius: 999px; background: #fff; color: var(--tf-muted); font-size: .78rem; font-weight: 500; border: 1px solid var(--tf-line); }
.tfc-msg { display: flex; flex-direction: column; max-width: min(75%, 520px); margin-top: 2px; }
.tfc-msg.is-first { margin-top: 10px; }
.tfc-msg--in { align-self: flex-start; align-items: flex-start; }
.tfc-msg--out { align-self: flex-end; align-items: flex-end; }
.tfc-bubble {
    position: relative;
    padding: 8px 12px 6px; border-radius: 18px;
    font-size: .97rem; line-height: 1.42;
    white-space: pre-wrap; overflow-wrap: anywhere;
}
.tfc-msg--in .tfc-bubble { background: #fff; color: var(--tf-ink); border: 1px solid var(--tf-line); border-bottom-left-radius: 6px; }
.tfc-msg--out .tfc-bubble { background: var(--tf-forest); color: #fff; border-bottom-right-radius: 6px; }
.tfc-msg--in:not(.is-last) .tfc-bubble { border-bottom-left-radius: 6px; }
.tfc-msg--in:not(.is-first) .tfc-bubble { border-top-left-radius: 6px; }
.tfc-msg--out:not(.is-first) .tfc-bubble { border-top-right-radius: 6px; }
.tfc-bubble a { color: inherit; text-decoration: underline; }
.tfc-time { display: inline-block; margin-left: 10px; font-size: .7rem; opacity: .65; vertical-align: -1px; white-space: nowrap; float: right; margin-top: 6px; }
.tfc-status { font-size: .75rem; color: var(--tf-muted); margin: 3px 4px 0; display: flex; align-items: center; gap: 4px; }
.tfc-status.is-read { color: #1F8A4C; }
.tfc-msg.is-pending .tfc-bubble { opacity: .7; }
.tfc-msg.is-failed .tfc-bubble { background: #FBECEA; color: #8E2A20; border: 1px solid #F1C2BC; }
.tfc-retry { border: 0; background: none; padding: 0; color: #C0392B; font-size: .78rem; font-weight: 600; margin: 4px 4px 0; cursor: pointer; }

.tfc-start { text-align: center; padding: 32px 16px; color: var(--tf-muted); max-width: 440px; margin: auto; }
.tfc-start__icon { width: 64px; height: 64px; border-radius: 50%; margin: 0 auto 12px; display: grid; place-items: center; background: var(--tf-sun); color: var(--tf-ink); font-size: 1.9rem; }
.tfc-start h3 { font-size: 1.25rem; margin-bottom: 4px; }
.tfc-start p { margin: 0 0 16px; }
.tfc-chips { display: flex; flex-direction: column; gap: 8px; align-items: center; }
.tfc-chips button {
    border: 1px solid var(--tf-line); background: #fff; color: var(--tf-forest);
    border-radius: 999px; padding: .5rem 1rem; font-size: .9rem; cursor: pointer;
}
.tfc-chips button:hover { border-color: var(--tf-forest); }

.tfc-jump {
    position: absolute; left: 50%; bottom: 84px; transform: translateX(-50%);
    display: inline-flex; align-items: center; gap: 4px;
    padding: .45rem .95rem; border: 0; border-radius: 999px;
    background: var(--tf-forest); color: #fff; font-size: .85rem; font-weight: 600;
    box-shadow: 0 8px 20px -6px rgba(21,56,33,.5); cursor: pointer; z-index: 2;
}
.tfc-jump[hidden] { display: none; }

.tfc-composer {
    display: flex; align-items: flex-end; gap: 10px;
    padding: 12px 16px; background: #fff; border-top: 1px solid var(--tf-line);
}
.tfc-composer[hidden] { display: none; }
.tfc-composer__box { flex: 1; position: relative; }
.tfc-composer textarea {
    display: block; width: 100%; resize: none;
    min-height: 46px; max-height: 160px;
    padding: 12px 16px; border-radius: 23px;
    border: 1px solid var(--tf-line); background: var(--tf-ground);
    font-family: var(--tf-body); font-size: 1rem; line-height: 1.35; color: var(--tf-ink);
}
.tfc-composer textarea:focus { outline: none; border-color: var(--tf-forest); background: #fff; }
.tfc-composer__count { position: absolute; right: 14px; bottom: -18px; font-size: .72rem; color: var(--tf-muted); }
.tfc-composer__count.is-over { color: #C0392B; }
.tfc-send {
    flex: none; width: 46px; height: 46px; border-radius: 50%; border: 0;
    display: grid; place-items: center;
    background: var(--tf-sun); color: var(--tf-ink); font-size: 1.3rem; cursor: pointer;
    transition: background-color .15s, opacity .15s;
}
.tfc-send:hover:not(:disabled) { background: var(--tf-sun-deep); }
.tfc-send:disabled { opacity: .45; cursor: default; }
.tfc-locked { display: flex; align-items: center; justify-content: center; gap: 8px; padding: 16px; background: #fff; border-top: 1px solid var(--tf-line); color: var(--tf-muted); font-size: .92rem; }
.tfc-locked[hidden] { display: none; }

/* Footer i mobilna pretraga se ne prikazuju na stranici sa porukama */
@media (max-width: 767.98px) {
    .tfh__search--mobile { display: none !important; }
    .tfc { --tfc-h: calc(100vh - 65px); grid-template-columns: 1fr; border: 0; }
    @supports (height: 100dvh) { .tfc { --tfc-h: calc(100dvh - 65px); } }
    .tfc .tfc-thread { display: none; }
    .tfc.is-thread-open .tfc-list { display: none; }
    .tfc.is-thread-open .tfc-thread { display: flex; }
    body.tfc-fullscreen .tfh { display: none; }
    body.tfc-fullscreen .tfc { --tfc-h: 100vh; }
    @supports (height: 100dvh) { body.tfc-fullscreen .tfc { --tfc-h: 100dvh; } }
    .tfc-top { padding: 8px 10px; gap: 8px; }
    .tfc-top__back { display: inline-grid; }
    .tfc-avatar { width: 38px; height: 38px; font-size: 1rem; }
    .tfc-scroll { padding: 12px 12px 6px; }
    .tfc-msg { max-width: 85%; }
    .tfc-composer { padding: 8px 10px calc(8px + env(safe-area-inset-bottom)); }
    .tfc-composer textarea { font-size: 16px; } /* bez zumiranja na iOS-u */
    .tfc-list__head { padding: 16px 16px 10px; }
    .tfc-list__items { padding: 2px 6px 16px; }
}
@media (prefers-reduced-motion: reduce) { .tfc-spinner { animation-duration: 2s; } }
</style>

<script>
(function () {
    'use strict';

    var root = document.getElementById('tfc');
    var data = JSON.parse(document.getElementById('tfcData').textContent);
    var csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    var el = {
        list: document.getElementById('tfcList'),
        listEmpty: document.getElementById('tfcListEmpty'),
        noMatch: document.getElementById('tfcNoMatch'),
        filter: document.getElementById('tfcFilter'),
        placeholder: document.getElementById('tfcPlaceholder'),
        inner: document.getElementById('tfcThreadInner'),
        avatar: document.getElementById('tfcAvatar'),
        name: document.getElementById('tfcName'),
        meta: document.getElementById('tfcMeta'),
        call: document.getElementById('tfcCall'),
        swap: document.getElementById('tfcSwap'),
        scroll: document.getElementById('tfcScroll'),
        msgs: document.getElementById('tfcMsgs'),
        older: document.getElementById('tfcOlder'),
        start: document.getElementById('tfcStart'),
        jump: document.getElementById('tfcJump'),
        composer: document.getElementById('tfcComposer'),
        input: document.getElementById('tfcInput'),
        send: document.getElementById('tfcSend'),
        count: document.getElementById('tfcCount'),
        locked: document.getElementById('tfcLocked'),
        lockedText: document.getElementById('tfcLockedText'),
        back: document.getElementById('tfcBack'),
        del: document.getElementById('tfcDelete')
    };

    var state = {
        conversations: data.conversations || [],
        active: null,          // objekat razgovora
        messages: [],          // potvrđene + privremene poruke
        lastId: 0,
        firstId: 0,
        hasMore: false,
        loadingOlder: false,
        otherReadUntil: 0,
        threadTimer: null,
        listTimer: null,
        polling: false,
        tempSeq: 0
    };

    /* ---------------- Pomoćne ---------------- */

    var MONTHS = ['januara','februara','marta','aprila','maja','juna','jula','avgusta','septembra','oktobra','novembra','decembra'];
    var DAYS = ['nedelja','ponedeljak','utorak','sreda','četvrtak','petak','subota'];
    var DAYS_SHORT = ['ned','pon','uto','sre','čet','pet','sub'];

    function pad(n) { return (n < 10 ? '0' : '') + n; }
    function hm(d) { return pad(d.getHours()) + ':' + pad(d.getMinutes()); }
    function dayStart(d) { return new Date(d.getFullYear(), d.getMonth(), d.getDate()).getTime(); }
    function daysAgo(d) { return Math.round((dayStart(new Date()) - dayStart(d)) / 86400000); }

    function listTime(iso) {
        var d = new Date(iso), ago = daysAgo(d);
        if (ago === 0) return hm(d);
        if (ago === 1) return 'Juče';
        if (ago < 7) return DAYS_SHORT[d.getDay()];
        return d.getDate() + '.' + (d.getMonth() + 1) + '.' + (d.getFullYear() !== new Date().getFullYear() ? String(d.getFullYear()).slice(2) + '.' : '');
    }
    function dayLabel(d) {
        var ago = daysAgo(d);
        if (ago === 0) return 'Danas';
        if (ago === 1) return 'Juče';
        if (ago < 7) return DAYS[d.getDay()].charAt(0).toUpperCase() + DAYS[d.getDay()].slice(1);
        return d.getDate() + '. ' + MONTHS[d.getMonth()] + (d.getFullYear() !== new Date().getFullYear() ? ' ' + d.getFullYear() + '.' : '');
    }

    function h(tag, cls, text) {
        var n = document.createElement(tag);
        if (cls) n.className = cls;
        if (text != null) n.textContent = text;
        return n;
    }
    function icon(name) { var i = h('i'); i.className = 'bx ' + name; return i; }

    /** Tekst poruke sa bezbednim linkovima (bez innerHTML) */
    function renderBody(node, text) {
        var re = /(https?:\/\/[^\s<]+)/g, last = 0, m;
        while ((m = re.exec(text))) {
            if (m.index > last) node.appendChild(document.createTextNode(text.slice(last, m.index)));
            var a = h('a', null, m[1]);
            a.href = m[1]; a.target = '_blank'; a.rel = 'noopener nofollow';
            node.appendChild(a);
            last = m.index + m[1].length;
        }
        if (last < text.length) node.appendChild(document.createTextNode(text.slice(last)));
    }

    function api(method, url, body) {
        var opts = {
            method: method,
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': csrf },
            credentials: 'same-origin'
        };
        if (body) { opts.headers['Content-Type'] = 'application/json'; opts.body = JSON.stringify(body); }
        return fetch(url, opts).then(function (r) {
            return r.json().catch(function () { return {}; }).then(function (json) {
                if (!r.ok) { var e = new Error(json.message || ('HTTP ' + r.status)); e.status = r.status; throw e; }
                return json;
            });
        });
    }

    function setHeaderBadge(total) {
        if (window.tfSetMessageBadge) window.tfSetMessageBadge(total);
    }

    /* ---------------- Lista razgovora ---------------- */

    function renderList() {
        var q = (el.filter.value || '').trim().toLowerCase();
        el.list.textContent = '';
        el.listEmpty.hidden = state.conversations.length > 0;

        var shown = 0;
        state.conversations.forEach(function (c) {
            var hay = [c.other.name, c.mine && c.mine.name, c.theirs && c.theirs.name].join(' ').toLowerCase();
            if (q && hay.indexOf(q) === -1) return;
            shown++;

            var a = h('a', 'tfc-item');
            a.href = c.url || '#';
            a.setAttribute('role', 'listitem');
            a.dataset.offer = c.offer_id;
            if (state.active && state.active.offer_id === c.offer_id) { a.classList.add('is-active'); a.setAttribute('aria-current', 'true'); }
            if (c.unread > 0) a.classList.add('is-unread');

            var pic = h('span', 'tfc-item__pic');
            if (c.theirs && c.theirs.image) {
                var img = h('img'); img.src = c.theirs.image; img.alt = ''; img.loading = 'lazy'; pic.appendChild(img);
            } else {
                var ni = h('span', 'tfc-item__noimg'); ni.appendChild(icon('bx-package')); pic.appendChild(ni);
            }
            pic.appendChild(h('span', 'tfc-avatar', c.other.initial));
            a.appendChild(pic);

            var main = h('span', 'tfc-item__main');
            var row = h('span', 'tfc-item__row');
            row.appendChild(h('span', 'tfc-item__name', c.other.name));
            row.appendChild(h('span', 'tfc-item__time', listTime(c.sort_at)));
            main.appendChild(row);

            var swapTxt = (c.theirs ? c.theirs.name : 'Oglas') + '  ⇄  ' + (c.mine ? c.mine.name : 'tvoj oglas');
            main.appendChild(h('span', 'tfc-item__swap', swapTxt));

            var prev = h('span', 'tfc-item__preview');
            if (c.last) {
                if (c.last.mine) {
                    var tick = icon(c.last.read ? 'bx-check-double' : 'bx-check');
                    if (c.last.read) tick.classList.add('is-read');
                    prev.appendChild(tick);
                    prev.appendChild(document.createTextNode(' Ti: '));
                }
                prev.appendChild(document.createTextNode(c.last.body));
            } else {
                prev.appendChild(document.createTextNode(c.can_send ? 'Ponuda je prihvaćena. Pošalji prvu poruku.' : c.status));
            }
            main.appendChild(prev);
            a.appendChild(main);

            if (c.unread > 0) {
                var b = h('span', 'tfc-badge', c.unread > 99 ? '99+' : String(c.unread));
                b.setAttribute('aria-label', c.unread + ' nepročitanih');
                a.appendChild(b);
            } else {
                a.appendChild(h('span'));
            }

            a.addEventListener('click', function (e) {
                if (e.metaKey || e.ctrlKey || e.shiftKey) return;
                e.preventDefault();
                openConversation(c, true);
            });
            el.list.appendChild(a);
        });

        el.noMatch.hidden = !(q && shown === 0 && state.conversations.length);
    }

    function refreshList() {
        return api('GET', '/chat/conversations').then(function (res) {
            state.conversations = res.conversations || [];
            if (state.active) {
                var fresh = findConversation(state.active.offer_id);
                if (fresh) { state.active = fresh; fresh.unread = 0; renderHeader(); }
            }
            renderList();
            setHeaderBadge(res.unread_total);
        }).catch(function () {});
    }

    function findConversation(id) {
        for (var i = 0; i < state.conversations.length; i++) {
            if (state.conversations[i].offer_id === id) return state.conversations[i];
        }
        return null;
    }

    /* ---------------- Razgovor ---------------- */

    function renderHeader() {
        var c = state.active;
        el.avatar.textContent = c.other.initial;
        el.name.textContent = c.other.name;
        el.meta.textContent = [c.other.city, c.status].filter(Boolean).join(', ');

        if (c.other.phone) {
            el.call.hidden = false;
            el.call.href = 'tel:' + String(c.other.phone).replace(/[^\d+]/g, '');
            el.call.title = 'Pozovi ' + c.other.phone;
        } else {
            el.call.hidden = true;
        }

        el.swap.textContent = '';
        if (c.theirs || c.mine) {
            el.swap.appendChild(swapItem(c.theirs, 'Dobijaš'));
            var arr = h('span', 'tfc-swap__arrow'); arr.appendChild(icon('bx-transfer-alt')); el.swap.appendChild(arr);
            el.swap.appendChild(swapItem(c.mine, 'Daješ'));
        }

        el.composer.hidden = !c.can_send;
        el.locked.hidden = c.can_send;
        el.lockedText.textContent = (c.status ? c.status + '. ' : '') + 'Slanje poruka više nije moguće.';
    }

    function swapItem(p, label) {
        var a = h(p ? 'a' : 'span', 'tfc-swap__item');
        if (p) a.href = p.url;
        if (p && p.image) { var img = h('img'); img.src = p.image; img.alt = ''; a.appendChild(img); }
        else { var n = h('span', 'tfc-swap__noimg'); n.appendChild(icon('bx-package')); a.appendChild(n); }
        var t = h('span', 'tfc-swap__txt');
        t.appendChild(h('small', null, label));
        t.appendChild(h('span', null, p ? p.name : 'Oglas više ne postoji'));
        a.appendChild(t);
        return a;
    }

    function openConversation(c, push) {
        stopThreadPolling();
        state.active = c;
        state.messages = [];
        state.lastId = 0; state.firstId = 0; state.hasMore = false; state.otherReadUntil = 0;

        root.classList.add('is-thread-open');
        document.body.classList.add('tfc-fullscreen');
        el.placeholder.hidden = true;
        el.inner.hidden = false;
        el.msgs.textContent = '';
        el.start.hidden = true;
        el.jump.hidden = true;
        el.older.hidden = false;
        renderHeader();
        renderList();

        if (push && c.url) history.pushState({ offer: c.offer_id }, '', c.url);
        document.title = c.other.name + ' — Poruke';

        var restoredDraft = sessionStorageGet('tfc-draft-' + c.offer_id);
        el.input.value = restoredDraft || '';
        autosize(); updateSendState();

        var forOffer = c.offer_id;
        api('GET', '/chat/' + c.offer_id + '/messages?seen=' + (document.hidden ? 0 : 1)).then(function (res) {
            if (!state.active || state.active.offer_id !== forOffer) return;
            el.older.hidden = true;
            state.hasMore = !!res.has_more;
            state.otherReadUntil = res.other_read_until || 0;
            applyMeta(res);
            res.messages.forEach(function (m) { state.messages.push(m); });
            updateBounds();
            renderMessages();
            scrollToBottom(false);
            if (c.unread) { c.unread = 0; renderList(); refreshList(); }
            if (window.matchMedia('(pointer: fine)').matches && c.can_send) el.input.focus();
            startThreadPolling();
        }).catch(function (e) {
            el.older.hidden = true;
            if (e.status === 404) { closeConversation(true); toast('error', 'Razgovor nije pronađen.'); }
            else toast('error', 'Poruke nisu učitane. Proveri internet vezu.');
        });
    }

    function closeConversation(push) {
        stopThreadPolling();
        state.active = null;
        root.classList.remove('is-thread-open');
        document.body.classList.remove('tfc-fullscreen');
        el.inner.hidden = true;
        el.placeholder.hidden = false;
        document.title = 'Poruke — Trange Frange';
        if (push) history.pushState({}, '', '/messages');
        renderList();
    }

    function applyMeta(res) {
        if (!state.active) return;
        if (typeof res.can_send === 'boolean' && res.can_send !== state.active.can_send) {
            state.active.can_send = res.can_send;
            state.active.status = res.status;
            renderHeader();
        }
    }

    function updateBounds() {
        var ids = state.messages.filter(function (m) { return m.id; }).map(function (m) { return m.id; });
        state.lastId = ids.length ? Math.max.apply(null, ids) : 0;
        state.firstId = ids.length ? Math.min.apply(null, ids) : 0;
    }

    function renderMessages() {
        var frag = document.createDocumentFragment();
        var list = state.messages;
        var prevDay = null;
        var lastMineIdx = -1;
        for (var k = list.length - 1; k >= 0; k--) { if (list[k].mine && list[k].id) { lastMineIdx = k; break; } }

        for (var i = 0; i < list.length; i++) {
            var m = list[i], d = new Date(m.at), day = dayStart(d);
            if (day !== prevDay) { frag.appendChild(h('div', 'tfc-day', dayLabel(d))); prevDay = day; }

            var prev = list[i - 1], next = list[i + 1];
            var sameAsPrev = prev && prev.mine === m.mine && dayStart(new Date(prev.at)) === day && (d - new Date(prev.at)) < 5 * 60000;
            var sameAsNext = next && next.mine === m.mine && dayStart(new Date(next.at)) === day && (new Date(next.at) - d) < 5 * 60000;

            var wrap = h('div', 'tfc-msg ' + (m.mine ? 'tfc-msg--out' : 'tfc-msg--in'));
            if (!sameAsPrev) wrap.classList.add('is-first');
            if (!sameAsNext) wrap.classList.add('is-last');
            if (m.pending) wrap.classList.add('is-pending');
            if (m.failed) wrap.classList.add('is-failed');

            var bubble = h('div', 'tfc-bubble');
            renderBody(bubble, m.body);
            bubble.appendChild(h('span', 'tfc-time', hm(d)));
            wrap.appendChild(bubble);

            if (m.failed) {
                var retry = h('button', 'tfc-retry', 'Nije poslato. Pokušaj ponovo');
                retry.type = 'button';
                retry.addEventListener('click', (function (msg) { return function () { resend(msg); }; })(m));
                wrap.appendChild(retry);
            } else if (m.pending) {
                wrap.appendChild(h('div', 'tfc-status', 'Šalje se…'));
            } else if (i === lastMineIdx) {
                var seen = m.id <= state.otherReadUntil;
                var st = h('div', 'tfc-status' + (seen ? ' is-read' : ''));
                st.appendChild(icon(seen ? 'bx-check-double' : 'bx-check'));
                st.appendChild(document.createTextNode(seen ? 'Viđeno' : 'Poslato'));
                wrap.appendChild(st);
            }
            frag.appendChild(wrap);
        }
        el.msgs.textContent = '';
        el.msgs.appendChild(frag);
        el.start.hidden = list.length > 0 || !state.active || !state.active.can_send;
    }

    function nearBottom() {
        return el.scroll.scrollHeight - el.scroll.scrollTop - el.scroll.clientHeight < 120;
    }
    function scrollToBottom(smooth) {
        el.scroll.scrollTo({ top: el.scroll.scrollHeight, behavior: smooth ? 'smooth' : 'auto' });
        el.jump.hidden = true;
    }

    /* ---------------- Osvežavanje ---------------- */

    function pollThread() {
        if (!state.active || state.polling) return schedulePoll();
        state.polling = true;
        var forOffer = state.active.offer_id;
        var visible = !document.hidden;
        api('GET', '/chat/' + forOffer + '/messages?after=' + state.lastId + '&seen=' + (visible ? 1 : 0))
            .then(function (res) {
                if (!state.active || state.active.offer_id !== forOffer) return;
                applyMeta(res);
                var known = {};
                state.messages.forEach(function (m) { if (m.id) known[m.id] = true; });
                var fresh = res.messages.filter(function (m) { return !known[m.id]; });
                var readChanged = (res.other_read_until || 0) !== state.otherReadUntil;
                state.otherReadUntil = res.other_read_until || 0;

                if (fresh.length || readChanged) {
                    var stick = nearBottom();
                    fresh.forEach(function (m) { insertSorted(m); });
                    updateBounds();
                    renderMessages();
                    if (fresh.length) {
                        var incoming = fresh.some(function (m) { return !m.mine; });
                        if (stick) scrollToBottom(true);
                        else if (incoming) el.jump.hidden = false;
                        refreshList();
                    }
                }
            })
            .catch(function () {})
            .then(function () { state.polling = false; schedulePoll(); });
    }

    function insertSorted(m) {
        // potvrđene poruke idu po ID-ju, privremene ostaju na kraju
        var idx = state.messages.length;
        for (var i = 0; i < state.messages.length; i++) {
            var x = state.messages[i];
            if (!x.id || x.id > m.id) { idx = i; break; }
        }
        state.messages.splice(idx, 0, m);
    }

    function schedulePoll() {
        clearTimeout(state.threadTimer);
        if (!state.active) return;
        state.threadTimer = setTimeout(pollThread, document.hidden ? 20000 : 3000);
    }
    function startThreadPolling() { schedulePoll(); }
    function stopThreadPolling() { clearTimeout(state.threadTimer); state.threadTimer = null; }

    function scheduleList() {
        clearTimeout(state.listTimer);
        state.listTimer = setTimeout(function () { refreshList().then(scheduleList); }, document.hidden ? 60000 : 12000);
    }

    document.addEventListener('visibilitychange', function () {
        if (!document.hidden) {
            if (state.active) { clearTimeout(state.threadTimer); pollThread(); }
            refreshList(); scheduleList();
        }
    });

    /* ---------------- Starije poruke ---------------- */

    el.scroll.addEventListener('scroll', function () {
        if (nearBottom()) el.jump.hidden = true;
        if (el.scroll.scrollTop < 80 && state.hasMore && !state.loadingOlder) loadOlder();
    });

    function loadOlder() {
        if (!state.active || !state.firstId) return;
        state.loadingOlder = true;
        el.older.hidden = false;
        var forOffer = state.active.offer_id;
        var prevHeight = el.scroll.scrollHeight;
        api('GET', '/chat/' + forOffer + '/messages?before=' + state.firstId).then(function (res) {
            if (!state.active || state.active.offer_id !== forOffer) return;
            state.hasMore = !!res.has_more;
            state.messages = res.messages.concat(state.messages);
            updateBounds();
            renderMessages();
            el.scroll.scrollTop = el.scroll.scrollHeight - prevHeight;
        }).catch(function () {}).then(function () {
            state.loadingOlder = false;
            el.older.hidden = true;
        });
    }

    /* ---------------- Slanje ---------------- */

    function autosize() {
        el.input.style.height = 'auto';
        el.input.style.height = Math.min(el.input.scrollHeight, 160) + 'px';
    }
    function updateSendState() {
        var len = el.input.value.length;
        el.send.disabled = el.input.value.trim() === '';
        el.count.hidden = len < 1800;
        el.count.textContent = len + ' / 2000';
        el.count.classList.toggle('is-over', len >= 2000);
    }

    el.input.addEventListener('input', function () {
        autosize(); updateSendState();
        if (state.active) sessionStorageSet('tfc-draft-' + state.active.offer_id, el.input.value);
    });

    el.input.addEventListener('keydown', function (e) {
        // Na računaru Enter šalje, Shift+Enter novi red. Na telefonu Enter je novi red.
        if (e.key === 'Enter' && !e.shiftKey && !e.isComposing && window.matchMedia('(pointer: fine)').matches) {
            e.preventDefault();
            submit();
        }
    });

    el.composer.addEventListener('submit', function (e) { e.preventDefault(); submit(); });

    function submit() {
        var body = el.input.value.trim();
        if (!body || !state.active) return;
        el.input.value = '';
        sessionStorageSet('tfc-draft-' + state.active.offer_id, '');
        autosize(); updateSendState();
        el.input.focus();

        var temp = { id: 0, temp: 'c' + (++state.tempSeq) + '-' + Date.now(), body: body, mine: true, at: new Date().toISOString(), pending: true };
        state.messages.push(temp);
        renderMessages();
        scrollToBottom(true);
        deliver(temp);
    }

    function deliver(temp) {
        var forOffer = state.active.offer_id;
        api('POST', '/chat/' + forOffer + '/messages', { body: temp.body, client_id: temp.temp })
            .then(function (res) {
                var i = state.messages.indexOf(temp);
                if (i !== -1) state.messages.splice(i, 1);
                if (!state.active || state.active.offer_id !== forOffer) return;
                var exists = state.messages.some(function (m) { return m.id === res.message.id; });
                if (!exists) insertSorted(res.message);
                updateBounds();
                renderMessages();
                if (nearBottom()) scrollToBottom(false);
                refreshList();
            })
            .catch(function (e) {
                temp.pending = false;
                temp.failed = true;
                if (state.active && state.active.offer_id === forOffer) renderMessages();
                if (e.status === 403) { refreshList(); toast('error', e.message); }
                else if (e.status === 429) toast('error', 'Šalješ poruke prebrzo. Sačekaj malo pa pokušaj ponovo.');
                else if (e.status === 422) toast('error', e.message);
            });
    }

    function resend(msg) {
        msg.failed = false; msg.pending = true; msg.at = new Date().toISOString();
        var i = state.messages.indexOf(msg);
        if (i !== -1) { state.messages.splice(i, 1); state.messages.push(msg); }
        renderMessages();
        deliver(msg);
    }

    el.jump.addEventListener('click', function () { scrollToBottom(true); });

    document.getElementById('tfcChips').addEventListener('click', function (e) {
        var b = e.target.closest('button');
        if (!b) return;
        el.input.value = b.textContent;
        autosize(); updateSendState();
        el.input.focus();
    });

    /* ---------------- Brisanje ---------------- */

    el.del.addEventListener('click', function () {
        if (!state.active) return;
        var c = state.active;
        var ask = window.Swal
            ? Swal.fire({
                title: 'Obrisati razgovor?',
                text: 'Poruke se brišu samo kod tebe. ' + c.other.name + ' će ih i dalje videti. Ako ti ponovo piše, razgovor će se vratiti.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Obriši',
                cancelButtonText: 'Otkaži',
                confirmButtonColor: '#C0392B',
                reverseButtons: true
            }).then(function (r) { return r.isConfirmed; })
            : Promise.resolve(window.confirm('Obrisati razgovor? Poruke se brišu samo kod tebe.'));

        ask.then(function (ok) {
            if (!ok) return;
            api('DELETE', '/chat/' + c.offer_id).then(function () {
                state.conversations = state.conversations.filter(function (x) { return x.offer_id !== c.offer_id; });
                closeConversation(true);
                toast('success', 'Razgovor je obrisan.');
                refreshList();
            }).catch(function () { toast('error', 'Razgovor nije obrisan. Pokušaj ponovo.'); });
        });
    });

    /* ---------------- Navigacija ---------------- */

    el.back.addEventListener('click', function () {
        closeConversation(true);
    });

    window.addEventListener('popstate', function () {
        var m = location.pathname.match(/^\/messages\/\d+\/(\d+)/);
        if (m) {
            var c = findConversation(parseInt(m[1], 10));
            if (c) { openConversation(c, false); return; }
        }
        closeConversation(false);
    });

    el.filter.addEventListener('input', renderList);

    /* ---------------- Ostalo ---------------- */

    function toast(type, msg) {
        if (window.toastr) toastr[type](msg);
        else if (type === 'error') console.warn(msg);
    }
    function sessionStorageGet(k) { try { return sessionStorage.getItem(k); } catch (e) { return null; } }
    function sessionStorageSet(k, v) { try { if (v) sessionStorage.setItem(k, v); else sessionStorage.removeItem(k); } catch (e) {} }

    // Start
    renderList();
    if (data.active) {
        var initial = findConversation(data.active.offer_id) || data.active;
        if (!findConversation(initial.offer_id)) state.conversations.unshift(initial);
        history.replaceState({ offer: initial.offer_id }, '', location.href);
        openConversation(initial, false);
    }
    scheduleList();
})();
</script>
@endsection
