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
        Schema::create('tours', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid');
            $table->foreignId('company_id')
                ->constrained('companies')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->foreignId('brand_id')
                ->constrained('brands')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->string('slug');
            $table->string('name');
            $table->string('contact');
            $table->text('description');
            $table->text('country');
            $table->text('city');
            $table->integer('tax')->nullable()->default(null);
            $table->integer('active_period')->nullable();
            $table->integer('booking_minimum')->nullable();
            $table->integer('day_duration')->nullable();
            $table->integer('hour_duration')->nullable();
            $table->text('url_maps')->nullable();
            $table->text('detail_meeting_point')->nullable();
            $table->boolean('is_identity')->default(false);
            $table->boolean('is_birth_date')->default(false);
            $table->boolean('is_gender')->default(false);
            $table->boolean('is_active')->default(false);
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tours');
    }
};
