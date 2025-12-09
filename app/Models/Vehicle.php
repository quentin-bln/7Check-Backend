<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vehicle extends Model
{
    /** @use HasFactory<\Database\Factories\VehicleFactory> */
    use HasFactory;

    protected $fillable = [
        'brand',
        'variant_id',
        'license_plate',
        'kilometer',
        'saleDate',
        'passenger_seat',
        'agency_id',
    ];

    protected $hidden = [
        'status_id',
        'updated_at',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            //
        ];
    }

    public function variant(): BelongsTo
    {
        return $this->belongsTo(Variant::class);
    }

    public function agency(): BelongsTo
    {
        return $this->belongsTo(Agency::class);
    }

    public function status(): BelongsTo
    {
        return $this->belongsTo(Status::class);
    }

    public function driver_reservation_vehicles(): HasMany
    {
        return $this->hasMany(DriverReservationVehicles::class);
    }
}
