<?php

namespace Database\Factories;

use App\Models\Reservation;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Control>
 */
class ControlFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'dateTime' => fake()->dateTime(),
            'kilometer' => fake()->randomFloat(0, 10, 5000),
            'observation' => fake()->text(),
            'sign_user' => fake()->name(),
            'sign_driver' => fake()->name(),
            'reservation_id' => Reservation::query()->inRandomOrder()->first()->id,
            'user_id' => User::query()->inRandomOrder()->first()->id,
        ];
    }
}
