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
        Schema::table('events', function (Blueprint $table) {
            $table->string('country_code')->nullable()->after('description');

            $table->dropColumn('image');
            $table->dropColumn('terms');
            $table->dropColumn('pg_type');
            $table->dropColumn('merchant');
            $table->dropColumn('client_key');
            $table->dropColumn('server_key');
            $table->dropColumn('secret');
            $table->dropColumn('token');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn('country_code');

            $table->string('image')->nullable();
            $table->string('terms')->nullable();
            $table->string('pg_type')->nullable();
            $table->string('merchant')->nullable();
            $table->string('client_key')->nullable();
            $table->string('server_key')->nullable();
            $table->string('secret')->nullable();
            $table->string('token')->nullable();
        });
    }
};
