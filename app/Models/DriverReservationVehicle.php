<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DriverReservationVehicle extends Model
{
    /** @use HasFactory<\Database\Factories\AgencyFactory> */
    use HasFactory;

    protected $fillable = [
        'driver_id',
        'reservation_id',
        'vehicle_id',
    ];

    protected $hidden = [
        //
    ];

    protected function casts(): array
    {
        return [
            //
        ];
    }

    public function drivers(): BelongsTo
    {
        return $this->belongsTo(Driver::class);
    }

    public function reservations(): BelongsTo
    {
        return $this->belongsTo(Reservation::class);
    }

    public function vehicles(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }
}
