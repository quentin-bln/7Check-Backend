<?php

namespace Database\Seeders;

use App\Models\Driver;
use App\Models\DriverBookingVehicles;
use App\Models\Booking;
use App\Models\Vehicle;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DriverBookingVehiclesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        for ($i = 1; $i <= 1000; $i++) {
            DriverBookingVehicles::create([
                'driver_id' => Driver::query()->inRandomOrder()->first()->id,
                'booking_id' => $i,
                'vehicle_id' => Vehicle::query()->inRandomOrder()->first()->id,
            ]);
        }

    }
}
