<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class UserManagementPageController extends Controller
{
    public function index() {
        return Inertia::render('user_management/UserManagement');
    }
}
