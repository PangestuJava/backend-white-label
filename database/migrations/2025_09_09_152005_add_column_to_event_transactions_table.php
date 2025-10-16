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
        Schema::table('event_transactions', function (Blueprint $table) {
            $table->foreignId('withdraw_id')
                ->nullable()
                ->after('event_voucher_id')
                ->constrained('withdraws')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('event_transactions', function (Blueprint $table) {
            $table->dropForeign(['withdraw_id']);
            $table->dropColumn('withdraw_id');
        });
    }
};
