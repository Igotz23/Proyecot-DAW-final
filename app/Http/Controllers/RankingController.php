<?php
namespace App\Http\Controllers;
use App\Models\Partida;

class RankingController extends Controller{
    public function index($dificultad){
        $topUsers = Partida::select('usuario_id', 'tiempo', 'dificultad') // Asegúrate de seleccionar 'dificultad'
            ->with(['usuario:id,username'])
            ->where('dificultad', $dificultad)
            ->whereHas('progreso_pruebas', function ($query) {
                $query->where('superada', 1);
            })
            ->withCount(['progreso_pruebas as superadas_count' => function ($query) {
                $query->where('superada', 1);
            }])
            ->having('superadas_count', '=', 5)
            ->orderBy('tiempo', 'desc')
            ->take(6)
            ->get()
            ->map(function ($partida) {
                return [
                    'name' => $partida->usuario->username,
                    'tiempo' => $partida->tiempo,
                    'dificultad' => $partida->dificultad // Ahora 'dificultad' está disponible
                ];
            });
    
        return response()->json($topUsers);
    }
    
} 
?>