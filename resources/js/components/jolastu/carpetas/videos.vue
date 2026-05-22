<template>
    <main class="flex-grow p-3 w-8/10">
        <div class="grid grid-cols-5 gap-4">
            <a v-for="video in videos" :key="video.id"
                class="flex flex-col items-center p-4 hover:bg-gray-200 cursor-pointer"
                @click="openWindowMultimedia(`${video.nombre}.mp4`)">
                <img :src="`/media/jolastu/Explorador/Videos/${video.nombre}.jpg`" alt="" class="h-20" />
                <span class="text-sm">{{ video.nombre }}.mp4</span>
            </a>
        </div>

    </main>
</template>

<script setup>

const emit = defineEmits(['openWindowMultimedia', 'fileSelected']);

const openWindowMultimedia = (nombreMultimedia) => {
    emit('openWindowMultimedia', nombreMultimedia);
};

const videos = [
    { id: 1, nombre: "neymar_highlights" },
    { id: 2, nombre: "gol_iniesta" },
    { id: 3, nombre: "soluzioa_flee" },

]

</script>
