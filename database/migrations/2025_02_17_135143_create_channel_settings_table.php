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
        Schema::create('channel_settings', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->enum('payment_type', ['credit_card', 'bank_transfer', 'qr', 'e_wallet']);
            $table->string('name');
            $table->enum('value_type', ['nominal', 'percent'])->default('nominal');
            $table->decimal('real_value', 10, 2);
            $table->decimal('value', 10, 2);
            $table->json('payment_config')->nullable();
            $table->string('image');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('channel_settings');
    }
};
