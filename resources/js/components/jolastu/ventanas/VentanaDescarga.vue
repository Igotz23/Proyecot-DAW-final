<template>
  <section
    class="pointer-events-auto window w-2/6 h-2/5 absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 rounded-lg flex flex-col z-40 bg-gradient-to-b from-[#c6d8f2] to-[#a1b8e6] border border-gray-600 shadow-[6px_6px_15px_rgba(0,0,0,0.5)]">
    <header class="text-black flex justify-between rounded-t-lg h-9">
      <div class="flex items-center ml-3 ">
        <img alt="" class="h-5" />
        <div class="text-sm font-semibold">Flee!</div>
      </div>
      <div class="flex ">
        <a href="#"><img src="" alt="" class="h-5 mr-2" /></a>

        <button
          class="flex justify-center items-center w-12 h-5 bg-gradient-to-b from-[#e9b8b1] via-[#bd573e] to-[#e9b8b1] text-white hover:bg-gradient-to-b hover:from-[#e9b8b1] hover:via-[#e25634] hover:to-[#e9b8b1] focus:outline-none mr-3 rounded-b-md border-x border-b border-gray-600 overflow-hidden font-bold"
          @click="closeWindow">
          x
        </button>
      </div>
    </header>

    <!-- Contenedor del contenido de la instalación -->
    <div class="flex-1 flex flex-col  bg-white mx-2 mb-2 border border-gray-400">
      <div class="bg-white w-full flex p-4 justify-between border-b border-b-gray-400">
        <p>
          <strong>{{ texto }}</strong><br>
          &nbsp;&nbsp;Please wait
        </p>
        <img :src="flee_negro" alt="" class="h-10">
      </div>
      <div class="w-full bg-gray-100 flex flex-1 flex-col p-4">
        <div class="w-full bg-gray-300 rounded-sm h-5 overflow-hidden border border-gray-400 mb-2">
          <div id="progress-bar" class="h-full bg-green-500 transition-all duration-100 ease-in-out"
            :style="{ width: progress + '%' }">
          </div>
        </div>
        <div class="text-sm font-semibold text-gray-700">{{ progress }}%</div>

      </div>
      <div class="flex items-center justify-end bg-gray-100 rounded-b-lg p-4 border-t border-t-gray-400">
        <button class="bg-gray-300 text-black px-4 py-1 rounded hover:border-blue-600  border border-gray-400"
          @click="closeWindowVirus">
          Cancelar
        </button>
      </div>
    </div>

  </section>

</template>

<script setup>
import { ref, onMounted } from "vue";
import { useProgresoPruebasStore } from "../../../stores/progresoPruebasStore";
import { usePartidaStore } from '../../../stores/partidaStore';
import { useDenboraStore } from "../../../stores/denboraStore";
import { usePruebasStore } from "../../../stores/pruebasStore";
import { storeToRefs } from "pinia";
import { useAuthStore } from '@/stores/authStore';
import Swal from 'sweetalert2';
import { useRouter } from 'vue-router';

const flee_negro = "/media/Flee_logo_negro.png"

const partidaStore = usePartidaStore();
const authStore = useAuthStore();
const pruebasStore = usePruebasStore();
const denboraStore = useDenboraStore();
const progresoPruebas = useProgresoPruebasStore();

const dificultad = partidaStore.dificultad
const tiempo = denboraStore.getTiempo
const router = useRouter();


const { nombrePrueba } = storeToRefs(pruebasStore);

const emit = defineEmits(['close', 'guardarPartida', 'open']);

const progress = ref(0);
const texto = ref("")

//mensaje de victoria
const zorionakMezua = () => {
  const username = authStore.user?.username.toUpperCase();
  const tiempoFormateado = denboraStore.formatoTiempo(tiempo, dificultad)

  Swal.fire({
    title: 'ZORIONAK ' + username + ' BIRUSA EZABATU DUZU!🎉',
    html: 'Partida amaitu duzu!<br> Zure denbora <b>' + tiempoFormateado + '</b>',
    icon: 'success',
    confirmButtonText: 'Okey',
    timer: 5000,
    timerProgressBar: true,
  }).then(() => {

    router.push('/');
  });
};


const progressBar = () => {
  let interval = setInterval(() => {

    if (nombrePrueba.value == "chat") {
      texto.value = "Instalando..."
      if (progress.value < 100) {
        progress.value += 4;
        if (progress.value >= 70 && progress.value < 74) {
          emit("open");
        }

      } else {
        clearInterval(interval);

        setTimeout(() => {
          progresoPruebas.completarPrueba(partidaStore.asmakizuna_id);
          emit("close");
        }, 1000);
      }
    } else if (nombrePrueba.value == "bilatu") {
      texto.value = "Deszifratzen..."
      if (progress.value < 100) {
        progress.value += 4;
      } else {
        clearInterval(interval);
        setTimeout(() => {
          progresoPruebas.completarPrueba(partidaStore.bilatu_id);
          emit("close");
        }, 1000);
      }
    } else {
      texto.value = "Desinstalando..."
      if (progress.value < 100) {
        progress.value += 4;
      } else {
        clearInterval(interval);
        setTimeout(() => {
          emit("guardarPartida");

          emit("close");
          setTimeout(() => {
            zorionakMezua();
          }, 2000);
        }, 1000);
      }
    }

  }, 100);
};

const closeWindow = () => {
};


onMounted(() => {
  progressBar();
});
</script>