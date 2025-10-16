<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement("ALTER TABLE transactions ALTER COLUMN source_type SET DEFAULT 'event'");

        // 2. Memindahkan tour_transaction_id setelah event_transaction_id
        Schema::table('transactions', function (Blueprint $table) {
            // Buat kolom baru untuk menampung nilai tour_transaction_id
            $table->foreignId('new_tour_transaction_id')
                ->nullable()
                ->after('event_transaction_id') // Tempatkan setelah event_transaction_id
                ->constrained('tour_transactions')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
        });

        // 3. Menyalin data dari tour_transaction_id yang lama ke yang baru
        DB::statement("UPDATE transactions SET new_tour_transaction_id = tour_transaction_id");

        // 4. Menghapus kolom tour_transaction_id yang lama
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropForeign(['tour_transaction_id']); // Menghapus foreign key jika ada
            $table->dropColumn('tour_transaction_id');
        });

        // 5. Mengganti nama kolom new_tour_transaction_id menjadi tour_transaction_id
        Schema::table('transactions', function (Blueprint $table) {
            // Buat kolom baru dengan nama yang diinginkan
            $table->foreignId('tour_transaction_id')
                ->nullable()
                ->after('event_transaction_id') // Tempatkan setelah event_transaction_id
                ->constrained('tour_transactions')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
        });

        // 6. Menyalin data dari new_tour_transaction_id ke tour_transaction_id
        DB::statement("UPDATE transactions SET tour_transaction_id = new_tour_transaction_id");

        // 7. Menghapus kolom new_tour_transaction_id
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropForeign(['new_tour_transaction_id']);
            $table->dropColumn('new_tour_transaction_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            // Membuat kolom baru untuk tour_transaction_id
            $table->foreignId('tour_transaction_id')
                ->nullable()
                ->after('event_transaction_id') // Tempatkan setelah event_transaction_id
                ->constrained('tour_transactions')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
        });

        // 2. Menyalin data dari new_tour_transaction_id kembali ke tour_transaction_id
        DB::statement("UPDATE transactions SET tour_transaction_id = new_tour_transaction_id");

        // 3. Hapus kolom new_tour_transaction_id
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn('new_tour_transaction_id');
        });

        // 4. Hapus source_type
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn('source_type');
        });
    }
};
