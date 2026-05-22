<template>
    <section
        class="pointer-events-auto z-[999] bg-gradient-to-b from-[#c6d8f2] to-[#a1b8e6] border border-gray-600 shadow-[6px_6px_15px_rgba(0,0,0,0.5)] w-2/6 h-2/6 absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 rounded-lg flex flex-col">
        <header class="text-black flex justify-between rounded-t-lg h-9">
            <div class="flex items-center ml-3">
                <img :src="pista" alt="" class="h-5" />
                <div class="text-sm font-semibold ml-1">Pista</div>
            </div>
            <div class="flex ">
                <img src="" alt="" class="h-5 mr-2">
                <button
                    class="flex justify-center items-center w-12 h-5 bg-gradient-to-b from-[#e9b8b1] via-[#bd573e] to-[#e9b8b1] text-white hover:bg-gradient-to-b hover:from-[#e9b8b1] hover:via-[#e25634] hover:to-[#e9b8b1] focus:outline-none mr-3 rounded-b-md border-x border-b border-gray-600 overflow-hidden font-bold"
                    @click="closeWindow">
                    x
                </button>
            </div>
        </header>
        <div class="flex flex-1 flex-row justify-between mx-2 mb-2 bg-white border border-gray-400">

            <div v-if="pistaAleatoria" class="w-3/6 p-2 flex items-center overflow-hidden break-words">
                <!-- Aquí puedes mostrar la pista aleatoria -->
                <p class="text-justify">{{ pistaAleatoria }}</p>
            </div>

            <div v-else class="w-3/6 p-2 flex items-center overflow-hidden break-words">
                <p>Ez dago pistarik orri honetarako</p>
            </div>
            <div class="w-3/6 my-auto">
                <img :src="clippy" alt="Clippy" class="w-full">
            </div>
        </div>
    </section>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { usePistasStore } from "../../../stores/pistasStore";
import { usePruebasStore } from "../../../stores/pruebasStore";
import { useSonidosStore } from "../../../stores/sonidosStore";
import { usePartidaStore } from '../../../stores/partidaStore';
import { storeToRefs } from "pinia";

const pista = "/media/jolastu/pista.ico"
const clippy = "/media/jolastu/clippy.png"

const pistaAleatoria  = ref('');

const partidaStore = usePartidaStore();

const sonidos = useSonidosStore();
const pistas = usePistasStore();
const prueba = usePruebasStore();

const nombrePrueba = prueba.nombrePrueba

const prueba_id = ref('');

if (nombrePrueba === "chat") {
    prueba_id.value = partidaStore.asmakizuna_id
} else {
    prueba_id.value = prueba.getPruebaId(nombrePrueba, partidaStore.dificultad);
}

const emit = defineEmits(['closeWindowPista']);

const closeWindow = () => {
    emit('closeWindowPista');
    sonidos.stopAll()
};

onMounted(async () => {
  await pistas.fetchPistas(prueba_id.value);

  if (pistas.pistas.length) {
    const pista = pistas.getPistaAleatoria();
    pistaAleatoria.value = pista.pista
    sonidos.play(pista.id)
  }
});

</script>
