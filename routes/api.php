<?php

use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\v1\ControlController;
use App\Http\Controllers\v1\DriverReservationVehiclesController;
use App\Http\Controllers\v1\VehicleController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use \App\Http\Controllers\v1\UserController;

//Route::get('/user', function (Request $request) {
//    return $request->user();
//})->middleware('auth:sanctum');


Route::prefix('v1')->group(function () {
    Route::post('login', [AuthController::class, 'login']);
    Route::post('register', [AuthController::class, 'register']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::resource('user', UserController::class);
        Route::resource('control', ControlController::class);
        Route::resource('vehicle', VehicleController::class);
        Route::resource('driverReservationVehicles', DriverReservationVehiclesController::class)->except(['show']);
        Route::get('driverReservationVehicles/reservationIsDone/{reservationIsDone}', [DriverReservationVehiclesController::class, 'driverReservationVehiclesWithReservationVehicle']);
        Route::get('driverReservationVehicles/countDailyReservation', [DriverReservationVehiclesController::class, 'countDailyReservation']);
        Route::get('driverReservationVehicles/listDailyToPrepare', [DriverReservationVehiclesController::class, 'listDailyToPrepare']);
    });
});
