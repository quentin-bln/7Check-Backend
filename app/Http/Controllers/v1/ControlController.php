<?php

namespace App\Http\Controllers\v1;

use App\Http\Requests\StoreControlRequest;
use App\Http\Requests\UpdateControlRequest;
use App\Models\Control;

class ControlController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $controls = Control::all();
        return response()->json($controls);
    }

    public function getControlsByVehicle($vehicleId)
    {
        $controls = Control::whereHas('booking.driver_booking_vehicles', function ($query) use ($vehicleId) {
            $query->where('vehicle_id', $vehicleId);
        })
            ->orderBy('dateTime', 'desc')
            ->get();

        return response()->json($controls);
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
    public function store(StoreControlRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Control $control)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Control $control)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateControlRequest $request, Control $control)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Control $control)
    {
        //
    }
}
