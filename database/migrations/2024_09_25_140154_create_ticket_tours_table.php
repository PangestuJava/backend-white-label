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
        Schema::create('ticket_tours', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tour_id')
                ->constrained('tours')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->enum('type', ['single', 'multiple'])->default('single')->nullable();
            $table->string('name');
            $table->integer('quota_default');
            $table->decimal('price_domestic', 10, 2);
            $table->decimal('price_foreigner', 10, 2);
            $table->integer('min_purchase');
            $table->integer('max_purchase');
            $table->text('description')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ticket_tours');
    }
};
