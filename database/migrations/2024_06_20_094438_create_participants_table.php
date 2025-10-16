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
        Schema::create('participants', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid');
            $table->foreignId('event_id')
                ->constrained('events')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->foreignId('class_id')
                ->constrained('classes')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->foreignId('session_id')
                ->constrained('sessions')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->foreignId('session_promotion_id')
                ->nullable()
                ->constrained('session_promotions')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->foreignId('event_transaction_id')
                ->nullable()
                ->constrained('event_transactions')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->string('country_code', 2)->nullable();
            $table->string('class_name');
            $table->string('session_name');
            $table->string('voucher_name')->nullable();
            $table->string('code', 20)->unique();
            $table->string('domicile')->nullable();
            $table->string('fullName')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->decimal('price_before_promo', 10, 2)->default(0);
            $table->decimal('price_after_promo', 10, 2)->nullable();
            $table->decimal('price', 10, 2)->default(0);
            $table->decimal('voucher', 10, 2)->default(0);
            $table->decimal('tax', 10, 2)->default(0);
            $table->decimal('tax_value', 10, 2)->default(0);
            $table->decimal('fee', 10, 2)->default(0);
            $table->decimal('real_pg_fee', 10, 2)->default(0);
            $table->decimal('pg_fee', 10, 2)->default(0);
            $table->decimal('total', 10, 2)->default(0);
            $table->boolean('is_free')->default(false);
            $table->boolean('is_mdr_customer')->default(false);
            $table->boolean('is_checkout')->default(false);
            $table->boolean('is_group')->default(true);
            $table->dateTime('check_in')->nullable();
            $table->timestamp('deleted_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('participants');
    }
};
