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
        Schema::table('ticket_tours', function (Blueprint $table) {
            $table->integer('dp')->change();
            $table->boolean('is_active')->default(true)->after('description');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ticket_tours', function (Blueprint $table) {
            $table->dropColumn('dp', 10, 2)->change();
            $table->dropColumn('is_active');
        });
    }
};
