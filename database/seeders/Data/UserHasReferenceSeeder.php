<?php

namespace Database\Seeders\Data;

use App\Models\UserDetail;
use Faker\Factory as Faker;
use App\Models\TopicReference;
use App\Models\UserHasReference;
use Illuminate\Database\Seeder;

class UserHasReferenceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();

        $userDetailIds = UserDetail::where('id', '>', 1)->pluck('id')->toArray();
        $topicReferenceIds = TopicReference::pluck('id')->toArray();

        foreach ($userDetailIds as $userDetailId) {
            UserHasReference::firstOrCreate([
                'user_detail_id' => $userDetailId,
            ], [
                'topic_reference_id' => $faker->randomElement($topicReferenceIds),
            ]);
        }
    }
}
