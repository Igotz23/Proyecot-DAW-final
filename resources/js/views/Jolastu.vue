<template>
  <div class="bg-black w-full h-full absolute z-50 flex flex-col justify-center landscape:hidden opacity-85">
    <img class=" self-center" :src="gif" alt="">
    <p class="text-white self-center">Gailua biratu</p>
  </div>

  <body class="h-screen flex flex-col " :class="{ 'pointer-events-none': isVisibleBuscar || isVisiblePistas || isVisibleDescarga}">

    <VentanaVirus v-if="isVisibleVirus" @close="closeWindowVirus" @open="openWindowVirus"></VentanaVirus>
    <VentanaDescarga v-if="isVisibleDescarga" @close="closeWindowDescarga(); closeWindowPrueba();"@open="openWindowVirus" @guardarPartida="guardarPartida"></VentanaDescarga>
    <VentanaPrueba v-if="isVisiblePrueba" :style="{ zIndex: zIndexPrueba }" :ethernet="ethernet" @close="closeWindowPrueba" @openWindowDescarga="openWindowDescarga" @openWindowMultimedia="opemWindowMultimedia" @openWindowPistas="openWindowPistas"></VentanaPrueba>
    <VentanaMultimedia v-if="isVisibleMultimedia" :style="{ zIndex: zIndexMultimedia }" @close="closeWindowMultimedia"></VentanaMultimedia>
    <VentanaWindows v-if="isVisibleWindows" :style="{ zIndex: zIndexWindows }" @openCarpeta="openWindowPrueba" @openBuscaminas="openWindowBuscaMinas" @closeWindowWindows="closeWindowWindows" @amatatu="amatatu" @openCalculadora="openWindowCalculadora"> </VentanaWindows>
    <VentanaBuscaMinas v-if="isVisibleBuscaMinas" @close="closeWindowBuscaMinas" :style="{ zIndex: zIndexBuscaMinas }"></VentanaBuscaMinas>
    <pistas v-if="isVisiblePistas" @closeWindowPista="closeWindowPista" />
    <GameOver v-if="isVisibleGameOver"></GameOver>
    <Mensaje v-if="isVisibleMessage" @cerrarMensaje="cerrarMensaje"></Mensaje>
    <Buscar v-if="isVisibleBuscar" @close="closeBuscar" @openWindowPistas="openWindowPistas" @open="openWindowDescarga"></Buscar>
    <Flee v-if="isVisibleFlee" @close="closeWindowFlee" @open="openWindowDescarga" :style="{ zIndex: zIndexFlee }"></Flee>
    <VentanaCalculadora v-if="isVisibleCalculadora" @close="closeCalculadora" :style="{ zIndex: zIndexCalculadora }"></VentanaCalculadora>


    <div class="bg-center bg-cover h-screen flex flex-col" :style="{backgroundImage: `url(${fondo})`,backgroundSize: 'cover',backgroundPosition: 'center',backgroundRepeat: 'no-repeat'}">
      <div v-if="isVisibleBuscar || isVisiblePistas"
        class="absolute inset-0 bg-black bg-opacity-60 z-[900] pointer-events-none"></div>
      <section class="flex justify-between">
        <div>
          <a href="#" @click="openWindowPrueba('Zakarrontzia')"
            class="flex flex-col items-center px-4 hover:bg-white border-2  border-gray-300 hover:bg-opacity-30 rounded-md border-opacity-0 hover:border-opacity-100 w-28 mt-1">
            <img :src="zakarrontzia" alt="" class="h-14 ">
            <p class="text-sm text-white text-shadow-lg">Zakarrontzia</p>
          </a>
        </div>
        <div>
          <Menu @guardarPartida="guardarPartida"></Menu>
        </div>
      </section>

      <section>
        <div class="flex items-center mb-5 mt-5">
          <a href="#" @click="openWindowPrueba('Apunteak')"
            class="flex flex-col justify-center items-center hover:bg-white border-2 hover:bg-opacity-30 border-gray-300 rounded-md border-opacity-0 hover:border-opacity-100 w-28 ">
            <img :src="carpeta" alt="" class="h-14">
            <p class="text-sm text-white text-shadow-lg text-center">Apunteak</p>
          </a>
          <a href="#" @click="openWindowPrueba('Bilduma')"
            class="flex flex-col justify-center items-center hover:bg-white border-2 hover:bg-opacity-30 border-gray-300 rounded-md border-opacity-0 hover:border-opacity-100 w-28">
            <img :src="carpeta" alt="" class="h-14">
            <p class="text-sm text-white text-shadow-lg text-center">Bilduma</p>
          </a>
          <a href="#" @click="openWindowPrueba('README')"
            v-show="progresoPruebas.estaCompletada(partidaStore.asmakizuna_id)"
            class="flex flex-col justify-center items-center hover:bg-white border-2 hover:bg-opacity-30 border-gray-300 rounded-md border-opacity-0 hover:border-opacity-100 w-28">
            <img :src="README" alt="" class="h-14">
            <p class="text-sm text-white text-shadow-lg text-center">README.txt</p>
          </a>
        </div>

        <div class="flex items-center mb-5 mt-5">
          <a href="#"
            v-show="!progresoPruebas.estaCompletada(partidaStore.bilatu_id) && progresoPruebas.estaCompletada(partidaStore.asmakizuna_id)"
            @click="openBuscar('bilatu')"
            class="flex flex-col justify-center items-center hover:bg-white border-2 hover:bg-opacity-30 border-gray-300 rounded-md border-opacity-0 hover:border-opacity-100 w-28">
            <img :src="`/media/jolastu/bilatu.png`" alt="" class="h-14" />
            <p class="text-sm text-white text-shadow-lg text-center">bilatu.exe</p>
          </a>
          <a href="#"
            v-show="!progresoPruebas.estaCompletada(partidaStore.zifratua_id) && progresoPruebas.estaCompletada(partidaStore.asmakizuna_id)"
            @click="openWindowPrueba('zifratua')"
            class="flex flex-col justify-center items-center hover:bg-white border-2 hover:bg-opacity-30 border-gray-300 rounded-md border-opacity-0 hover:border-opacity-100 w-28">
            <img :src="`/media/jolastu/zifratua.png`" alt="" class="h-14" />
            <p class="text-sm text-white text-shadow-lg text-center">zifratua.exe</p>
          </a>
          <a href="#"
            v-show="!progresoPruebas.estaCompletada(partidaStore.gurutzegrama_id) && progresoPruebas.estaCompletada(partidaStore.asmakizuna_id)"
            @click="openWindowPrueba('gurutzegrama')"
            class="flex flex-col justify-center items-center hover:bg-white border-2 hover:bg-opacity-30 border-gray-300 rounded-md border-opacity-0 hover:border-opacity-100 w-28">
            <img :src="`/media/jolastu/gurutzegrama.png`" alt="" class="h-14" />
            <p class="text-sm text-white text-shadow-lg text-center">gurutzegrama.exe</p>
          </a>
          <a href="#"
            v-show="!progresoPruebas.estaCompletada(partidaStore.kodea_id) && progresoPruebas.estaCompletada(partidaStore.asmakizuna_id)"
            @click="openWindowPrueba('kodea')"
            class="flex flex-col justify-center items-center hover:bg-white border-2 hover:bg-opacity-30 border-gray-300 rounded-md border-opacity-0 hover:border-opacity-100 w-28">
            <img :src="`/media/jolastu/kodea.png`" alt="" class="h-14" />
            <p class="text-sm text-white text-shadow-lg text-center">kodea.exe</p>
          </a>
        </div>

        <div class="flex items-center mb-5 mt-5">
          <a href="#" v-show="progresoPruebas.estaCompletada(partidaStore.asmakizuna_id)" @click="openFlee()"
            class="flex flex-col justify-center items-center hover:bg-white border-2 hover:bg-opacity-30 border-gray-300 rounded-md border-opacity-0 hover:border-opacity-100 w-28">
            <img :src="flee" alt="" class="h-14" />
            <p class="text-sm text-white text-shadow-lg text-center">flee.exe</p>
          </a>
        </div>
      </section>

      <section
        class="bg-opacity-55 h-11 absolute bottom-0 w-full flex justify-between border-t-2 border-black border-opacity-40 backdrop-blur-xs ">
        <div class="flex justify-center content-center">
          <a href="#" class="flex items-center p-3  border-x border-black border-opacity-0 hover:border-opacity-40"
            @click="toggleWindowWindows()" :class="isVisibleWindows === true
              ? 'bg-white bg-opacity-30 border-black border-opacity-60 hover:bg-opacity-40'
              : 'border-gray-700 hover:border-opacity-90'">
            <img :src="windows" alt="" class="h-9 ">
          </a>
          <a @click="openMensaje" href="#"
            class="flex items-center p-3 border-x border-black border-opacity-0 hover:border-opacity-40">
            <img :src="explorador" alt="" class="h-8">
          </a>
          <a href="#" @click="openWindowPrueba('chat')" class="flex items-center p-3 border-x border-opacity-0" :class="nombrePrueba === 'chat'
            ? 'bg-white bg-opacity-30 border-black border-opacity-60 hover:bg-opacity-40'
            : 'border-gray-700 hover:border-opacity-90'">
            <img :src="chat" alt="" class="h-8" />
          </a>
          <a href="#" v-if="isVisiblePrueba && nombrePrueba != 'chat'" @click="openWindowPrueba(nombrePrueba)"
            class="flex items-center p-3 hover:bg-opacity-40 bg-white bg-opacity-30 border-x border-black border-opacity-60">
            <img :src="`/media/jolastu/${imagenPrueba}.png`" alt="" class="h-8" />
          </a>
          <a href="#" v-if="isVisibleMultimedia" @click="opemWindowMultimedia(nombreMultimedia)"
            class="flex items-center p-3 hover:bg-opacity-40 bg-white bg-opacity-30 border-x border-black border-opacity-60">
            <img :src="`/media/jolastu/${imagenMultimedia}.png`" alt="" class="h-8" />
          </a>
          <a href="#" v-if="isVisibleBuscaMinas" @click="openWindowBuscaMinas"
            class="flex items-center p-3 hover:bg-opacity-40 bg-white bg-opacity-30 border-x border-black border-opacity-60">
            <img :src="`/media/jolastu/busca_minas.png`" alt="" class="h-8" />
          </a>
          <a href="#" v-if="isVisibleFlee" @click="openFlee"
            class="flex items-center p-3 hover:bg-opacity-40 bg-white bg-opacity-30 border-x border-black border-opacity-60">
            <img :src="`/media/jolastu/flee.png`" alt="" class="h-8" />
          </a>
          <a href="#" v-if="isVisibleDescarga" @click="openWindowDescarga"
            class="flex items-center p-3 hover:bg-opacity-40 bg-white bg-opacity-30 border-x border-black border-opacity-60">
            <img :src="`/media/jolastu/warning.ico`" alt="" class="h-8" />
          </a>
          <a href="#" v-if="isVisibleCalculadora" @click="openWindowCalculadora"
            class="flex items-center p-3 hover:bg-opacity-40 bg-white bg-opacity-30 border-x border-black border-opacity-60">
            <img :src="`/media/jolastu/calculadora.png`" alt="" class="h-8" />
          </a>
          <a href="#" v-if="isVisibleBuscar"
            class="flex items-center p-3 hover:bg-opacity-40 bg-white bg-opacity-30 border-x border-black border-opacity-60">
            <img :src="`/media/jolastu/bilatu.png`" alt="" class="h-8" />
          </a>
          <a href="#" v-if="isVisiblePistas" @click="openWindowPistas"
            class="flex items-center p-3 hover:bg-opacity-40 bg-white bg-opacity-30 border-x border-black border-opacity-60">
            <img :src="`/media/jolastu/pista.ico`" alt="" class="h-8" />
          </a>
        </div>

        <div class="text-white flex justify-center items-center p-2">
          <button class="p-1 h-10 border-x border-gray-700 border-opacity-0 hover:border-opacity-90">
            <img v-if="ethernet" :src="ethernet_on" alt="" class="h-5" />
            <img v-else :src="ethernet_off" alt="" class="h-5" />

          </button>
          <button class="p-1 h-10 border-x  border-gray-700 border-opacity-0 hover:border-opacity-90"
            @click="alternarVolumen">
            <img v-if="volume_off" :src="volume_off_img" alt="" class="h-5" />
            <img v-else :src="volume_on" alt="" class="h-5" />
          </button>
          <div class="w-20 text-center">
            <p class="text-base">{{ denboraStore.getTiempoFormateado }}</p>
          </div>
        </div>
      </section>
    </div>
  </body>
</template>

<script setup>
import { ref, onMounted, onUnmounted, watch } from 'vue';
import Menu from '../components/jolastu/Menu.vue';
import VentanaVirus from '../components/jolastu/ventanas/VentanaVirus.vue';
import VentanaDescarga from "../components/jolastu/ventanas/VentanaDescarga.vue";
import VentanaPrueba from '../components/jolastu/ventanas/VentanaPrueba.vue';
import VentanaMultimedia from '../components/jolastu/ventanas/VentanaMultimedia.vue';
import VentanaWindows from '../components/jolastu/ventanas/VentanaWindows.vue';
import VentanaBuscaMinas from '../components/jolastu/ventanas/VentanaBuscaMinas.vue';
import VentanaCalculadora from '../components/jolastu/ventanas/VentanaCalculadora.vue';
import Flee from '../components/jolastu/pruebas/flee.vue';
import Buscar from '../components/jolastu/pruebas/buscar.vue';
import GameOver from '../components/jolastu/GameOver.vue';
import Mensaje from '../components/jolastu/Mensaje.vue';
import pistas from '../components/jolastu/ventanas/VentanaPistas.vue';
import { usePruebasStore } from "../stores/pruebasStore";
import { usePartidaStore } from "../stores/partidaStore";
import { useProgresoPruebasStore } from "../stores/progresoPruebasStore";
import { useSonidosStore } from "../stores/sonidosStore";
import { useDenboraStore } from "../stores/denboraStore";
import { storeToRefs } from "pinia";

const partidaStore = usePartidaStore();
const pruebasStore = usePruebasStore();
const progresoPruebas = useProgresoPruebasStore();
const sonidos = useSonidosStore();
const denboraStore = useDenboraStore();

const gif = "/media/jolastu/gif.gif"
const fondo = "/media/jolastu/fondo.jpg"
const zakarrontzia = "/media/jolastu/Zakarrontzia.png"
const carpeta = "/media/jolastu/carpeta.png"
const README = "/media/jolastu/README.png"
const flee = "/media/jolastu/flee.png"
const volume_on = "/media/jolastu/volume_on.png"
const volume_off_img = "/media/jolastu/volume_off.png"
const ethernet_off = "/media/jolastu/ethernet_off.png"
const ethernet_on = "/media/jolastu/ethernet_on.png"
const windows = "/media/jolastu/windows.png"
const explorador = "/media/jolastu/explorer.png"
const chat = "/media/jolastu/chat.png"

const partida_id = partidaStore.partida_id;

let contador = ref(0);
let contadorInterval = null;

const iniciarContador = () => {
  if (contadorInterval) clearInterval(contadorInterval);
  contadorInterval = setInterval(() => {
    denboraStore.decrementarTiempo();
    contador.value = denboraStore.getTiempo;
  }, 1000);
};

const guardarPartida = async () => {
  try {
    progresoPruebas.guardarProgresoPruebas(partida_id);
    await denboraStore.guardarTiempo(partida_id);
  } catch (error) {
    console.error('Error al guardar la partida:', error);
  }
};

const { nombreMultimedia } = storeToRefs(pruebasStore);
const imagenMultimedia = ref('');

const { nombrePrueba } = storeToRefs(pruebasStore);

const imagenPrueba = ref('');

const ethernet = ref(true)

const isVisibleGameOver = ref(false);
const isVisibleMultimedia = ref(false);
const isVisiblePrueba = ref(false);
const isVisibleDescarga = ref(false);
const isVisibleVirus = ref(false);
const isVisibleWindows = ref(false);
const isVisibleBuscaMinas = ref(false);
const isVisibleFlee = ref(false);
const isVisibleMessage = ref(false);
const isVisibleBuscar = ref(false);
const isVisibleCalculadora = ref(false);
const isVisiblePistas = ref(false);

const zIndexCounter = ref(10);
const zIndexPrueba = ref(0);
const zIndexMultimedia = ref(0);
const zIndexBuscaMinas = ref(0);
const zIndexWindows = ref(0);
const zIndexFlee = ref(0);
const zIndexCalculadora = ref(0);
const zIndexPistas = ref(0);

const volume_off = ref(false);

const openWindowPrueba = (textValue) => {
  pruebasStore.setNombrePrueba(textValue);
  isVisiblePrueba.value = true;
  zIndexCounter.value++;
  zIndexPrueba.value = zIndexCounter.value;

  if (textValue === "Argazkiak" || textValue === "Apunteak" || textValue === "Dokumentuak" || textValue === "Bilduma" || textValue === "Bideoak" || textValue === "Zakarrontzia") {
    imagenPrueba.value = "explorador_de_archivos";
  } else {
    imagenPrueba.value = textValue;
  }
};

const closeWindowPrueba = () => {
  isVisiblePrueba.value = false;
  nombrePrueba.value = ' '
  sonidos.stopAll()
};

const openFlee = () => {
  isVisibleFlee.value = true;
  zIndexCounter.value++;
  zIndexFlee.value = zIndexCounter.value;
};

const closeWindowFlee = () => {
  isVisibleFlee.value = false;
};

const openWindowVirus = () => {
  isVisibleVirus.value = true;
  sonidos.play("error");
};

const closeWindowVirus = () => {
  isVisibleVirus.value = false;
};

const openWindowDescarga = () => {
  isVisibleDescarga.value = true;
};

const closeWindowDescarga = () => {
  isVisibleDescarga.value = false;
  ethernet.value = false
};

const toggleWindowWindows = () => {
  isVisibleWindows.value = !isVisibleWindows.value;
  zIndexCounter.value++;
  zIndexWindows.value = zIndexCounter.value;
};

const closeWindowWindows = () => {
  isVisibleWindows.value = false;
};

const opemWindowMultimedia = (textValue) => {

  const extension = textValue.split('.')[1];
  pruebasStore.setNombreMultimedia(textValue);
  isVisibleMultimedia.value = true;

  zIndexCounter.value++;
  zIndexMultimedia.value = zIndexCounter.value;


  if (extension === "pdf") {
    imagenMultimedia.value = "pdfViewer";
  } else if (extension === "jpg") {
    imagenMultimedia.value = "foto_viewer";
  }
  else if (extension === "mp4") {
    imagenMultimedia.value = "video_viewer";
  }
};

const openMensaje = () => {
  isVisibleMessage.value = true;
};

const cerrarMensaje = () => {
  isVisibleMessage.value = false;
};

const closeWindowMultimedia = () => {
  isVisibleMultimedia.value = false;
};

const openWindowBuscaMinas = () => {
  isVisibleBuscaMinas.value = true;
  zIndexCounter.value++;
  zIndexBuscaMinas.value = zIndexCounter.value;
};

const closeWindowBuscaMinas = () => {
  isVisibleBuscaMinas.value = false;
};

const openBuscar = (textValue) => {
  closeWindowPrueba()
  isVisibleBuscar.value = true
  pruebasStore.setNombrePrueba(textValue);
};

const closeBuscar = () => {
  isVisibleBuscar.value = false
};

const openWindowCalculadora = () => {
  isVisibleCalculadora.value = true
  zIndexCounter.value++;
  zIndexCalculadora.value = zIndexCounter.value;
};

const closeCalculadora = () => {
  isVisibleCalculadora.value = false
};

const openWindowPistas = () => {
  isVisiblePistas.value = true;
  zIndexCounter.value++;
  zIndexPistas.value = zIndexCounter.value;

};

const closeWindowPista = () => {
  isVisiblePistas.value = false;
};

const alternarVolumen = () => {
  volume_off.value = !volume_off.value;
  sonidos.mute(volume_off.value);
};

const amatatu = () => {
  contador.value = 0
};

watch(contador, (nuevoValor) => {
  if (nuevoValor === 0) {
    isVisibleGameOver.value = true
  }
});

onMounted(async () => {
  sonidos.mute(false)

  await denboraStore.obtenerTiempo(partida_id);
  iniciarContador();

  await progresoPruebas.fetchProgresoPruebas(partida_id);
  await pruebasStore.fetchPruebas(partidaStore.dificultad);

  partidaStore.inicializarIds();

  if (progresoPruebas.estaCompletada(partidaStore.asmakizuna_id)) {
    isVisiblePrueba.value = false;
    ethernet.value = false
    nombrePrueba.value = ''
    imagenPrueba.value = ''
  } else {
    isVisiblePrueba.value = true;
    nombrePrueba.value = 'chat'
    imagenPrueba.value = 'chat'
  }

});

onUnmounted(() => {
  if (contadorInterval)
    clearInterval(contadorInterval);
  sonidos.mute(true)

});
</script>
