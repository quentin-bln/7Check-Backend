<?php

namespace Database\Factories;

use App\Models\Agency;
use App\Models\User;
use App\Models\Variant;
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
        $beginDate = fake()->dateTime();
        $endingDate = fake()->dateTimeBetween($beginDate, $beginDate->format('Y-m-d').' +30 days');

        return [
            'beginDate' => $beginDate,
            'endingDate' => $endingDate,
            'variant_id' => Variant::query()->inRandomOrder()->first()->id,
            'beginAgency_id' => Agency::query()->inRandomOrder()->first()->id,
            'endingAgency_id' => Agency::query()->inRandomOrder()->first()->id,
            'passenger_count' => rand(1, 5),
            'isDone' => fake()->boolean(),
            'user_id' => User::query()->inRandomOrder()->first()->id,
        ];
    }
}
