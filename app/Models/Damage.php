<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Damage extends Model
{
    /** @use HasFactory<\Database\Factories\DamageFactory> */
    use HasFactory;

    protected $fillable = [
        'type',
    ];

    protected $hidden = [
        'updated_at',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            //
        ];
    }

    public function control_damage_parts(): HasMany
    {
        return $this->hasMany(ControlDamagePart::class);
    }
}
