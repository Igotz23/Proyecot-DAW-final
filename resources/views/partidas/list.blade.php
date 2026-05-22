@extends('layouts.app')

@section('title', 'Partida Zerrenda')

@section('content')
    <?php
    $partida = '';
    ?>
    <br>
    <div class="overflow-x-auto m-2">
        <table class="w-full md:w-11/12 mt-5 justify-self-center m-auto shadow-xl text-white">
            <tr class="bg-fuchsia-950/50">
                <th class="pt-5 pb-3">Erabiltzailearen ID</th>
                <th class="pt-5 pb-3">Zailtasuna</th>
                <th class="pt-5 pb-3">Denbora</th>
                <th class="pt-5 pb-3">Editatu</th>
                <th class="pt-5 pb-3">Ezabatu</th>
            </tr>

            @foreach ($partidas as $partida)
                <tr class="bg-[rgba(72,25,63,1)] text-center border-b border-b-black hover:bg-fuchsia-950/80">
                    <td class="pt-2 pb-2 w-1/4">{{ $partida->usuario_id }}</td>
                    <td class="pt-2 pb-2 w-1/4">{{ $partida->dificultad }}</td>
                    <td class="pt-2 pb-2 w-1/4">{{ $partida->tiempo }}</td>
                    <td class="pt-2 pb-2"><a href="{{ route('partidas.edit', $partida) }}"><img
                                src="{{ asset('media/admin/pencil-svgrepo-com.svg') }}" class="h-5 w-5 justify-self-center"></a></td>
                    <td class="pt-2 pb-2"><a href="#" id="delete-btn" data-id="{{ $partida->id }}"
                            data-name="{{ $partida->usuario_id }}"><img src="{{ asset('media/admin/rubbish-bin-svgrepo-com.svg') }}"
                                class="h-5 w-5 justify-self-center"></a></td>
                </tr>
            @endforeach
        </table>
    </div>
    <div class="flex justify-center">
        <div class="md:w-11/12 mb-4">
            {{ $partidas->links() }}
        </div>
    </div>

    @if ($partida != '')
        {{-- La ventana que sale para confirmar borrar, hidden y flex ambos necesarios --}}
        <div id="delete-modal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center">
            <div class="bg-white p-5 rounded shadow-lg text-center w-1/3">
                <h2 class="text-xl font-semibold">Ezabatu partida</h2>
                <p id="delete-message" class="mt-3 mb-5"></p>
                <form id="delete-form" method="POST" action="{{ route('partidas.destroy', $partida) }}">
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
                    const userId = btn.getAttribute('data-name');
                    const id = btn.getAttribute('data-id');

                    // Update the modal content
                    deleteMessage.textContent =
                        `Ziur zaude ${userId} id duen erabiltzailearen ${id} partida ezabatu nahi duzula?`;
                    deleteForm.action = `/admin/partidak/${id}`;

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
