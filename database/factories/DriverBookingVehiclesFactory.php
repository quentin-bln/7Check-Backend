<?php

namespace Database\Factories;

use App\Models\Driver;
use App\Models\Booking;
use App\Models\Vehicle;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\DB;
use function Psy\debug;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class DriverBookingVehiclesFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'driver_id' => Driver::query()->inRandomOrder()->first()->id,
            'booking_id' => Booking::query()->inRandomOrder()->first()->id,
            'vehicle_id' => Vehicle::query()->inRandomOrder()->first()->id,
        ];
    }
}
