@extends('layouts.app')

@section('title', 'Editatu Froga')

@section('content')
    <section>
        <button></button>
    </section>
    <section class="bg-white rounded-xl p-4 w-1/2 md:w-1/3 self-center justify-self-center shadow-md ">
        <form action="{{ route('pruebas.update', $prueba) }}" method="POST" class="flex flex-col">
            @csrf
            @method('PUT')

            <label for="nombre_prueba">Froga Izena:</label>
            <input type="text" id="nombre_prueba" name="nombre_prueba" value="{{ $prueba->nombre_prueba }}"
                class="p-2 border rounded-sm mt-1"><br>

            <label for="descripcion">Azalpena:</label>
            <input type="text" id="descripcion" name="descripcion" value="{{ $prueba->descripcion }}"
                class="border rounded-md p-2 mt-1"><br>

            <label for="solucion">Soluzioa:</label>
            <input type="text" id="solucion" name="solucion" value="{{ $prueba->solucion }}"
                class="border rounded-md p-2 mt-1"><br>

            <label for="dificultad">Zailtasuna:</label>
            <select id="dificultad" name="dificultad" class="border rounded-md p-2 mt-1 pr-2">
                @if ($prueba->dificultad === 'facil')
                    <option value="facil" selected>Facil</option>
                    <option value="medio">Medio</option>
                    <option value="dificil">Dificil</option>
                @elseif ($prueba->dificultad === 'medio')
                    <option value="facil">Facil</option>
                    <option value="medio" selected>Medio</option>
                    <option value="dificil">Dificil</option>
                @elseif ($prueba->dificultad === 'dificil')
                    <option value="facil">Facil</option>
                    <option value="medio">Medio</option>
                    <option value="dificil" selected>Dificil</option>
                @endif
            </select><br>

            <br>
            <div class="flex justify-center">
                <button type="submit" class="bg-fuchsia-800 hover:bg-fuchsia-700 w-fit px-4 rounded-full text-white py-2">
                    Gorde
                </button>
            </div>
        </form>
    </section>
@endsection
