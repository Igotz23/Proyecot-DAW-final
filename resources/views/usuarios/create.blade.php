@extends('layouts.app')

@section('title', 'Editatu Erabiltzailea')

@section('content')
    <section>
        <button></button>
    </section>
    <section class="bg-white p-4 w-1/2 md:w-1/3 self-center justify-self-center shadow-md rounded-xl">
        <form action="{{ route('usuarios.store') }}" method="POST" enctype="multipart/form-data" class="flex flex-col">
            @csrf
            @method('POST')
            <h2 class="text-2xl p-4 px-6 text-center font-semibold">Kontua sortu</h2>

            <label for="imagen" class="relative w-32 h-32 mx-auto mb-4 cursor-pointer">
                <img 
                    class="rounded-full object-cover w-full h-full" 
                    src="{{ asset('media/perfilUsuarios/default.png') }}" 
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
            <input type="text" id="username" name="username" placeholder="Hemen idatzi erabiltzaile izena"
                class="p-2 border rounded-sm mt-1"><br>

            <label for="correo">E-Mail:</label>
            <input type="email" id="correo" name="correo" placeholder="Hemen idatzi e-mail kontua"
                class="border rounded-sm p-2 mt-1"><br>

            <label for="password">Pasahitza:</label>
            <input type="password" id="password" name="password" placeholder="Hemen idatzi pasahizta"
            class="border rounded-sm p-2 mt-1"><br>

            <label for="rol">Rol-a:</label>
            <select id="rol" name="rol" class="border rounded-sm p-2 mt-1 pr-2">
                <option value="user">user</option>
                <option value="admin">admin</option>
            </select><br>
            
            <div class="flex justify-center">
                <button type="submit" class="bg-fuchsia-900 hover:bg-fuchsia-800 w-fit px-4 rounded-full text-white py-2">
                    Gorde
                </button>
            </div>
        </form>
    </section>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const fileInput = document.getElementById('imagen');
            const imagePreview = document.querySelector('label[for="imagen"] img');
            const imageLabel = document.querySelector('label[for="imagen"]');

         fileInput.addEventListener('change', function () {
            const file = this.files[0];

            if (file) {
                const maxSizeKB = 1950;
                const fileSizeKB = file.size / 1024;

                if (fileSizeKB > maxSizeKB) {    
                    fileInput.value = ''; // Reset input
                    imagePreview.src = "default.png"; // Revert to original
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
