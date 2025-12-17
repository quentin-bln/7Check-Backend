<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Booking extends Model
{
    /** @use HasFactory<\Database\Factories\BookingFactory> */
    use HasFactory;

    protected $fillable = [
        'beginDate',
        'endingDate',
        'variant_id',
        'beginAgency_id',
        'endingAgency_id',
        'passenger_count',
        'isDone',
    ];

    protected $hidden = [
        'updated_at',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'beginDate' => 'datetime:Y-m-d\TH:i:s',
            'endingDate' => 'datetime:Y-m-d\TH:i:s',
            'isDone' => 'integer',
        ];
    }

    public function variant(): BelongsTo
    {
        return $this->belongsTo(Variant::class);
    }

    public function beginAgency(): BelongsTo
    {
        return $this->belongsTo(Agency::class, 'beginAgency_id');
    }

    public function endingAgency(): BelongsTo
    {
        return $this->belongsTo(Agency::class, 'endingAgency_id');
    }

    public function controls(): HasMany
    {
        return $this->hasMany(Control::class);
    }


    public function driver_booking_vehicles(): HasOne
    {
        return $this->hasOne(DriverBookingVehicles::class);
    }

    public function controls()
    {
        return $this->hasMany(Control::class);
    }
}
