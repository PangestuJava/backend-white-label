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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('event_transaction_id')
                ->nullable()
                ->constrained('event_transactions')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
            $table->enum('type', ['paypal', 'payment-gateway']);
            $table->enum('status', ['paid', 'unpaid', 'expired']);
            $table->string('transaction_number');
            $table->decimal('total_price', 10, 2);
            $table->string('token')->nullable();
            $table->string('channel')->nullable();
            $table->text('billing_notes');
            $table->text('url');
            $table->dateTime('billing_date');
            $table->dateTime('billing_due_date');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
