<template>
    <section
        class="z-10 window w-auto h-auto absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 rounded-lg flex flex-col bg-gradient-to-b from-[#c6d8f2] to-[#a1b8e6] border border-gray-600 shadow-[6px_6px_15px_rgba(0,0,0,0.5)]">
        <header class="text-black flex justify-between rounded-t-lg h-10 ">
            <div class="flex items-center ml-2">
                <img v-if="extension === 'pdf'" :src="pdf" alt=""
                    class="h-5 mr-2 " />
                <img v-if="extension === 'jpg'" :src="argazkiak" alt=""
                    class="h-4 mr-2 " />
                <img v-if="extension === 'mp4'" :src="bideoak" alt="" class="h-5 mr-2 " />

                <div class="text-sm font-semibold ml-1">{{ nombreMultimedia }}</div>
            </div>
            <div class="flex items-start h-auto">
                <button
                    class="flex justify-center items-center w-12 h-5 bg-gradient-to-b from-[#e9b8b1] via-[#bd573e] to-[#e9b8b1] text-white hover:bg-gradient-to-b hover:from-[#e9b8b1] hover:via-[#e25634] hover:to-[#e9b8b1] focus:outline-none mr-3 rounded-b-md border-x border-b border-gray-600 overflow-hidden font-bold"
                    @click="closeWindowMultimedia">
                    x
                </button>
            </div>
        </header>

        <section class="flex h-full bg-gray-100 justify-around items-center mx-2 mb-2 border border-gray-400 overflow-auto">
            <iframe v-if="extension === 'pdf'" :src="`/media/jolastu/Explorador/Apunteak/${nombreMultimedia}`"
                class="w-[940px] h-[528.75px]"></iframe>
            <img v-if="extension === 'jpg' || 'png'" :src="`/media/jolastu/Explorador/Bilduma/${nombreMultimedia}`"
                class="max-w-full max-h-full object-contain" alt="">
            <img v-if="extension === 'jpg' || 'png'" :src="`/media/jolastu/Explorador/Argazkiak/${nombreMultimedia}`"
                class="max-w-full max-h-full object-contain" alt="">
            <video v-if="extension === 'mp4'" :src="`/media/jolastu/Explorador/Videos/${nombreMultimedia}`"
                class="w-full h-full" controls autoplay playsinline>
            </video>
        </section>
    </section>
</template>

<script setup>
import { ref, watch } from 'vue';
import { usePruebasStore } from "@/stores/pruebasStore";
import { storeToRefs } from "pinia";

const pruebasStore = usePruebasStore();
const { nombreMultimedia } = storeToRefs(pruebasStore);

const pdf = "/media/jolastu/Explorador/pdf.png"
const argazkiak = "/media/jolastu/Argazkiak.png"
const bideoak = "/media/jolastu/Bideoak.png"

const extension = ref('')

watch(
    () => nombreMultimedia.value,
    (newValue) => {
        if (!newValue) return; // Evitar valores vacíos o undefined

       nombreMultimedia.value = newValue;

        // Obtener la extensión del archivo
        const partes = newValue.split(".");
        extension.value = partes.length > 1 ? partes.pop().toLowerCase() : "";

    },
    { immediate: true }
);


const emit = defineEmits(['close']);

const closeWindowMultimedia = () => {
    emit('close');
};

</script>
