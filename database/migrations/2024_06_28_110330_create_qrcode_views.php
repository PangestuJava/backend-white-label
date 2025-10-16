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
        DB::statement("DROP VIEW IF EXISTS qrcode_views");

        DB::statement("
            CREATE VIEW qrcode_views AS
            SELECT
                et.uuid AS event_transaction_uuid,
                t.status AS transaction_status,
                e.name AS event_name,
                c.name AS class_name,
                s.name AS session_name,
                s.time AS session_time,
                s.due_time AS session_due_time,
                s.date AS session_date,
                p.code AS participant_code,
                p.fullName AS participant_fullName,
                p.email AS participant_email,
                p.phone AS participant_phone
            FROM event_transactions et
            LEFT JOIN transactions t ON et.id = t.event_transaction_id
            LEFT JOIN participants p ON et.id = p.event_transaction_id
            LEFT JOIN events e ON et.event_id = e.id
            LEFT JOIN classes c ON p.class_id = c.id
            LEFT JOIN sessions s ON p.session_id = s.id;
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("DROP VIEW IF EXISTS qrcode_views");
    }
};
