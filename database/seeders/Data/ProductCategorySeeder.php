<?php

namespace Database\Seeders\Data;

use App\Models\ProductCategory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $productTypes = [
            ['name' => 'Merchandise'],
            ['name' => 'Oleh-oleh'],
        ];

        foreach ($productTypes as $type) {
            ProductCategory::firstOrCreate(['name' => $type['name']]);
        }
    }
}
