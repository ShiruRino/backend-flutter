<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ApiAuthController extends Controller
{
    public function login(Request $request){
        $user = User::where('email', $request->email)->first();
        if(!$user || !Hash::check($request->password, $user->password)){
            return response()->json([
                'status' => false,
                'message' => 'Incorrect email or password'
            ],401);
        }
        return response()->json([
            'status' => (bool) $user,
            'message' => 'Login Berhasil',
            'user' => $user,
            'token' => $user->createToken('auth_token')->plainTextToken
        ],200);
    }
}
