<?php

namespace App\Http\Controllers;

use App\Models\Instruction;
use Illuminate\Http\Request;

class InstructionController extends Controller
{
    public function store(Request $request)
    {
        $attributes = $request->validate([
            'title' => ['required', 'string', 'max:40'],
            'description' => ['required', , 'string', 'max:255'],
        ]);

        Instruction::create($attributes);
    }
}
