<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class EventFactory extends Factory
{
    public function definition()
    {
        $start = $this->faker->dateTimeBetween('now', '+1 month');
        $end = $this->faker->dateTimeBetween($start, $start->format('Y-m-d H:i:s') . ' +3 days');
        
        return [
            'title' => $this->faker->sentence(4),
            'description' => $this->faker->paragraph(3),
            'location' => $this->faker->city . ', ' . $this->faker->country,
            'start_at' => $start,
            'end_at' => $end,
            'capacity' => $this->faker->numberBetween(10, 500),
            'status' => $this->faker->randomElement(['draft', 'published', 'cancelled']),
        ];
    }
}