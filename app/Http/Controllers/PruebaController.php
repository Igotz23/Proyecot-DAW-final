<?php

namespace App\Http\Controllers;

use App\Models\Prueba;
use App\Http\Requests\StorePruebaRequest;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PruebaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pruebas = Prueba::orderBy('id')->paginate(8);

        return view('pruebas.list', compact('pruebas'));
    }

    public function getPruebasPorDificultad($dificultad)
    {
        $pruebas = Prueba::where('dificultad', $dificultad)->get();
    
        if ($pruebas->isEmpty()) {
            return response()->json(['message' => 'No se encontraron pruebas para esta dificultad'], 404);
        }
    
        return response()->json(['pruebas' => $pruebas]);
    }
    

    public function create()
    {
        return view('pruebas.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre_prueba'=>'required|max:100',
            'descripcion'=>'required',
            'solucion'=>'required|max:255',
            'dificultad'=>['required', Rule::in(['facil', 'medio', 'dificil'])]
        ]);

        $prueba = new Prueba();
        $prueba->nombre_prueba = $request->nombre_prueba;
        $prueba->descripcion = $request->descripcion;
        $prueba->solucion = $request->solucion;
        $prueba->dificultad = $request->dificultad;

        $prueba->save();

        return redirect()->route('pruebas.list');
    }

    /**
     * Display the specified resource.
     */
    public function show(Prueba $prueba)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Prueba $prueba)
    {
        return view('pruebas.edit', compact('prueba'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Prueba $prueba)
    {
        $prueba->nombre_prueba = $request->nombre_prueba;
        $prueba->descripcion = $request->descripcion;
        $prueba->solucion = $request->solucion;
        $prueba->dificultad = $request->dificultad;

        $prueba->save();

        return redirect()->route('pruebas.list');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Prueba $prueba)
    {
        $prueba->delete();
        return redirect()->route('pruebas.list');
    }
}
