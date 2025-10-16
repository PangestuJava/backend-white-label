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
        Schema::table('ticket_tours', function (Blueprint $table) {
            $table->decimal('dp', 10, 2)->after('price_foreigner');
            DB::statement("ALTER TABLE ticket_tours CHANGE quota_default quota_domestic INT(11) NOT NULL");
            $table->integer('quota_foreigner')->after('quota_domestic');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ticket_tours', function (Blueprint $table) {
            $table->dropColumn('dp');
            DB::statement("ALTER TABLE ticket_tours CHANGE quota_domestic quota_default INT(11) NOT NULL");
            $table->dropColumn('quota_foreigner');
        });
    }
};
