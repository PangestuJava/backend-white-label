<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement("
            CREATE OR REPLACE VIEW transaction_views AS
            SELECT
                t.id AS transaction_id,
                e.company_id,
                c.name AS company_name,
                t.source_type,
                t.channel,
                t.withdraw_id,
                t.total_price,
                CASE
                    WHEN t.id IS NULL THEN NULL -- Jika transaksi tidak ada, fee_value akan NULL
                    ELSE et.total_fee
                END AS fee_event,
                CASE
                    WHEN t.id IS NULL THEN NULL -- Jika transaksi tidak ada, fee_value akan NULL
                    ELSE et.total_pg
                END AS pg_fee,
                CASE
                    WHEN t.id IS NULL THEN NULL -- Jika transaksi tidak ada, fee_value akan NULL
                    ELSE et.total_real_pg
                END AS real_pg_fee,
                CASE
                    WHEN t.id IS NULL THEN NULL
                    ELSE (et.total_pg - et.total_real_pg) -- Tambahkan selisih pg_fee
                END AS pg_fee_gap,
                CASE
                    WHEN t.id IS NULL THEN NULL -- Jika transaksi tidak ada, total_price_after_fee juga NULL
                    ELSE (t.total_price - COALESCE(et.total_fee, 0) - COALESCE(et.total_pg, 0))
                END AS total_price_after_fee,
                et.is_mdr_customer,
                t.is_withdraw,
                t.paid_at,
                t.created_at
            FROM
                companies c
            LEFT JOIN
                events e ON c.id = e.company_id
            LEFT JOIN
                event_transactions et ON e.id = et.event_id
            LEFT JOIN
                transactions t ON et.id = t.event_transaction_id
            LEFT JOIN
                fees f ON et.fee_id = f.id
            WHERE
                (
                    t.status = 'paid'
                    AND t.channel != 'free'
                    AND t.channel != 'null'
                    AND t.channel != 'cash'
                    AND t.type = 'payment-gateway'
                )
                OR t.id IS NULL;
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("DROP VIEW IF EXISTS transaction_views");
    }
};
