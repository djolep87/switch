@extends('layouts.master')

@section('title', 'Primljene ponude — Trange Frange')

@section('content')
@php
    $visibleOffers = $offers->filter(function ($o) { return (int) $o->offer_archived !== 1; });
    $statusOf = function ($s) {
        switch ((int) $s) {
            case 1: return ['active', 'accepted', 'Prihvaćena'];
            case 2: return ['closed', 'rejected', 'Odbijena'];
            case 3: return ['closed', 'done', 'Razmena obavljena'];
            case 4: return ['closed', 'canceled', 'Razmena nije uspela'];
            default: return ['pending', 'pending', 'Čeka tvoj odgovor'];
        }
    };
    $counts = ['pending' => 0, 'active' => 0, 'closed' => 0];
    foreach ($visibleOffers as $o) { $counts[$statusOf($o->accepted)[0]]++; }
    $firstImage = function ($product) {
        if (!$product || !$product->images) return null;
        $imgs = array_values(array_filter(array_map('trim', explode(',', $product->images))));
        return ($imgs && $imgs[0] !== 'noimage.jpg') ? '/storage/Product_images/' . $imgs[0] : null;
    };
@endphp

<div class="tf-page">
    <div class="tf-wrap tf-account">
        @include('partials.account-nav', ['active' => 'offers'])

        <main>
            <header class="tf-page-head">
                <div>
                    <h1>Primljene ponude</h1>
                    <p>Ljudi koji žele tvoju stvar i nude svoju zauzvrat.</p>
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
                        [$group, $statusClass, $statusLabel] = $statusOf($offer->accepted);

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

                        $from = $offer->user;
                        $fromName = $from->firstName ?? 'Korisnik';
                        $theirImg = $firstImage($offer->sendproduct);
                        $myImg = $firstImage($offer->product);
                    @endphp

                    <article class="tf-card tf-deal {{ $shouldDisable ? 'is-blocked' : '' }}" data-status="{{ $group }}">
                        <header class="tf-deal__head">
                            <div class="tf-deal__who">
                                <span class="tf-account-nav__avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($fromName, 0, 1)) }}</span>
                                <div>
                                    <strong>{{ $fromName }} ti nudi razmenu</strong>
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
                                    @if ($theirImg)<img src="{{ $theirImg }}" alt="" loading="lazy">@else<span class="tf-deal__noimg"><i class='bx bx-image'></i></span>@endif
                                    <span><span class="tf-deal__label">Dobijaš</span><span class="tf-deal__name">{{ $offer->sendproduct->name }}</span></span>
                                </a>
                            @else
                                <div class="tf-deal__item">
                                    <span class="tf-deal__noimg"><i class='bx bx-block'></i></span>
                                    <span><span class="tf-deal__label">Dobijaš</span><span class="tf-deal__name">Oglas više ne postoji</span></span>
                                </div>
                            @endif

                            <span class="tf-deal__arrow" aria-hidden="true"><i class='bx bx-transfer-alt'></i></span>

                            @if ($offer->product)
                                <a class="tf-deal__item" href="{{ route('products.show', $offer->product->id) }}">
                                    @if ($myImg)<img src="{{ $myImg }}" alt="" loading="lazy">@else<span class="tf-deal__noimg"><i class='bx bx-image'></i></span>@endif
                                    <span><span class="tf-deal__label">Daješ</span><span class="tf-deal__name">{{ $offer->product->name }}</span></span>
                                </a>
                            @else
                                <div class="tf-deal__item">
                                    <span class="tf-deal__noimg"><i class='bx bx-block'></i></span>
                                    <span><span class="tf-deal__label">Daješ</span><span class="tf-deal__name">Oglas više ne postoji</span></span>
                                </div>
                            @endif
                        </div>

                        @if (in_array((int) $offer->accepted, [1, 3]))
                            @php $contact = optional($offer->sendproduct)->user ?: $from; @endphp
                            <div class="tf-deal__contact">
                                <span><i class='bx bx-user'></i> {{ $fromName }}</span>
                                @if ($contact && $contact->phone)
                                    <span><i class='bx bx-phone'></i> <a href="tel:{{ preg_replace('/[^\d+]/', '', $contact->phone) }}">{{ $contact->phone }}</a></span>
                                @endif
                                @if ($contact && $contact->city)
                                    <span><i class='bx bx-map'></i> {{ $contact->city }}</span>
                                @endif
                                <a href="/messages/{{ $offer->user_id }}/{{ $offer->id }}" class="tf-btn tf-btn--forest tf-btn--sm" style="margin-left:auto">
                                    <i class='bx bx-message-rounded'></i> Poruke
                                </a>
                            </div>
                        @endif

                        <footer class="tf-deal__foot">
                            @if ($shouldDisable)
                                <span class="tf-hint">Dostupno je samo brisanje ponude.</span>
                                <div class="tf-deal__actions">
                                    <form action="{{ route('offers.destroy', $offer->id) }}" method="POST" data-tf-confirm="Ponuda će biti obrisana." data-tf-confirm-title="Obrisati ponudu?">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="tf-btn tf-btn--danger tf-btn--sm"><i class='bx bx-trash'></i> Obriši ponudu</button>
                                    </form>
                                </div>

                            @elseif ((int) $offer->accepted === 0)
                                @if ($offer->product && $offer->sendproduct)
                                    <span class="tf-deal__question">Da li prihvataš razmenu?</span>
                                    <div class="tf-deal__actions">
                                        <form action="{{ url('offers.rejected', $offer->id) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="accepted" value="2">
                                            <button type="submit" class="tf-btn tf-btn--line tf-btn--sm"><i class='bx bx-x'></i> Odbij</button>
                                        </form>
                                        <form action="{{ url('offers.update', $offer->id) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="accepted" value="1">
                                            <button type="submit" class="tf-btn tf-btn--forest tf-btn--sm"><i class='bx bx-check'></i> Prihvati</button>
                                        </form>
                                    </div>
                                @else
                                    <span class="tf-hint">Jedan od oglasa više ne postoji.</span>
                                    <div class="tf-deal__actions">
                                        <form action="{{ route('offers.destroy', $offer->id) }}" method="POST">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="tf-btn tf-btn--danger tf-btn--sm"><i class='bx bx-trash'></i> Obriši ponudu</button>
                                        </form>
                                    </div>
                                @endif

                            @elseif ((int) $offer->accepted === 1)
                                <span class="tf-deal__question">Da li je razmena obavljena?</span>
                                <div class="tf-deal__actions">
                                    <form action="{{ url('offers.canceled', $offer->id) }}" method="POST"
                                          data-tf-confirm="Razmena će biti označena kao neuspešna." data-tf-confirm-title="Razmena nije uspela?" data-tf-confirm-button="Da, nije uspela">
                                        @csrf
                                        <input type="hidden" name="accepted" value="4">
                                        <button type="submit" class="tf-btn tf-btn--line tf-btn--sm">Nije uspela</button>
                                    </form>
                                    @if ($offer->product)
                                        <form action="{{ url('offers.confirmation', $offer->id) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="accepted" value="3">
                                            <input type="hidden" name="struja" value="{{ $offer->product->struja }}">
                                            <input type="hidden" name="voda" value="{{ $offer->product->voda }}">
                                            <input type="hidden" name="co2" value="{{ $offer->product->co2 }}">
                                            <button type="submit" class="tf-btn tf-btn--success tf-btn--sm"><i class='bx bx-check-double'></i> Da, obavljena</button>
                                        </form>
                                    @endif
                                </div>

                            @else
                                <span class="tf-hint">
                                    @if ((int) $offer->accepted === 2) Odbio si ovu ponudu.
                                    @elseif ((int) $offer->accepted === 3) Razmena je obavljena. Oceni korisnika.
                                    @else Razmena nije uspela. Oceni korisnika.
                                    @endif
                                </span>
                                <div class="tf-deal__actions">
                                    @if (in_array((int) $offer->accepted, [3, 4]) && $offer->product && $offer->sendproduct)
                                        <button type="button" class="tf-btn tf-btn--forest tf-btn--sm" data-bs-toggle="modal" data-bs-target="#rateModal{{ $offer->id }}">
                                            <i class='bx bx-star'></i> Oceni korisnika
                                        </button>
                                    @endif
                                    <form action="{{ route('offers.offer_archived', $offer->id) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="offer_archived" value="1">
                                        <button type="submit" class="tf-btn tf-btn--line tf-btn--sm"><i class='bx bx-archive-in'></i> Ukloni sa liste</button>
                                    </form>
                                </div>
                            @endif
                        </footer>
                    </article>

                    @if (in_array((int) $offer->accepted, [3, 4]) && $offer->product && $offer->sendproduct)
                        @php $rated = $offer->sendproduct->user; @endphp
                        <div class="modal fade tf-modal" id="rateModal{{ $offer->id }}" tabindex="-1" aria-labelledby="rateModalLabel{{ $offer->id }}" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <form action="{{ route('comments.store', $offer->id) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="product_user_id" value="{{ $offer->sendproduct->user_id }}">
                                        <div class="modal-header">
                                            <h2 class="modal-title" id="rateModalLabel{{ $offer->id }}">Oceni korisnika {{ $fromName }}</h2>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Zatvori"></button>
                                        </div>
                                        <div class="modal-body tf-form">
                                            @if ($rated && Auth::id() != $offer->sendproduct->user_id)
                                                <div class="tf-field">
                                                    <span class="tf-label">Kakvo je bilo iskustvo?</span>
                                                    <div class="tf-rate">
                                                        <button type="button" class="like-button" data-user-id="{{ $offer->sendproduct->user_id }}">
                                                            <i class='bx bx-like'></i> <span class="like-count">{{ $rated->likes() }}</span>
                                                        </button>
                                                        <button type="button" class="dislike-button" data-user-id="{{ $offer->sendproduct->user_id }}">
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
                        <i class='bx bx-download'></i>
                        <h3>Još nemaš primljenih ponuda</h3>
                        <p>Kada neko poželi tvoju stvar i ponudi svoju zauzvrat, ponuda će se pojaviti ovde.</p>
                        <a href="/products.create" class="tf-btn tf-btn--forest"><i class='bx bx-plus'></i> Postavi oglas</a>
                    </div>
                @endforelse
                <div class="tf-empty" data-tf-filter-empty hidden>
                    <i class='bx bx-filter-alt'></i>
                    <h3>Nema ponuda u ovoj grupi</h3>
                </div>
            </div>
        </main>
    </div>
</div>
@endsection
