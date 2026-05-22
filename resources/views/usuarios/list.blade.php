@extends('layouts.app')

@section('title', 'Erabiltzaile Zerrenda')

@section('content')
    <?php
    $usuario = '';
    ?>
    <br>
    <div class="flex justify-center md:justify-end">
        <a href="{{ route('usuarios.create') }}" class="bg-fuchsia-950/50 p-2 px-4 rounded md:mr-20 hover:bg-fuchsia-950/75 text-white"> ERABILTZAILE BERRIA SORTU</a>
    </div>

    <!-- Wrap the table in a div with overflow-x-auto for horizontal scroll -->
    <div class="overflow-x-auto m-2">
        <table class="w-full md:w-11/12 mt-5 justify-self-center m-auto shadow-xl text-white">
            <thead>
                <tr class="bg-fuchsia-950/50">
                    <th class="pt-5 pb-3">Erabiltzailea</th>
                    <th class="pt-5 pb-3">E-Mail</th>
                    <th class="pt-5 pb-3">Rol-a</th>
                    <th class="pt-5 pb-3 hidden sm:block">Argazkia</th>
                    <th class="pt-5 pb-3">Editatu</th>
                    <th class="pt-5 pb-3">Ezabatu</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($usuarios as $usuario)
                    <tr class="bg-[rgba(72,25,63,1)] text-center border-b border-b-black hover:bg-fuchsia-950/80">
                        <td class="pt-2 pb-2">{{ $usuario->username }}</td>
                        <td class="pt-2 pb-2 ">{{ $usuario->correo }}</td>
                        <td class="pt-2 pb-2">{{ $usuario->rol }}</td>
                        <td class="pt-2 pb-2 hidden sm:block"><img src="{{ asset(str_replace('/storage', 'media/perfilUsuarios', $usuario->imagen)) }}"
                                alt="{{ $usuario->imagen }}" class="h-7 w-7 justify-self-center"></td>
                        <td class="pt-2 pb-2 "><a href="{{ route('usuarios.edit', $usuario) }}"><img
                                    src="{{ asset('media/admin/pencil-svgrepo-com.svg') }}" class="h-5 w-5 justify-self-center"></a></td>
                        <td class="pt-2 pb-2"><a href="#" id="delete-btn" data-id="{{ $usuario->id }}"
                                data-name="{{ $usuario->username }}"><img src="{{ asset('media/admin/rubbish-bin-svgrepo-com.svg') }}"
                                    class="h-5 w-5 justify-self-center"></a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div><br>
    <div class="flex justify-center">
        <div class="md:w-11/12 mb-4">
            {{ $usuarios->links() }}
        </div>
    </div>

    @if ($usuario != '')
        {{-- La ventana que sale para confirmar borrar, hidden y flex ambos necesarios --}}
        <div id="delete-modal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center shadow-xl">
            <div class="bg-white p-5 rounded shadow-lg text-center w-1/3">
                <h2 class="text-xl font-semibold">Ezabatu erabiltzailea</h2>
                <p id="delete-message" class="mt-3 mb-5"></p>
                <form id="delete-form" method="POST" action="{{ route('usuarios.destroy', $usuario) }}">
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
                    const userId = btn.getAttribute('data-id');
                    const username = btn.getAttribute('data-name');

                    // Update the modal content
                    deleteMessage.textContent =
                        `Ziur zaude ${username} erabiltzailea ezabatu nahi duzula?`;
                    deleteForm.action = `/admin/erabiltzaileak/${userId}`;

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
