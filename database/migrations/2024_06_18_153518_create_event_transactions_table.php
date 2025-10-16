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
        Schema::create('event_transactions', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('event_id')
                ->constrained('events')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->foreignId('event_voucher_id')
                ->nullable()
                ->constrained('event_vouchers')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->string('voucher_name')->nullable();
            $table->string('code_booking', 30)->unique();
            $table->decimal('total_before_promo', 10, 2)->default(0);
            $table->decimal('total_after_promo', 10, 2)->nullable();
            $table->decimal('total_price', 10, 2)->default(0);
            $table->decimal('total_voucher', 10, 2)->default(0);
            $table->decimal('total_tax', 10, 2)->default(0);
            $table->decimal('total_fee', 10, 2)->default(0);
            $table->decimal('total_real_pg', 10, 2)->default(0);
            $table->decimal('total_pg', 10, 2)->default(0);
            $table->decimal('total', 10, 2)->default(0);
            $table->integer('is_free')->default(false);
            $table->boolean('is_voucher')->default(false);
            $table->boolean('is_mdr_customer')->default(false);
            $table->boolean('is_checkout')->default(false);
            $table->boolean('is_group')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('event_transactions');
    }
};
