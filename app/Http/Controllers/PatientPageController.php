<?php

namespace App\Http\Controllers;

use Inertia\Inertia;

class PatientPageController extends Controller
{
    public function index() {

        return Inertia::render('patients/Patients');
    }
}
