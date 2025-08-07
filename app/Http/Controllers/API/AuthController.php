<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function signup(Request $request){
        $validated = Validator::make(
            $request->all(),
            [
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email',
                'password' => 'required|',
            ]
        );

        if($validated->fails()){
            return response()->json([
                'status' => 'failed',
                'message' => "validation failed",
                'errors' => $validated->errors()->all()
            ], 401);
        }

        $user = User::create([
            'name' =>$request->name,
            'email' => $request->email,
            'password' => $request->password, 
        ]);

    }
    public function login(Request $request){
        $validated= Validator::make(
            $request->all(),
            [
                'email' => 'required|email',
                'password' => 'required|string',
            ]
        );

        if($validated->fails()){
            return response()->json([
                'status' => 'failed',
                'message' => "please provide valid credentials",
                'errors' => $validated->errors()->all()
            ], 500);
        }

        if(Auth::attempt(['email' => $request->email, 'password' => $request->password])){
            $authUser = Auth::user();
            $token = $authUser->createToken('auth_token')->plainTextToken;
            return response()->json([
                'status' => 'success',
                'message' => 'Login successful',
                'token' => $token
            ], 200);
        } else{
            return response()->json([
                'status' => 'failed',
                'message' => 'Invalid credentials'
            ], 401);
        };
    }
    public function logout(Request $request){
        $user = $request->user();
        $user->tokens()->delete();
        return response()->json([
            'status' => 'success',
            'message' => 'Logout successful'
        ], 200);
    }
}
