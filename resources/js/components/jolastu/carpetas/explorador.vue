<template>
    <section class="flex-grow mx-2 mb-2 bg-white shadow-lg border border-gray-400">
        <!-- Barra de direcciones -->
        <div class="flex items-center p-2 border-t border-gray-300 bg-gray-50 h-1/10">
            <span v-if="nombrePrueba === 'Apunteak' || nombrePrueba === 'Bilduma'"
                class="text-gray-600 mr-2 flex-grow px-2 py-1 border border-gray-300 rounded-lg">
                Gogokoak > {{ nombrePrueba }}
            </span>
            <span
                v-else-if="nombrePrueba === 'Bideoak' || nombrePrueba === 'Dokumentuak' || nombrePrueba === 'Argazkiak'"
                class="text-gray-600 mr-2 flex-grow px-2 py-1 border border-gray-300 rounded-lg">
                Liburutegia > {{ nombrePrueba }}
            </span>
            <span v-else class="text-gray-600 mr-2 flex-grow px-2 py-1 border border-gray-300 rounded-lg">
                {{ nombrePrueba }}
            </span>
            <input type="text" class="px-2 py-1 border border-gray-300 rounded-lg focus:outline-none"
                placeholder="Buscar">
        </div>
        <!-- Contenido principal -->
        <div class="flex h-9/10">
            <!-- Barra lateral (accesos rápidos) -->
            <aside class="w-2/10 bg-gray-100 p-3 border-r border-gray-300">
                <div class="hover:bg-gray-400 rounded p-1 flex cursor-pointer">
                    <img :src="favoritos" alt="" class="h-5 mr-1">
                    <p class="">Gogokoak</p>
                </div>
                <div class="px-4 pb-8">
                    <a class="hover:bg-gray-400 rounded p-1 flex cursor-pointer items-center"
                        @click="HandleClick('Apunteak')"
                        :class="{ 'bg-gray-300': activeComponent === componentMap['Apunteak'] }">
                        <img :src="carpeta" alt="" class="h-5 mr-1">
                        <p class="">Apunteak</p>
                    </a>
                    <a class="hover:bg-gray-400 rounded p-1 flex cursor-pointer items-center"
                        @click="HandleClick('Bilduma')"
                        :class="{ 'bg-gray-300': activeComponent === componentMap['Bilduma'] }">
                        <img :src="carpeta" alt="" class="h-5 mr-1">
                        <p class="">Bilduma</p>
                    </a>
                </div>
                <div class="hover:bg-gray-400 rounded p-1 flex cursor-pointer items-center">
                    <img :src="explorador_de_archivos" alt="" class="h-5 mr-1">
                    <p class="">Liburutegia</p>
                </div>
                <div class="px-4">
                    <a class="hover:bg-gray-400 rounded p-1 flex cursor-pointer items-center"
                        @click="HandleClick('Dokumentuak')"
                        :class="{ 'bg-gray-300': activeComponent === componentMap['Dokumentuak'] }">
                        <img :src="dokumentuak" alt="" class="h-5 mr-1">
                        <p class="">Dokumentuak</p>
                    </a>
                    <a class="hover:bg-gray-400 rounded p-1 flex cursor-pointer items-center"
                        @click="HandleClick('Argazkiak')"
                        :class="{ 'bg-gray-300': activeComponent === componentMap['Argazkiak'] }">
                        <img :src="argazkiak" alt="" class="h-4 mr-1">
                        <p class="">Argazkiak</p>
                    </a>
                    <a class="hover:bg-gray-400 rounded p-1 flex cursor-pointer items-center"
                        @click="HandleClick('Bideoak')"
                        :class="{ 'bg-gray-300': activeComponent === componentMap['Bideoak'] }">
                        <img :src="bideoak" alt="" class="h-5 mr-1">
                        <p class="">Bideoak</p>
                    </a>
                </div>
            </aside>

            <!-- Vista de archivos -->
            <component :is="activeComponent" @openWindowMultimedia="openWindow" />

        </div>
    </section>
</template>
<script setup>
import bilduma from '../../../components/jolastu/carpetas/argazkiak.vue';
import apunteak from '../../../components/jolastu/carpetas/apunteak.vue';
import zakarrontzia from '../../../components/jolastu/carpetas/zakarrontzia.vue';
import documentos from '../../../components/jolastu/carpetas/documentos.vue';
import videos from '../../../components/jolastu/carpetas/videos.vue';
import imagenes from '../../../components/jolastu/carpetas/imagenes.vue';
import { ref, watch, markRaw } from 'vue';
import { usePruebasStore } from "@/stores/pruebasStore";
import { storeToRefs } from "pinia";

const favoritos = "/media/jolastu/Explorador/favoritos.png"
const carpeta = "/media/jolastu/carpeta.png"
const explorador_de_archivos = "/media/jolastu/explorador_de_archivos.png"
const dokumentuak = "/media/jolastu/Dokumentuak.png"
const argazkiak = "/media/jolastu/Argazkiak.png"
const bideoak = "/media/jolastu/Bideoak.png"

const pruebasStore = usePruebasStore();
const { nombrePrueba } = storeToRefs(pruebasStore);

// Función que se ejecuta al hacer clic en una prueba
const HandleClick = (textValue) => {
    // Cambia el componente activo según el nombre de la prueba
    activeComponent.value = componentMap[textValue];
    // Guarda el nombre de la prueba seleccionada en el store
    pruebasStore.setNombrePrueba(textValue);
};

// Mapa que asocia nombres de prueba con sus componentes correspondientes
const componentMap = {
    Apunteak: markRaw(apunteak),
    Bilduma: markRaw(bilduma),
    Zakarrontzia: markRaw(zakarrontzia),
    Dokumentuak: markRaw(documentos),
    Bideoak: markRaw(videos),
    Argazkiak: markRaw(imagenes),
    // Opcionalmente podrías añadir un componente por defecto como:
    // chat: markRaw(chatComponent),
};

// Componente actualmente activo, inicializado según el nombre de la prueba actual
const activeComponent = ref(componentMap[nombrePrueba.value]);

// Se observa el valor de nombrePrueba y se actualiza el componente activo cuando cambia
watch(
    () => nombrePrueba.value,
    (newTexto) => {
        // Si el nuevo texto no existe en el mapa, puede caer en un componente por defecto
        activeComponent.value = componentMap[newTexto] || componentMap.chat;
    }
);


const emit = defineEmits(['openWindowMultimedia']);

const openWindow = (nombreMultimedia) => {
    emit('openWindowMultimedia', nombreMultimedia);
};

</script>
