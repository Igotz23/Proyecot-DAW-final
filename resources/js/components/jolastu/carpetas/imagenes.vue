<template>
    <main class="flex-grow p-3 w-8/10">
        <div class="grid grid-cols-5 gap-4">
            <a v-for="imagen in imagenes" :key="imagen.id"
                class="flex flex-col items-center p-4 hover:bg-gray-200 cursor-pointer"
                @click="openWindowMultimedia(`${imagen.nombre}.jpg`)">
                <img :src="`/media/jolastu/Explorador/Argazkiak/${imagen.nombre}.jpg`" alt="" class="h-20" />
                <span class="text-sm">{{ imagen.nombre }}.jpg</span>
            </a>
        </div>

    </main>
</template>

<script setup>

const emit = defineEmits(['openWindowMultimedia', 'fileSelected']);

const openWindowMultimedia = (nombreMultimedia) => {
    emit('openWindowMultimedia', nombreMultimedia);
};

const imagenes = [
    { id: 1, nombre: "MSN" },
    { id: 2, nombre: "tesla" },
    { id: 3, nombre: "vaca" },
    { id: 4, nombre: "ave_fenix" },
    { id: 5, nombre: "bosque_tenebroso" },
    { id: 6, nombre: "san_mames" },
    { id: 7, nombre: "breaking_bad" },
]

</script>
