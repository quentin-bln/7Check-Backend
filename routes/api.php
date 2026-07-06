<?php

use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\v1\ControlController;
use App\Http\Controllers\v1\DamageController;
use App\Http\Controllers\v1\DriverBookingVehiclesController;
use App\Http\Controllers\v1\PartController;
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
        Route::resource('booking', DriverBookingVehiclesController::class)->except(['show']);
        Route::get('booking/filter', [DriverBookingVehiclesController::class, 'getByWeek_isDone']);
        Route::get('booking/day', [DriverBookingVehiclesController::class, 'countDailyBooking']);
        Route::get('booking/withdraw', [DriverBookingVehiclesController::class, 'listDailyVehicleToWithdraw']);
        Route::get('/control/vehicle/{id}', [ControlController::class, 'getControlsByVehicle']);
        Route::get('booking/return', [DriverBookingVehiclesController::class, 'listDailyVehicleToReturn']);
        Route::post('/vehicle/ready', [VehicleController::class, 'readyVehicleStatus']);
        Route::post('/control', [ControlController::class, 'store']);
        Route::get('/parts',    [PartController::class, 'index']);
        Route::get('/damages',  [DamageController::class, 'index']);

    });
});
