<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PokemonController;

Route::middleware('auth:sanctum')->group(function () {

    Route::apiResource('pokemons', PokemonController::class)
        ->names('api.pokemons');

  
    Route::get('pokemons',        [PokemonController::class, 'index']);
    Route::post('pokemons',       [PokemonController::class, 'store']);
    Route::get('pokemons/{pokemon}',   [PokemonController::class, 'show']);
    Route::put('pokemons/{pokemon}',   [PokemonController::class, 'update']);
    Route::delete('pokemons/{pokemon}',[PokemonController::class, 'destroy']);
    
});

Route::post('/login', function (Illuminate\Http\Request $request) {
    $credentials = $request->validate([
        'email'    => ['required', 'email'],
        'password' => ['required'],
    ]);

    if (! auth()->attempt($credentials)) {
        return response()->json(['message' => 'Não autorizado'], 401);
    }

    $user = auth()->user();
    return response()->json([
        'token' => $user->createToken('pokemon-app')->plainTextToken,
    ]);
});