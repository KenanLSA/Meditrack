<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\MedicalCertificate;
use App\Models\MedicalReport;
use App\Models\Prescription;
use Barryvdh\DomPDF\Facade\Pdf;

class ExportController extends Controller
{
    public function export_invoice(Invoice $invoice) {
        $invoice = $invoice->load('tests', 'appointment', 'appointment.patient');

        $pdf = Pdf::loadView('pdf.invoice', [
            'invoice' => $invoice
        ]);

        $pdf->setPaper('A5', 'portrait');

        return $pdf->stream('invoice-'.$invoice->appointment->reference.'.pdf');
    }

    public function export_medical_certificate(MedicalCertificate $medical_certificate) {
        $medical_certificate = $medical_certificate->load('appointment', 'appointment.patient');

        $pdf = Pdf::loadView('pdf.medical_certificate', [
            'medical_certificate' => $medical_certificate,
        ]);

        $pdf->setPaper('A5', 'portrait');

        return $pdf->stream('test.pdf');
    }

    public function prescription(Prescription $prescription) {
        $prescription = $prescription->load('appointment:id,reference,patient_id', 'appointment.patient:id,first_name,last_name,nic', 'tests');

        $pdf = Pdf::loadView('pdf.prescription', [
            'prescription' => $prescription
        ]);

        $pdf->setPaper('A5', 'portrait');

        return $pdf->stream('Prescription - '.$prescription->appointment->reference.'.pdf');
    }

    public function medical_report(MedicalReport $medical_report) {
        $medical_report = $medical_report->load('appointment:id,date,patient_id', 'appointment.patient:id,first_name,last_name,nic,age');

        $pdf = Pdf::loadView('pdf.medical_report', [
            'medical_report' => $medical_report
        ]);

        $pdf->setPaper('A4', 'portrait');

        return $pdf->stream('Medical Report - '.$medical_report->appointment->reference.'.pdf');
    }
}
