<template>
    <section
        class="w-[300px] z-10 absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 rounded-lg flex flex-col bg-gradient-to-b from-[#c6d8f2] to-[#a1b8e6] border border-gray-600 shadow-[6px_6px_15px_rgba(0,0,0,0.5)]">
        <header class="flex justify-between rounded-t-lg h-9">
            <div class="flex items-center ml-2">
                <img :src="kalkulagailua" alt="alert-icon" class="h-5" />
                <div class="text-sm font-semibold ml-1">Kalkulagailua</div>
            </div>
            <div class="flex items-start h-auto">
                <button
                    class="flex justify-center items-center w-12 h-5 bg-gradient-to-b from-[#e9b8b1] via-[#bd573e] to-[#e9b8b1] text-white hover:bg-gradient-to-b hover:from-[#e9b8b1] hover:via-[#e25634] hover:to-[#e9b8b1] focus:outline-none mr-3 rounded-b-md border-x border-b border-gray-600 overflow-hidden font-bold"
                    @click="closeWindowCalculadora">
                    x
                </button>
            </div>
        </header>
        <div class=" lex flex-grow flex-col items-center justify-center  mx-2 mb-2 rounded-md border border-gray-400">
            <div class="calculator bg-[#d9e4f1] p-6 rounded-lg shadow-lg">
                <div class="mb-4 text-right text-3xl font-bold p-4 bg-white rounded-sm overflow-hidden font-mono border border-gray-400">
                    {{ current }}
                </div>
                <div class="buttons grid grid-cols-4 gap-4">
                    <button @click="reset" class="bg-[#f0f0f0] p-1 text-[1.5rem] rounded-sm border border-gray-400 transition-colors duration-300 flex justify-center items-center hover:bg-[#e0e0e0] font-mono col-span-4">CE</button>
                    <button @click="append('7')" class="bg-[#f0f0f0] p-1 text-[1.5rem] rounded-sm border border-gray-400 transition-colors duration-300 flex justify-center items-center hover:bg-[#e0e0e0] font-mono">7</button>
                    <button @click="append('8')" class="bg-[#f0f0f0] p-1 text-[1.5rem] rounded-sm border border-gray-400 transition-colors duration-300 flex justify-center items-center hover:bg-[#e0e0e0] font-mono">8</button>
                    <button @click="append('9')" class="bg-[#f0f0f0] p-1 text-[1.5rem] rounded-sm border border-gray-400 transition-colors duration-300 flex justify-center items-center hover:bg-[#e0e0e0] font-mono">9</button>
                    <button @click="append('/')" class="bg-[#f0f0f0] p-1 text-[1.5rem] rounded-sm border border-gray-400 transition-colors duration-300 flex justify-center items-center hover:bg-[#e0e0e0] font-mono">/</button>

                    <button @click="append('4')" class="bg-[#f0f0f0] p-1 text-[1.5rem] rounded-sm border border-gray-400 transition-colors duration-300 flex justify-center items-center hover:bg-[#e0e0e0] font-mono">4</button>
                    <button @click="append('5')" class="bg-[#f0f0f0] p-1 text-[1.5rem] rounded-sm border border-gray-400 transition-colors duration-300 flex justify-center items-center hover:bg-[#e0e0e0] font-mono">5</button>
                    <button @click="append('6')" class="bg-[#f0f0f0] p-1 text-[1.5rem] rounded-sm border border-gray-400 transition-colors duration-300 flex justify-center items-center hover:bg-[#e0e0e0] font-mono">6</button>
                    <button @click="append('*')" class="bg-[#f0f0f0] p-1 text-[1.5rem] rounded-sm border border-gray-400 transition-colors duration-300 flex justify-center items-center hover:bg-[#e0e0e0] font-mono">*</button>

                    <button @click="append('1')" class="bg-[#f0f0f0] p-1 text-[1.5rem] rounded-sm border border-gray-400 transition-colors duration-300 flex justify-center items-center hover:bg-[#e0e0e0] font-mono">1</button>
                    <button @click="append('2')" class="bg-[#f0f0f0] p-1 text-[1.5rem] rounded-sm border border-gray-400 transition-colors duration-300 flex justify-center items-center hover:bg-[#e0e0e0] font-mono">2</button>
                    <button @click="append('3')" class="bg-[#f0f0f0] p-1 text-[1.5rem] rounded-sm border border-gray-400 transition-colors duration-300 flex justify-center items-center hover:bg-[#e0e0e0] font-mono">3</button>
                    <button @click="append('-')" class="bg-[#f0f0f0] p-1 text-[1.5rem] rounded-sm border border-gray-400 transition-colors duration-300 flex justify-center items-center hover:bg-[#e0e0e0] font-mono">-</button>

                    <button @click="append('0')" class="bg-[#f0f0f0] p-1 text-[1.5rem] rounded-sm border border-gray-400 transition-colors duration-300 flex justify-center items-center hover:bg-[#e0e0e0] font-mono col-span-2">0</button>
                    <button @click="append('+')" class="bg-[#f0f0f0] p-1 text-[1.5rem] rounded-sm border border-gray-400 transition-colors duration-300 flex justify-center items-center hover:bg-[#e0e0e0] font-mono">+</button>
                    <button @click="calculate" class="bg-[#f0f0f0] p-1 text-[1.5rem] rounded-sm border border-gray-400 transition-colors duration-300 flex justify-center items-center hover:bg-[#e0e0e0] font-mono">=</button>
                </div>
            </div>
        </div>

    </section>

</template>

<script setup>
import { ref } from 'vue';

const emit = defineEmits(['close']);

const closeWindowCalculadora = () => {
    emit('close');
};

const kalkulagailua = "/media/jolastu/calculadora.png"

const current = ref('0');

function append(char) {
    current.value += char;
}

function reset() {
    current.value = 0;
}

function calculate() {
    try {
        const result = new Function('return ' + current.value)();
        current.value = result.toString();
    } catch (error) {
        current.value = 'Error';
    }
}

</script>
