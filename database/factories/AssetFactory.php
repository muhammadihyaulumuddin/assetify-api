<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Location;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Asset>
 */
class AssetFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $statuses = ['tersedia', 'dipinjamkan', 'perawatan', 'dihentikan'];
        $conditions = ['baru', 'baik', 'cukup', 'rusak'];

        return [
            'code' => 'AST-' . strtoupper(Str::random(5)),
            'name' => $this->faker->words(2, true),
            'description' => $this->faker->sentence(),
            'category_id' => Category::inRandomOrder()->first()->id ?? Category::factory(),
            'location_id' => Location::inRandomOrder()->first()->id ?? Location::factory(),
            'assigned_to' => null,
            'status' => $this->faker->randomElement($statuses),
            'condition' => $this->faker->randomElement($conditions),
            'purchase_date' => $this->faker->date(),
            'value' => $this->faker->numberBetween(1000000, 20000000),
            'image' => null,
        ];
    }
}
