<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Event;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Debt>
 */
class DebtFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(),
            'description' => fake()->sentence(),
            'borrow_at' => fake()->date(),
            'repayment_at' => fake()->date(),
            'amount' => fake()->randomNumber(),
            'landlord_id' => User::factory()->create()->id,
            'borrower_id' => User::factory()->create()->id,
            'event_id' => Event::factory()->create()->id,
        ];
    }
}
