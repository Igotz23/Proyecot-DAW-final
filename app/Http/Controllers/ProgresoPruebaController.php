<?php

namespace App\Http\Controllers;

use App\Models\Progreso_prueba;
use App\Http\Requests\StoreProgreso_pruebaRequest;
use App\Http\Requests\UpdateProgreso_pruebaRequest;
use Illuminate\Http\Request;


class ProgresoPruebaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    public function getProgresoPruebasPorPartida($partida_id)
    {
        // Obtener todas las pruebas de la partida con el partida_id especificado
        $progreso_prueba = Progreso_prueba::where('partida_id', $partida_id)->get();

        // Retornar las partidas en formato JSON
        return response()->json(['progreso_prueba' => $progreso_prueba]);
    }

    public function guardarProgresoPruebas(Request $request, $partida_id)
    {
        $pruebas = $request->input('pruebas'); // Obtén las pruebas enviadas desde el frontend
    
        foreach ($pruebas as $prueba) {
            // Asegúrate de que las combinaciones de partida_id y prueba_id sean únicas
            Progreso_prueba::where('partida_id', $partida_id)
                          ->where('prueba_id', $prueba['prueba_id'])
                          ->update([
                              'superada' => $prueba['superada'],  // Actualiza solo el campo 'superada'
                              'updated_at' => now(),
                          ]);
        }
    
        return response()->json(['message' => 'Progreso de las pruebas guardado correctamente']);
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
    public function store(StoreProgreso_pruebaRequest $request)
    {
        $progreso_prueba = new Progreso_prueba();
        $progreso_prueba->partida_id = $request->partida_id;
        $progreso_prueba->prueba_id = $request->prueba_id;
        $progreso_prueba->superada = $request->superada;

        $progreso_prueba->save();

        return response()->json(['message' => 'Partida creada con éxito', 'progreso_prueba' => $progreso_prueba], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Progreso_prueba $progreso_prueba)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Progreso_prueba $progreso_prueba)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProgreso_pruebaRequest $request, Progreso_prueba $progreso_prueba)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Progreso_prueba $progreso_prueba)
    {
        //
    }
}
