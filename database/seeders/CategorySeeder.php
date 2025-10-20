<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create('id_ID');
        Category::query()->delete();

        $categories = ['Elektronik', 'Furniture', 'Kendaraan', 'Peralatan Kantor', 'Perlengkapan Kebersihan'];
        foreach ($categories as $cat) {
            Category::firstOrCreate(
                ['name' => $cat],
                ['description' => $faker->sentence()]
            );
        }
    }
}
