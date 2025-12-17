<?php

namespace App\Http\Controllers\v1;

use App\Http\Requests\StoreVehicleRequest;
use App\Http\Requests\UpdateVehicleRequest;
use App\Models\Booking;
use App\Models\Vehicle;
use Carbon\Carbon;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $vehicles = Vehicle::all();
        return response()->json($vehicles);
    }

    public function readyVehicleStatus(Request $request)
    {
        $request->validate(['vehicle_id' => 'required|integer']);

        $user = $request->user();
        $vehicleId = $request->vehicle_id;

        $hasBooking = Booking::where('beginAgency_id', $user->agency_id)
            ->whereDate('beginDate', Carbon::now()->toDateString())
            ->whereHas('driver_booking_vehicles', function ($q) use ($vehicleId) {
                $q->where('vehicle_id', $vehicleId);
            })
            ->exists();

        if (!$hasBooking) {
            if (!$hasBooking) {
                return response()->json([
                    'error' => 'Non autorisé : Aucun départ prévu pour ce véhicule dans votre agence aujourd\'hui.'
                ], 403);
            }
        }

        $vehicle = Vehicle::where('id', $vehicleId)
            ->where('status_id', 1)
            ->first();

        if ($vehicle) {
            $vehicle->status_id = 2;
            $vehicle->save();

            return response()->json(['success' => true]);
        }

        return response()->json(['error' => 'Véhicule introuvable ou déjà validé.'], 400);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreVehicleRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Vehicle $vehicle)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Vehicle $vehicle)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateVehicleRequest $request, Vehicle $vehicle)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Vehicle $vehicle)
    {
        //
    }
}
