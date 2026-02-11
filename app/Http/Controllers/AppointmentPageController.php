<?php

namespace App\Http\Controllers;

use Inertia\Inertia;

class AppointmentPageController extends Controller
{
    public function index() {
        return Inertia::render('appointments/Appointments');
    }
}
