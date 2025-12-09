<?php

namespace Database\Seeders;

use App\Models\Driver;
use App\Models\DriverReservationVehicles;
use App\Models\Reservation;
use App\Models\Vehicle;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DriverReservationVehiclesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        for ($i = 1; $i <= 1000; $i++) {
            DriverReservationVehicles::create([
                'driver_id' => Driver::query()->inRandomOrder()->first()->id,
                'reservation_id' => $i,
                'vehicle_id' => Vehicle::query()->inRandomOrder()->first()->id,
            ]);
        }

    }
}
