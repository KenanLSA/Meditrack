<?php

namespace App\Http\Responses;

use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;
use Illuminate\Support\Facades\Auth;

class LoginResponse implements LoginResponseContract
{
    public function toResponse($request)
    {
        $user = Auth::user();

        // Custom Logic Based on Role
        $redirect = match ($user->role) {
            'Secretary'  => '/appointments/planner',
            default  => '/dashboard',
        };

        return redirect()->intended($redirect);
    }
}