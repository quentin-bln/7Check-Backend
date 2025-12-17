<?php

namespace App\Http\Controllers\v1;

use App\Models\DriverBookingVehicles;
use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DriverBookingVehiclesController extends Controller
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

        $driverReservationVehicles = DriverBookingVehicles::with([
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


    public function countDailyBooking(Request $request)
    {
        $user = $request->user();
        if (!$user || !$user->agency_id) {
            return response()->json(['error' => 'User is not linked to an agency.'], 403);
        }

        $agencyId = $user->agency_id;
        $userId = $user->id;

        $now = Carbon::now();
        $today = $now->toDateString();

        $noon = Carbon::today()->setTime(12, 0, 0);
        $isMorning = $now->lt($noon);
        $operator = $isMorning ? '<' : '>=';
        $currentPeriod = $isMorning ? 'am' : 'pm';

        $statusIdToPrepare = 1;
        $statusIdToWithdraw = 3;

        $countToPrepare = Booking::query()
            ->where('beginAgency_id', $agencyId)
            ->whereDate('beginDate', $today)
            ->whereTime('beginDate', $operator, '12:00:00')
            ->whereHas('driver_booking_vehicles.vehicle', function ($q) use ($statusIdToPrepare) {
                $q->where('status_id', $statusIdToPrepare);
            })

            ->whereHas('controls', function ($q) use ($userId) {
                $q->where('user_id', $userId);
            })
            ->count();

        $countToWithdraw = Booking::query()
            ->where('endingAgency_id', $agencyId)
            ->whereDate('endingDate', $today)
            ->whereTime('endingDate', $operator, '12:00:00')

            ->whereHas('driver_booking_vehicles.vehicle', function ($q) use ($statusIdToWithdraw) {
                $q->where('status_id', $statusIdToWithdraw);
            })

            ->whereHas('controls', function ($q) use ($userId) {
                $q->where('user_id', $userId);
            })
            ->count();

        return response()->json([
            'period' => $currentPeriod,
            'vehicle_to_prepare' => $countToPrepare,
            'vehicle_to_withdraw' => $countToWithdraw,
        ]);
    }

    public function listDailyVehicleToWithdraw(Request $request)
    {
        $user = $request->user();
        if (!$user || !$user->agency_id) return response()->json(['error' => 'No agency.'], 403);

        $now = Carbon::now();
        $operator = ($now->hour < 12) ? '<' : '>=';
        $relevantStatusIds = [1, 2, 3];

        $list = Booking::with([
            'driver_booking_vehicles.vehicle.variant',
            'driver_booking_vehicles.driver'
        ])
            ->where('beginAgency_id', $user->agency_id)
            ->whereDate('beginDate', $now->toDateString())
            ->whereTime('beginDate', $operator, '12:00:00')
            ->whereHas('driver_booking_vehicles.vehicle', function ($q) use ($relevantStatusIds) {
                $q->whereIn('status_id', $relevantStatusIds);
            })
            ->orderBy('beginDate', 'asc')
            ->get();

        $list->each(function ($booking) {
            $booking->driver_booking_vehicles?->vehicle?->makeVisible('status_id');
        });

        return response()->json([
            'period' => ($now->hour < 12) ? 'am' : 'pm',
            'vehicles' => $list,
        ]);
    }

    public function listDailyVehicleToReturn(Request $request)
    {
        $user = $request->user();
        $relevantStatusIds = [3, 4];

        $list = Booking::with(['driver_booking_vehicles.vehicle.variant', 'driver_booking_vehicles.driver'])
            ->where('endingAgency_id', $user->agency_id)
            ->whereDate('endingDate', Carbon::now()->toDateString())
            ->whereHas('driver_booking_vehicles.vehicle', function ($q) use ($relevantStatusIds) {
                $q->whereIn('status_id', $relevantStatusIds);
            })
            ->orderBy('endingDate', 'asc')
            ->get();

        $list->each(function ($booking) {
            $booking->driver_booking_vehicles?->vehicle?->makeVisible('status_id');
        });

        return response()->json(['returns' => $list]);
    }
}
