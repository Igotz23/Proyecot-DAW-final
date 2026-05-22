<template>
    <div
        class="w-2/6 flex-grow window bg-gradient-to-b from-[#c6d8f2] to-[#a1b8e6] border border-gray-600 absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 rounded-lg  flex flex-col bg-opacity-80 z-[998] pointer-events-auto">
        <header class="text-black flex justify-between rounded-t-lg h-9">
            <div class="flex items-center ml-2">
                <img :src="imgBilatu" alt="" class="h-5" />
                <div class="text-sm font-semibold ml-1">Bilatu</div>
            </div>
            <div class="flex items-start h-auto">
                <a href="#" @click="openWindowPistas">
                    <img :src="imgPista" alt="" class="h-5 mr-2" />
                </a>
                <button @click="closeContraseña"
                    class="flex justify-center items-center w-12 h-5 bg-gradient-to-b from-[#e9b8b1] via-[#bd573e] to-[#e9b8b1] text-white hover:bg-gradient-to-b hover:from-[#e9b8b1] hover:via-[#e25634] hover:to-[#e9b8b1] focus:outline-none mr-3 rounded-b-md border-x border-b border-gray-600 overflow-hidden font-bold">
                    x
                </button>
            </div>
        </header>
        <div class="flex-grow mx-2 mb-2 bg-white border border-gray-400">
            <div class="flex-col h-full justify-between">
                <form @submit.prevent="handleButton">
                    <div class="px-4">
                        <p class="py-4 text-lg">Erantzuna zure ordenagailuan dago, bilatu eta hemen idatzi ezazu:</p>
                        <input :type="mostrar ? 'text' : 'password'" v-model="buscarInput"
                            class="p-1 w-full [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none border border-gray-500">
                    </div>
                    <div class="p-4">
                        <input type="checkbox" v-model="mostrar" class="w-4 scale-150 mr-1" />
                        Mostrar la contraseña
                    </div>
                    <div class="p-4 text-red-600">
                        <p v-if="error">Erantzun okerra</p>
                    </div>
                    <div class="flex justify-end p-4">
                        <button
                            class="bg-gray-300 text-black px-4 py-1 rounded hover:border-blue-600 border border-gray-400 mr-2"
                            type="submit">
                            Baieztatu
                        </button>
                        <button
                            class="bg-gray-300 text-black px-4 py-1 rounded hover:border-blue-600 border border-gray-400"
                            @click="closeContraseña">
                            Cancelar
                        </button>
                    </div>
                </form>
            </div>
        </div>
        <div class="bg-gray-200 shadow-lg rounded-b-lg"></div>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import { usePruebasStore } from "../../../stores/pruebasStore";
import { usePartidaStore } from "../../../stores/partidaStore";

// Imagenes
const imgBilatu = "/media/jolastu/bilatu.png";
const imgPista = "/media/jolastu/pista.ico";

const partida = usePartidaStore();
const pruebas = usePruebasStore();

const mostrar = ref(false);
const buscarInput = ref("");
const error = ref(false);

const prueba_id = partida.bilatu_id;
const correctAnswer = pruebas.getSolucionPrueba(prueba_id);

const emit = defineEmits(['close', 'openWindowPistas','open']);

const closeContraseña = () => {
    emit('close');
};

const openWindowPistas = () => {
    emit('openWindowPistas');
};

const handleButton = () => {
    if (!buscarInput.value) return;

    if (buscarInput.value.toUpperCase() === correctAnswer.toUpperCase()) {
        emit('open');
        closeContraseña()
    } else {
        error.value = true;
        buscarInput.value = "";
    }
};

</script>
