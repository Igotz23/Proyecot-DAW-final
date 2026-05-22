<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prueba extends Model
{
    /** @use HasFactory<\Database\Factories\PruebaFactory> */
    use HasFactory;

    protected $fillable = [
        'nombre_prueba',
        'descripcion',
        'solucion',
        'dificultad',
    ];

    public function pistas(){
        return $this->hasMany(Pista::class);
    }

    public function progreso_pruebas(){
        return $this->hasMany(Progreso_prueba::class);
    }
}
