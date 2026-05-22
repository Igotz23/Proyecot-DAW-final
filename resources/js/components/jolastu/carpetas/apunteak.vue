<template>
    <main class="flex-grow w-8/10">
        <div class="flex bg-gray-100 border-b border-gray-300 text-gray-700 font-semibold text-sm px-4 py-2">
            <div class="w-2/5">Izena</div>
            <div class="w-1/5">Aldaketa data</div>
            <div class="w-1/5">Mota</div>
            <div class="w-1/5">Tamaina</div>
        </div>

        <div class="divide-y divide-gray-300 text-gray-800 text-sm">
            <a v-for="documento in documentos" :key="documento.id" class="flex items-center px-4 py-2 hover:bg-blue-100 cursor-pointer"
                @click="openWindowMultimedia(`${documento.nombre}.pdf`)">
                <div class="w-2/5 flex items-center gap-2">
                    <img :src="pdf" class="w-4 h-4" alt="icono">
                    <p>{{documento.nombre}}</p>
                </div>
                <div class="w-1/5">{{documento.aldaketa_data}}</div>
                <div class="w-1/5">{{documento.mota}}</div>
                <div class="w-1/5">{{documento.tamaina}}</div>
            </a>
        </div>
    </main>
</template>

<script setup>

const pdf = "/media/jolastu/Explorador/pdf.png"

const emit = defineEmits(['openWindowMultimedia', 'fileSelected']);

const openWindowMultimedia = (nombreMultimedia) => {
    emit('openWindowMultimedia', nombreMultimedia);
};

const documentos = [
    { id: 1, nombre: "Manual de Cifrado César", aldaketa_data:"04/03/2025 08:59 AM", mota:"PDF", tamaina:"486 KB" },
    { id: 2, nombre: "Manual de Cifrado Atbash", aldaketa_data:"29/1/2025 12:31 PM", mota:"PDF", tamaina:"385 KB" },
    { id: 3, nombre: "Manual de Cifrado A1Z26", aldaketa_data:"02/09/2025 08:59 AM", mota:"PDF", tamaina:"491 KB" },
]
</script>
