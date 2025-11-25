<?php

namespace Database\Factories;

use App\Models\Control;
use App\Models\Damage;
use App\Models\Part;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class ControlDamagePartFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'control_id' => Control::query()->inRandomOrder()->first()->id,
            'damage_id' => Damage::query()->inRandomOrder()->first()->id,
            'part_id' => Part::query()->inRandomOrder()->first()->id,
        ];
    }
}
