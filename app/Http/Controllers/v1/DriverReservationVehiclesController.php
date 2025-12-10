<?php

namespace App\Http\Controllers\v1;

use App\Models\DriverReservationVehicles;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DriverReservationVehiclesController extends Controller
{
    public function getByWeek_isDone(Request $request)
    {
        // Filter
        $isDone = $request->input('isDone');
        $year = $request->input('year');
        $week = $request->input('week');
        $moment = $request->input('moment');

        $startDateWeek = Carbon::now()->setISODate($year, $week)->startOfWeek();
        $endDateWeek = Carbon::now()->setISODate($year, $week)->endOfWeek();

        $driverReservationVehicles = DriverReservationVehicles::with('driver', 'reservation.beginAgency', 'reservation.endingAgency', 'vehicle.status')
            ->whereHas('reservation', function ($query) use ($isDone, $startDateWeek, $endDateWeek, $moment) {
                $query->where('isDone', $isDone);

                $query->whereBetween('', [$startDateWeek, $endDateWeek]);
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
