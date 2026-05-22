import { defineStore } from 'pinia';

export const useDenboraStore = defineStore('tiempo', {
    state: () => ({
        tiempo: 0,
        minutos: '00',
        segundos: '00'
    }),
    getters: {
        getTiempo: (state) => state.tiempo,
        getTiempoFormateado: (state) => `${state.minutos} : ${state.segundos}`
    },
    actions: {

        //aplicar el tiempo
        setTiempo(tiempo) {
            this.tiempo = tiempo;
            this.actualizarFormato();
        },

        //actualizar el formato del tiempo
        actualizarFormato() {
            this.minutos = String(Math.floor(this.tiempo / 60)).padStart(2, '0');
            this.segundos = String(this.tiempo % 60).padStart(2, '0');
        },

        // restar tiempo
        decrementarTiempo() {
            this.tiempo--;
            this.actualizarFormato();
        },

        //guardar el tiempo de la partida
        async guardarTiempo(partida_id) {
            try {
                await axios.post(`/api/guardarTiempo/${partida_id}`, { tiempo: this.getTiempo });
            } catch (error) {
                console.error('Error al guardar el tiempo:', error);
            }
        },

        //obtener el tiempo de la partida
        async obtenerTiempo(partida_id) {
            try {
                const response = await axios.get(`/api/tiempo/${partida_id}`);
                this.setTiempo(response.data.tiempo);
                return response.data.tiempo;
            } catch (error) {
                console.error("Error al obtener el tiempo:", error);
                return 0;
            }
        },

        //actualizar el tiempo
        actualizarTiempo(tiempoNuevo) {
            this.tiempo = this.getTiempo + tiempoNuevo;
        },

        
        formatoTiempo(seconds, dificultad) {
            let tiempoPartida;
            if (dificultad === "facil") {
                tiempoPartida = 3600
            } else if (dificultad === "medio") {
                tiempoPartida = 2700
            } else {
                tiempoPartida = 1800
            }
            tiempoPartida = tiempoPartida - seconds;
            const minutos = Math.floor(tiempoPartida / 60);
            const segundosSobrantes = tiempoPartida % 60;
            return `${minutos}mins ${segundosSobrantes}s`;
        }
    }
});