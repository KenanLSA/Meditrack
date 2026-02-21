<?php

namespace App\Http\Controllers;

use Inertia\Inertia;

class LocationPageController extends Controller
{
    public function __invoke()
    {
        return Inertia::render('master_data/locations/Locations');
    }
}
