<template>
  <div
    class="absolute xl:w-2/5 h-auto max-h-3/5 top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 rounded-lg shadow-xl overflow-hidden pointer-events-auto">
    <header class="bg-gray-800 text-white flex items-center justify-between">
      <h2 class="text-lg font-semibold p-2">Partida sortu</h2>
      <button @click="closeWindow"
        class="flex justify-center items-center w-11 h-11 text-white hover:bg-red-700 focus:outline-none">
        <span class="text-xl font-bold">×</span>
      </button>
    </header>

    <section class="flex flex-col items-center justify-center bg-white text-center p-8 space-y-8">
      <h2 class="text-2xl font-semibold text-gray-900">Zailtasuna aukeratu</h2>

      <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 w-full max-w-3xl">
        <button
          class="group flex flex-col items-center justify-center bg-fuchsia-950 hover:bg-fuchsia-900 hover:scale-110 text-gray-800 border rounded-xl p-6 transition duration-200 shadow-sm hover:shadow-md"
          @click="crearPartida('facil')">
          <span class="text-xl font-semibold text-white">Erreza</span>
          <span class="text-sm text-white mt-2">60 minutuko denbora</span>
          <span class="text-sm text-white mt-2">2 pista</span>
          <span class="text-sm text-white mt-2">Ez da sailkapenean agertzen</span>
        </button>

        <button
          class="group flex flex-col items-center justify-center bg-[#2e0f32] hover:bg-[#3d2843] hover:scale-110 text-gray-800 border rounded-xl p-6 transition duration-200 shadow-sm hover:shadow-md"
          @click="crearPartida('medio')">
          <span class="text-xl font-semibold text-white ">Erdia</span>
          <span class="text-sm text-white mt-2">45 minutuko denbora</span>
          <span class="text-sm text-white mt-2">1 pista</span>
          <span class="text-sm text-white mt-2">Sailkapenean agertzen da</span>
        </button>

        <button
          class="group flex flex-col items-center justify-center bg-[#291220] hover:bg-[#5a2847] hover:scale-110 border rounded-xl p-6 transition duration-200 shadow-sm hover:shadow-md"
          @click="crearPartida('dificil')">
          <span class="text-xl font-semibold text-white">Zaila</span>
          <span class="text-sm text-white mt-2">30 minutuko denbora</span>
          <span class="text-sm text-white mt-2">Pistabarik</span>
          <span class="text-sm text-white mt-2">Ez da sailkapenean agertzen</span>
        </button>
      </div>
    </section>



  </div>
</template>

<script setup>
import { onMounted } from 'vue';
import { usePartidaStore } from "../../stores/partidaStore";
import { usePruebasStore } from "../../stores/pruebasStore";
import { useAuthStore } from '../../stores/authStore';
import { useRouter } from 'vue-router';

const authStore = useAuthStore();
const partidaStore = usePartidaStore();
const pruebasStore = usePruebasStore();
const router = useRouter();

const emit = defineEmits(['close']);

const closeWindow = () => {
  emit('close');
};

// Método para crear una partida
const crearPartida = async (dif) => {
  try {
    // Verifica si el usuario está autenticado
    if (authStore.user) {
      const usuario_id = authStore.user.id;
      let tiempo;

      // Según la dificultad elegida, se asigna un tiempo determinado
      if (dif === "facil") {
        tiempo = 3600; // 60 minutos
      } else if (dif === "medio") {
        tiempo = 2700; // 45 minutos
      } else {
        tiempo = 1800; // 30 minutos
      }

      // Se crea el objeto partida con los datos necesarios
      const partida = {
        usuario_id: usuario_id,
        dificultad: dif,
        tiempo: tiempo,
      };

      // Se guarda la dificultad en el store de partida
      partidaStore.setDificultad(dif);

      // Se envía la partida al backend para crearla y se obtiene su ID
      const response1 = await axios.post("/api/partidas", partida);
      const partida_id = response1.data.partida.id;

      // Se obtienen las pruebas según la dificultad
      await pruebasStore.fetchPruebas(dif);
      const pruebas = pruebasStore.pruebas;

      // Se crea el progreso inicial de cada prueba (todas marcadas como no superadas)
      const progresoPruebasPromises = pruebas.map(prueba => {
        if (!prueba.id) {
          console.error("Prueba sin ID:", prueba);
          return null;
        }
        const progresoPrueba = {
          partida_id: partida_id,
          prueba_id: prueba.id,
          superada: false,
        };
        return axios.post("/api/progresoPruebas", progresoPrueba);
      }).filter(Boolean); // Filtra los posibles valores nulos

      // Se espera a que se guarden todos los progresos de las pruebas
      await Promise.all(progresoPruebasPromises);

      // Se guarda el ID de la partida en el store
      partidaStore.setPartidaId(partida_id);

      // Redirige al usuario a la vista del Escape Room
      router.push('/escaperoom');
    } else {
      // Si el usuario no está autenticado, lo redirige al login
      router.push('/login');
    }
  } catch (error) {
    // Muestra errores en consola en caso de fallo
    console.error("Error al procesar las solicitudes:", error);
    console.error(error.response?.data?.errors || "Error al procesar las solicitudes");
  }
};


onMounted(async () => {
  if (!authStore.user) {
    router.push('/login');
  }
});
</script>