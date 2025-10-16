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
        Schema::table('ticket_tour_has_quotas', function (Blueprint $table) {
            $table->integer('special_quota_domestic')->nullable()->after('price_foreigner');
            $table->integer('special_quota_foreigner')->nullable()->after('special_quota_domestic');
            $table->decimal('special_price_domestic', 10, 2)->nullable()->after('special_quota_foreigner');
            $table->decimal('special_price_foreigner', 10, 2)->nullable()->after('special_price_domestic');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ticket_tour_has_quotas', function (Blueprint $table) {
            $table->dropColumn([
                'special_quota_domestic',
                'special_quota_foreigner',
                'special_price_domestic',
                'special_price_foreigner',
            ]);
        });
    }
};
