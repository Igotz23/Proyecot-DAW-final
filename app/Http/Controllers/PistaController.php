<?php

namespace App\Http\Controllers;

use App\Models\Pista;
use App\Models\Prueba;
use Illuminate\Http\Request;
use App\Http\Requests\UpdatePistaRequest;

class PistaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pistas = Pista::orderBy('prueba_id')->orderBy('id')->paginate(8);

        return view('pistas.list',compact('pistas'));
    }

    public function getPistasPorPruebaId($prueba_id)
    {
        $pistas = Pista::where('prueba_id', $prueba_id)->get();
    
        if ($pistas->isEmpty()) {
            return response()->json(['message' => 'No se encontraron pistas para esta prueba_id'], 404);
        }
    
        return response()->json(['pistas' => $pistas]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $pruebas = Prueba::all();
        return view('pistas.create', compact('pruebas'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'prueba_id'=>'required|max:20',
            'pista'=>'required|max:255'
        ]);

        $pista = new pista();
        $pista->prueba_id = $request->prueba_id;
        $pista->pista = $request->pista;
        $pista->save();

        return redirect()->route('pistas.list');
    }

    /**
     * Display the specified resource.
     */
    public function show(Pista $pista)
    {
        
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pista $pista)
    {
        $pruebas = Prueba::all(); 
        return view('pistas.edit',compact('pista','pruebas'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pista $pista)
    {
        $pista->prueba_id = $request->prueba_id;
        $pista->pista = $request->pista;
        
        $pista->save();

        return redirect()->route('pistas.list');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pista $pista)
    {
        $pista->delete();
        return redirect()->route('pistas.list');
    }
}
