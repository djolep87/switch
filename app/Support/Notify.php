<?php

namespace App\Support;

use App\Notifications\NewMessageNotification;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * Bezbedno slanje obaveštenja: ako email ne uspe (npr. SMTP nije dostupan),
 * radnja korisnika ne pada, a obaveštenje na sajtu je već sačuvano.
 */
class Notify
{
    public static function send($user, $notification): void
    {
        if (!$user) {
            return;
        }

        try {
            $user->notify($notification);
        } catch (\Throwable $e) {
            Log::warning('Slanje obaveštenja nije uspelo: ' . $e->getMessage(), [
                'user_id' => $user->id ?? null,
                'notification' => get_class($notification),
            ]);
        }
    }

    /**
     * Obaveštenje o novoj poruci. Dok primalac nije pročitao prethodno obaveštenje
     * za isti razgovor, ono se samo ažurira (broj poruka i poslednja poruka).
     */
    public static function message($offer, $sender, $receiver, string $body): void
    {
        if (!$receiver) {
            return;
        }

        $preview = Str::limit(trim(preg_replace('/\s+/u', ' ', $body)), 90);

        try {
            $existing = $receiver->unreadNotifications()
                ->where('type', NewMessageNotification::class)
                ->get()
                ->first(function ($n) use ($offer) {
                    return (int) ($n->data['offer_id'] ?? 0) === (int) $offer->id;
                });

            if ($existing) {
                $data = $existing->data;
                $data['count'] = (int) ($data['count'] ?? 1) + 1;
                $data['preview'] = $preview;
                $data['actor_id'] = $sender->id;
                $data['actor_name'] = trim($sender->firstName);
                $existing->data = $data;
                $existing->created_at = now();
                $existing->save();

                return;
            }

            $receiver->notify(new NewMessageNotification($offer, $sender, $preview));
        } catch (\Throwable $e) {
            Log::warning('Obaveštenje o poruci nije sačuvano: ' . $e->getMessage());
        }
    }

    /** Označi obaveštenja o ovoj ponudi kao pročitana (korisnik je već reagovao na nju) */
    public static function readForOffer($user, $offerId): void
    {
        if (!$user || !$offerId) {
            return;
        }

        $user->unreadNotifications()->get()
            ->filter(function ($n) use ($offerId) {
                return (int) ($n->data['offer_id'] ?? 0) === (int) $offerId;
            })
            ->each(function ($n) {
                $n->markAsRead();
            });
    }
}
