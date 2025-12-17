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
        $bookingsDisponibles = Booking::doesntHave('driver_booking_vehicles')
            ->get();


        foreach ($bookingsDisponibles as $booking) {
            DriverBookingVehicles::factory()->create([
                'booking_id' => $booking->id,
            ]);
        }

    }
}
