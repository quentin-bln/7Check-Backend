<?php

namespace Database\Seeders;

use App\Models\ControlDamagePart;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ControlDamagePartSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ControlDamagePart::factory(500)->create();
    }
}
