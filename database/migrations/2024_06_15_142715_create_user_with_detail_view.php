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
    public function up()
    {
        DB::statement("DROP VIEW IF EXISTS user_with_detail");

        DB::statement("
            CREATE VIEW user_with_detail AS
            SELECT
                u.id AS user_id,
                u.email,
                u.username,
                u.is_admin,
                CONCAT_WS(' ', ud.first_name, ud.middle_name, ud.last_name) AS name,
                ud.phone,
                ud.gender,
                ud.birth_date,
                ud.country,
                ud.city,
                ud.image AS profile_image,
                up.password
            FROM users u
            JOIN user_details ud ON u.id = ud.user_id
            LEFT JOIN (
                SELECT user_id, password
                FROM user_passwords
                WHERE created_at = (
                    SELECT MAX(created_at)
                    FROM user_passwords
                    WHERE user_id = user_passwords.user_id
                )
            ) up ON u.id = up.user_id
        ");
    }

    public function down()
    {
        DB::statement("DROP VIEW IF EXISTS user_with_detail");
    }
};