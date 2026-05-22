<header class="flex flex-row flex-wrap items-center justify-between w-full">
    <div class="m-4">
        <a href="{{ url('/') }}"><img src="{{ asset('media/Flee_logo.png') }}" alt="Flee!"
            class="h-16 self-center mb-2"></a>
    </div>
    
    <div class="order-last lg:order-1 w-full lg:w-2/3 text-white flex-wrap">
        <nav class="flex flex-col md:flex-row w-full md:w-auto md:justify-between space-y-5 md:space-y-0">
            <div class="flex justify-around md:w-1/2">
                <a href="{{ route('usuarios.list') }}"
                class="min-w-fit text-center lg:w-1/5 flex h-fit w-fit px-6 p-2 text-xl hover:bg-fuchsia-800 bg-fuchsia-950 rounded-full"><p class="flex self-center w-full text-center">Erabiltzaileak</p></a>
            
                <a href="{{ route('partidas.list') }}"
                    class="min-w-fit text-center lg:w-1/5 flex h-fit w-fit px-6 p-2 text-xl hover:bg-fuchsia-800 bg-fuchsia-950 rounded-full"><p class="flex self-center w-full text-center">Partidak</p></a>
            </div>
            
            <div class="flex justify-around md:w-1/2">
                <a href="{{ route('pruebas.list') }}"
                    class="min-w-fit text-center lg:w-1/5 flex h-fit w-fit px-6 p-2 text-xl hover:bg-fuchsia-800 bg-fuchsia-950 rounded-full"><p class="flex self-center w-full text-center">Frogak</p></a>            
            
                <a href="{{ route('pistas.list') }}"
                    class="min-w-fit text-center lg:w-1/5 flex h-fit w-fit px-6 p-2 text-xl hover:bg-fuchsia-800 bg-fuchsia-950 rounded-full"><p class="flex self-center w-full text-center">Pistak</p></a>
            </div>
        </nav>
    </div>
    <div class="order-2">
        <button class="bg-[url('{{ asset('' . auth()->user()->imagen) }}')] bg-center bg-cover rounded-full h-10 w-10 inline-block mx-10 shadow-md"></button>
    </div>
</header>
