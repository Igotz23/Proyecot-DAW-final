<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class Usuario extends Authenticatable
{
    use HasFactory, HasApiTokens;

    protected $fillable = [
        'username',
        'correo',
        'password',
        'imagen',
        'rol'
    ];
    public function getImagenAttribute($value)
    {
        return $value ? '/media/perfilUsuarios/' . $value : null; // Return full URL or null if no image
    }

    public function partidas(){
        return $this->hasMany(Partida::class);
    }

    /**
     * Los atributos que se ocultan en la serialización.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Los atributos que deben convertirse a tipos nativos.
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];
}
