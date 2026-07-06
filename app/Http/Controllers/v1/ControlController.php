<?php

namespace App\Http\Controllers\v1;

use App\Http\Requests\StoreControlRequest;
use App\Http\Requests\UpdateControlRequest;
use App\Models\Control;
use App\Models\ControlDamagePart;
use Illuminate\Http\Request;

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
    public function store(Request $request)
    {
        $validated = $request->validate([
            'booking_id'   => 'required|integer|exists:bookings,id',
            'kilometer'    => 'required|string',
            'observation'  => 'nullable|string',
            'sign_user'    => 'required|string',   // base64
            'sign_driver'  => 'required|string',   // base64
            'damages'      => 'nullable|array',
            'damages.*.part_id'   => 'required|integer|exists:parts,id',
            'damages.*.damage_id' => 'required|integer|exists:damages,id',
        ]);

        $control = Control::create([
            'dateTime'    => now(),
            'kilometer'   => $validated['kilometer'],
            'observation' => $validated['observation'] ?? '',
            'sign_user'   => $validated['sign_user'],
            'sign_driver' => $validated['sign_driver'],
            'booking_id'  => $validated['booking_id'],
            'user_id'     => $request->user()->id,
        ]);

        if (!empty($validated['damages'])) {
            foreach ($validated['damages'] as $dmg) {
                ControlDamagePart::create([
                    'control_id' => $control->id,
                    'part_id'    => $dmg['part_id'],
                    'damage_id'  => $dmg['damage_id'],
                ]);
            }
        }

        return response()->json($control->load('control_damage_parts'), 201);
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
