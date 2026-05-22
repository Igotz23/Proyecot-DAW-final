<template>
    <section class="z-10 window w-4/5 h-9/10  absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 rounded-lg flex flex-col bg-gradient-to-b from-[#c6d8f2] to-[#a1b8e6] border border-gray-600 shadow-[6px_6px_15px_rgba(0,0,0,0.5)]">
        <header class="text-black flex justify-between rounded-t-lg h-10">
            <div class="flex items-center ml-2">
                <img :src="imageSrc" alt="" class="h-5" />
                <div class="text-sm font-semibold ml-1">{{ nombrePrueba }}</div>
            </div>
            <div class="flex items-start h-auto">
                <a href="#" @click="openWindowPistas">
                    <img :src="pista" alt="" class="h-5 mr-2 ">
                </a>
                <button
                    class="flex justify-center items-center w-12 h-5 bg-gradient-to-b from-[#e9b8b1] via-[#bd573e] to-[#e9b8b1] text-white hover:bg-gradient-to-b hover:from-[#e9b8b1] hover:via-[#e25634] hover:to-[#e9b8b1] focus:outline-none mr-3 rounded-b-md border-x border-b border-gray-600 overflow-hidden font-bold"
                    @click="closeWindow">
                    x
                </button>
            </div>
        </header>

        <!-- Componente dinámico para las pruebas -->
        <component :ethernet="ethernet" :is="activeComponent" @close="closeWindow"  @openWindowDescarga="openWindowDescarga" @openWindowMultimedia="openWindowMultimedia" />

    </section>
</template>

<script setup>
import { ref, watch, computed, markRaw, onMounted } from 'vue';

// Importar componentes
import kodea from '../../../components/jolastu/pruebas/cmd.vue';
import README from '../../../components/jolastu/archivos/README.vue';
import zifratua from '../../../components/jolastu/pruebas/cifrado.vue';
import gurutzegrama from '../../../components/jolastu/pruebas/gurutzegrama.vue';
import explorador from '../carpetas/explorador.vue';
import chat from '../../../components/jolastu/pruebas/chat.vue';
import { useProgresoPruebasStore } from "@/stores/progresoPruebasStore";
import { usePruebasStore } from "@/stores/pruebasStore";
import { storeToRefs } from "pinia";

const pista = "/media/jolastu/pista.ico"


const pruebasStore = usePruebasStore();
const { nombrePrueba } = storeToRefs(pruebasStore);
const progresoPruebas = useProgresoPruebasStore();

const props = defineProps({
    ethernet: {
        type: Boolean,
        default: '', 
    },
});

const emit = defineEmits(['close', 'openWindowDescarga', 'openWindowMultimedia','openWindowPistas']);

const ethernet = ref(props.ethernet);

// Mapa de componentes
const componentMap = {
    kodea: markRaw(kodea),
    gurutzegrama: markRaw(gurutzegrama),
    zifratua: markRaw(zifratua),
    Dokumentuak: markRaw(explorador),
    Argazkiak: markRaw(explorador),
    Bideoak: markRaw(explorador),
    Apunteak: markRaw(explorador),
    Bilduma: markRaw(explorador),
    Zakarrontzia: markRaw(explorador),
    README: markRaw(README),
    chat: markRaw(chat),
};

const activeComponent = ref(componentMap[nombrePrueba.value] || componentMap.chat);

// Componente por defecto
const defaultComponent = ref('');

watch(
    () => nombrePrueba.value,
    (newTexto) => {
        activeComponent.value = componentMap[newTexto] || componentMap.chat;
    }
);

const closeWindow = () => {
    emit('close');
};

const openWindowDescarga = () => {
    emit('openWindowDescarga');
};

const openWindowMultimedia = (nombreMultimedia) => {
    emit('openWindowMultimedia', nombreMultimedia);
};

const openWindowPistas = () => {
    emit('openWindowPistas');
};

const imageSrc = computed(() => {
    if (nombrePrueba.value === 'Bilduma' || nombrePrueba.value === 'Apunteak') {
        return '/media/jolastu/carpeta.png';
    }
    return `/media/jolastu/${nombrePrueba.value}.png`;
});

onMounted(() => {
    if (progresoPruebas.estaCompletada(1)) {
        defaultComponent.value = ''; // Vacío si está completado
    } else {
        defaultComponent.value = 'chat';
    }
});
</script>
