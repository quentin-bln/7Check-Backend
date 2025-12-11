<?php

namespace App\Http\Controllers\v1;

use App\Models\DriverReservationVehicles;
use App\Models\Reservation;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DriverReservationVehiclesController extends Controller
{
    public function getByWeek_isDone(Request $request)
    {
        // Filter
        $isDone = $request->input('isDone') ?? 0;
        $year = $request->input('year') ?? Carbon::now()->year;
        $week = $request->input('week') ?? Carbon::now()->week;
        $moment = $request->input('moment') ?? 'All day';

        $startDateWeek = Carbon::now()->setISODate($year, $week)->startOfWeek();
        $endDateWeek = Carbon::now()->setISODate($year, $week)->endOfWeek();

        $dateColumn = ($isDone == 1) ? 'endingDate' : 'beginDate';

        $driverReservationVehicles = DriverReservationVehicles::with([
            'driver',
            'reservation.beginAgency',
            'reservation.endingAgency',
            'vehicle.status'
        ])
            ->whereHas('reservation', function ($query) use ($isDone, $startDateWeek, $endDateWeek, $moment, $dateColumn) {

                $query->where('isDone', $isDone);

                $query->whereBetween($dateColumn, [$startDateWeek, $endDateWeek]);

                if ($moment === 'Morning') {
                    $query->whereTime($dateColumn, '<', '12:00:00');
                } elseif ($moment === 'Afternoon') {
                    $query->whereTime($dateColumn, '>=', '12:00:00');
                }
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
