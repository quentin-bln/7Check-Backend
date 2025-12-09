<?php

namespace Database\Seeders;

use App\Models\Reservation;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ReservationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Reservation::factory()->count(500)->create([
            'beginDate' => now(),
        ]);
        Reservation::factory()->count(500)->create([
            'endingDate' => now(),
        ]);

//        Reservation::factory()->create([
//            'beginDate' => now(),
//            'endingDate' => fake()->date('Y-m-d'),
//            'variant_id' => 1,
//            'beginAgency_id' => 10,
//            'endingAgency_id' => 9,
//            'passenger_count' => 5,
//            'isDone' => 1,
//            'user_id' => 11,
//        ]);
//
//        Reservation::factory()->create([
//            'beginDate' => fake()->date('Y-m-d'),
//            'endingDate' => now(),
//            'variant_id' => 1,
//            'beginAgency_id' => 9,
//            'endingAgency_id' => 10,
//            'passenger_count' => 5,
//            'isDone' => 0,
//            'user_id' => 11,
//        ]);
    }
}
