<template>
    <section class="flex-grow mx-2 mb-2 bg-white border border-gray-400 ]
        " :style="{
            backgroundImage: `url(${cifrado})`,
            backgroundSize: 'cover',
            backgroundPosition: 'center',
            backgroundRepeat: 'no-repeat'
        }"  >
        <div class="flex flex-col gap-10 justify-center items-center h-full py-5">
            <span class='flex flex-col items-center gap-10  text-5xl font-bold [word-spacing:0.7rem] font-uncial '
                v-for="(cifrado, index) in descripcion_array" :key="index">
                {{ cifrado }}
            </span>
            <div class="flex justify-center items-center w-full">
                <div
                    class="flex items-center bg-[#8b6f47] p-4 rounded-full shadow-xl space-x-2 border-4 border-[#5e452d]">
                    <div class="w-16 h-24 bg-[#a4895c] rounded-l-full border-r-4 border-[#5e452d]"></div>
                    <svg viewBox="0 0 512 512" version="1.1" xmlns="http://www.w3.org/2000/svg"
                        xmlns:xlink="http://www.w3.org/1999/xlink" fill="#5f452c">
                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                        <g id="SVGRepo_iconCarrier">
                            <title>triangle-filled</title>
                            <g id="Page-1" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                <g id="drop" fill="#5f452c" transform="rotate(90, 256, 256) translate(32, 42.666667)">
                                    <path
                                        d="M246.312928,5.62892705 C252.927596,9.40873724 258.409564,14.8907053 262.189374,21.5053731 L444.667042,340.84129 C456.358134,361.300701 449.250007,387.363834 428.790595,399.054926 C422.34376,402.738832 415.04715,404.676552 407.622001,404.676552 L42.6666667,404.676552 C19.1025173,404.676552 7.10542736e-15,385.574034 7.10542736e-15,362.009885 C7.10542736e-15,354.584736 1.93772021,347.288125 5.62162594,340.84129 L188.099293,21.5053731 C199.790385,1.04596203 225.853517,-6.06216498 246.312928,5.62892705 Z"
                                        id="Combined-Shape">
                                    </path>
                                </g>
                            </g>
                        </g>
                    </svg>

                    <div class="flex space-x-1">
                        <div v-for="(wheel, index) in wheelStates" :key="index" class="flex flex-col items-center">
                            <button :disabled="disabled" @click="rotate(index, -1)" class="text-white text-xs bg-[#5e452d] w-14">▲</button>
                            <div
                                class="w-14 h-24 overflow-hidden bg-[#f3efe0] text-black text-lg font-mono border-2 border-[#5e452d]">
                                <div class="transition-transform duration-200"
                                    :style="{ transform: `translateY(-${wheel.value * letterHeight}px)` }">
                                    <div v-for="(number, i) in extendedNumbers" :key="i"
                                        class="h-8 flex items-center justify-center border border-[#5e452d] text-center">
                                        {{ number }}
                                    </div>
                                </div>
                            </div>
                            <button :disabled="disabled" @click="rotate(index, 1)" class="text-white text-xs bg-[#5e452d] w-14 ">▼</button>
                        </div>
                    </div>
                    <svg viewBox="0 0 512 512" version="1.1" xmlns="http://www.w3.org/2000/svg"
                        xmlns:xlink="http://www.w3.org/1999/xlink" fill="#5f452c">
                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                        <g id="SVGRepo_iconCarrier">
                            <title>triangle-filled</title>
                            <g id="Page-1" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                <g id="drop" fill="#5f452c" transform="rotate(-90, 256, 256) translate(32, 42.666667)">
                                    <path
                                        d="M246.312928,5.62892705 C252.927596,9.40873724 258.409564,14.8907053 262.189374,21.5053731 L444.667042,340.84129 C456.358134,361.300701 449.250007,387.363834 428.790595,399.054926 C422.34376,402.738832 415.04715,404.676552 407.622001,404.676552 L42.6666667,404.676552 C19.1025173,404.676552 7.10542736e-15,385.574034 7.10542736e-15,362.009885 C7.10542736e-15,354.584736 1.93772021,347.288125 5.62162594,340.84129 L188.099293,21.5053731 C199.790385,1.04596203 225.853517,-6.06216498 246.312928,5.62892705 Z"
                                        id="Combined-Shape">
                                    </path>
                                </g>
                            </g>
                        </g>
                    </svg>

                    <div class="w-16 h-24 bg-[#a4895c] rounded-r-full border-l-4 border-[#5e452d]"></div>
                </div>
            </div>

        </div>
    </section>
</template>

<script setup>
import { ref } from 'vue';
import { usePruebasStore } from "../../../stores/pruebasStore";
import { useProgresoPruebasStore } from "../../../stores/progresoPruebasStore";
import { useSonidosStore } from "../../../stores/sonidosStore";
import { usePartidaStore } from "../../../stores/partidaStore";

const cifrado = "/media/jolastu/cifrado/cifrado.webp"

const disabled = ref(false)

const progresoPruebas = useProgresoPruebasStore();
const partida = usePartidaStore();
const sonidos = useSonidosStore();
const pruebas = usePruebasStore();

const prueba_id = partida.zifratua_id
const descripcion = pruebas.getPruebaDescripcion(prueba_id)
const correctAnswer = pruebas.getSolucionPrueba(prueba_id);

const descripcion_array = JSON.parse(descripcion)

const emit = defineEmits(["close", "open"]);

const numbers = Array.from({ length: 10 }, (_, i) => i)
const extendedNumbers = Array.from({ length: 1000 }, (_, i) => numbers[i % 10])
const letterHeight = 32
const wheelCount = 4
const midIndex = Math.floor(extendedNumbers.length / 2)

const wheelStates = Array.from({ length: wheelCount }, () => ref(midIndex))

//rotar los numeros de la ruleta
function rotate(index, direction) {
    sonidos.play("click")

    wheelStates[index].value += direction
    checkCombination()

    const minIndex = 100
    const maxIndex = extendedNumbers.length - 100

    if (wheelStates[index].value < minIndex || wheelStates[index].value > maxIndex) {
        wheelStates[index].value = midIndex
    }
}

const getNextCombination = () => {
    return wheelStates.map((wheelState, index) => {
        const nextIndex = (wheelState.value + 1) % extendedNumbers.length;
        return extendedNumbers[nextIndex];
    });
};


const checkCombination = () => {
    const currentCombination = getNextCombination();

    const result = currentCombination.join('');

    if (JSON.stringify(result) === JSON.stringify(correctAnswer)) {
        sonidos.play("unlock")
        disabled.value = true

        setTimeout(() => {
            progresoPruebas.completarPrueba(prueba_id);
            emit("close");
        }, 3000);
    }
};

</script>
