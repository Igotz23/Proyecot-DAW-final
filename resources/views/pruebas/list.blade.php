@extends('layouts.app')

@section('title', 'Froga Zerrenda')

@section('content')
    <?php
    $prueba = '';
    ?>
    <br>
    <div class="flex justify-center md:justify-end">
        <a href="{{ route('pruebas.create') }}" class="bg-fuchsia-950/50 p-2 px-4 rounded md:mr-20 hover:bg-fuchsia-950/75 text-white">FROGA BERRIA SORTU</a>
    </div>
    <div class="overflow-x-auto m-2">
        <table class="w-full md:w-11/12 mt-5 justify-self-center m-auto shadow-xl text-white">
            <tr class="bg-fuchsia-950/50">
                <th class="pt-5 pb-3">Izena</th>
                <th class="pt-5 pb-3">Deskripzioa</th>
                <th class="pt-5 pb-3">Soluzioa</th>
                <th class="pt-5 pb-3">Zailtasuna</th>
                <th class="pt-5 pb-3">Editatu</th>
                <th class="pt-5 pb-3">Ezabatu</th>
            </tr>

            @foreach ($pruebas as $prueba)
            <tr class="bg-[rgba(72,25,63,1)] text-center border-b border-b-black hover:bg-fuchsia-950/80">
                    <td class="pt-2 pb-2">{{ $prueba->nombre_prueba }}</td>
                    <td class="pt-2 pb-2">{{ $prueba->descripcion }}</td>
                    <td class="pt-2 pb-2">{{ $prueba->solucion }}</td>
                    <td class="pt-2 pb-2">{{ $prueba->dificultad }}</td>
                    <td class="pt-2 pb-2"><a href="{{ route('pruebas.edit', $prueba) }}"><img
                                src="{{ asset('media/admin/pencil-svgrepo-com.svg') }}" class="h-5 w-5 justify-self-center"></a></td>
                    <td class="pt-2 pb-2"><a href="#" id="delete-btn" data-id="{{ $prueba->id }}"
                            data-name="{{ $prueba->nombre_prueba }}"><img src="{{ asset('media/admin/rubbish-bin-svgrepo-com.svg') }}"
                                class="h-5 w-5 justify-self-center"></a></td>
                </tr>
            @endforeach

        </table>
    </div>
    <div class="flex justify-center">
        <div class="md:w-11/12 mb-4">
            {{ $pruebas->links() }}
        </div>
    </div>

    @if ($prueba != '')
        {{-- La ventana que sale para confirmar borrar, hidden y flex ambos necesarios --}}
        <div id="delete-modal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center">
            <div class="bg-white p-5 rounded shadow-lg text-center w-1/3">
                <h2 class="text-xl font-semibold">Ezabatu froga</h2>
                <p id="delete-message" class="mt-3 mb-5"></p>
                <form id="delete-form" method="POST" action="{{ route('pruebas.destroy', $prueba) }}">
                    @csrf
                    @method('delete')
                    <button type="button" id="cancel-btn"
                        class="px-4 py-2 bg-gray-500 text-white rounded">Ezeztatu</button>
                    <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded">Ezabatu</button>
                </form>
            </div>
        </div>
    @endif

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const modal = document.getElementById('delete-modal');
            const deleteForm = document.getElementById('delete-form');
            const deleteMessage = document.getElementById('delete-message');
            const cancelBtn = document.getElementById('cancel-btn');

            document.querySelectorAll('#delete-btn').forEach(btn => {
                btn.addEventListener('click', (e) => {
                    e.preventDefault();
                    const frogaIzen = btn.getAttribute('data-name');
                    const id = btn.getAttribute('data-id');

                    // Update the modal content
                    deleteMessage.textContent =
                        `Ziur zaude ${frogaIzen} froga ezabatu nahi duzula?`;
                    deleteForm.action = `/admin/frogak/${id}`;

                    // Show the modal
                    modal.classList.remove('hidden');
                });
            });

            cancelBtn.addEventListener('click', () => {
                modal.classList.add('hidden');
            });
        });
    </script>

@endsection
