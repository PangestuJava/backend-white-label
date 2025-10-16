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
        DB::statement("DROP VIEW IF EXISTS articles_with_author");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::statement("
            CREATE VIEW articles_with_author AS
            SELECT
                a.id AS article_id,
                a.title,
                a.slug,
                a.excerpt,
                a.image,
                a.created_at,
                ud.image AS profile,
                CONCAT_WS(' ', ud.first_name, ud.middle_name, ud.last_name) AS author_name
            FROM articles a
            LEFT JOIN users u ON a.author_id = u.id
            LEFT JOIN user_details ud ON u.id = ud.user_id
        ");
    }
};
