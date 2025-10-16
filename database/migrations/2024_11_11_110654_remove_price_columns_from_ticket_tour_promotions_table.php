<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('ticket_tour_promotions', function (Blueprint $table) {
            $table->dropColumn([
                'price_before_promo_domestic',
                'price_before_promo_foreigner',
                'price_after_promo_domestic',
                'price_after_promo_foreigner'
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ticket_tour_promotions', function (Blueprint $table) {
            $table->decimal('price_before_promo_domestic', 10, 2)->nullable();
            $table->decimal('price_before_promo_foreigner', 10, 2)->nullable();
            $table->decimal('price_after_promo_domestic', 10, 2)->nullable();
            $table->decimal('price_after_promo_foreigner', 10, 2)->nullable();
        });
    }
};