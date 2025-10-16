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
        Schema::create('withdraw_fees', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid');
            $table->foreignId('company_id')
                ->constrained('companies')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->enum('method', ['reguler', 'instan'])->default('reguler');
            $table->text('bank_account')->nullable();
            $table->text('account_name')->nullable();
            $table->text('account_number')->nullable();
            $table->decimal('fee', 11, 2);
            $table->decimal('amount', 11, 2);
            $table->enum('status', ['request', 'progress', 'success', 'failed'])->default('request');
            $table->text('notes');
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('withdraw_fees');
    }
};
