<?php

namespace Database\Seeders;

use App\Models\Booking;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BookingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Booking::factory()->count(500)->create([
            'beginDate' => now(),
        ]);
        Booking::factory()->count(500)->create([
            'endingDate' => now(),
        ]);
    }
}
