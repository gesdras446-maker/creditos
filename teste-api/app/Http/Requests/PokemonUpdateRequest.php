<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class PokemonUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'numero'  => ['sometimes', 'required', 'integer', 'min:1', 'unique:pokemons,numero,' . $this->pokemon?->id],
        'nome'    => ['sometimes', 'required', 'string', 'max:80'],
        'tipo'    => ['sometimes', 'required', 'string', 'max:100'],
        'imagem'  => ['nullable', 'url', 'max:255'],

        ];
    }
}
