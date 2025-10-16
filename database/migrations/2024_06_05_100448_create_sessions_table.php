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
        Schema::create('sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('classes_id')
                ->constrained('classes')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->string('name');
            $table->text('description');
            $table->integer('quota');
            $table->decimal('price', 10, 2);
            $table->time('time');
            $table->time('due_time');
            $table->date('date');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sessions');
    }
};
