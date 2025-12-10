<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DriverReservationVehicles extends Model
{
    /** @use HasFactory<\Database\Factories\AgencyFactory> */
    use HasFactory;

    protected $fillable = [
        'driver_id',
        'reservation_id',
        'vehicle_id',
    ];

    protected $hidden = [
        'driver_id',
        'reservation_id',
        'vehicle_id',
        'updated_at',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'updated_at',
            'created_at',
        ];
    }

    public function driver(): BelongsTo
    {
        return $this->belongsTo(Driver::class);
    }

    public function reservation(): BelongsTo
    {
        return $this->belongsTo(Reservation::class);
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }
}
