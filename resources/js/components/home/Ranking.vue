<template>
  <section class="flex flex-col w-5/6 xl:w-2/6 ">
    <div class="text-center content-center relative bg-zinc-300 rounded-2xl h-fit z-1">
      <img :src="top" alt="Top 6" class="absolute -top-16 left-1/2 transform -translate-x-1/2 h-16 z-10" />

      <div class="overflow-x-auto mt-8">
        <table class="min-w-full bg-white  rounded-lg shadow-md">
          <thead class="bg-gray-800 text-white uppercase text-sm">
            <tr>
              <th class="py-3 px-4 text-center">Posizioa</th>
              <th class="py-3 px-4 text-center">Izena</th>
              <th class="py-3 px-4 text-center">Denbora</th>
              <th class="py-3 px-4 text-center">Zailtasuna</th>

            </tr>
          </thead>
          <tbody>
            <tr v-for="(user, index) in formattedRanking" :key="index" class="hover:bg-gray-100 transition-all">
              <td class="py-3 px-4 text-center">
                <div class="flex items-center justify-center">
                  <img v-if="index === 0" :src="crown" alt="1st" class="h-6 w-6" />
                  <img v-else-if="index === 1" :src="second_place" alt="2nd" class="h-6 w-6" />
                  <img v-else-if="index === 2" :src="bronce" alt="3rd" class="h-6 w-6" />
                  <span v-else class="text-lg font-semibold text-gray-700">{{ index + 1 }}</span>
                </div>
              </td>

              <td class="py-3 px-4 text-center text-gray-700 font-medium">
                {{ user.name }}
              </td>

              <td class="py-3 px-4 text-center text-gray-600">
                {{ user.tiempo }}
              </td>
              <td class="py-3 px-4 text-center text-gray-600">
                {{ user.dificultad }}
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
    <div class="flex justify-center ">
      <button v-for="level in niveles" :key="level"
        @click="selectedDificultad = level, seleccionarDificultad(selectedDificultad)" :class="[
          'px-4 py-2 rounded-lg text-sm font-semibold transition m-1 mt-4',
          selectedDificultad === level
            ? 'bg-white text-gray-800 shadow'
            : 'text-gray-600 bg-gray-400'
        ]">
        {{ level }}
      </button>
    </div>
  </section>
</template>


<script setup>
import { computed, ref } from "vue";
import { useRankingStore } from "../../stores/rankingStore";
import { useDenboraStore } from "../../stores/denboraStore";

import { storeToRefs } from "pinia";
const top = "/media/home/top.png"
const crown = "/media/home/crown-35.png"
const second_place = "/media/home/second-place.png"
const bronce = "/media/home/bronze.png"

const rankingStore = useRankingStore();
const denboraStore = useDenboraStore();

// Se obtiene una referencia reactiva al estado 'ranking' del store
const { ranking } = storeToRefs(rankingStore);

// Se formatea el ranking usando un 'computed' para mostrar el tiempo de forma legible
const formattedRanking = computed(() => {
  return ranking.value.map(user => ({
    ...user,
    // Se convierte el tiempo en formato legible según la dificultad del usuario
    tiempo: denboraStore.formatoTiempo(user.tiempo, user.dificultad)
  }));
});

// Lista de niveles de dificultad disponibles
const niveles = ['Facil', 'Medio', 'Dificil'];

// Dificultad seleccionada por defecto
const selectedDificultad = ref('Facil');

// Se carga el ranking inicial con la dificultad seleccionada
rankingStore.fetchRanking(selectedDificultad.value);

// Método para actualizar el ranking cuando se selecciona otra dificultad
const seleccionarDificultad = (dificultad) => {
  rankingStore.fetchRanking(dificultad);
};


</script>