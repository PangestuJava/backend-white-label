<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('event_transactions', function (Blueprint $table) {
            $table->string('guest_token')->nullable()->after('user_id')->index();
        });

        Schema::table('participants', function (Blueprint $table) {
            $table->string('guest_token')->nullable()->after('user_id')->index();
        });
    }

    public function down(): void
    {
        Schema::table('event_transactions', function (Blueprint $table) {
            $table->dropColumn('guest_token');
        });

        Schema::table('participants', function (Blueprint $table) {
            $table->dropColumn('guest_token');
        });
    }
};
