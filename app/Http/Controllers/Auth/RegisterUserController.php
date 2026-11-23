<?php

namespace App\Http\Controllers\Auth;

use App\Http\Requests\Auth\RegisterRequest;
use Illuminate\Http\Request;
use App\Models\User;
use App\Http\Controllers\Controller;

class RegisterUserController extends Controller
{
    public function store(RegisterRequest $request)
    {
        $request->validated();

        User::create([
            'email' => $request->email,
            'password' => $request->password,
        ]);

        return response(['success' => true], 200);
    }
}
