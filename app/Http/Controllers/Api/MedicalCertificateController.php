<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\MedicalCertificateRequest;
use App\Models\Appointment;
use App\Models\MedicalCertificate;
use Illuminate\Http\Request;

class MedicalCertificateController extends Controller
{
    public function index(Appointment $appointment) 
    {
        $mc = $appointment->medical_certificate;
        $patient = $appointment->patient;

        $payload = [
            'id' => $mc->id,
            'patient_name' => $patient->first_name.' '.$patient->last_name,
            'patient_nic' => $patient->nic,
            'appointment_date' => $appointment->date,
            'diagnosis' => $mc->diagnosis,
            'recommendations' => $mc->recommendations,
            'created_at' => date_format($mc->created_at, 'Y-m-d')
        ];

        return response()->json($payload);
    }

    public function store(MedicalCertificateRequest $request, Appointment $appointment)
    {
        $data = $request->validated();
        $data['appointment_id'] = $appointment->id;

        $mc = MedicalCertificate::create($data);

        return response()->json($mc, 201);
    }

    public function update(MedicalCertificate $medical_certificate, MedicalCertificateRequest $request)
    {
        $data = $request->validated();
        $medical_certificate->update($data);

        return response()->noContent();
    }
}
