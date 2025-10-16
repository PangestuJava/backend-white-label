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
        Schema::create('session_quota_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('session_id')
                ->constrained('sessions')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
            $table->integer('quota_change'); // Berisi nilai positif (penambahan) atau negatif (pengurangan)
            $table->integer('remaining_quota'); // Sisa kuota setelah perubahan
            $table->string('reason')->nullable(); // Alasan perubahan, seperti "manual adjustment" atau "new booking"
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('session_quota_histories');
    }
};
