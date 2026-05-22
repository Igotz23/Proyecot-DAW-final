<template>
    <div v-if="verGameOver"
        class="fixed z-40 justify-center items-center bg-black h-screen w-screen top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2">
        <div class="h-screen flex flex-col justify-center items-center">
            <h1 class="text-4xl text-white text-shadow-lg">Sistema arriskuan jarri da</h1>
            <p class="text-xl text-white mt-4">Intrusioa martxan: {{ hackeoPorcentaje }}%</p>
            <div class="w-80 h-4 bg-gray-700 mt-4 rounded-lg">
                <div class="h-4 bg-green-500 rounded-lg" :style="{ width: hackeoPorcentaje + '%' }"></div>
            </div>
        </div>
    </div>

    <div v-if="gameOver"
        class="fixed z-50 justify-center items-center backdrop-blur-xl h-screen w-screen top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2">
        <div class="h-screen flex flex-col justify-center items-center">
            <h1 class="text-8xl font-mono tracking-widest font-extrabold text-red-500 drop-shadow-lg animate-pulse">GAME OVER</h1>
            <p class="mt-4 text-xl text-white text-center">
                Sistema huts egin da intrusio kritiko baten ondorioz.<br>
                Mesedez, saiatu berriro.
            </p>
            <button @click="volverMenu"
                class="mt-10 px-6 py-3 bg-white text-black font-bold rounded-full hover:bg-gray-300 transition duration-200">
                Menura bueltatu
            </button>
        </div>
    </div>

</template>

<script setup>
import { usePartidaStore } from "../../stores/partidaStore";
import { ref, onMounted } from 'vue';
import { useRouter } from 'vue-router';

const router = useRouter();

const partidaStore = usePartidaStore();
const partida_id = partidaStore.partida_id;

const hackeoPorcentaje = ref(0);
let gameOver = ref(false);
let verGameOver = ref(false);
let hackeoInterval = null;

const iniciarHackeo = () => {
    hackeoPorcentaje.value = 0;
    hackeoInterval = setInterval(() => {
        if (hackeoPorcentaje.value < 100) {
            hackeoPorcentaje.value++;
        } else {
            clearInterval(hackeoInterval);
            setTimeout(() => {
                gameOver.value = true;
            }, 1000);
        }
    }, 50);
};

const volverMenu = () => {
    partidaStore.eliminarPartida(partida_id);
    router.push('../');
}

onMounted(async () => {
    verGameOver.value = true;
    iniciarHackeo();
    setTimeout(() => {
        partidaStore.eliminarPartida(partida_id);
        router.push('../');
    }, 15000);
});
</script>
