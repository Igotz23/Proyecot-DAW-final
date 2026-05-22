<template>
    <div
        class="absolute bottom-11 left-0 w-3/12 h-3/5 bg-gradient-to-b from-[#434d58] to-[#a5bed9] text-white shadow-xl rounded-lg overflow-hidden flex border border-gray-700">
        <div class="bg-white w-7/12 m-2 rounded-lg text-black p-1 ">
            <div @click="OpenWindowBuscaMinas"
                class="flex items-center w-full hover:bg-blue-300 border hover:bg-opacity-60 border-blue-400 rounded-md border-opacity-0 hover:border-opacity-100 cursor-pointer mb-2">
                <img :src="busca_minas" alt="" class="h-10">
                <p class="text-sm ml-2">Mina Bilatzailea</p>
            </div>
            <div @click="OpenWindowCalculadora"
                class="flex items-center w-full hover:bg-blue-300 border hover:bg-opacity-60 border-blue-400 rounded-md border-opacity-0 hover:border-opacity-100 cursor-pointer mb-2">
                <img :src="calculadora" alt="" class="h-10">
                <p class="text-sm ml-2">Kalkulagailua</p>
            </div>
        </div>
        <div class="w-5/12 flex flex-col justify-between my-2 mr-2">
            <div class="rounded-lg">
                <div class="flex justify-center">
                    <span
                        class="h-16 w-16 bg-center bg-cover bg-no-repeat transition-all duration-500 ease-in-out rounded-md"
                        :style="{ backgroundImage: `url('${hoveredImage || imageUrl}')` }">
                    </span>
                </div>
                <ul class="mt-6">
                    <li class="text-sm py-2 pl-3">{{ username }}</li>
                    <li v-for="item in carpetas" :key="item">
                        <a class="pl-3 py-2 flex hover:bg-blue-300 border hover:bg-opacity-60 border-blue-400 rounded-md border-opacity-0 hover:border-opacity-100 cursor-pointer text-sm"
                            @mouseover="hoveredImage = `/media/jolastu/${item}.png`"
                            @mouseleave="hoveredImage = null" @click="OpenWindowPrueba(item)">
                            {{ item }}
                        </a>
                    </li>
                </ul>
            </div>
            <button
                class=" rounded-sm w-fit text-center text-sm bg-gradient-to-b from-[#ffffff57] via-[#ffffff00] to-[#ffffff57] text-white hover:bg-gradient-to-b hover:from-[#e9b8b1] hover:via-[#e25634] hover:to-[#e9b8b1] focus:outline-none mr-3  border border-black border-opacity-40 overflow-hidden"
                @click="amatatu">
                <p class="px-1">Amatatu</p>
            </button> 
        </div>


    </div>
</template>

<script setup>
import { storeToRefs } from 'pinia';
import { useAuthStore } from "../../../stores/authStore";
import { computed, ref } from 'vue';

const busca_minas = "/media/jolastu/busca_minas.png"
const calculadora = "/media/jolastu/calculadora.png"

const hoveredImage = ref(null);

const authStore = useAuthStore();

const { user } = storeToRefs(authStore);

const imageUrl = computed(() => user.value?.imagen);

const username = computed(() => user.value?.username);

const carpetas = ['Dokumentuak', 'Argazkiak', 'Bideoak'];

const emit = defineEmits(['amatatu','closeWindowWindows', 'openCarpeta', 'openBuscaminas', 'openCalculadora']);

const OpenWindowPrueba = (nombreCarpeta) => {
    emit('openCarpeta', nombreCarpeta);
    emit('closeWindowWindows');
};

const OpenWindowBuscaMinas = () => {
    emit('openBuscaminas');
    emit('closeWindowWindows');
};

const OpenWindowCalculadora = () => {
    emit('openCalculadora');
    emit('closeWindowWindows');
};

const amatatu = () => {
    emit('amatatu');
};

</script>
