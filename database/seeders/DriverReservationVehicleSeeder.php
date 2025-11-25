<?php

namespace Database\Seeders;

use App\Models\DriverReservationVehicle;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DriverReservationVehicleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DriverReservationVehicle::factory(10)->create();
    }
}
