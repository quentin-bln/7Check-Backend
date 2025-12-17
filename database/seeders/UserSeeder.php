<?php

namespace Database\Seeders;

use App\Models\Agency;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::factory(100)->create();

        User::factory()->create([
            'lastname' => 'Dupond',
            'firstname' => 'Bob',
            'email' => 'b.dupond@seven.fr',
            'password' => 'pwsio',
            'agency_id' => Agency::query()->inRandomOrder()->first()->id,
        ]);
    }
}
