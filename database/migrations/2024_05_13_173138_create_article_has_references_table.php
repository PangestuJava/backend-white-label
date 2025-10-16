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
        Schema::create('article_has_references', function (Blueprint $table) {
            $table->id();
            $table->foreignId('article_id')
                ->constrained('articles')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
            $table->foreignId('topic_reference_id')
                ->constrained('topic_references')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->timestamps();

            // $table->primary(['article_id', 'topic_reference_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('article_has_references');
    }
};
