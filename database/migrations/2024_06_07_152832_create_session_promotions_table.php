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
        Schema::create('session_promotions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('session_id')
                ->constrained('sessions')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
            $table->enum('type', ['nominal', 'percent']);
            $table->decimal('value', 10, 2);
            $table->decimal('after_promo', 10, 2);
            $table->bigInteger('quota');
            $table->date('date');
            $table->date('due_date');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('session_promotions');
    }
};
