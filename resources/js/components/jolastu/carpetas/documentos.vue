<template>
    <section class="flex-grow  bg-white w-8/10">
        <main class="flex-grow">
            <div class="flex bg-gray-100 border-b border-gray-300 text-gray-700 font-semibold text-sm px-4 py-2">
                <div class="w-2/5">Izena</div>
                <div class="w-1/5">Aldaketa data</div>
                <div class="w-1/5">Mota</div>
                <div class="w-1/5">Tamaina</div>
            </div>

            <!-- Lista de archivos -->
            <div class="divide-y divide-gray-300 text-gray-800 text-sm">
                <a class="flex items-center px-4 py-2 hover:bg-blue-100 cursor-pointer" @click="openWindowMultimedia('katuen_abestia.pdf')">
                    <div class="w-2/5 flex items-center gap-2">
                        <img :src="pdf" class="w-4 h-4" alt="icono">
                        <p>katuen_abestia</p>
                    </div>
                    <div class="w-1/5">2/9/2025 8:59</div>
                    <div class="w-1/5">PDF</div>
                    <div class="w-1/5">491 KB</div>
                </a>
            </div>
        </main>
    </section>
</template>

<script setup>

const pdf = "/media/jolastu/Explorador/pdf.png"

const emit = defineEmits(['openWindowMultimedia','fileSelected']);

const openWindowMultimedia = (nombreMultimedia) => {
    emit('openWindowMultimedia', nombreMultimedia); 
};
</script>
