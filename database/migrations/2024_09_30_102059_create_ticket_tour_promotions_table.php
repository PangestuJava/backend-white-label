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
        Schema::create('ticket_tour_promotions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tour_id')
                ->constrained('tours')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
            $table->foreignId('ticket_tour_id')
                ->constrained('ticket_tours')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
            $table->enum('type', ['nominal', 'percent']);
            $table->decimal('value', 10, 2);
            $table->decimal('price_before_promo_domestic', 10, 2);
            $table->decimal('price_before_promo_foreigner', 10, 2);
            $table->decimal('price_after_promo_domestic', 10, 2);
            $table->decimal('price_after_promo_foreigner', 10, 2);
            $table->integer('quota');
            $table->date('date');
            $table->date('due_date');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ticket_tour_promotions');
    }
};
