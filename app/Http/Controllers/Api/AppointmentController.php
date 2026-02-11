<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Patient;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AppointmentController extends Controller
{
    public function index() {
        $appointments = Appointment::latest()->get();

        return Inertia::render('appointments/Appointments', ['appointments' => $appointments]);
    }

    public function store(Request $request) {
        $data = $request->validate([
            'date' => ['required'],
            'start_time' => ['required'],
            'end_time' => ['required']
        ]);

        Appointment
        ::create($data);

        return redirect('/appointments');
    }
}
