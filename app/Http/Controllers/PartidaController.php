<?php

namespace App\Http\Controllers;

use App\Models\Partida;
use App\Models\Progreso_prueba;
use App\Http\Requests\StorePartidaRequest;
use Illuminate\Http\Request;

class PartidaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $partidas = Partida::orderBy('usuario_id')->orderBy('id')->paginate(8);

        return view('partidas.list', compact('partidas'));
    }

    public function getPartidasPorUsuario($usuario_id)
    {
        $partidas = Partida::where('usuario_id', $usuario_id)
            ->withCount(['progreso_pruebas as superadas' => function($query) {
                $query->where('superada', 1);
            }])
            ->having('superadas', '<', 5)
            ->get();

        return response()->json(['partidas' => $partidas]);
    }

    public function getDificultad($partida_id)
    {
        $dificultad = Partida::where('id', $partida_id)->value('dificultad');

        return response()->json(['dificultad' => $dificultad]);
    }

    public function getTiempoPorPartida($partida_id)
    {
        $tiempo = Partida::where('id', $partida_id)->value('tiempo');

        return response()->json(['tiempo' => $tiempo]);
    }

    public function guardarTiempoPorPartida(Request $request, $partida_id)
    {
        $partida = Partida::find($partida_id);

        $partida->tiempo = $request->tiempo;
        $partida->save();

        return response()->json([
            'message' => 'Tiempo guardado con éxito',
            'partida' => $partida
        ], 200);
    }



    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePartidaRequest $request)
    {

        $partida = new Partida();
        $partida->usuario_id = $request->usuario_id;
        $partida->dificultad = $request->dificultad;
        $partida->tiempo = $request->tiempo;

        $partida->save();

        return response()->json([
            'message' => 'Partida creada con éxito',
            'partida' => $partida
        ], 201);
    }

    // ELIMINA PARTIDA DESDE VUE
    public function eliminarPartida($partida_id){
        $partida = Partida::find($partida_id);

        if(!$partida){
            return response()->json(['message' => 'Partida no encontrada'], 404);
        }

        $partida->delete();
    }

    /**
     * Display the specified resource.
     */
    public function show(Partida $partida)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Partida $partida)
    {
        return view('partidas.edit', compact('partida'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Partida $partida)
    {
        $partida->dificultad = $request->dificultad;
        $partida->tiempo = $request->tiempo;

        $partida->save();

        return redirect()->route('partidas.list');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Partida $partida)
    {
        $partida->delete();
        return redirect()->route('partidas.list');
    }
}
