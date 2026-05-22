@extends('layouts.app')

@section('title', 'Editatu Erabiltzailea')

@section('content')
    <section>
        <button></button>
    </section>
    <section class="bg-white p-4 w-1/2 md:w-1/3 self-center justify-self-center rounded-xl shadow-md ">
        <form action="{{ route('usuarios.update', $usuario) }}" method="POST" class="flex flex-col" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <h2 class="text-2xl p-4 px-6 text-center font-semibold">Kontua editatu</h2>

            <label for="imagen" class="relative w-32 h-32 mx-auto mb-4 cursor-pointer">
                <img 
                    class="rounded-full object-cover w-full h-full" 
                    src="{{ asset( $usuario->imagen) }}" 
                    alt="Argazkia"
                >
                <span 
                    class="absolute inset-0 rounded-full bg-black bg-opacity-0 hover:bg-opacity-50 transition duration-200 flex items-center justify-center text-white text-sm font-semibold"
                >
                    Aldatu
                </span>
            </label>
            <input type="file" id="imagen" name="imagen"
                class="rounded-md p-2 mt-1 hidden">

            <label for="username">Erabiltzaile Izena:</label>
            <input type="text" id="username" name="username" value="{{ $usuario->username }}"
                class="p-2 border rounded-sm mt-1"><br>

            <label for="correo">E-Mail:</label>
            <input type="email" id="correo" name="correo" value="{{ $usuario->correo }}"
                class="p-2 border rounded-sm mt-1"><br>

            <label for="password">Pasahitza:</label>
            <a href="#" id="change-btn" data-id="{{ $usuario->id }}" data-name="{{ $usuario->username }}"><button
                    class="p-2 border rounded-sm mt-1 bg-zinc-50">Pasahitza aldatu</button></a><br>

            <label for="rol">Rol-a:</label>
            <select id="rol" name="rol" class="p-2 border rounded-sm mt-1 pr-2">
                <option>{{ $usuario->rol }}</option>
                @if ($usuario->rol === 'user')
                    <option value="admin">admin</option>
                @elseif ($usuario->rol === 'admin')
                    <option value="user">user</option>
                @endif
            </select><br>

            
            <div class="flex justify-center">
                <button type="submit" class="bg-fuchsia-800 hover:bg-fuchsia-700 w-fit px-4 rounded-full text-white py-2">
                    Gorde
                </button>
            </div>
        </form>
    </section>

    {{-- La ventana que sale para confirmar cambio de contraseña, hidden y flex ambos necesarios --}}
    <div id="change-modal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center">
        <div class="bg-white p-5 rounded shadow-lg text-center w-1/3">
            <h2 class="text-xl font-semibold">Pasahitza aldatu</h2>
            <p id="change-message" class="mt-3 mb-5"></p>
            <form id="change-form" method="POST" action="{{ route('usuarios.updatePassword', $usuario) }}">
                @csrf
                @method('PUT')
                <input type="password" name="password" id="password" placeholder="Pasahitz berria"
                    class="mr-2 border rounded p-2"></input>
                <button type="button" id="cancel-btn" class="px-4 py-2 bg-blue-300 text-white rounded">Ezeztatu</button>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Aldatu</button>
            </form>
        </div>
    </div>

    <script>
        let errorList = [];
        document.addEventListener('DOMContentLoaded', () => {
            const modal = document.getElementById('change-modal');
            const changeForm = document.getElementById('change-form');
            const changeMessage = document.getElementById('change-message');
            const cancelBtn = document.getElementById('cancel-btn');

            const fileInput = document.getElementById('imagen');
            const imagePreview = document.querySelector('label[for="imagen"] img');
            const imageLabel = document.querySelector('label[for="imagen"]');

            document.querySelectorAll('#change-btn').forEach(btn => {
                btn.addEventListener('click', (e) => {
                    e.preventDefault();
                    const userId = btn.getAttribute('data-id');
                    const username = btn.getAttribute('data-name');

                    // Update the modal content
                    changeMessage.textContent = `${username} kontuaren pasahitz berria idatzi`;
                    changeForm.action = `/admin/erabiltzaileak/updatePassword/${userId}`;

                    // Show the modal
                    modal.classList.remove('hidden');
                });
            });

            cancelBtn.addEventListener('click', () => {
                modal.classList.add('hidden');
            });

         fileInput.addEventListener('change', function () {
            const file = this.files[0];

            if (file) {
                const maxSizeKB = 1950;
                const fileSizeKB = file.size / 1024;

                if (fileSizeKB > maxSizeKB) {
                    fileInput.value = ''; // Reset input
                    imagePreview.src = "{{ asset($usuario->imagen) }}"; // Revert to original
                    return;
                }

                const reader = new FileReader();
                reader.onload = function (e) {
                    imagePreview.src = e.target.result;
                };
                reader.readAsDataURL(file);
            }
        });
    });
    
    </script>

@endsection
