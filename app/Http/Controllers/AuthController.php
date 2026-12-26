<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    public function updatePassword(Request $request, $user_id)
    {
        if ($request->user()->id !== (int) $user_id) {
            return response()->json(['message' => 'Accès interdit'], 403);
        }

        $data = $request->validate([
            'password' => 'required|min:8|confirmed',
        ]);

        $request->user()->update(['password' => $data['password']]);

        return response()->noContent();
    }
}