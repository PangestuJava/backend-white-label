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
        Schema::table('participants', function (Blueprint $table) {
            $table->foreignId('channel_setting_id')
                ->nullable()
                ->after('guest_token')
                ->constrained('channel_settings')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('participants', function (Blueprint $table) {
            $table->dropColumn('pg_fee');
            $table->dropColumn('real_pg_fee');
            $table->dropColumn('channel_setting_id');
            $table->dropForeign(['channel_setting_id']);
            $table->dropColumn('is_mdr_customer');
        });
    }
};
