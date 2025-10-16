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
        Schema::create('tour_participants', function (Blueprint $table) {
            $table->bigIncrements('id');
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
            $table->foreignId('tour_transaction_id')
                ->constrained('tour_transactions')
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
            $table->decimal('price', 10, 2)->nullable();
            $table->decimal('price_before_promo', 10, 2)->nullable();
            $table->decimal('price_after_promo', 10, 2)->nullable();
            $table->integer('tax')->nullable();
            $table->decimal('tax_value', 10, 2)->nullable();
            $table->decimal('voucher', 10, 2)->nullable();
            $table->decimal('price_voucher', 10, 2)->nullable();
            $table->string('code', 20);
            $table->string('citizenship', 255)->nullable();
            $table->string('identity', 255)->nullable();
            $table->string('full_name', 255)->nullable();
            $table->string('email', 255)->nullable();
            $table->string('phone', 255)->nullable();
            $table->string('gender', 255)->nullable();
            $table->date('birth_date')->nullable();
            $table->integer('ticket')->nullable();
            $table->date('date_booking');
            $table->boolean('is_voucher')->default(false);
            $table->boolean('is_checkout')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tour_participants');
    }
};
