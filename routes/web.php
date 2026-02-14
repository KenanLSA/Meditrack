<?php

use App\Http\Controllers\AppointmentPageController;
use App\Http\Controllers\MasterDataPageController;
use App\Http\Controllers\PatientPageController;
use App\Http\Controllers\UserManagementPageController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Laravel\Fortify\Features;

Route::get('/', function () {
    return redirect('/patients');
})->name('home');

Route::get('dashboard', function () {
    return Inertia::render('Dashboard');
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
    ->controller(MasterDataPageController::class)
    ->group(function () {
        Route::get('/', 'index');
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
    }
);

require __DIR__.'/settings.php';
