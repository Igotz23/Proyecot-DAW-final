import { defineStore } from 'pinia';
import axios from "axios";
import { usePruebasStore } from './pruebasStore';

export const usePartidaStore = defineStore('partida', {
    state: () => ({
        partidas: [],
        partida_id: localStorage.getItem('partida_id') || null,
        dificultad: localStorage.getItem('dificultad') || null,
        asmakizuna_id: null,
        bilatu_id: null,
        zifratua_id: null,
        gurutzegrama_id: null,
        kodea_id: null,
    }),
    actions: {

        //obtener todas las partidas del usuario
        async fetchPartidas(usuario_id) {
            try {
                const response = await axios.get(`/api/partidas/${usuario_id}`);
                this.partidas = response.data.partidas;
                return this.partidas;
            } catch (error) {
                console.error("Error al obtener las partidas:", error);
            }
        },

        //inicializacion de los id de las pruebas segun la dificultad
        async inicializarIds() {
            const pruebasStore = usePruebasStore();

            if (pruebasStore.pruebas.length === 0) {
                await pruebasStore.fetchPruebas(this.dificultad);
            }

            this.asmakizuna_id = pruebasStore.getPruebaId("asmakizuna", this.dificultad);
            this.bilatu_id = pruebasStore.getPruebaId("bilatu", this.dificultad);
            this.zifratua_id = pruebasStore.getPruebaId("zifratua", this.dificultad);
            this.gurutzegrama_id = pruebasStore.getPruebaId("gurutzegrama", this.dificultad);
            this.kodea_id = pruebasStore.getPruebaId("kodea", this.dificultad);
        },

        // metodo para eliminar la partida
        async eliminarPartida(partida_id) {
            try {
                await axios.delete(`/api/partidas/${partida_id}`);
            } catch (error) {
                console.error("Error al obtener las partidas:", error);
            }
        },

        //metodo de cargar partidas
        async cargarPartida(partida_id, dificultad) {
            try {
                this.setPartidaId(partida_id);
                this.setDificultad(dificultad);
            } catch (error) {
                console.error('Error al cargar la partida:', error);
            }
        },

        setPartidaId(id) {
            this.partida_id = id;
            localStorage.setItem('partida_id', id);
        },

        setDificultad(dificultad) {
            this.dificultad = dificultad;
            localStorage.setItem('dificultad', dificultad);
        },

    },
});
