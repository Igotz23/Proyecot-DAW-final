<template>
  <div
    class="absolute xl:w-2/5 h-auto max-h-3/5 top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 rounded-lg shadow-xl overflow-hidden pointer-events-auto">
    <header class="bg-gray-800 text-white flex items-center justify-between">
      <h2 class="text-lg font-semibold p-2">Kargatu partida</h2>
      <button @click="closeWindow"
        class="flex justify-center items-center w-11 h-11 text-white hover:bg-red-700 focus:outline-none">
        <span class="text-xl font-bold">×</span>
      </button>
    </header>

    <table class="min-w-full bg-white">
      <thead class="bg-gray-100 text-gray-700 uppercase text-sm font-semibold">
        <tr>
          <th class="py-3 px-4 text-center">#</th>
          <th class="py-3 px-4 text-center">Zailtasuna</th>
          <th class="py-3 px-4 text-center">Denbora</th>
          <th class="py-3 px-4 text-center">Egindako probak</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="(partida, index) in partidas" :key="partida.id" @click="cargarPartida(partida.id, partida.dificultad)"
          class="hover:bg-blue-100 hover:shadow-md transition-all hover:scale-105 cursor-pointer">
          <td class="py-3 px-4 text-center font-semibold text-gray-700">
            {{ index + 1 }}
          </td>
          <td class="py-3 px-4 text-center text-gray-600 font-medium capitalize">
            {{ partida.dificultad }}
          </td>
          <td class="py-3 px-4 text-center text-gray-600">
            {{ formatoTiempo(partida.tiempo) }}
          </td>
          <td class="py-3 px-4 text-center text-gray-600">
            {{ partida.pruebasCompletadas }}/5
          </td>
        </tr>
      </tbody>
    </table>

    <footer class="bg-gray-100 p-4 text-center">
      <p class="text-gray-600 text-sm">Aukeratu partida bat jarraitzeko</p>
    </footer>
  </div>
</template>

<script setup>
import { onMounted, ref } from 'vue';
import { useAuthStore } from '../../stores/authStore';
import { useRouter } from 'vue-router';
import { usePartidaStore } from '../../stores/partidaStore';
import { useProgresoPruebasStore } from '../../stores/progresoPruebasStore';

const authStore = useAuthStore();
const router = useRouter();
const partidaStore = usePartidaStore();
const progresoPruebasStore = useProgresoPruebasStore();

const partidas = ref([]);
const emit = defineEmits(['close']);

const closeWindow = () => {
  emit('close');
};

// cargar la partida
const cargarPartida = (partida_id, dificultad) => {
  partidaStore.cargarPartida(partida_id, dificultad)
  router.push('/escaperoom');

};

// obtener todas las partidas del usuario
const obtenerPartidas = async (usuario_id) => {
  try {
    partidas.value = await partidaStore.fetchPartidas(usuario_id);

    await actualizarProgresoPruebas();

  } catch (error) {
    console.error('Error al obtener las partidas:', error);
  }
};

//obtener el progreso de las pruebas de la partida y obtener su length
const actualizarProgresoPruebas = async () => {
  for (let i = 0; i < partidas.value.length; i++) {
    const partida_id = partidas.value[i].id;

    await progresoPruebasStore.fetchProgresoPruebas(partida_id);

    const pruebasCompletadas = progresoPruebasStore.getPruebasCompletadas().length;

    partidas.value[i].pruebasCompletadas = pruebasCompletadas;
  }
};

// formatear el tiempo de la partida para que sea mas legible
const formatoTiempo = (seconds) => {
  const minutos = Math.floor(seconds / 60);
  const segundosSobrantes = seconds % 60;
  return `${minutos}mins ${segundosSobrantes}s`;
};

onMounted(async () => {
  if (!authStore.user) {
    router.push('/login');
  } else {
    const usuario_id = authStore.user.id;
    await obtenerPartidas(usuario_id);
  }
});
</script>