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
        Schema::table('companies', function (Blueprint $table) {
            DB::statement("ALTER TABLE companies CHANGE is_approve approval ENUM('waiting','not approve','approve') DEFAULT 'waiting' NOT NULL");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            DB::statement("ALTER TABLE companies CHANGE approval is_approve ENUM('waiting','not approve','approve') DEFAULT 'waiting' NOT NULL");
        });
    }
};
