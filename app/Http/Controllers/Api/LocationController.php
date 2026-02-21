<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LocationRequest;
use App\Models\Location;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    public function index() {
        $locations = Location::orderBy('name')->get();

        return response()->json($locations);
    }

    public function store(LocationRequest $request) {
        $data = $request->validated();
        Location::create($data);

        return response()->json($data, 201);
    }

    public function update(LocationRequest $request, Location $location) {
        $data = $request->validated();
        $location->update($data);

        return response()->noContent();
    }

    public function deactivate(Location $location) {
        $location->delete();

        return response()->noContent();
    }
}