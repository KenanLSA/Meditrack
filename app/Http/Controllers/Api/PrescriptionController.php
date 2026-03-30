<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Prescription;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PrescriptionController extends Controller
{
    public function index(Appointment $appointment) {
        $prescription = $appointment->prescription->load('tests:id,name');

        return response()->json($prescription);
    }
    
    public function store(Request $request) {
        $prescription = Prescription::create($request->only('appointment_id', 'medicines', 'diagnosis', 'doctor_notes'));
        $prescription->tests()->attach($request->input('medical_tests'));

        $appointment = Appointment::where('id', $prescription->appointment_id)->first();
        $appointment->status = 'Completed';
        $appointment->save();

        return response()->json($prescription, 201);
    }

    public function update(Request $request, Prescription $prescription) {
        try {
            DB::transaction(function () use ($request, $prescription) {
                $data = $request->only('appointment_id', 'medicines', 'diagnosis', 'doctor_notes');

                $prescription->update($data);

                $prescription->tests()->sync($request->input('medical_tests'));

                return response()->noContent();
            });
        } catch (Exception $e) {
            return response()->json('Transaction failed: ' . $e->getMessage(), 500);
        }
    }
}
