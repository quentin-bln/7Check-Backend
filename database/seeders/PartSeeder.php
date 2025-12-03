<?php

namespace Database\Seeders;

use App\Models\Part;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PartSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $parts = [
            'Aile AV G.',
            'Aile AR G.',
            'Aile AV D.',
            'Aile AR D.',
            'Calandre',
            'Pare-brise',
            'Phare AV D.',
            'Phare AV G.',
            'Phare AR D.',
            'Phare AR G.',
            'Siège pass.',
            'Siège cond.',
            'Tableau de bord',
            'Porte AV G.',
            'Porte AV D.',
            'Pare-choc',
            'Rétroviseur G',
            'Rétroviseur D',
            'Toit',
            'Coffre'
        ];

        foreach ($parts as $part) {
            Part::create([
                'type' => $part,
            ]);
        }
    }
}
