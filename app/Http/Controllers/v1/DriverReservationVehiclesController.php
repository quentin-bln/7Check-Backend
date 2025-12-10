<?php

namespace App\Http\Controllers\v1;

use App\Models\DriverReservationVehicles;
use App\Models\Reservation;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DriverReservationVehiclesController extends Controller
{
    public function driverReservationVehiclesWithReservationVehicle($reservationIsDone)
    {
        $driverReservationVehicles = DriverReservationVehicles::with('driver', 'reservation.beginAgency', 'reservation.endingAgency', 'vehicle.status')
            ->whereHas('reservation', function ($query) use ($reservationIsDone) {
                $query->where('isDone', $reservationIsDone);
            })
            ->get();

        return response()->json($driverReservationVehicles);
    }


    public function countDailyReservation(Request $request)
    {
        $user = $request->user();
        if (!$user || !$user->agency_id) {
            return response()->json(['error' => 'User is not linked to an agency.'], 403);
        }

        $agencyId = $user->agency_id;
        $today = now()->toDateString();

        $noon = $today . ' 12:00:00';

        $statusIdToPrepare = 1;
        $statusIdToWithdraw = 3;

        $vehicleStatusQueryToPrepare = function ($query) use ($statusIdToPrepare) {
            $query->where('status_id', $statusIdToPrepare);
        };
        $vehicleStatusQueryToWithdraw = function ($query) use ($statusIdToWithdraw) {
            $query->where('status_id', $statusIdToWithdraw);
        };


        // Vehicles to prepare morning and afternoon
        $ToPrepareAM = Reservation::where('beginAgency_id', $agencyId)
            ->whereDate('beginDate', $today)
            ->where('beginDate', '<', $noon) // Morning : Time before noon
            ->whereHas('driver_reservation_vehicles.vehicle', $vehicleStatusQueryToPrepare)
            ->count();

        $ToPreparePM = Reservation::where('beginAgency_id', $agencyId)
            ->whereDate('beginDate', $today)
            ->where('beginDate', '>=', $noon) // After-noon : Time starting from noon
            ->whereHas('driver_reservation_vehicles.vehicle', $vehicleStatusQueryToPrepare)
            ->count();


        // Vehicles to withdraw morning and afternoon
        $ToWithdrawAM = Reservation::where('endingAgency_id', $agencyId)
            ->whereDate('endingDate', $today)
            ->where('endingDate', '<', $noon) // Morning : Time before noon
            ->whereHas('driver_reservation_vehicles.vehicle', $vehicleStatusQueryToWithdraw)
            ->count();

        $ToWithdrawPM = Reservation::where('endingAgency_id', $agencyId)
            ->whereDate('endingDate', $today)
            ->where('endingDate', '>=', $noon) // After-noon : Time starting from noon
            ->whereHas('driver_reservation_vehicles.vehicle', $vehicleStatusQueryToWithdraw)
            ->count();


        return response()->json([
            'to_prepare_am' => $ToPrepareAM,
            'to_prepare_pm' => $ToPreparePM,
            'to_withdraw_am' => $ToWithdrawAM,
            'to_withdraw_pm' => $ToWithdrawPM,
        ]);
    }




}
