<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Invoice;
use App\Models\MedicalReport;
use App\Models\Patient;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function stats() {
        $patient = Patient::all()->count();
        $invoice = Invoice::all()->count();
        $appointment = Appointment::all()->count();
        $report = MedicalReport::all()->count();

        return response()->json([
            'no_of_patients' => $patient,
            'no_of_invoices' => $invoice,
            'no_of_appointments' => $appointment,
            'no_of_medical_reports' => $report,
        ], 200);
    }

    public function latest_appointments() {
        $appointments = Appointment::map(Appointment::query());
        $SLICE_LENGTH = 4;

        $appointments = array_slice($appointments->collect()->toArray(), 0, $SLICE_LENGTH);

        return response()->json($appointments, 200);
    }
}
