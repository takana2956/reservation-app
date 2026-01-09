<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Reservation>
 */
class ReservationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'date' => fake()->dateTimeBetween('now', '+1 month')->format('Y-m-d'),
            'start_time' => '10:00:00',
            'end_time'   => '12:00:00',
            
            // ユーザーと施設を紐付け
            'user_id' => \App\Models\User::factory(),
            'facility_id' => \App\Models\Facility::factory(),
        ];
    }
}
