<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pokemon extends Model
{
    use HasFactory;

    protected $fillable = [
        'numero',
        'nome',
        'tipo',
        'imagem',
    ];

    protected $casts = [
        'numero' => 'integer',
    ];
}