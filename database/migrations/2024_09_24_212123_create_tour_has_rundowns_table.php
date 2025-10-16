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
        Schema::create('tour_has_rundowns', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid');
            $table->foreignId('tour_id')
                ->constrained('tours')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
            $table->integer('days');
            $table->string('name');
            $table->time('time');
            $table->time('due_time');
            $table->text('description');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tour_has_rundowns');
    }
};
