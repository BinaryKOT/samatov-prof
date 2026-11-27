<?php

namespace App\Http\Controllers;

use App\Http\Requests\FavoriteRequest;
use App\Models\User;
use Exception;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function store(FavoriteRequest $request) 
    {
        $request->validated();
        try {
            $user = User::find($request['user_id']);

            $user->favoriteRecipes()->attach($request['recipe_id']);

            return response()->json([
                'message' => 'Recipe added to favorites',
            ], 201);

        } catch (QueryException $exception) {
            return response()->json([
                'message' => 'Recipe already in favorites',
            ], 409);
        }
    }

}
