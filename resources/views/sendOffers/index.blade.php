@extends('layouts.master')

@section('title', 'Moji zahtevi — Trange Frange')

@section('content')
@php
    $visibleOffers = $sendoffers->filter(function ($o) { return (int) $o->sendoffer_archived !== 1; });
    $statusOf = function ($s) {
        switch ((int) $s) {
            case 1: return ['active', 'accepted', 'Prihvaćena'];
            case 2: return ['closed', 'rejected', 'Odbijena'];
            case 3: return ['closed', 'done', 'Razmena obavljena'];
            case 4: return ['closed', 'canceled', 'Razmena nije uspela'];
            default: return ['pending', 'pending', 'Čeka odgovor'];
        }
    };
    $counts = ['pending' => 0, 'active' => 0, 'closed' => 0];
    foreach ($visibleOffers as $o) { $counts[$statusOf($o->sendaccepted)[0]]++; }
    $firstImage = function ($product) {
        if (!$product || !$product->images) return null;
        $imgs = array_values(array_filter(array_map('trim', explode(',', $product->images))));
        return ($imgs && $imgs[0] !== 'noimage.jpg') ? '/storage/Product_images/' . $imgs[0] : null;
    };
@endphp

<div class="tf-page">
    <div class="tf-wrap tf-account">
        @include('partials.account-nav', ['active' => 'sendOffers'])

        <main>
            <header class="tf-page-head">
                <div>
                    <h1>Moji zahtevi</h1>
                    <p>Ponude koje si poslao drugima.</p>
                </div>
                @if ($visibleOffers->count())
                    <div class="tf-tabs" role="tablist" data-tf-filter="#tfDeals">
                        <button type="button" class="is-active" data-filter="all">Sve <span class="tf-tabs__n">{{ $visibleOffers->count() }}</span></button>
                        <button type="button" data-filter="pending">Na čekanju <span class="tf-tabs__n">{{ $counts['pending'] }}</span></button>
                        <button type="button" data-filter="active">U toku <span class="tf-tabs__n">{{ $counts['active'] }}</span></button>
                        <button type="button" data-filter="closed">Završene <span class="tf-tabs__n">{{ $counts['closed'] }}</span></button>
                    </div>
                @endif
            </header>

            <div id="tfDeals">
                @forelse ($visibleOffers as $offer)
                    @php
                        [$group, $statusClass, $statusLabel] = $statusOf($offer->sendaccepted);

                        // Da li je ova ponuda u razmeni
                        $thisOfferInExchange = in_array((int) $offer->accepted, [1, 3]) || in_array((int) $offer->sendaccepted, [1, 3]);

                        // Da li su oba oglasa već u nekoj drugoj razmeni
                        $productsInOtherExchanges = false;
                        if (!$thisOfferInExchange && $offer->product && $offer->sendproduct) {
                            $productsInOtherExchanges = \DB::table('offers')
                                ->where('id', '!=', $offer->id)
                                ->where(function ($query) use ($offer) {
                                    $query->where(function ($q) use ($offer) {
                                        $q->where('product_id', $offer->product_id)->where('sendproduct_id', $offer->sendproduct_id);
                                    })->orWhere(function ($q) use ($offer) {
                                        $q->where('product_id', $offer->sendproduct_id)->where('sendproduct_id', $offer->product_id);
                                    });
                                })
                                ->where(function ($query) {
                                    $query->whereIn('accepted', [1, 3])->orWhereIn('sendaccepted', [1, 3]);
                                })
                                ->exists();
                        }
                        $shouldDisable = !$thisOfferInExchange && $productsInOtherExchanges;

                        $to = optional($offer->product)->user;
                        $toName = $offer->acceptorName ?: (optional($to)->firstName ?? 'Korisnik');
                        $theirImg = $firstImage($offer->product);
                        $myImg = $firstImage($offer->sendproduct);
                    @endphp

                    <article class="tf-card tf-deal {{ $shouldDisable ? 'is-blocked' : '' }}" data-status="{{ $group }}">
                        <header class="tf-deal__head">
                            <div class="tf-deal__who">
                                <span class="tf-account-nav__avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($toName, 0, 1)) }}</span>
                                <div>
                                    <strong>Zahtev za {{ $toName }}</strong>
                                    <span>{{ optional($offer->created_at)->format('d.m.Y. \u H:i') }}</span>
                                </div>
                            </div>
                            <span class="tf-status tf-status--{{ $statusClass }}">{{ $statusLabel }}</span>
                        </header>

                        @if ($shouldDisable)
                            <div class="tf-alert tf-alert--warning">
                                <i class='bx bx-info-circle'></i>
                                <span><strong>Ovi oglasi su već u drugoj razmeni.</strong> Ponudu možeš samo da obrišeš.</span>
                            </div>
                        @endif

                        <div class="tf-deal__swap">
                            @if ($offer->sendproduct)
                                <a class="tf-deal__item" href="{{ route('products.show', $offer->sendproduct->id) }}">
                                    @if ($myImg)<img src="{{ $myImg }}" alt="" loading="lazy">@else<span class="tf-deal__noimg"><i class='bx bx-image'></i></span>@endif
                                    <span><span class="tf-deal__label">Nudiš</span><span class="tf-deal__name">{{ $offer->sendproduct->name }}</span></span>
                                </a>
                            @else
                                <div class="tf-deal__item">
                                    <span class="tf-deal__noimg"><i class='bx bx-block'></i></span>
                                    <span><span class="tf-deal__label">Nudiš</span><span class="tf-deal__name">Oglas više ne postoji</span></span>
                                </div>
                            @endif

                            <span class="tf-deal__arrow" aria-hidden="true"><i class='bx bx-transfer-alt'></i></span>

                            @if ($offer->product)
                                <a class="tf-deal__item" href="{{ route('products.show', $offer->product->id) }}">
                                    @if ($theirImg)<img src="{{ $theirImg }}" alt="" loading="lazy">@else<span class="tf-deal__noimg"><i class='bx bx-image'></i></span>@endif
                                    <span><span class="tf-deal__label">Za</span><span class="tf-deal__name">{{ $offer->product->name }}</span></span>
                                </a>
                            @else
                                <div class="tf-deal__item">
                                    <span class="tf-deal__noimg"><i class='bx bx-block'></i></span>
                                    <span><span class="tf-deal__label">Za</span><span class="tf-deal__name">Oglas više ne postoji</span></span>
                                </div>
                            @endif
                        </div>

                        @if (in_array((int) $offer->sendaccepted, [1, 3]))
                            <div class="tf-deal__contact">
                                <span><i class='bx bx-user'></i> {{ $toName }}</span>
                                @if ($to && $to->phone)
                                    <span><i class='bx bx-phone'></i> <a href="tel:{{ preg_replace('/[^\d+]/', '', $to->phone) }}">{{ $to->phone }}</a></span>
                                @endif
                                @if ($to && $to->city)
                                    <span><i class='bx bx-map'></i> {{ $to->city }}</span>
                                @endif
                                @if ($offer->product)
                                    <a href="/messages/{{ $offer->product->user_id }}/{{ $offer->id }}" class="tf-btn tf-btn--forest tf-btn--sm" style="margin-left:auto">
                                        <i class='bx bx-message-rounded'></i> Poruke
                                    </a>
                                @endif
                            </div>
                        @endif

                        <footer class="tf-deal__foot">
                            @if ($shouldDisable)
                                <span class="tf-hint">Dostupno je samo brisanje zahteva.</span>
                                <div class="tf-deal__actions">
                                    <form action="{{ route('offers.destroy', $offer->id) }}" method="POST" data-tf-confirm="Zahtev će biti obrisan." data-tf-confirm-title="Obrisati zahtev?">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="tf-btn tf-btn--danger tf-btn--sm"><i class='bx bx-trash'></i> Obriši zahtev</button>
                                    </form>
                                </div>

                            @elseif ((int) $offer->sendaccepted === 0)
                                <span class="tf-hint">
                                    @if ($offer->sendproduct && $offer->product) {{ $toName }} još nije odgovorio na zahtev.
                                    @else Jedan od oglasa više ne postoji.
                                    @endif
                                </span>
                                <div class="tf-deal__actions">
                                    <form action="{{ route('offers.destroy', $offer->id) }}" method="POST"
                                          data-tf-confirm="Zahtev za razmenu će biti povučen." data-tf-confirm-title="Otkazati zahtev?" data-tf-confirm-button="Otkaži zahtev">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="tf-btn tf-btn--danger tf-btn--sm"><i class='bx bx-x'></i> Otkaži zahtev</button>
                                    </form>
                                </div>

                            @elseif ((int) $offer->sendaccepted === 1)
                                @if ($offer->product)
                                    <span class="tf-deal__question">Da li je razmena obavljena?</span>
                                    <div class="tf-deal__actions">
                                        <form action="{{ url('offers.canceled_sendoffer', $offer->id) }}" method="POST"
                                              data-tf-confirm="Razmena će biti označena kao neuspešna." data-tf-confirm-title="Razmena nije uspela?" data-tf-confirm-button="Da, nije uspela">
                                            @csrf
                                            <input type="hidden" name="accepted" value="4">
                                            <button type="submit" class="tf-btn tf-btn--line tf-btn--sm">Nije uspela</button>
                                        </form>
                                        <form action="{{ url('offers.confirmation_sendoffer', $offer->id) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="accepted" value="3">
                                            <input type="hidden" name="struja" value="{{ $offer->product->struja }}">
                                            <input type="hidden" name="voda" value="{{ $offer->product->voda }}">
                                            <input type="hidden" name="co2" value="{{ $offer->product->co2 }}">
                                            <button type="submit" class="tf-btn tf-btn--success tf-btn--sm"><i class='bx bx-check-double'></i> Da, obavljena</button>
                                        </form>
                                    </div>
                                @else
                                    <span class="tf-hint">Oglas druge strane više ne postoji.</span>
                                    <div class="tf-deal__actions">
                                        <form action="{{ route('offers.sendoffer_archived', $offer->id) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="sendoffer_archived" value="1">
                                            <button type="submit" class="tf-btn tf-btn--line tf-btn--sm"><i class='bx bx-archive-in'></i> Ukloni sa liste</button>
                                        </form>
                                    </div>
                                @endif

                            @else
                                <span class="tf-hint">
                                    @if ((int) $offer->sendaccepted === 2) {{ $toName }} je odbio zahtev.
                                    @elseif ((int) $offer->sendaccepted === 3) Razmena je obavljena. Oceni korisnika.
                                    @else Razmena nije uspela. Oceni korisnika.
                                    @endif
                                </span>
                                <div class="tf-deal__actions">
                                    @if (in_array((int) $offer->sendaccepted, [3, 4]) && $offer->product)
                                        <button type="button" class="tf-btn tf-btn--forest tf-btn--sm" data-bs-toggle="modal" data-bs-target="#rateModal{{ $offer->id }}">
                                            <i class='bx bx-star'></i> Oceni korisnika
                                        </button>
                                    @endif
                                    <form action="{{ route('offers.sendoffer_archived', $offer->id) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="sendoffer_archived" value="1">
                                        <button type="submit" class="tf-btn tf-btn--line tf-btn--sm"><i class='bx bx-archive-in'></i> Ukloni sa liste</button>
                                    </form>
                                </div>
                            @endif
                        </footer>
                    </article>

                    @if (in_array((int) $offer->sendaccepted, [3, 4]) && $offer->product)
                        @php $rated = $offer->product->user; @endphp
                        <div class="modal fade tf-modal" id="rateModal{{ $offer->id }}" tabindex="-1" aria-labelledby="rateModalLabel{{ $offer->id }}" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <form action="{{ route('comments.store', $offer->id) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="product_user_id" value="{{ $offer->product->user_id }}">
                                        <div class="modal-header">
                                            <h2 class="modal-title" id="rateModalLabel{{ $offer->id }}">Oceni korisnika {{ $toName }}</h2>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Zatvori"></button>
                                        </div>
                                        <div class="modal-body tf-form">
                                            @if ($rated && Auth::id() != $offer->product->user_id)
                                                <div class="tf-field">
                                                    <span class="tf-label">Kakvo je bilo iskustvo?</span>
                                                    <div class="tf-rate">
                                                        <button type="button" class="like-button" data-user-id="{{ $offer->product->user_id }}">
                                                            <i class='bx bx-like'></i> <span class="like-count">{{ $rated->likes() }}</span>
                                                        </button>
                                                        <button type="button" class="dislike-button" data-user-id="{{ $offer->product->user_id }}">
                                                            <i class='bx bx-dislike'></i> <span class="dislike-count">{{ $rated->dislikes() }}</span>
                                                        </button>
                                                    </div>
                                                </div>
                                            @endif
                                            <div class="tf-field">
                                                <label class="tf-label" for="rateBody{{ $offer->id }}">Komentar <small>(vidi se na oglasima korisnika)</small></label>
                                                <textarea class="tf-textarea" name="body" id="rateBody{{ $offer->id }}" rows="4" required maxlength="2000" placeholder="Kako je prošla razmena?">{{ old('body') }}</textarea>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="tf-btn tf-btn--line tf-btn--sm" data-bs-dismiss="modal">Otkaži</button>
                                            <button type="submit" class="tf-btn tf-btn--forest tf-btn--sm">Objavi komentar</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endif
                @empty
                    <div class="tf-empty">
                        <i class='bx bx-upload'></i>
                        <h3>Još nisi poslao nijedan zahtev</h3>
                        <p>Pronađi oglas koji ti se dopada i ponudi svoju stvar zauzvrat.</p>
                        <a href="/" class="tf-btn tf-btn--forest"><i class='bx bx-search'></i> Pogledaj oglase</a>
                    </div>
                @endforelse
                <div class="tf-empty" data-tf-filter-empty hidden>
                    <i class='bx bx-filter-alt'></i>
                    <h3>Nema zahteva u ovoj grupi</h3>
                </div>
            </div>
        </main>
    </div>
</div>
@endsection
