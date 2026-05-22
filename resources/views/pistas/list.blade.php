@extends('layouts.app')

@section('title', 'Pista Zerrenda')

@section('content')
    <?php
    $pista = '';
    ?>
    <br>
    <div class="flex justify-center md:justify-end">
        <a href="{{ route('pistas.create') }}" class="bg-fuchsia-950/50 p-2 px-4 rounded md:mr-20 hover:bg-fuchsia-950/75 text-white">PISTA BERRIA SORTU</a>
    </div>
    <div class="overflow-x-auto m-2">
        <table class="w-full md:w-11/12 mt-5 justify-self-center m-auto shadow-xl text-white">
            <tr class="bg-fuchsia-950/50">
                <th class="pt-5 pb-3 w-1/6">Frogaren ID</th>
                <th class="pt-5 pb-3 w-1/3">Pista</th>
                <th class="pt-5 pb-3">Editatu</th>
                <th class="pt-5 pb-3">Ezabatu</th>
            </tr>

            @foreach ($pistas as $pista)
                <tr class="bg-[rgba(72,25,63,1)] text-center border-b border-b-black hover:bg-fuchsia-950/80">
                    <td class="pt-2 pb-2">{{ $pista->prueba_id }}</td>
                    <td class="pt-2 pb-2 w-2/3">{{ $pista->pista }}</td>
                    <td class="pt-2 pb-2"><a href="{{ route('pistas.edit', $pista) }}"><img
                                src="{{ asset('media/admin/pencil-svgrepo-com.svg') }}" class="h-5 w-5 justify-self-center"></a></td>
                    <td class="pt-2 pb-2"><a href="#" id="delete-btn" data-id="{{ $pista->id }}"
                            data-name="{{ $pista->pista }}"><img src="{{ asset('media/admin/rubbish-bin-svgrepo-com.svg') }}"
                                class="h-5 w-5 justify-self-center"></a>
                    </td>
                </tr>
            @endforeach

        </table>
    </div>
    <div class="flex justify-center">
        <div class="md:w-11/12 mb-4">
            {{ $pistas->links() }}
        </div>
    </div>

    @if ($pista != '')
        {{-- La ventana que sale para confirmar borrar, hidden y flex ambos necesarios --}}
        <div id="delete-modal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center">
            <div class="bg-white p-5 rounded shadow-lg text-center w-1/3">
                <h2 class="text-xl font-semibold">Ezabatu pista</h2>
                <p id="delete-message" class="mt-3 mb-5"></p>
                <form id="delete-form" method="POST" action="{{ route('pistas.destroy', $pista) }}">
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
                    const id = btn.getAttribute('data-id');
                    const pista = btn.getAttribute('data-name');

                    // Update the modal content
                    deleteMessage.textContent =
                        `Ziur zaude ${pista} pista ezabatu nahi duzula?`;
                    deleteForm.action = `/admin/pistak/${id}`;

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
