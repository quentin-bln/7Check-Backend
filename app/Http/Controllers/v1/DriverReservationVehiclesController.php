<?php

namespace App\Http\Controllers\v1;

use App\Models\DriverReservationVehicles;
use App\Models\Reservation;
use Illuminate\Http\Request;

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

    public function countDailyReservation(Request $request)
    {
        $agencyId = $request->user()->agency_id;
        $today = now()->toDateString();

        $statusIdToPrepare = 1;
        $statusIdToWithdraw = 3;

        if (!$agencyId) {
            return response()->json(['error' => 'User is not linked to an agency.'], 403);
        }

        $ToPrepare = Reservation::where('beginAgency_id', $agencyId)
            ->whereDate('beginDate', $today)
            ->whereHas('driver_reservation_vehicles.vehicle', function ($query) use ($statusIdToPrepare) {
                $query->where('status_id', $statusIdToPrepare);
            })
            ->count();

        $ToWithdraw = Reservation::where('endingAgency_id', $agencyId)
            ->whereDate('endingDate', $today)
            ->whereHas('driver_reservation_vehicles.vehicle', function ($query) use ($statusIdToWithdraw) {
                $query->where('status_id', $statusIdToWithdraw);
            })
            ->count();

        return response()->json([
            'vehicle_to_prepare' => $ToPrepare,
            'vehicle_to_withdraw' => $ToWithdraw,
            ]);



    }


}
