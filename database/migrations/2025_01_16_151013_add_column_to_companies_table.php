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
            $table->enum('pg_type', ['purwantara', 'midtrans'])->default('purwantara')->after('slug');
            $table->text('merchant')->nullable()->after('pg_type');
            $table->text('client_key')->nullable()->after('merchant');
            $table->text('server_key')->nullable()->after('client_key');
            $table->text('secret')->nullable()->after('server_key');
            $table->text('token')->nullable()->after('secret');
            $table->unsignedBigInteger('business_type_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->dropColumn('pg_type');
            $table->dropColumn('merchant');
            $table->dropColumn('client_key');
            $table->dropColumn('server_key');
            $table->dropColumn('secret');
            $table->dropColumn('token');
            $table->unsignedBigInteger('business_type_id')->nullable(false)->change();
        });
    }
};
