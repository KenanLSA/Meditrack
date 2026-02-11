<?php

use App\Http\Controllers\AppointmentPageController;
use App\Http\Controllers\CustomerPageController;
use App\Http\Controllers\PatientPageController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Laravel\Fortify\Features;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canRegister' => Features::enabled(Features::registration()),
    ]);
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
    ->prefix('/appointments')
    ->controller(AppointmentPageController::class)
    ->group(function () {
        Route::get('/', 'index');
    }
);

require __DIR__.'/settings.php';
