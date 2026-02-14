<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserManagementController extends Controller
{
    public function index(Request $request) {
        $user_query = User::query()->select(['id', 'name', 'email', 'role'])->orderBy('email');

        $role = $request->input('role');

        if ($role && $role === 'Doctor') {
            $user_query->where('role', $role);
        }
            
        $users = $user_query->get();

        return response()->json($users);
    }

    public function store(Request $request) {
        $data = $request->validate([
            'name' => 'required|min:1',
            'email' => 'unique:users|required',
            'password' => 'required',
            'role' => 'required'
        ]);

        User::create($data);

        return response()->json([], 201);
    }

    public function destroy(User $user) {
        $user->delete();

        return response()->noContent();
    }
}
