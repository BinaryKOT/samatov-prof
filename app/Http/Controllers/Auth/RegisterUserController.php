<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Validation\Rules\Password;
use App\Http\Controllers\Controller;

class RegisterUserController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'email' => ['required', 'string', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', Password::defaults()],
        ]);

        User::create([
            'email' => $request->email,
            'password' => $request->password,
        ]);

        return response(['success' => true], 200);
    }
}
