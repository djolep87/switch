<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Jedinstveni pregledi oglasa: jedan red po oglasu i posetiocu.
 * visitor = "u:{id}" za prijavljenog korisnika, "g:{uuid}" za gosta (kolačić).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_views', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->string('visitor', 64);
            $table->char('ip_hash', 40)->nullable();
            $table->timestamp('created_at')->nullable();

            $table->unique(['product_id', 'visitor']);
            $table->index(['product_id', 'ip_hash', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_views');
    }
};
