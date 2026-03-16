<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\PokemonStoreRequest;
use App\Http\Requests\PokemonUpdateRequest;
use App\Models\Pokemon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PokemonController extends Controller
{
    public function index()
    {
        $pokemons = Pokemon::orderBy('numero')->paginate(20);
        return response()->json($pokemons);
    }

    public function store(PokemonStoreRequest $request): JsonResponse
    {
        $pokemon = Pokemon::create($request->validated());
        return response()->json($pokemon, 201);
    }

    public function show(Pokemon $pokemon): JsonResponse
    {
        return response()->json($pokemon);
    }

    public function update(PokemonUpdateRequest $request, Pokemon $pokemon): JsonResponse
    {
        $pokemon->update($request->validated());
        return response()->json($pokemon);
    }

    public function destroy(Pokemon $pokemon): JsonResponse
    {
        $pokemon->delete();
        return response()->json(null, 204);
    }
}