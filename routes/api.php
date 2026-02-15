<?php

use App\Http\Controllers\Api\AppointmentController;
use App\Http\Controllers\Api\MasterDataController;
use App\Http\Controllers\Api\PatientController;
use App\Http\Controllers\Api\UserManagementController;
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

        Route::get('/{patient}/attachments', 'get_attachments');
        Route::get('/{patient}/attachments/{attachment}/download', 'download_attachment');
        Route::post('/{patient}/attachments/upload', 'add_attachment');
    }
);

Route::prefix('/v1/master-data')
    ->controller(MasterDataController::class)
    ->group(function () {

        Route::prefix('/medical-tests')->group(function () {
            Route::get('/', 'medical_tests_index');
            Route::post('/store', 'medical_tests_store');
        });

        Route::prefix('/locations')->group(function () {
            Route::get('/', 'location_index');
            Route::post('/store', 'location_store');
        });
        
    }
);

Route::prefix('/v1/users')
    ->controller(UserManagementController::class)
    ->group(function () {
        Route::get('/', 'index');
        Route::post('/register', 'store');
        Route::delete('/{user}/delete', 'destroy');
    }
);

Route::prefix('/v1/appointments')
    ->controller(AppointmentController::class)
    ->name('appointments.')
    ->group(function () {
        Route::get('/', 'index');
        Route::post('/store', 'store');
    }
);