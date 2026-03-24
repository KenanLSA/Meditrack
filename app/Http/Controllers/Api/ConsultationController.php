<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ConsultationRequest;
use App\Models\Appointment;
use App\Models\Consultation;
use Barryvdh\DomPDF\Facade\Pdf;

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

    public function store(ConsultationRequest $request) {
        $validated_data = $request->validated();

        $consultation = Consultation::create($validated_data);

        return response()->json($consultation, 201);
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
