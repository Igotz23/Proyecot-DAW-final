import { defineStore } from "pinia";
import axios from "axios";

export const useRankingStore = defineStore("ranking", {
    state: () => ({
        ranking: [], // Aquí se almacenará el ranking
        loading: false, 
        error: null, 
    }),
    actions: {
        async fetchRanking(dificultad) {
            this.loading = true; // Inicia la carga
            this.error = null;
            try {
                const response = await axios.get(`/api/ranking/${dificultad}`); // Llama al backend
                this.ranking = response.data; // Guarda el ranking en el estado
            } catch (error) {
                console.error("Error al obtener el ranking:", error);
                this.error = "No se pudo cargar el ranking.";
            } finally {
                this.loading = false; 
            }
        },
    },
});
