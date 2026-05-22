<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Partida extends Model
{
    /** @use HasFactory<\Database\Factories\PartidaFactory> */
    use HasFactory;

    protected $fillable = [
        'usuario_id',
        'dificultad',
        'tiempo',
    ];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    public function progreso_pruebas()
    {
        return $this->hasMany(Progreso_prueba::class);
    }
}
