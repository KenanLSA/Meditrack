<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Invoice;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function index(Appointment $appointment) {
        abort_if(! $appointment->invoice, 404);
        $invoice = $appointment->invoice->load('tests:id,name');

        return response()->json($invoice);
    }

    public function store(Request $request) {
        $invoice = Invoice::create($request->only('appointment_id', 'additional_services', 'consultation_fee'));

        $invoice = $invoice->tests()->attach($request->input('medical_tests'));

        return response()->json($invoice, 201);
    }
}
