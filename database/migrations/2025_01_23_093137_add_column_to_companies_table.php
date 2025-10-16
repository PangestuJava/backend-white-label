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
            $table->string('ktp')->nullable()->after('bank_book');
            $table->string('photo_of_business_premises')->nullable()->after('deed_of_establishment');
            $table->string('coordinate')->nullable()->after('photo_of_business_premises');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->dropColumn('ktp');
            $table->dropColumn('photo_of_business_premises');
            $table->dropColumn('coordinate');
        });
    }
};
