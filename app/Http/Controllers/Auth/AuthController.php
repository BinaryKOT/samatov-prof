<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function store(LoginRequest $request) {
        $request->validated();

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            throw new HttpResponseException(
                response()->json([
                    'message' => 'Invalid data',
                    'errors' => ['email' => 'Invalid credentials'] 
                ], 422)
            );
        }

        return response()->json(['token' => $user->createToken('')->plainTextToken]);
    }
}
