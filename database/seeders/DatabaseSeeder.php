<?php

namespace Database\Seeders;

use App\Models\Reservation;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            AgencySeeder::class,
            VariantSeeder::class,
            StatusSeeder::class,
            DamageSeeder::class,
            PartSeeder::class,

            UserSeeder::class,
            DriverSeeder::class,
            VehicleSeeder::class,
            ReservationSeeder::class,
            ControlSeeder::class,

            DriverReservationVehiclesSeeder::class,
            ControlDamagePartSeeder::class,
        ]);
    }
}
