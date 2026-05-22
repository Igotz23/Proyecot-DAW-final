@extends('layouts.app')

@section('title', 'Editatu Pista')

@section('content')
    <section>
        <button></button>
    </section>
    <section class="bg-white rounded-xl p-4 w-1/2 md:w-1/3 self-center justify-self-center shadow-md ">
        <form action="{{ route('pistas.update', $pista) }}" method="POST" class="flex flex-col">
            @csrf
            @method('PUT')

            <label for="prueba_id">Froga:</label>
            <select id="prueba_id" name="prueba_id" class="border rounded-md p-2 mt-1">
                @foreach($pruebas as $prueba)
                    <option value="{{ $prueba->id }}" {{ $pista->prueba_id == $prueba->id ? 'selected' : '' }}>
                        {{ $prueba->nombre_prueba }}
                    </option>
                @endforeach
            </select>
            <label for="pista">Pista:</label>
            <input type="text" id="pista" name="pista" value="{{ $pista->pista }}" class="border rounded-md p-2 mt-1"><br>

            <div class="flex justify-center">
                <button type="submit" class="bg-fuchsia-800 hover:bg-fuchsia-700 w-fit px-4 rounded-full text-white py-2">
                    Gorde
                </button>
            </div>
        </form>

    </section>
@endsection
