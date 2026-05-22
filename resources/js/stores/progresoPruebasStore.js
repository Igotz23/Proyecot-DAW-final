import { defineStore } from "pinia";
import axios from "axios";

export const useProgresoPruebasStore = defineStore("progresoPruebas", {
    state: () => ({
        progresoPruebas: [], // Aquí se almacenará el progresoPruebaPorPartida
        loading: false, // Estado de carga

    }),
    getters: {
        getPruebasSuperadas: (state) => {
            return state.progresoPruebas.filter(p => p.superada === 1);
        }
    },
    actions: {
        // obtener el progreso de pruebas de una partida
        async fetchProgresoPruebas(partida_id) {
            this.loading = true; // Inicia la carga
            try {
                const response = await axios.get(`/api/progresoPruebas/${partida_id}`);
                this.progresoPruebas = response.data.progreso_prueba; // Asignar los datos a la propiedad estado
            } catch (error) {
                console.error(`Error en API para partida ${partida_id}:`, error);
            } finally {
                this.loading = false; // Finaliza la carga
            }
        },

        // guardar el progreso de pruebas de una partida
        async guardarProgresoPruebas(partida_id) {
            const pruebas = JSON.parse(JSON.stringify(this.getPruebasCompletadas()));
            try {
                await axios.post(`/api/guardarProgresoPruebas/${partida_id}`, { pruebas });
            } catch (error) {
                console.error('Error al guardar las pruebas:', error);
            }
        },

        // obtener las pruebas completadas
        getPruebasCompletadas() {
            return this.progresoPruebas.filter(p => p.superada === 1);
        },

        // si la prueba esta completada devuelve true, si no false
        estaCompletada(prueba_id) {
            const prueba = this.progresoPruebas.find(p => p.prueba_id === prueba_id);

            return prueba ? prueba.superada === 1 : false;
        },

        // marcar una prueba como completada
        completarPrueba(prueba_id) {
            const prueba = this.progresoPruebas.find(p => p.prueba_id === prueba_id);
            prueba.superada = 1;
        },

    },
});
