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
        Schema::table('companies', function (Blueprint $table) {
            $table->string('pic_country_code', 2)->nullable()->after('pic');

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
        Schema::table('companies', function (Blueprint $table) {
            $table->dropColumn('pic_country_code');

            $table->string('pg_type')->after('is_fee_by_ticket');
            $table->string('merchant')->nullable()->after('pg_type');
            $table->string('client_key')->nullable()->after('merchant');
            $table->string('server_key')->nullable()->after('client_key');
            $table->string('secret')->nullable()->after('server_key');
            $table->string('token')->nullable()->after('secret');
        });
    }
};
