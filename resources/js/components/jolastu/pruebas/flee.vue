<template>
    <section
        class="z-10 window w-2/5 h-2/5 absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 rounded-lg flex flex-col bg-opacity-55 backdrop-blur-xs bg-gradient-to-b from-[#c6d8f2] to-[#a1b8e6] border border-gray-600 shadow-[6px_6px_15px_rgba(0,0,0,0.5)]">
        <header class="text-black flex justify-between rounded-t-lg h-9">
            <div class="flex items-center ml-2">
                <img :src="flee" alt="" class="h-5" />
                <div class="text-sm font-semibold ml-1">flee.exe</div>
            </div>
            <div class="flex items-start h-auto">
                <button
                    class="flex justify-center items-center w-12 h-5 bg-gradient-to-b from-[#e9b8b1] via-[#bd573e] to-[#e9b8b1] text-white hover:bg-gradient-to-b hover:from-[#e9b8b1] hover:via-[#e25634] hover:to-[#e9b8b1] focus:outline-none mr-3 rounded-b-md border-x border-b border-gray-600 overflow-hidden font-bold"
                    @click="closeWindow">
                    x
                </button>
            </div>
        </header>

        <div class="flex-grow  mx-3 mb-3 bg-white">
            <div class="flex flex-col justify-center items-center mx-10 h-full">
                <div class="rounded-lg  w-full text-center">
                    <div class="text-2xl font-bold text-blue-600">{{ progreso }}/5</div>
                </div>
                <div class="mt-2 h-4 w-full bg-gray-200 rounded-full border border-gray-300">
                    <div class="h-full bg-gradient-to-r from-blue-500 to-blue-600 rounded-full transition-all duration-500 ease-out"
                        :style="{ width: `${(progreso / 5) * 100}%` }"></div>
                </div>

                <button v-if="progreso == 5" @click="endGame()"
                    class="mt-10 px-6 py-2 bg-gradient-to-b from-red-500 to-red-600 text-white rounded-md hover:from-red-600 hover:to-red-700 transition-all duration-200 shadow-md hover:shadow-lg transform ">
                    Desinstalatu
                </button>

                <button v-else
                    class="mt-10 px-6 py-2 bg-gradient-to-b from-gray-300 to-gray-300 text-white rounded-md hover:cursor-not-allowed">Desinstalatu</button>
            </div>
        </div>
    </section>

</template>

<script setup>
import { defineEmits, computed } from 'vue';
import { useProgresoPruebasStore } from "../../../stores/progresoPruebasStore";

const emit = defineEmits(['close','open']);

const flee = "/media/jolastu/flee.png"
const progresoPruebas = useProgresoPruebasStore();
const progreso = computed(() => progresoPruebas.getPruebasSuperadas.length);

const closeWindow = () => {
    emit('close');
};

const endGame = async () => {
    closeWindow()
    emit('open');
};

</script>
