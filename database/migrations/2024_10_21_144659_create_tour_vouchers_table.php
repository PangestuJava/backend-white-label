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
        Schema::create('tour_vouchers', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid');
            $table->foreignId('tour_id')
                ->constrained('tours')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
            $table->string('name');
            $table->enum('type', ['nominal', 'percent']);
            $table->string('code');
            $table->bigInteger('value');
            $table->bigInteger('quota');
            $table->date('date');
            $table->date('due_date');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tour_vouchers');
    }
};
