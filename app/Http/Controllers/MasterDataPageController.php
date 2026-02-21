<?php

namespace App\Http\Controllers;

use Inertia\Inertia;

class MasterDataPageController extends Controller
{
    public function index() {
        return Inertia::render('master_data/MasterData');
    }

    public function medical_tests_index() {
        return Inertia::render('master_data/medical_tests/MedicalTests');
    }

    public function locations_index() {
        return Inertia::render('master_data/locations/Locations');
    }
}
