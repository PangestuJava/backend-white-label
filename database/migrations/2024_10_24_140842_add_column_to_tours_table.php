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
        Schema::table('tours', function (Blueprint $table) {
            $table->text('merchant')->nullable()->after('brand_id');
            $table->text('client_key')->nullable()->after('merchant');
            $table->text('server_key')->nullable()->after('client_key');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tours', function (Blueprint $table) {
            $table->dropColumn('merchant');
            $table->dropColumn('client_key');
            $table->dropColumn('server_key');
        });
    }
};
