<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ConsultationRequest;
use App\Models\Appointment;
use App\Models\Consultation;
use App\Models\MedicalReport;
use Barryvdh\DomPDF\Facade\Pdf;
use Exception;
use Illuminate\Support\Facades\DB;

class ConsultationController extends Controller
{
    public function index(Appointment $appointment) {
        $consultation = $appointment->consultation;

        abort_if(
            boolean: !$consultation,
            code: 404, 
            message: "Consultation for appointment $appointment->reference not found"
        );

        return response()->json($consultation, 200);
    }

    public function get_all_for_patient(int $patient_id) {
        $appointments = Appointment::where('patient_id', $patient_id)->get();

        $consultations = [];

        foreach($appointments as $apt) {
            $consultation = $apt->consultation;

            if ($consultation) {
                array_push($consultations, [
                    'appointment_id' => $apt->id,
                    'appointment_reference' => $apt->reference,
                    'consultation_id' => $consultation->id,
                ]);
            }
        }

        return response()->json($consultations, 200);
    }

    public function store(ConsultationRequest $request) {
        try {
            DB::transaction(function () use ($request) {
                $validated_data = $request->validated();
                $consultation = Consultation::create($validated_data);

                $appointment = Appointment::query()->findOrFail($consultation->appointment_id);

                $appointment->update([
                    'status' => 'Progress'
                ]);

                return response()->json($consultation, 201);
            });
        } catch (Exception $e) {
            return response()->json(
                    ['message' => 'transaction failed' . $e->getMessage()], 
                    500
            );
        }
    }

    public function update(ConsultationRequest $request, Consultation $consultation) {
        $validated_data = $request->validated();

        $consultation->update($validated_data);
        
        return response()->noContent();
    }

    public function export_to_pdf(Consultation $consultation)
    {
        $consultation = $consultation->load('appointment');

        $pdf = Pdf::loadView('pdf.consultation', [
            'consultation' => $consultation
        ]);

        $pdf->setPaper('A4', 'portrait');

        return $pdf->stream('consultation.pdf');
    }
}
