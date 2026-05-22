<template>
    <div class="relative">
        <button @click="toggleMenu" class="p-2 text-white bg-gray-700 rounded-bl-lg focus:outline-none">
            <span class="block w-6 h-1 bg-white mb-1"></span>
            <span class="block w-6 h-1 bg-white mb-1"></span>
            <span class="block w-6 h-1 bg-white"></span>
        </button>

        <div v-if="isOpen" class="absolute right-0 mt-2 w-48 bg-white border rounded-s-lg shadow-lg transition z-[2000]">
            <div class="p-2">
                <button @click="gordePartida"
                    class="w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100 rounded">Gorde partida</button>
                <button @click="home" class="w-full text-left px-4 py-2 text-red-600 hover:bg-red-100 rounded">Itzuli
                    orri nagusira</button>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import Swal from 'sweetalert2';
import { useRouter } from 'vue-router';
import { useSonidosStore } from "../../stores/sonidosStore";

const router = useRouter();
const sonidos = useSonidosStore();

const isOpen = ref(false);

const emit = defineEmits(['guardarPartida']);

const toggleMenu = () => {
    isOpen.value = !isOpen.value;
};

const gordePartida = () => {
    isOpen.value = false
    try {
        emit('guardarPartida');

        Swal.fire({
            title: 'Partida gorde egin da!',
            icon: 'success',
            confirmButtonText: 'Aceptar'
        });
    } catch {
        Swal.fire({
            title: 'Errorea!',
            text: 'Errorea partida gordetzean',
            icon: 'error',
            confirmButtonText: 'Aceptar'
        });
    }
};

const home = () => {
    Swal.fire({
        title: 'Ziur zaude?',
        text: "Gorde gabeko aurrerapena ez da gordeko",
        icon: 'warning',
        showCancelButton: true,  // Muestra el botón de cancelar
        showDenyButton: true,    // Muestra el botón de "Denegar"

        confirmButtonText: 'Bai',
        cancelButtonText: 'Ez',
        denyButtonText: 'Gorde partida',

    }).then((result) => {
        if (result.isConfirmed) {
            router.push('/');
        } else if (result.isDismissed) {
        }
        else if (result.isDenied) {
            gordePartida();
            router.push('/');
        }

    });
};
</script>