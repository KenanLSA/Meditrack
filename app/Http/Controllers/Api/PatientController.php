<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePatientRequest;
use App\Http\Requests\UpdatePatientRequest;
use App\Models\Patient;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    public function index(Request $request) {

        $search = $request->input('search');

        $customers_query = Patient::query()->latest();

        if ($search && strlen($search) > 0) {
            foreach (explode(" ", $search) as $s) {
                $s = strval($s);
                $s = trim($s);
                if ($s === "") continue;
                $customers_query->orWhereLike('first_name', '%'.$s.'%')
                    ->orWhereLike('last_name', '%'.$s.'%')
                    ->orWhereLike('phone', '%'.$s.'%');
            }
        }

        $customers = $customers_query->paginate(10);

        return $customers;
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
