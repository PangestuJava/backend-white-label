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
        Schema::table('companies', function (Blueprint $table) {
            $table->enum('is_approve', ['waiting', 'not approve', 'approve'])->default('waiting')->after('postal_code');
            $table->text('reason')->nullable()->after('is_approve');
            $table->string('image')->nullable()->after('reason');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->dropColumn('is_approve');
            $table->dropColumn('reason');
            $table->dropColumn('image');
        });
    }
};
