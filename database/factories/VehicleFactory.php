<?php

namespace Database\Factories;

use App\Models\Agency;
use App\Models\Status;
use App\Models\Variant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Vehicle>
 */
class VehicleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $faker = \Faker\Factory::create();
        $faker->addProvider(new \Faker\Provider\FakeCar($faker));

        return [
            'brand' => $faker->vehicle,
            'variant_id' => Variant::query()->inRandomOrder()->first()->id,
            'license_plate' => fake()->unique()->bothify('??-###-??'),
            'kilometer' => fake()->numberBetween(1, 1000),
            'passenger_seat' => fake()->numberBetween(1, 5),
            'saleDate' => fake()->date(),
            'agency_id' => Agency::query()->inRandomOrder()->first()->id,
            'status_id' => Status::query()->inRandomOrder()->first()->id,
        ];
    }
}
