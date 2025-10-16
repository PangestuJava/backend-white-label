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
            CREATE OR REPLACE VIEW session_promotions_view AS
            SELECT
                sessions.id AS session_id,
                sessions.classes_id AS class_id,
                classes.name AS class_name,
                sessions.event_id AS event_id,
                IF(session_promotions.quota > 0
                    AND TIMESTAMP(DATE(session_promotions.date), '00:00:00') <= NOW()
                    AND TIMESTAMP(DATE(session_promotions.due_date), '23:59:59') >= NOW(), session_promotions.id, NULL) AS session_promotion_id,
                sessions.name AS name,
                sessions.description AS description,
                (SELECT sqh.remaining_quota
                FROM session_quota_histories sqh
                WHERE sqh.session_id = sessions.id
                ORDER BY sqh.created_at DESC, sqh.id DESC
                LIMIT 1) AS quota, -- Mengambil remaining_quota terbaru
                sessions.price AS price,
                sessions.time AS time,
                sessions.due_time AS due_time,
                sessions.date AS date,
                sessions.is_active AS is_active,
                sessions.created_at AS created_at,
                sessions.order,
                IF(session_promotions.quota > 0
                    AND TIMESTAMP(DATE(session_promotions.date), '00:00:00') <= NOW()
                    AND TIMESTAMP(DATE(session_promotions.due_date), '23:59:59') >= NOW(), session_promotions.type, NULL) AS promotion_type,
                IF(session_promotions.quota > 0
                    AND TIMESTAMP(DATE(session_promotions.date), '00:00:00') <= NOW()
                    AND TIMESTAMP(DATE(session_promotions.due_date), '23:59:59') >= NOW(), session_promotions.value, NULL) AS promotion_value,
                IF(session_promotions.quota > 0
                    AND TIMESTAMP(DATE(session_promotions.date), '00:00:00') <= NOW()
                    AND TIMESTAMP(DATE(session_promotions.due_date), '23:59:59') >= NOW(), session_promotions.after_promo, NULL) AS promotion_after_promo,
                IF(session_promotions.quota > 0
                    AND TIMESTAMP(DATE(session_promotions.date), '00:00:00') <= NOW()
                    AND TIMESTAMP(DATE(session_promotions.due_date), '23:59:59') >= NOW(), session_promotions.quota, NULL) AS promotion_quota,
                IF(session_promotions.quota > 0
                    AND TIMESTAMP(DATE(session_promotions.date), '00:00:00') <= NOW()
                    AND TIMESTAMP(DATE(session_promotions.due_date), '23:59:59') >= NOW(), TIMESTAMP(DATE(session_promotions.date), '00:00:00'), NULL) AS promotion_date,
                IF(session_promotions.quota > 0
                    AND TIMESTAMP(DATE(session_promotions.date), '00:00:00') <= NOW()
                    AND TIMESTAMP(DATE(session_promotions.due_date), '23:59:59') >= NOW(), TIMESTAMP(DATE(session_promotions.due_date), '23:59:59'), NULL) AS promotion_due_date
            FROM sessions
            LEFT JOIN classes
                ON sessions.classes_id = classes.id
            LEFT JOIN session_promotions
                ON sessions.id = session_promotions.session_id
                AND session_promotions.deleted_at IS NULL;
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("DROP VIEW IF EXISTS session_promotions_view");
    }
};
