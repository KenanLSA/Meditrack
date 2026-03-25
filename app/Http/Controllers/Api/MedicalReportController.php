<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\MedicalReportRequest;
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

    public function store(MedicalReportRequest $request, Appointment $appointment)
    {
        $data = $request->validated();
        $data['appointment_id'] = $appointment->id;

        $mr = MedicalReport::create($data);

        return response()->json($mr, 201);
    }

    public function update(MedicalReportRequest $request, MedicalReport $medical_report)
    {
        $data = $request->validated();
        $medical_report->update($data);

        return response()->noContent();
    }
}
