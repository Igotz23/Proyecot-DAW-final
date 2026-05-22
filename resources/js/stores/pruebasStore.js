// En el store de pruebas
import { defineStore } from "pinia";
import axios from "axios";

export const usePruebasStore = defineStore("pruebas", {
  state: () => ({
    pruebas: [],
    nombrePrueba: null,
    nombreMultimedia: null
  }),
  actions: {
    // obtener todas las pruebas de dicha dificultad
    async fetchPruebas(dificultad) {
      try {
        const response = await axios.get(`/api/pruebas/${dificultad}`);
        this.pruebas = response.data.pruebas;
      } catch (error) {
        console.error("Error al obtener las pruebas:", error);
      }
    },
    // obtener el id de una prueba segun el nombre de la prueba + la dificultad
    getPruebaId(nombre_prueba, dificultad) {
      const prueba = this.pruebas.find((prueba) => prueba.nombre_prueba === nombre_prueba && prueba.dificultad == dificultad);
      return prueba ? prueba.id : "Desconocida";
    },

    // obtener la descripcion de la prueba segun el id
    getPruebaDescripcion(id) {
      const prueba = this.pruebas.find((prueba) => prueba.id === id);
      return prueba ? prueba.descripcion : "Descripcion no disponible";
    },

    // obtener la solucion de la prueba segun el id
    getSolucionPrueba(id) {
      const prueba = this.pruebas.find((prueba) => prueba.id === id);
      return prueba ? prueba.solucion : "Solución no disponible";
    },

    // cambiar el nombre de la prueba a la variable 
    setNombrePrueba(nombrePrueba) {
      this.nombrePrueba = nombrePrueba;
    },
    // aplicar el nombre del multimedia a la variable 
    setNombreMultimedia(nombreMultimedia) {
      this.nombreMultimedia = nombreMultimedia;
    },
  },
});
