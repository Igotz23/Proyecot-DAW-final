@extends('layouts.app')

@section('title', 'Editatu Froga')

@section('content')
    <section>
        <button></button>
    </section>
    <section class="bg-white rounded-xl p-4 w-1/2 md:w-1/3 self-center justify-self-center shadow-md">
        <form action="{{ route('pruebas.store') }}" method="POST" class="flex flex-col">
            @csrf
            @method('POST')

            <label for="nombre_prueba">Froga Izena:</label>
            <input type="text" id="nombre_prueba" name="nombre_prueba" placeholder="Hemen idatzi frogaren izena"
                class="border rounded-md p-2 mt-1"><br>

            <label for="descripcion">Azalpena:</label>
            <input type="text" id="descripcion" name="descripcion" placeholder="Hemen idatzi frogaren azalpena"
                class="border rounded-md p-2 mt-1"><br>

            <label for="solucion">Ebazpena:</label>
            <input type="text" id="solucion" name="solucion" placeholder="Hemen idatzi frogaren ebazpena"
                class="border rounded-md p-2 mt-1"><br>

            <label for="dificultad">Zailtasuna:</label>
            <select id="dificultad" name="dificultad" class="border rounded-md p-2 mt-1 pr-2">
                <option value="facil">Erraza</option>
                <option value="medio">Erdia</option>
                <option value="dificil">Zaila</option>
            </select><br>

            <div class="flex justify-center">
                <button type="submit" class="bg-fuchsia-800 hover:bg-fuchsia-700 w-fit px-4 rounded-full text-white py-2">
                    Gorde
                </button>
            </div>
        </form>
    </section>
@endsection
