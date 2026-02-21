<?php

namespace App\Http\Controllers;

use Inertia\Inertia;

class MedicalTestsPageController extends Controller
{
    public function __invoke()
    {
        return Inertia::render('master_data/medical_tests/MedicalTests');
    }
}
