<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\MedicalReport;
use Illuminate\Http\Request;

class MedicalReportController extends Controller
{
    public function index(Appointment $appointment)
    {
        $patient = $appointment->patient;
        $report = $appointment->medical_report;

        $payload = [
            'id' => $report->id,
            'patient_name' => $patient->first_name.' '.$patient->last_name,
            'age' => $patient->age,
            'consultation_for' => $report->consultation_for,
            'medical_history' => $report->medical_history,
            'examination' => $report->examination,
            'investigations' => $report->investigations,
            'ultrasound' => $report->ultrasound,
            'diagnosis' => $report->diagnosis,
            'prescription' => $report->prescription,
            'plan' => $report->plan,
            'date' => date_format($report->created_at, 'Y-m-d')
        ];

        return response()->json($payload);
    }

    public function store(Request $request, Appointment $appointment)
    {
        $data = ['appointment_id' => $appointment->id, ...$request->only('consultation_for', 'medical_history', 'examination', 'investigations', 'ultrasound', 'diagnosis', 'prescription', 'plan')];

        $mr = MedicalReport::create($data);

        return response()->json($mr, 201);
    }
}
