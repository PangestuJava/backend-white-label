<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('ticket_tour_has_quotas', function (Blueprint $table) {
            DB::statement("ALTER TABLE ticket_tour_has_quotas CHANGE quota quota_domestic INT(11) NOT NULL");
            $table->integer('quota_foreigner')->after('quota_domestic');
            $table->decimal('price_domestic', 10, 2)->after('quota_foreigner');
            $table->decimal('price_foreigner', 10, 2)->after('price_domestic');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ticket_tour_has_quotas', function (Blueprint $table) {
            DB::statement("ALTER TABLE ticket_tour_has_quotas CHANGE quota_domestic quota INT(11) NOT NULL");
            $table->dropColumn('quota_foreigner');
            $table->dropColumn('price_domestic');
            $table->dropColumn('price_foreigner');
        });
    }
};
