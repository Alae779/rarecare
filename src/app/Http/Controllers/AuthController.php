<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;


class AuthController extends Controller
{
    public function register(Request $request){
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|unique:users',
            'password' => 'required|string|min:6',
        ]);
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);
        $token = Auth::login($user);
        return response()->json([
            'message' => 'Account created successfully',
            'token'   => $token,
            'user'    => $user,
        ], 201);
    }

    public function login(Request $request){
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string'
        ]);
        if(!$token = Auth::attempt($credentials)){
            return response()->json([
                'message' => 'Wrong email or password'
            ], 401);
        }
        // return $this->respondWithToken($token);
        return response()->json([
            'message' => 'Login successful',
            'token'   => $token,
        ]);
    }
    public function me(){
        return response()->json(Auth::user());
    }
    public function logout(){
        Auth::logout();
        return response()->json([
            'message' => 'Logged out successfully'
        ]);
    }
}
