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
        Schema::create('tour_transactions', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->foreignId('tour_id')
                ->constrained('tours')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->foreignId('ticket_tour_id')
                ->constrained('ticket_tours')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->foreignId('ticket_tour_promotion_id')
                ->nullable()
                ->constrained('ticket_tour_promotions')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->foreignId('tour_voucher_id')
                ->nullable()
                ->constrained('tour_vouchers')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->enum('type', ['single', 'group'])->nullable();
            $table->string('code_booking', 30)->unique();
            $table->integer('total_ticket');
            $table->decimal('total_price', 10, 2)->nullable();
            $table->decimal('total_before_promo', 10, 2)->nullable();
            $table->decimal('total_after_promo', 10, 2)->nullable();
            $table->decimal('total_tax', 10, 2)->nullable();
            $table->decimal('promo', 10, 2)->nullable();
            $table->date('date_booking');
            $table->boolean('is_voucher')->nullable()->default(false);
            $table->boolean('is_checkout')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tour_transactions');
    }
};
