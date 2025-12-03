<?php

namespace Database\Seeders;

use App\Models\Status;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $types = ['à préparer', 'prêt à partir', 'contrôlé au retrait', 'contrôlé à la restitution'];

        foreach ($types as $type) {
            Status::create([
                'type' => $type,
            ]);
        }
    }
}
