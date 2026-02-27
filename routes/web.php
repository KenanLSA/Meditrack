<?php

use App\Http\Controllers\AppointmentPageController;
use App\Http\Controllers\LocationPageController;
use App\Http\Controllers\MedicalTestsPageController;
use App\Http\Controllers\PatientPageController;
use App\Http\Controllers\UserManagementPageController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/patients');
})->name('home');

Route::get('dashboard', function () {
    return redirect('/patients');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'verified'])
    ->prefix('/patients')
    ->controller(PatientPageController::class)
    ->group(function () {
        Route::get('/', 'index');
    }
);

Route::middleware(['auth', 'verified'])
    ->prefix('/master_data')
    ->group(function () {
        Route::get('/medical_tests', MedicalTestsPageController::class);
        Route::get('/locations', LocationPageController::class);
    }
);

Route::middleware(['auth', 'verified'])
    ->prefix('/user_management')
    ->controller(UserManagementPageController::class)
    ->group(function () {
        Route::get('/', 'index');
    }
);

Route::middleware(['auth', 'verified'])
    ->prefix('/appointments')
    ->controller(AppointmentPageController::class)
    ->group(function () {
        Route::get('/', 'index');
        Route::get('/planner', 'planner');
    }
);

require __DIR__.'/settings.php';
