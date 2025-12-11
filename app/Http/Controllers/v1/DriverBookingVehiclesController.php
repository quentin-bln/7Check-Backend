<?php

namespace App\Http\Controllers\v1;

use App\Models\DriverBookingVehicles;
use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DriverBookingVehiclesController extends Controller
{
    public function driverBookingVehiclesWithBookingVehicle($bookingIsDone)
    {
        $driverBookingVehicles = DriverBookingVehicles::with('driver', 'booking.beginAgency', 'booking.endingAgency', 'vehicle.status')
            ->whereHas('booking', function ($query) use ($bookingIsDone) {
                $query->where('isDone', $bookingIsDone);
            })
            ->get();

        return response()->json($driverBookingVehicles);
    }


    public function countDailyBooking(Request $request)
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
        $ToPrepareAM = Booking::where('beginAgency_id', $agencyId)
            ->whereDate('beginDate', $today)
            ->where('beginDate', '<', $noon) // Morning : Time before noon
            ->whereHas('driver_booking_vehicles.vehicle', $vehicleStatusQueryToPrepare)
            ->count();

        $ToPreparePM = Booking::where('beginAgency_id', $agencyId)
            ->whereDate('beginDate', $today)
            ->where('beginDate', '>=', $noon) // After-noon : Time starting from noon
            ->whereHas('driver_booking_vehicles.vehicle', $vehicleStatusQueryToPrepare)
            ->count();


        // Vehicles to withdraw morning and afternoon
        $ToWithdrawAM = Booking::where('endingAgency_id', $agencyId)
            ->whereDate('endingDate', $today)
            ->where('endingDate', '<', $noon) // Morning : Time before noon
            ->whereHas('driver_booking_vehicles.vehicle', $vehicleStatusQueryToWithdraw)
            ->count();

        $ToWithdrawPM = Booking::where('endingAgency_id', $agencyId)
            ->whereDate('endingDate', $today)
            ->where('endingDate', '>=', $noon) // After-noon : Time starting from noon
            ->whereHas('driver_booking_vehicles.vehicle', $vehicleStatusQueryToWithdraw)
            ->count();


        return response()->json([
            'to_prepare_am' => $ToPrepareAM,
            'to_prepare_pm' => $ToPreparePM,
            'to_withdraw_am' => $ToWithdrawAM,
            'to_withdraw_pm' => $ToWithdrawPM,
        ]);
    }

    public function listDailyVehicleToWithdraw(Request $request)
    {
        $user = $request->user();
        if (!$user || !$user->agency_id) {
            return response()->json(['error' => 'User is not linked to an agency.'], 403);
        }

        $agencyId = $user->agency_id;
        $today = now()->toDateString();
        $noon = $today . ' 12:00:00';

        $relevantStatusIds = [1, 2, 3];

        $statusMap = [
            1 => 'À préparer',
            2 => 'Prêt à partir',
            3 => 'Contrôlé au retrait',
        ];

        $formatbooking = function ($booking) use ($statusMap) {

            $drv = $booking->driver_booking_vehicles;

            $vehicle = $drv ? $drv->vehicle : null;
            $driver = $drv ? $drv->driver : null;
            $variant = $vehicle ? $vehicle->variant : null;

            $statusLabel = 'Inconnu';
            $statusColorCode = 0;

            if ($vehicle) {
                $statusColorCode = $vehicle->status_id;
                $statusLabel = $statusMap[$vehicle->status_id] ?? 'Autre';
            }


            $modelName = 'Véhicule non assigné';
            if ($vehicle) {
                $modelName = $variant ? $variant->type : 'Modèle inconnu';
            }

            return [
                'id' => $booking->id,
                'time' => Carbon::parse($booking->beginDate)->format('H:i'),

                'model' => $modelName,
                'license_plate' => $vehicle ? $vehicle->license_plate : '---',

                'company' => $driver ? $driver->company : 'Particulier',
                'driver_name' => $driver ? ($driver->firstname . ' ' . $driver->lastname) : 'Conducteur inconnu',

                'status_label' => $statusLabel,
                'status_id' => $statusColorCode,
            ];
        };


        $baseQuery = Booking::with([
            'driver_booking_vehicles.vehicle.variant',
            'driver_booking_vehicles.driver'
        ])
            ->where('beginAgency_id', $agencyId)
            ->whereDate('beginDate', $today)
            ->whereHas('driver_booking_vehicles.vehicle', function ($q) use ($relevantStatusIds) {
                $q->whereIn('status_id', $relevantStatusIds);
            })
            ->orderBy('beginDate', 'asc');


        $listAM = (clone $baseQuery)
            ->where('beginDate', '<', $noon)
            ->get()
            ->map($formatbooking);


        $listPM = (clone $baseQuery)
            ->where('beginDate', '>=', $noon)
            ->get()
            ->map($formatbooking);

        return response()->json([
            'vehicles_morning' => $listAM,
            'vehicles_afternoon' => $listPM,
        ]);
    }
}
