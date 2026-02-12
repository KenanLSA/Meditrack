<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LocationRequest;
use App\Http\Requests\MedicalTestRequest;
use App\Models\Location;
use App\Models\MedicalTest;
use Illuminate\Http\Request;

class MasterDataController extends Controller
{
    public function medical_tests_index(Request $request) {
        $filter = $request->input('filter_by');

        $query = MedicalTest::query()->orderBy('name');

        if ($filter && $filter !== "All") {
            $query->where('applicable_to', $filter)->orWhere('applicable_to', 'Both');
        }

        $tests = $query->get();

        return response()->json($tests);
    }

    public function medical_tests_store(MedicalTestRequest $request) {
        $data = $request->validated();
        MedicalTest::create($data);

        return response()->json($data, 201);
    }

    public function location_index() {
        $locations = Location::orderBy('name')->get();

        return response()->json($locations);
    }

    public function location_store(LocationRequest $request) {
        $data = $request->validated();
        Location::create($data);

        return response()->json($data, 201);
    }
}
