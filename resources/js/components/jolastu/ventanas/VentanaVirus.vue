<template>
    <section
        class="mb-10 window bg-gray-300 w-2/5 h-auto absolute bottom-0 right-0 rounded-lg shadow-xl flex flex-col bg-opacity-50 border border-black border-opacity-30 z-50">
        <!-- Header -->
        <header class="flex justify-between rounded-t-lg h-9">
            <div class="flex items-center ml-2">
                <img :src="warning" alt="alert-icon" class="h-5" />
                <div class="text-sm font-semibold ml-1">Sistemaren alerta</div>
            </div>
            <div class="flex items-start h-auto">
                <button
                    class="flex justify-center items-center w-12 h-5 bg-gradient-to-b from-[#e9b8b1] via-[#bd573e] to-[#e9b8b1] text-white hover:bg-gradient-to-b hover:from-[#e9b8b1] hover:via-[#e25634] hover:to-[#e9b8b1] focus:outline-none mr-3 rounded-b-md border-x border-b border-gray-600 overflow-hidden font-bold"
                    @click="closeWindowVirus">
                    x
                </button>
            </div>
        </header>

        <!-- Body -->
        <div class="flex-1 flex flex-col  bg-white mx-3 mb-3">
            <!-- Sección superior -->
            <div class="flex-1 flex items-start p-4 ">
                <img :src="warning" alt="warning-icon" class="mr-4 h-10" />
                <p class="text-lg">
                    <strong class="font-bold text-red-500">Alerta:</strong> Zure sistema birus batekin infektatu da.
                    Mehatxua kentzeko berehalako neurriak behar dira. 
                </p>
            </div>


            <!-- Sección inferior -->
            <div class="flex-3 flex items-center justify-end bg-gray-200 rounded-b-lg p-4">
                <button class="bg-gray-300 text-black px-4 py-1 rounded hover:border-blue-600  border border-gray-400"
                    @click="closeWindowVirus">
                    Aceptar
                </button>
            </div>
        </div>

        <!-- Footer -->

    </section>

</template>

<script setup>

const warning = "/media/jolastu/warning.ico"

const emit = defineEmits(["close"]);


// Cerrar la ventana
const closeWindowVirus = () => {
    emit("close");
};


</script>