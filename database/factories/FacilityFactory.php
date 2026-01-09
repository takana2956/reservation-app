<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Facility>
 */
class FacilityFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->city() . '支店 会議室' . fake()->randomDigit(), // 例: 東京支店 会議室5
            'location' => fake()->address(),
            'capacity' => fake()->numberBetween(4, 50), // 4〜50人
            
            // カテゴリはSeeder側で紐付けるので、ここではとりあえずFactoryで作る設定にしておく
            'category_id' => \App\Models\Category::factory(),
        ];
    }
}
