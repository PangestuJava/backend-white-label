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
        Schema::create('tour_voucher_tickets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tour_id')
                ->constrained('tours')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->foreignId('tour_voucher_id')
                ->constrained('tour_vouchers')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->foreignId('ticket_tour_id')
                ->constrained('ticket_tours')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tour_voucher_tickets');
    }
};
