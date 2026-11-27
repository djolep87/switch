<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Stanje razgovora po korisniku.
 *
 * Razgovor = jedna ponuda (offer). Kada korisnik obriše razgovor, pamtimo
 * do koje poruke je obrisan (cleared_until_id). Poruke do tog ID-ja mu se više
 * ne prikazuju, a ako stigne nova poruka razgovor se ponovo pojavljuje.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('conversation_states', function (Blueprint $table) {
            $table->id();
            $table->foreignId('offer_id')->constrained('offers')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->unsignedBigInteger('cleared_until_id')->default(0);
            $table->timestamps();

            $table->unique(['offer_id', 'user_id']);
        });

        Schema::table('messages', function (Blueprint $table) {
            $table->index(['offer_id', 'id']);
            $table->index(['receiver_id', 'is_read']);
        });

        // Prebaci stara "obrisana" stanja iz kolone deleted_by_users
        if (Schema::hasColumn('messages', 'deleted_by_users')) {
            $rows = DB::table('messages')
                ->whereNotNull('deleted_by_users')
                ->whereNotNull('offer_id')
                ->get(['id', 'offer_id', 'deleted_by_users']);

            $cleared = [];
            foreach ($rows as $row) {
                $ids = json_decode($row->deleted_by_users, true) ?: [];
                foreach ($ids as $uid) {
                    $key = $row->offer_id . ':' . (int) $uid;
                    $cleared[$key] = max($cleared[$key] ?? 0, $row->id);
                }
            }

            foreach ($cleared as $key => $maxId) {
                [$offerId, $userId] = explode(':', $key);
                if (!DB::table('users')->where('id', $userId)->exists()) {
                    continue;
                }
                DB::table('conversation_states')->updateOrInsert(
                    ['offer_id' => $offerId, 'user_id' => $userId],
                    ['cleared_until_id' => $maxId, 'created_at' => now(), 'updated_at' => now()]
                );
            }
        }
    }

    public function down(): void
    {
        Schema::table('messages', function (Blueprint $table) {
            $table->dropIndex(['offer_id', 'id']);
            $table->dropIndex(['receiver_id', 'is_read']);
        });
        Schema::dropIfExists('conversation_states');
    }
};
