<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Progreso_prueba extends Model
{
    /** @use HasFactory<\Database\Factories\ProgresoPruebaFactory> */
    use HasFactory;

    public $primaryKey = null; 

    // Indicar que no es autoincrementable
    public $incrementing = false;

    protected $fillable = [
        'partida_id',
        'prueba_id',
        'superada',
    ];
    

    public function partida(){
        return $this->belongsTo(Partida::class,'partida_id');
    }
    public function prueba(){
        return $this->belongsTo(Prueba::class, 'prueba_id');
    }
}
