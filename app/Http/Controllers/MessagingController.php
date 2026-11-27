<?php

namespace App\Http\Controllers;

use App\Models\ConversationState;
use App\Models\Message;
use App\Models\Offer;
use App\Models\User;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Poruke između učesnika jedne razmene.
 *
 * Razgovor = jedna ponuda (offer). Učesnici su onaj ko je poslao ponudu
 * (offers.user_id) i onaj kome je poslata (offers.acceptor).
 */
class MessagingController extends Controller
{
    /** Statusi ponude u kojima je dozvoljeno slanje poruka */
    const ACTIVE_STATUSES = [1, 3];

    const STATUS_LABELS = [
        0 => 'Ponuda čeka odgovor',
        1 => 'Ponuda prihvaćena',
        2 => 'Ponuda odbijena',
        3 => 'Razmena završena',
        4 => 'Razmena otkazana',
    ];

    const PAGE_SIZE = 50;

    public function __construct()
    {
        $this->middleware('auth');
    }

    /* ------------------------------------------------------------------
     |  Stranice
     * ------------------------------------------------------------------ */

    /** Lista razgovora */
    public function index()
    {
        return $this->renderInbox(null);
    }

    /** Lista razgovora sa otvorenim razgovorom (stari URL /messages/{userId}/{offerId}) */
    public function show(Request $request, $id, $offerId = null)
    {
        if (!$offerId) {
            return redirect()->route('messages.index');
        }

        $offer = $this->participantOffer($offerId);

        // Kanonski URL: prvi parametar je uvek ID druge osobe
        $otherId = $this->otherUserId($offer);
        if ((int) $id !== $otherId) {
            return redirect()->route('messages.show', [$otherId, $offer->id]);
        }

        return $this->renderInbox($offer);
    }

    /* ------------------------------------------------------------------
     |  JSON API
     * ------------------------------------------------------------------ */

    /** Sve konverzacije trenutnog korisnika (za osvežavanje liste) */
    public function conversations()
    {
        $conversations = $this->buildConversations(Auth::id());

        return response()->json([
            'conversations' => $conversations,
            'unread_total'  => Auth::user()->unreadConversationsCount(),
        ]);
    }

    /** Broj razgovora sa nepročitanim porukama (za header) */
    public function unreadCount()
    {
        return response()->json(['unread_total' => Auth::user()->unreadConversationsCount()]);
    }

    /**
     * Poruke jednog razgovora.
     *  ?after=ID   – samo nove poruke posle ID-ja (osvežavanje)
     *  ?before=ID  – starije poruke pre ID-ja (učitavanje istorije)
     *  ?seen=1     – označi dolazne poruke kao pročitane
     */
    public function messages(Request $request, $offerId)
    {
        $offer = $this->participantOffer($offerId);
        $userId = Auth::id();

        $query = $this->visibleMessages($offer->id, $userId);

        if ($request->filled('after')) {
            $items = $query->where('id', '>', (int) $request->input('after'))
                ->orderBy('id')
                ->limit(200)
                ->get();
            $hasMore = null;
        } else {
            if ($request->filled('before')) {
                $query->where('id', '<', (int) $request->input('before'));
            }
            $items = $query->orderByDesc('id')->limit(self::PAGE_SIZE + 1)->get();
            $hasMore = $items->count() > self::PAGE_SIZE;
            $items = $items->take(self::PAGE_SIZE)->reverse()->values();
        }

        if ($request->boolean('seen')) {
            $this->markIncomingRead($offer->id, $userId);
        }

        return response()->json([
            'messages'         => $items->map(function ($m) use ($userId) {
                return $this->presentMessage($m, $userId);
            })->values(),
            'has_more'         => $hasMore,
            'other_read_until' => $this->otherReadUntil($offer->id, $userId),
            'can_send'         => $this->canSend($offer),
            'status'           => self::STATUS_LABELS[$offer->accepted] ?? '',
        ]);
    }

    /** Slanje poruke */
    public function send(Request $request, $offerId)
    {
        $offer = $this->participantOffer($offerId);

        $data = $request->validate([
            'body'      => 'required|string|max:2000',
            'client_id' => 'nullable|string|max:64',
        ], [
            'body.required' => 'Poruka ne može biti prazna.',
            'body.max'      => 'Poruka može imati najviše 2000 karaktera.',
        ]);

        $body = trim(str_replace(["\r\n", "\r"], "\n", $data['body']));
        if ($body === '') {
            return response()->json(['message' => 'Poruka ne može biti prazna.'], 422);
        }

        if (!$this->canSend($offer)) {
            return response()->json([
                'message' => 'Poruke možeš da šalješ samo dok je razmena aktivna.',
            ], 403);
        }

        $message = Message::create([
            'sender_id'   => Auth::id(),
            'receiver_id' => $this->otherUserId($offer),
            'offer_id'    => $offer->id,
            'message'     => $body,
            'is_read'     => false,
        ]);

        // Pošiljalac je video sve što je stiglo pre njegove poruke
        $this->markIncomingRead($offer->id, Auth::id());

        \App\Support\Notify::message($offer, Auth::user(), User::find($message->receiver_id), $body);

        return response()->json([
            'message'   => $this->presentMessage($message, Auth::id()),
            'client_id' => $data['client_id'] ?? null,
        ], 201);
    }

    /** Označi razgovor kao pročitan */
    public function markRead($offerId)
    {
        $offer = $this->participantOffer($offerId);
        $this->markIncomingRead($offer->id, Auth::id());

        return response()->json(['unread_total' => Auth::user()->unreadConversationsCount()]);
    }

    /**
     * Obriši razgovor za sebe. Druga strana i dalje vidi poruke.
     * Kada obe strane obrišu, poruke se trajno brišu iz baze.
     */
    public function destroy($offerId)
    {
        $offer = $this->participantOffer($offerId);
        $userId = Auth::id();

        $lastId = (int) Message::where('offer_id', $offer->id)->max('id');

        DB::transaction(function () use ($offer, $userId, $lastId) {
            $this->markIncomingRead($offer->id, $userId);

            ConversationState::updateOrCreate(
                ['offer_id' => $offer->id, 'user_id' => $userId],
                ['cleared_until_id' => $lastId]
            );

            $otherCleared = (int) ConversationState::where('offer_id', $offer->id)
                ->where('user_id', $this->otherUserId($offer))
                ->value('cleared_until_id');

            $purgeUntil = min($lastId, $otherCleared);
            if ($purgeUntil > 0) {
                Message::where('offer_id', $offer->id)->where('id', '<=', $purgeUntil)->delete();
            }
        });

        return response()->json(['ok' => true]);
    }

    /* ------------------------------------------------------------------
     |  Pomoćne funkcije
     * ------------------------------------------------------------------ */

    private function renderInbox(?Offer $active)
    {
        $userId = Auth::id();
        $wishlists = Wishlist::where('user_id', $userId)->withCount('products')->get();
        $conversations = $this->buildConversations($userId);

        $activeConversation = null;
        if ($active) {
            $activeConversation = collect($conversations)->firstWhere('offer_id', $active->id)
                ?: $this->presentConversation($active, User::find($this->otherUserId($active)), null, 0, $userId);
        }

        return view('messages.index', [
            'wishlists'          => $wishlists,
            'conversations'      => $conversations,
            'activeConversation' => $activeConversation,
        ]);
    }

    /** Ponuda u kojoj trenutni korisnik učestvuje, inače 404 */
    private function participantOffer($offerId): Offer
    {
        $offer = Offer::with(['product', 'sendproduct'])->find((int) $offerId);
        $userId = Auth::id();

        if (!$offer || ((int) $offer->user_id !== $userId && (int) $offer->acceptor !== $userId)) {
            abort(404);
        }

        return $offer;
    }

    private function otherUserId(Offer $offer): int
    {
        return (int) $offer->user_id === Auth::id() ? (int) $offer->acceptor : (int) $offer->user_id;
    }

    private function canSend(Offer $offer): bool
    {
        return in_array((int) $offer->accepted, self::ACTIVE_STATUSES, true);
    }

    private function clearedUntil($offerId, $userId): int
    {
        return (int) ConversationState::where('offer_id', $offerId)
            ->where('user_id', $userId)
            ->value('cleared_until_id');
    }

    private function visibleMessages($offerId, $userId)
    {
        return Message::where('offer_id', $offerId)
            ->where('id', '>', $this->clearedUntil($offerId, $userId));
    }

    private function markIncomingRead($offerId, $userId): void
    {
        $updated = Message::where('offer_id', $offerId)
            ->where('receiver_id', $userId)
            ->where('is_read', false)
            ->update(['is_read' => true, 'read_at' => now()]);

        // Obaveštenje o porukama iz ovog razgovora više nije novo
        $user = Auth::user();
        if ($user && (int) $user->id === (int) $userId) {
            $user->unreadNotifications()
                ->where('type', \App\Notifications\NewMessageNotification::class)
                ->get()
                ->filter(function ($n) use ($offerId) { return (int) ($n->data['offer_id'] ?? 0) === (int) $offerId; })
                ->each(function ($n) { $n->markAsRead(); });
        }
    }

    /** Najveći ID moje poruke koju je druga strana pročitala */
    private function otherReadUntil($offerId, $userId): int
    {
        return (int) Message::where('offer_id', $offerId)
            ->where('sender_id', $userId)
            ->where('is_read', true)
            ->max('id');
    }

    private function presentMessage(Message $m, $userId): array
    {
        return [
            'id'      => $m->id,
            'body'    => $m->message,
            'mine'    => (int) $m->sender_id === (int) $userId,
            'at'      => $m->created_at->toIso8601String(),
            'read'    => (bool) $m->is_read,
        ];
    }

    private function productSummary($product): ?array
    {
        if (!$product) {
            return null;
        }
        $images = $product->images ? array_filter(array_map('trim', explode(',', $product->images))) : [];

        return [
            'id'    => $product->id,
            'name'  => $product->name,
            'image' => $images ? '/storage/Product_images/' . reset($images) : null,
            'url'   => route('products.show', $product->id),
        ];
    }

    private function presentConversation(Offer $offer, ?User $other, ?Message $last, int $unread, $userId): array
    {
        $iAmOfferer = (int) $offer->user_id === (int) $userId;
        // Ponuđač nudi sendproduct za product druge strane
        $mine = $iAmOfferer ? $offer->sendproduct : $offer->product;
        $theirs = $iAmOfferer ? $offer->product : $offer->sendproduct;

        $name = $other ? ($other->firstName ?: 'Korisnik') : 'Obrisan korisnik';

        return [
            'offer_id' => $offer->id,
            'url'      => $other ? route('messages.show', [$other->id, $offer->id]) : null,
            'other'    => [
                'id'      => $other ? $other->id : null,
                'name'    => $name,
                'initial' => mb_strtoupper(mb_substr($name, 0, 1)),
                'city'    => $other ? $other->city : null,
                'phone'   => $other && $this->canSend($offer) ? $other->phone : null,
            ],
            'mine'     => $this->productSummary($mine),
            'theirs'   => $this->productSummary($theirs),
            'last'     => $last ? [
                'id'   => $last->id,
                'body' => Str::limit(preg_replace('/\s+/', ' ', $last->message), 90),
                'mine' => (int) $last->sender_id === (int) $userId,
                'read' => (bool) $last->is_read,
                'at'   => $last->created_at->toIso8601String(),
            ] : null,
            'unread'   => $unread,
            'can_send' => $this->canSend($offer),
            'status'   => self::STATUS_LABELS[$offer->accepted] ?? '',
            'sort_at'  => ($last ? $last->created_at : $offer->updated_at)->toIso8601String(),
        ];
    }

    /** Lista razgovora — fiksan broj upita bez obzira na broj razgovora */
    private function buildConversations($userId): array
    {
        $offers = Offer::with(['product', 'sendproduct'])
            ->where(function ($q) use ($userId) {
                $q->where('user_id', $userId)->orWhere('acceptor', $userId);
            })
            ->where(function ($q) {
                $q->whereIn('accepted', self::ACTIVE_STATUSES)
                  ->orWhereExists(function ($sub) {
                      $sub->select(DB::raw(1))->from('messages')->whereColumn('messages.offer_id', 'offers.id');
                  });
            })
            ->get();

        if ($offers->isEmpty()) {
            return [];
        }

        $offerIds = $offers->pluck('id');

        $lastIds = Message::whereIn('offer_id', $offerIds)
            ->groupBy('offer_id')
            ->selectRaw('MAX(id) as last_id')
            ->pluck('last_id');
        $lastMessages = Message::whereIn('id', $lastIds)->get()->keyBy('offer_id');

        $unread = Message::whereIn('offer_id', $offerIds)
            ->where('receiver_id', $userId)
            ->where('is_read', false)
            ->groupBy('offer_id')
            ->selectRaw('offer_id, COUNT(*) as c')
            ->pluck('c', 'offer_id');

        $cleared = ConversationState::where('user_id', $userId)
            ->whereIn('offer_id', $offerIds)
            ->pluck('cleared_until_id', 'offer_id');

        $otherIds = $offers->map(function ($o) use ($userId) {
            return (int) $o->user_id === (int) $userId ? $o->acceptor : $o->user_id;
        })->unique();
        $users = User::whereIn('id', $otherIds)->get()->keyBy('id');

        $result = [];
        foreach ($offers as $offer) {
            $last = $lastMessages->get($offer->id);
            $clearedId = (int) ($cleared[$offer->id] ?? 0);

            // Obrisan razgovor ostaje skriven dok ne stigne nova poruka
            if ($clearedId > 0 && (!$last || $last->id <= $clearedId)) {
                continue;
            }

            $otherId = (int) $offer->user_id === (int) $userId ? $offer->acceptor : $offer->user_id;
            $result[] = $this->presentConversation(
                $offer,
                $users->get($otherId),
                $last,
                (int) ($unread[$offer->id] ?? 0),
                $userId
            );
        }

        usort($result, function ($a, $b) {
            return strcmp($b['sort_at'], $a['sort_at']);
        });

        return $result;
    }
}
