import { defineStore } from 'pinia';

export const useSonidosStore = defineStore('sound', {
    state: () => ({
        volume: 0.3,
        muted: false,
        sounds: {
            recibir: new Audio('/media/sonidos/enviar.mp3'),
            enviar: new Audio('/media/sonidos/recibir.mp3'),
            error: new Audio('/media/sonidos/windows-error.mp3'),
            lapiz: new Audio('/media/sonidos/lapiz.mp3'),
            victoria: new Audio('/media/sonidos/victoria.mp3'),
            click: new Audio('/media/sonidos/click.mp3'),
            unlock: new Audio('/media/sonidos/unlock.mp3'),
            1: new Audio('/media/sonidos/1.mp3'),
            2: new Audio('/media/sonidos/2.mp3'),
            3: new Audio('/media/sonidos/3.mp3'),
            4: new Audio('/media/sonidos/4.mp3'),
            5: new Audio('/media/sonidos/5.mp3'),
            6: new Audio('/media/sonidos/6.mp3'),
            7: new Audio('/media/sonidos/7.mp3'),
            8: new Audio('/media/sonidos/8.mp3'),
            9: new Audio('/media/sonidos/9.mp3'),
            10: new Audio('/media/sonidos/10.mp3'),
            11: new Audio('/media/sonidos/11.mp3'),
            12: new Audio('/media/sonidos/12.mp3'),
            13: new Audio('/media/sonidos/13.mp3'),
            14: new Audio('/media/sonidos/14.mp3'),
            15: new Audio('/media/sonidos/15.mp3'),

        },
    }),
    actions: {
        // ejecutar sonido
        play(soundName) {
            const sonido = this.sounds[soundName];
            if (sonido) {
                sonido.volume = this.muted ? 0 : this.volume;
                sonido.currentTime = 0;
                sonido.play().catch(err => {
                    console.warn(`No se pudo reproducir el sonido "${soundName}":`, err);
                });
            } else {
                console.warn(`El sonido "${soundName}" no existe.`);
            }
        },
        // silenciar sonido
        mute(estado) {
            this.muted = !estado ? false : true;
            for (const sonido of Object.values(this.sounds)) {
                sonido.volume = this.muted ? 0 : this.volume;
            }
        },
        // parar todos los sonidos
        stopAll() {
            for (const sonido of Object.values(this.sounds)) {
                sonido.pause();
                sonido.currentTime = 0;
            }
        }        
    }
});
