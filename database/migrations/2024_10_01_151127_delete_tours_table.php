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
        Schema::table('tours', function (Blueprint $table) {
            $table->dropForeign(['user_id']); // Hapus constraint foreign key

            $table->dropColumn(['is_complete', 'user_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tours', function (Blueprint $table) {
            $table->boolean('is_complete')->default(false);
            $table->unsignedBigInteger('user_id')->nullable();

            // Jika ada foreign key untuk user_id, tambahkan juga constraint foreign key
            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
        });
    }
};
