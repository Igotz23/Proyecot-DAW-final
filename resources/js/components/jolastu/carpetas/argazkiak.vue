<template>
    <main class="flex-grow p-3 w-8/10">
        <div class="grid grid-cols-5 gap-4">
            <a v-for="(imagen, index) in descripcion_array" :key="index"
                class="flex flex-col items-center p-4 hover:bg-gray-200 cursor-pointer"
                @click="openWindowMultimedia(imagen)">
                <img :src="`${ruta}${imagen}`" class="h-20 object-contain" />
                <span class="text-sm">{{ imagen }}</span>
            </a>
        </div>
    </main>
</template>

<script setup>
import { usePruebasStore } from "../../../stores/pruebasStore";
import { usePartidaStore} from "../../../stores/partidaStore";

const partida = usePartidaStore();

const ruta = "/media/jolastu/Explorador/Bilduma/"

const pruebas = usePruebasStore();

const prueba_id = partida.bilatu_id
const descripcion = pruebas.getPruebaDescripcion(prueba_id)

const descripcion_array = JSON.parse(descripcion)

const emit = defineEmits(['openWindowMultimedia', 'fileSelected']);

const openWindowMultimedia = (nombreMultimedia) => {
    emit('openWindowMultimedia', nombreMultimedia);
};
</script>