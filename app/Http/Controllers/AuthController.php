<?php

namespace App\Http\Controllers;

use App\Enumerations\Roles;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $data = $request->validate([
            'login' => 'required|max:50|unique:users',
            'password' => 'required|min:8',
            'email' => 'required|email|max:50|unique:users',
            'last_name' => 'required|max:50',
            'first_name' => 'required|max:50',
        ]);
        $data['role_id'] = Roles::USER->value;
        $token = User::create($data)->createToken('api');

        return response()->json(['token' => $token->plainTextToken], 201);
    }

    public function login(Request $request)
    {
        $credentials = $request->validate(['login' => 'required', 'password' => 'required']);

        if (!Auth::attempt($credentials)) {
            return response()->json(['message' => 'Identifiants invalides'], 401);
        }
        $token = Auth::user()->createToken('api');

        return response()->json(['token' => $token->plainTextToken], 200);
    }

    public function logout(Request $request)
    {
        $request->user()->tokens()->delete();

        return response()->noContent();
    }
}