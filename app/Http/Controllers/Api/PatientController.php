<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePatientRequest;
use App\Http\Requests\UpdatePatientRequest;
use App\Models\Patient;

class PatientController extends Controller
{
    public function index() {
        $customers = Patient::latest()->orderByDesc('id')->orderByDesc('created_at')->get();

        return response()->json($customers);
    }

    public function store(StorePatientRequest $request) {

        $data = $request->validated();
        $data['reference'] = Patient::generate_reference();

        Patient::create($data);

        return response()->json($data, 201);
    }

    public function update(UpdatePatientRequest $request, Patient $patient) {
        $data = $request->validated();
        $patient->update($data);

        return response()->noContent();
    }

    public function destroy(Patient $patient) {
        $patient->delete();
        
        return response()->noContent(204);
    }
}
