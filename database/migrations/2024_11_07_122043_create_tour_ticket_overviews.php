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
        DB::statement("DROP VIEW IF EXISTS tour_ticket_overviews");

        DB::statement("
            CREATE VIEW tour_ticket_overviews AS
            SELECT
                tours.id AS tour_id,
                tours.uuid AS tour_uuid,
                tours.name AS tour_name,
                tours.contact AS tour_contact,
                tours.country AS tour_country,
                tours.city AS tour_city,
                tours.tax AS tour_tax,
                tours.active_period AS tour_active_period,
                tours.available_days AS tour_available_days,
                tours.booking_minimum AS tour_booking_minimum,
                tours.day_duration AS tour_day_duration,
                tours.hour_duration AS tour_hour_duration,

                ticket_tours.id AS ticket_tour_id,
                ticket_tours.name AS ticket_name,
                ticket_tours.type AS ticket_type,
                ticket_tours.description AS ticket_description,
                ticket_tour_has_quotas.quota_domestic AS ticket_quota_domestic,
                ticket_tour_has_quotas.price_domestic AS ticket_price_domestic,
                ticket_tour_has_quotas.quota_foreigner AS ticket_quota_foreigner,
                ticket_tour_has_quotas.price_foreigner AS ticket_price_foreigner,
                ticket_tour_has_quotas.date AS date,
                ticket_tours.min_purchase AS ticket_min_purchase,
                ticket_tours.max_purchase AS ticket_max_purchase,
                ticket_tours.is_active AS ticket_is_active,

                ticket_tour_promotions.id AS ticket_tour_promotion_id,
                ticket_tour_promotions.type AS promo_type,
                ticket_tour_promotions.value AS promo_value,

                CASE
                    WHEN ticket_tour_promotions.id IS NOT NULL THEN
                        ticket_tour_has_quotas.price_domestic
                    ELSE NULL
                END AS price_before_promo_domestic,

                CASE
                    WHEN ticket_tour_promotions.id IS NOT NULL THEN
                        ROUND(
                            CASE
                                WHEN ticket_tour_promotions.type = 'percent' THEN
                                    ticket_tour_has_quotas.price_domestic - (ticket_tour_has_quotas.price_domestic * (ticket_tour_promotions.value / 100))
                                WHEN ticket_tour_promotions.type = 'nominal' THEN
                                    ticket_tour_has_quotas.price_domestic - ticket_tour_promotions.value
                                ELSE
                                    ticket_tour_has_quotas.price_domestic
                            END, 2
                        )
                    ELSE NULL
                END AS price_after_promo_domestic,

                CASE
                    WHEN ticket_tour_promotions.id IS NOT NULL THEN
                        ticket_tour_has_quotas.price_foreigner
                    ELSE NULL
                END AS price_before_promo_foreigner,

                CASE
                    WHEN ticket_tour_promotions.id IS NOT NULL THEN
                        ROUND(
                            CASE
                                WHEN ticket_tour_promotions.type = 'percent' THEN
                                    ticket_tour_has_quotas.price_foreigner - (ticket_tour_has_quotas.price_foreigner * (ticket_tour_promotions.value / 100))
                                WHEN ticket_tour_promotions.type = 'nominal' THEN
                                    ticket_tour_has_quotas.price_foreigner - ticket_tour_promotions.value
                                ELSE
                                    ticket_tour_has_quotas.price_foreigner
                            END, 2
                        )
                    ELSE NULL
                END AS price_after_promo_foreigner,

                ticket_tour_promotions.quota AS promo_quota,
                ticket_tour_promotions.date AS promo_start_date,
                ticket_tour_promotions.due_date AS promo_end_date

            FROM tours
            LEFT JOIN ticket_tours ON tours.id = ticket_tours.tour_id
            LEFT JOIN ticket_tour_has_quotas ON ticket_tours.id = ticket_tour_has_quotas.ticket_tour_id
                AND ticket_tour_has_quotas.date >= NOW()
                AND ticket_tour_has_quotas.deleted_at IS NULL
            LEFT JOIN ticket_tour_promotions ON ticket_tours.id = ticket_tour_promotions.ticket_tour_id
                AND ticket_tour_promotions.date <= ticket_tour_has_quotas.date
                AND ticket_tour_promotions.due_date >= ticket_tour_has_quotas.date
                AND ticket_tour_promotions.deleted_at IS NULL
                AND ticket_tour_promotions.quota > 0

            WHERE tours.deleted_at IS NULL
                AND ticket_tours.is_active = 1
                AND (ticket_tour_has_quotas.quota_domestic > 0 OR ticket_tour_has_quotas.quota_foreigner > 0);
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("DROP VIEW IF EXISTS tour_ticket_overviews");
    }
};
