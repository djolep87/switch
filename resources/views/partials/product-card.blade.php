{{-- Kartica oglasa u listi (početna, pretraga). Očekuje $product iz HomeController upita i $listproducts. --}}
@php
        $images = array_values(array_filter(array_map('trim', explode(',', (string) $product->images)), function ($i) { return $i !== '' && $i !== 'noimage.jpg'; }));
        $isOwner = optional(Auth::user())->id == $product->user_id;
        $desc = \Illuminate\Support\Str::limit(trim(html_entity_decode(strip_tags($product->description))), 95);
    @endphp

    <article class="tf-card">
        <a href="{{ route('products.show', $product->productid) }}" class="tf-card__media">
            @if (!empty($images))
                <img src="/storage/Product_images/{{ trim($images[0]) }}" alt="{{ $product->name }}" loading="lazy">
            @else
                <span class="tf-card__noimg"><i class='bx bx-image'></i></span>
            @endif
            @if ($product->condition)
                <span class="tf-card__cond">{{ $product->condition }}</span>
            @endif
        </a>

        @if (!$isOwner)
            @php
                $isInWishlist = Auth::check() && \App\Models\Wishlist::where('user_id', Auth::id())
                    ->where('product_id', $product->productid)
                    ->exists();
            @endphp
            <button type="button" class="product-wishlist tf-heart" data-product-id="{{ $product->productid }}"
                    aria-label="Dodaj u oglase koje pratim">
                <i id="wishlist-icon-{{ $product->productid }}" class="bx {{ $isInWishlist ? 'bxs-heart' : 'bx-heart' }}"></i>
            </button>
        @endif

        <div class="tf-card__body">
            <h3 class="tf-card__title">
                <a href="{{ route('products.show', $product->productid) }}">{{ $product->name }}</a>
            </h3>
            @if ($desc)
                <p class="tf-card__desc">{{ $desc }}</p>
            @endif

            <ul class="tf-card__meta">
                <li><i class='bx bx-map'></i> {{ $product->users_city }}</li>
                <li><i class='bx bx-user'></i> {{ $product->users_firstname }}</li>
                <li><i class='bx bx-show'></i> {{ $product->views ?? 0 }}</li>
            </ul>

            <div class="tf-card__foot">
                @if (!Auth::check())
                    <a href="/login" class="tf-btn tf-btn--line tf-btn--block">
                        <i class='bx bx-log-in'></i> Prijavi se za razmenu
                    </a>
                @elseif ($isOwner)
                    <span class="tf-own">Tvoj oglas</span>
                @else
                    <div class="dropdown tf-offer">
                        <button type="button" class="tf-btn tf-btn--forest tf-btn--block"
                                data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">
                            <i class='bx bx-transfer-alt'></i> Ponudi razmenu
                        </button>

                        <div class="dropdown-menu tf-offer__panel">
                            <form action="/" method="POST" enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="user_id" value="{{ Auth()->user()->id }}">
                                <input type="hidden" name="acceptor" value="{{ $product->user_id }}">
                                <input type="hidden" name="acceptorName" value="{{ $product->firstName }}">
                                <input type="hidden" name="acceptorNumber" value="{{ optional($product->user)->phone }}">
                                <input type="hidden" name="product_id" value="{{ $product->productid }}">

                                <p class="tf-offer__q">Šta nudiš za „{{ \Illuminate\Support\Str::limit($product->name, 30) }}“?</p>

                                @php
                                    $currentProductOwnerId = $product->user_id;
                                    $currentProductId = $product->productid;
                                @endphp

                                @forelse ($listproducts as $myProduct)
                                    @php
                                        $myImages = $myProduct->images ? explode(',', $myProduct->images) : [];
                                        $myImg = !empty($myImages) ? '/storage/Product_images/' . trim($myImages[0]) : '/storage/default-image.png';

                                        // Da li je ovaj moj oglas već u ponudi sa vlasnikom ovog oglasa (za isti oglas)
                                        $isInvolvedInSwap = DB::table('offers')
                                            ->where(function ($q) use ($myProduct, $currentProductOwnerId, $currentProductId) {
                                                $q->where('user_id', Auth::id())
                                                  ->where('acceptor', $currentProductOwnerId)
                                                  ->where(function ($s) use ($myProduct) { $s->where('product_id', $myProduct->id)->orWhere('sendproduct_id', $myProduct->id); })
                                                  ->where(function ($s) use ($currentProductId) { $s->where('product_id', $currentProductId)->orWhere('sendproduct_id', $currentProductId); });
                                            })
                                            ->orWhere(function ($q) use ($myProduct, $currentProductOwnerId, $currentProductId) {
                                                $q->where('user_id', $currentProductOwnerId)
                                                  ->where('acceptor', Auth::id())
                                                  ->where(function ($s) use ($myProduct) { $s->where('product_id', $myProduct->id)->orWhere('sendproduct_id', $myProduct->id); })
                                                  ->where(function ($s) use ($currentProductId) { $s->where('product_id', $currentProductId)->orWhere('sendproduct_id', $currentProductId); });
                                            })
                                            ->where('accepted', 0)
                                            ->exists();
                                        $radioId = 'offer-' . $currentProductId . '-' . $myProduct->id;
                                    @endphp
                                    <label class="tf-pick {{ $isInvolvedInSwap ? 'is-disabled' : '' }}" for="{{ $radioId }}">
                                        <input type="radio" name="sendproduct_id" id="{{ $radioId }}" value="{{ $myProduct->id }}"
                                               {{ $isInvolvedInSwap ? 'disabled' : '' }} required>
                                        <img src="{{ $myImg }}" alt="">
                                        <span class="tf-pick__name">
                                            {{ $myProduct->name }}
                                            @if ($isInvolvedInSwap)
                                                <small>Već ponuđeno ovom korisniku</small>
                                            @endif
                                        </span>
                                        <i class='bx bx-check tf-pick__check'></i>
                                    </label>
                                @empty
                                    <div class="tf-offer__empty">
                                        <p>Nemaš oglas koji možeš da ponudiš.</p>
                                        <a href="/products.create" class="tf-link"><i class='bx bx-plus'></i> Postavi oglas</a>
                                    </div>
                                @endforelse

                                @if ($listproducts && $listproducts->count())
                                    <button class="tf-btn tf-btn--sun tf-btn--block" type="submit">
                                        <i class="bx bx-send"></i> Pošalji ponudu
                                    </button>
                                @endif
                            </form>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </article>
