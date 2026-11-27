<?php

namespace App\Support;

use App\Models\Offer;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Collection;

/**
 * Pretvara sačuvano obaveštenje u ono što korisnik vidi: naslov, tekst, ikonu i link.
 * Radi i sa starim obaveštenjima (pre redizajna), pa i njihov tekst postaje ispravan.
 */
class NotificationPresenter
{
    /** Više obaveštenja odjednom, sa jednim upitom za ponude */
    public static function presentMany($notifications): array
    {
        $notifications = collect($notifications);
        $offerIds = $notifications->map(function ($n) {
            return $n->data['offer_id'] ?? null;
        })->filter()->unique()->values();

        $offers = $offerIds->isEmpty()
            ? collect()
            : Offer::with(['product', 'sendproduct'])->whereIn('id', $offerIds)->get()->keyBy('id');

        return $notifications->map(function ($n) use ($offers) {
            return self::present($n, $offers->get($n->data['offer_id'] ?? null));
        })->values()->all();
    }

    public static function present(DatabaseNotification $n, ?Offer $offer = null): array
    {
        $p = self::fromData((array) $n->data, $offer);
        $at = $n->created_at;

        return $p + [
            'id' => $n->id,
            'read' => $n->read_at !== null,
            'at' => $at ? $at->toIso8601String() : null,
            'time' => $at ? $at->copy()->locale('sr_Latn')->diffForHumans() : '',
            'open_url' => route('notifications.open', $n->id),
        ];
    }

    /** Naslov, tekst, ikona, boja i link iz podataka obaveštenja */
    public static function fromData(array $d, ?Offer $offer = null): array
    {
        $type = $d['type'] ?? '';
        $actor = self::firstName($d['actor_name'] ?? $d['sender_name'] ?? $d['acceptor_name'] ?? $d['rejector_name'] ?? null);
        $actorId = $d['actor_id'] ?? $d['sender_id'] ?? $d['acceptor_id'] ?? $d['rejector_id'] ?? null;
        $offerId = $d['offer_id'] ?? null;

        // Da li je primalac onaj ko je poslao ponudu (za stara obaveštenja zaključujemo iz tipa)
        $recipientIsOfferer = $d['recipient_is_offerer'] ?? !in_array($type, ['exchange_request'], true);

        $productName = $offer && $offer->product ? $offer->product->name : self::cleanName($d['product_name'] ?? null);
        $offerProductName = $offer && $offer->sendproduct ? $offer->sendproduct->name : self::cleanName($d['offer_product_name'] ?? null);
        $mine = $recipientIsOfferer ? $offerProductName : $productName;
        $theirs = $recipientIsOfferer ? $productName : $offerProductName;

        $who = $actor ?: 'Korisnik';
        $q = function ($name, $fallback) {
            return $name ? '„' . $name . '“' : $fallback;
        };
        $listUrl = $recipientIsOfferer ? '/sendOffers' : '/offers';
        $chatUrl = ($actorId && $offerId) ? '/messages/' . $actorId . '/' . $offerId : $listUrl;

        switch ($type) {
            case 'exchange_request':
                return [
                    'title' => 'Nova ponuda za razmenu',
                    'message' => $who . ' ti nudi ' . $q($theirs, 'svoj oglas') . ' za ' . ($mine ? 'tvoj oglas ' . $q($mine, '') : 'tvoj oglas') . '.',
                    'icon' => 'bx-transfer-alt', 'tone' => 'sun', 'url' => '/offers', 'action' => 'Pogledaj ponudu',
                ];
            case 'exchange_accepted':
                return [
                    'title' => 'Ponuda je prihvaćena',
                    'message' => $who . ' prihvata tvoju ponudu' . ($theirs ? ' za ' . $q($theirs, '') : '') . '. Javi se i dogovorite razmenu.',
                    'icon' => 'bx-check-circle', 'tone' => 'green', 'url' => $chatUrl, 'action' => 'Otvori poruke',
                ];
            case 'exchange_rejected':
                return [
                    'title' => 'Ponuda je odbijena',
                    'message' => $who . ' odbija tvoju ponudu' . ($theirs ? ' za ' . $q($theirs, '') : '') . '. Pogledaj druge oglase, sigurno ima nešto za tebe.',
                    'icon' => 'bx-x-circle', 'tone' => 'red', 'url' => '/sendOffers', 'action' => 'Pogledaj zahteve',
                ];
            case 'exchange_done':
                return [
                    'title' => 'Razmena je potvrđena',
                    'message' => $who . ' potvrđuje da je razmena' . ($theirs ? ' za ' . $q($theirs, '') : '') . ' obavljena. Potvrdi i ti i oceni korisnika.',
                    'icon' => 'bx-check-double', 'tone' => 'green', 'url' => $listUrl, 'action' => 'Potvrdi razmenu',
                ];
            case 'exchange_failed':
                return [
                    'title' => 'Razmena nije uspela',
                    'message' => $who . ' označava razmenu' . ($theirs ? ' za ' . $q($theirs, '') : '') . ' kao neuspešnu.',
                    'icon' => 'bx-error-circle', 'tone' => 'red', 'url' => $listUrl, 'action' => 'Pogledaj razmenu',
                ];
            case 'new_message':
                $count = max(1, (int) ($d['count'] ?? 1));
                return [
                    'title' => $count > 1 ? $count . ' ' . self::plural($count, 'nova poruka', 'nove poruke', 'novih poruka') . ' od ' . $who : 'Nova poruka od ' . $who,
                    'message' => $d['preview'] ?? '',
                    'icon' => 'bx-message-rounded-dots', 'tone' => 'forest', 'url' => $chatUrl, 'action' => 'Odgovori',
                ];
            case 'new_comment':
                $productId = $d['comment_product_id'] ?? null;
                return [
                    'title' => 'Novi komentar o tebi',
                    'message' => $who . ' piše: „' . ($d['preview'] ?? '') . '“',
                    'icon' => 'bx-star', 'tone' => 'sun', 'url' => $productId ? '/products.show/' . $productId : '/dashboard', 'action' => 'Pogledaj komentar',
                ];
            default:
                return [
                    'title' => $d['title'] ?? 'Obaveštenje',
                    'message' => $d['message'] ?? ($d['data'] ?? ''),
                    'icon' => 'bx-bell', 'tone' => 'muted', 'url' => self::safeUrl($d['url'] ?? null) ?: '/', 'action' => 'Otvori',
                ];
        }
    }

    /** Samo putanja na ovom sajtu (štiti od preusmeravanja na druge sajtove) */
    public static function safeUrl($url): ?string
    {
        if (!$url || !is_string($url)) {
            return null;
        }
        $parts = parse_url($url);
        $path = $parts['path'] ?? '/';
        if ($path === '' || $path[0] !== '/' || strpos($path, '//') === 0) {
            return null;
        }

        return $path . (isset($parts['query']) ? '?' . $parts['query'] : '') . (isset($parts['fragment']) ? '#' . $parts['fragment'] : '');
    }

    private static function firstName($name): ?string
    {
        $name = trim((string) $name);
        if ($name === '' || $name === 'Nepoznato') {
            return null;
        }

        return explode(' ', $name)[0];
    }

    private static function cleanName($name): ?string
    {
        $name = trim((string) $name);

        return ($name === '' || in_array($name, ['Proizvod', 'Vaš proizvod'], true)) ? null : $name;
    }

    private static function plural(int $n, string $one, string $few, string $many): string
    {
        $mod10 = $n % 10;
        $mod100 = $n % 100;
        if ($mod10 === 1 && $mod100 !== 11) {
            return $one;
        }
        if ($mod10 >= 2 && $mod10 <= 4 && ($mod100 < 12 || $mod100 > 14)) {
            return $few;
        }

        return $many;
    }
}
