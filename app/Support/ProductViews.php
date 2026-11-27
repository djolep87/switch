<?php

namespace App\Support;

use App\Models\Product;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Brojanje pregleda oglasa.
 *
 * Pravila:
 *  - svaki korisnik se računa samo jednom po oglasu (ponovna otvaranja se ne broje);
 *  - vlasnik oglasa se ne računa;
 *  - gost se prepoznaje po kolačiću, a ako ga browser ne čuva, po IP adresi
 *    u poslednja 24 sata;
 *  - kada se gost kasnije prijavi, njegov raniji pregled se prebacuje na nalog
 *    i ne broji se ponovo;
 *  - botovi i "prefetch" zahtevi se ne broje.
 */
class ProductViews
{
    const COOKIE = 'tf_vid';
    const COOKIE_MINUTES = 60 * 24 * 365 * 2;

    /** Zabeleži pregled; vraća true ako je pregled nov i uračunat */
    public static function record(Product $product, Request $request): bool
    {
        if (self::isBot($request) || self::isPrefetch($request)) {
            return false;
        }

        $user = Auth::user();
        if ($user && (int) $user->id === (int) $product->user_id) {
            return false; // vlasnik
        }

        $guestId = self::guestId($request);
        $ipHash = sha1((string) $request->ip() . '|' . config('app.key'));

        if ($user) {
            $visitor = 'u:' . $user->id;

            // Već gledao kao gost pre prijave: prebaci pregled na nalog, ne broji ponovo
            $asGuest = DB::table('product_views')
                ->where('product_id', $product->id)
                ->where('visitor', 'g:' . $guestId)
                ->first();
            if ($asGuest) {
                $alreadyAsUser = DB::table('product_views')->where('product_id', $product->id)->where('visitor', $visitor)->exists();
                if (!$alreadyAsUser) {
                    DB::table('product_views')->where('id', $asGuest->id)->update(['visitor' => $visitor, 'user_id' => $user->id]);
                }
                return false;
            }
        } else {
            $visitor = 'g:' . $guestId;

            // Rezerva za browsere bez kolačića: isti IP u poslednja 24h
            if (!$request->cookies->has(self::COOKIE)) {
                $recent = DB::table('product_views')
                    ->where('product_id', $product->id)
                    ->where('ip_hash', $ipHash)
                    ->whereNull('user_id')
                    ->where('created_at', '>=', now()->subDay())
                    ->exists();
                if ($recent) {
                    return false;
                }
            }
        }

        try {
            $inserted = DB::table('product_views')->insertOrIgnore([
                'product_id' => $product->id,
                'user_id' => $user ? $user->id : null,
                'visitor' => $visitor,
                'ip_hash' => $ipHash,
                'created_at' => now(),
            ]);
        } catch (QueryException $e) {
            return false;
        }

        if ($inserted > 0) {
            Product::where('id', $product->id)->increment('views');
            $product->views = (int) $product->views + 1;
            return true;
        }

        return false;
    }

    /** Trajni anonimni ID posetioca (kolačić) */
    private static function guestId(Request $request): string
    {
        $id = (string) $request->cookie(self::COOKIE);
        if (!preg_match('/^[a-f0-9-]{36}$/', $id)) {
            $id = (string) Str::uuid();
        }
        // Osveži kolačić (i postavi ga prvi put)
        Cookie::queue(self::COOKIE, $id, self::COOKIE_MINUTES, null, null, null, true, false, 'Lax');

        return $id;
    }

    private static function isBot(Request $request): bool
    {
        $ua = (string) $request->userAgent();

        return $ua === '' || (bool) preg_match('/bot|crawl|spider|slurp|facebookexternalhit|embedly|preview|whatsapp|telegram|curl|wget|python-requests|httpclient|monitor/i', $ua);
    }

    private static function isPrefetch(Request $request): bool
    {
        $purpose = strtolower((string) ($request->header('Sec-Purpose') ?: $request->header('Purpose') ?: $request->header('X-Moz')));

        return strpos($purpose, 'prefetch') !== false || strpos($purpose, 'prerender') !== false;
    }
}
