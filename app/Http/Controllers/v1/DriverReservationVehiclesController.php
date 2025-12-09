<?php

namespace App\Http\Controllers\v1;

use App\Models\DriverReservationVehicles;

class DriverReservationVehiclesController extends Controller
{
    public function driverReservationVehiclesWithReservationVehicle($ReservationIsDone)
    {
        $driverReservationVehicles = DriverReservationVehicles::with('driver', 'reservation.beginAgency', 'reservation.endingAgency', 'vehicle.status')
            ->whereHas('reservation', function ($query) use ($ReservationIsDone) {
                $query->where('isDone', $ReservationIsDone);
            })
            ->get();

        return response()->json($driverReservationVehicles);
    }
}
