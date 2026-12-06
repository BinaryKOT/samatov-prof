<?php

namespace App\Http\Controllers\Admin;

use App\Models\Instruction;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class InstructionController extends Controller
{
    public function store(Request $request)
    {
        $attributes = $request->validate([
            'title' => ['required', 'string', 'max:40'],
            'description' => ['required', 'string', 'max:255'],
        ]);

        Instruction::create($attributes);
    }

    public function delete(Instruction $instruction)
    {
        $instruction->delete();
    }

    public function index()
    {
        $instructions = Instruction::all();

        return response()->json([
            'data' => $instructions
        ]);
    }

    public function update(Instruction $instruction, Request $request)
    {
        $attributes = $request->validate([
            'title' => ['required', 'string', 'max:40'],
            'description' => ['required', 'string', 'max:255'],
        ]);

        $instruction->update($attributes);
    }
}
