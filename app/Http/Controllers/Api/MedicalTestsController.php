<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\MedicalTestRequest;
use App\Models\MedicalTest;
use Illuminate\Http\Request;

class MedicalTestsController extends Controller
{
    public function index(Request $request) {
        $filter = $request->input('filter_by');

        $query = MedicalTest::query()->orderBy('name');

        if ($filter && $filter !== "All") {
            $query->where('applicable_to', $filter)->orWhere('applicable_to', 'Both');
        }

        $tests = $query->get();

        return response()->json($tests);
    }

    public function store(MedicalTestRequest $request) {
        $data = $request->validated();
        MedicalTest::create($data);

        return response()->json($data, 201);
    }

    public function update(MedicalTestRequest $request, MedicalTest $test) {
        $data = $request->validated();
        $test->update($data);

        return response()->noContent();
    }

    public function deactivate(MedicalTest $test) {
        $test->delete();

        return response()->noContent();
    }
}
