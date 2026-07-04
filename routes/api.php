<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::prefix('v1')->group(function () {

    Route::post('register', [\App\Http\Controllers\API\AuthController::class, 'register'])->name('register');
    Route::post('login', [\App\Http\Controllers\API\AuthController::class, 'login'])->name('login');

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('booking/mobile',[\App\Http\Controllers\API\v1\BookingController::class, 'indexMobile'])->name('booking.indexMobile');
        Route::get('booking/desk',[\App\Http\Controllers\API\v1\BookingController::class, 'indexDesk'])->name('booking.indexDesk');
        Route::get('booking/{booking}/desk',[\App\Http\Controllers\API\v1\BookingController::class, 'showDesk'])->name('booking.showDesk');
        Route::get('booking/{booking}/web',[\App\Http\Controllers\API\v1\BookingController::class, 'showWeb'])->name('booking.showWeb');
        Route::get('user/drivers', [\App\Http\Controllers\API\v1\UserController::class, 'getDrivers'])->name('user.getDrivers');
        Route::get('user/{user}/getByEmail', [\App\Http\Controllers\API\v1\UserController::class, 'getUserByEmail'])->name('user.getByEmail');
        Route::apiResource('booking',\App\Http\Controllers\API\v1\BookingController::class);
        Route::apiResource('user',\App\Http\Controllers\API\v1\UserController::class);
        Route::apiResource('car',\App\Http\Controllers\API\v1\CarController::class);
        Route::apiResource('agency', \App\Http\Controllers\API\v1\AgencyController::class);
        Route::apiResource('carModel', \App\Http\Controllers\API\v1\CarModelController::class);
        Route::get('countModel',[\App\Http\Controllers\API\v1\ModelController::class, 'countModel'])->name('model.countModel');
        Route::apiResource('model',\App\Http\Controllers\API\v1\ModelController::class);

    });

});

if (env("APP_DEBUG")){

    Route::prefix('v1/debug')->group(function () {

        Route::post('register', [\App\Http\Controllers\API\AuthController::class, 'register']);
        Route::post('login', [\App\Http\Controllers\API\AuthController::class, 'login']);


    });

}
