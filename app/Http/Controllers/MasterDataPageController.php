<?php

namespace App\Http\Controllers;

use Inertia\Inertia;

class MasterDataPageController extends Controller
{
    public function index() {
        return Inertia::render('master_data/MasterData');
    }
}
