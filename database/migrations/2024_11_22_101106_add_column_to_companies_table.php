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
            $table->foreignId('company_account_id')
                ->nullable()->after('uuid')
                ->constrained('users')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->foreignId('fee_event_id')
                ->nullable()->after('user_id')
                ->constrained('fees')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->string('bank_name')->nullable()->after('slug');
            $table->string('bank_account_number')->nullable()->after('bank_name');
            $table->string('bank_book')->nullable()->after('image');
            $table->string('nib')->nullable()->after('bank_book');
            $table->string('business_license')->nullable()->after('nib');
            $table->string('npwp')->nullable()->after('business_license');
            $table->string('deed_of_establishment')->nullable()->after('npwp');
            $table->boolean('is_active')->default(0)->after('deed_of_establishment');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->dropColumn([
                'company_account_id',
                'fee_event_id',
                'bank_name',
                'bank_account_number',
                'bank_book',
                'nib',
                'business_license',
                'npwp',
                'deed_of_establishment',
                'is_active',
            ]);
        });
    }
};
