import { defineStore } from "pinia";
import axios from "axios";

export const usePistasStore = defineStore("pistas", {
  state: () => ({
    pistas: [], 
    pistaAleatoria: null, 
  }),
  actions: {

    //obtener las pistas de una prueba
    async fetchPistas(prueba_id) {
      try {
        this.pistas = [];
        const response = await axios.get(`/api/pistas/${prueba_id}`);
        this.pistas = response.data.pistas; 
      } catch (error) {
        console.error("Error al obtener las pruebas:", error);
      }
    },

    // obtener una pista aleatoria del array de pistas[]
    getPistaAleatoria() {
      if (this.pistas.length > 0) {
        const randomIndex = Math.floor(Math.random() * this.pistas.length);
        this.pistaAleatoria = this.pistas[randomIndex]; 
        return this.pistaAleatoria;
      } else {
        this.pistaAleatoria = null;
        this.pistaSeleccionadaId = null;
        return null;
      }
    }
  },
});
