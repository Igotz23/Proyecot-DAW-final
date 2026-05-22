<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pista extends Model
{
    /** @use HasFactory<\Database\Factories\PistaFactory> */
    use HasFactory;


    protected $fillable = [
        'prueba_id',
        'pista',
    ];

    public function prueba()
    {
        return $this->belongsTo(Prueba::class,'prueba_id');
    }
}
