<?php

use App\Http\Controllers\Api\PatientController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('/v1/patients')
    ->controller(PatientController::class)
    ->group(function () {
        Route::get('/', 'index');
        Route::post('/store', 'store');
        Route::delete('/{patient}/delete', 'destroy');
        Route::patch('/{patient}/update', 'update');
    }
);