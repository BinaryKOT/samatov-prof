<?php

namespace App\Http\Controllers;

use App\Http\Requests\FavoriteRequest;
use App\Models\User;
use Exception;
use Illuminate\Database\QueryException;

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

    public function delete(FavoriteRequest $request, $id) 
    {
        $request->validated();
        try {
            $user = User::find($request['user_id']);

            $user->favoriteRecipes()->detach($id);

            return response()->json([
                'message' => 'Recipe removed from favorites',
            ], 200);

        } catch (Exception $exception) {
            return response()->json([
                'message' => 'Favorite not found',
            ], 404);
        }
    }

    public function index(FavoriteRequest $request) 
    {
        $request->validated();
        try {
            $user = User::find($request['user_id']);

            $favoriteRecipes = $user->favoriteRecipes()->get();

            return response()->json([
                'data' => $favoriteRecipes,
            ], 200);

        } catch (Exception $exception) {
            return response()->json([
                'message' => 'Favorites not found',
            ], 404);
        }
    }
}
