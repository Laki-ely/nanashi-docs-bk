<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Event>
 */
class EventFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'author_id' => User::factory()->create()->id,
            'title' => fake()->sentence(),
            'start_at' => fake()->date(),
            'end_at' => fake()->date(),
            'repayment_at' => fake()->date(),
        ];
    }
}
