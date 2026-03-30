<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Invoice;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InvoiceController extends Controller
{
    public function index(Appointment $appointment) {
        abort_if(! $appointment->invoice, 404);
        $invoice = $appointment->invoice->load('tests:id,name');

        return response()->json($invoice);
    }

    public function store(Request $request) {
        $validated_data = $request->validate([
            'appointment_id' => ['required'],
            'additional_services' => ['nullable'], 
            'consultation_fee' => ['required']
        ]);

        $invoice = Invoice::create($validated_data);

        $invoice->tests()->attach($request->input('medical_tests'));

        return response()->json($invoice->load('tests:id,name'), 201);
    }

    public function update(Request $request, Invoice $invoice) {
        try {
            DB::transaction(function () use ($request, $invoice) {
                $validated_data = $request->validate([
                    'appointment_id' => ['required'],
                    'additional_services' => ['nullable'], 
                    'consultation_fee' => ['nullable']
                ]);

                $invoice->update($validated_data);

                $invoice->tests()->sync($request->input('medical_tests'));

                return response()->noContent();
            });
        } catch(Exception $e) {
            return response()->json('Invoice Update Transaction Fail - '.$e->getMessage(), 500);
        }
    }
}
