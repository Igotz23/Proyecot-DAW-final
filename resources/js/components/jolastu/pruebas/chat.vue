<template>
    <div ref="chat" class="h-full mx-2 mb-2 bg-white shadow-lg rounded-md flex relative flex-col overflow-auto">
        <div v-if="ethernet" class="flex flex-1 overflow-hidden">
            <aside class="w-1/5 h-full bg-[#2b2d31] p-2 rounded-l-md ">
                <div class="p-1">
                    <h2 class="font-bold mb-4 text-[#8e96a4]">Mezuak</h2>
                </div>
                <ul>
                    <li v-for="(user, index) in users" :key="index" class="flex items-center mb-2 rounded-md" :class="user.name === 'MisterMisterio'
                        ? 'bg-[#404249] text-white'
                        : 'text-[#8e96a4]'">
                        <img :src="`/media/jolastu/chat/${user.name}.webp`" alt="avatar"
                            class="h-9 w-9 mx-2 my-1 rounded-full object-cover" />
                        <span class="font-semibold  break-words">{{ user.name }}</span>
                    </li>
                </ul>
            </aside>
            <div class="w-4/5">
                <section class=" bg-[#313338] p-2  flex items-center h-1/10">
                    <img :src="misterMisterio" alt="avatar"
                        class="h-10 w-10 mr-2 rounded-full" />
                    <div class="flex flex-col">
                        <span class="font-semibold text-white">MisterMisterio</span>
                        <span v-if="isTyping" class="font-semibold text-white text-xs">Idazten...</span>
                        <span v-else class="font-semibold text-white text-xs">Online</span>
                    </div>
                </section>
                <!-- Chat Principal -->
                <section ref="historyContainer" class="h-8/10 p-4 overflow-y-auto bg-[#313338] scrollbar">
                    <div class="flex-grow">
                        <div v-for="(message, index) in displayedMessages" :key="index" class="mb-4">
                            <!-- Mensajes del otro usuario -->
                            <div v-if="!message.isUser" class="flex">
                                <div v-if="message.text"
                                    class="bg-[#404249] p-2 rounded-md max-w-xs shadow flex text-white">
                                    <p>{{ message.text }}</p>
                                    <p class="text-xs text-right flex items-end pl-2">{{ message.time }}</p>
                                </div>
                                <div v-else class="bg-gray-100 rounded-md max-w-xs shadow flex relative">
                                    <img :src="`/media/jolastu/chat/${message.img}`" alt="Mensaje" class="rounded-md">
                                    <p
                                        class="text-xs text-white absolute bottom-1 right-1 bg-black bg-opacity-50 px-1 rounded">
                                        {{ message.time }}
                                    </p>
                                </div>

                            </div>

                            <!-- Respuestas del usuario -->
                            <div v-else class="flex justify-end">
                                <div class="bg-[#A3E4B7] p-2 rounded-md max-w-xs shadow flex ">
                                    <p>{{ message.text }}</p>
                                    <p class="text-xs text-right flex items-end pl-2">{{ message.time }}</p>
                                </div>
                            </div>
                        </div>

                        <div v-for="(entry, index) in history" :key="index" class="mb-4 flex flex-col">
                            <!-- Mensaje verde (usuario) -->
                            <div v-if="entry.input" class="flex justify-end">
                                <div class="bg-[#A3E4B7] p-2 rounded-md max-w-xs shadow flex ">
                                    <p>{{ entry.input }}</p>
                                    <p class="text-xs text-right flex items-end pl-2">{{ entry.time }}</p>
                                </div>
                            </div>

                            <!-- Mensaje blanco (respuesta o error) -->

                            <div v-if="entry.random" class="flex">
                                <div
                                    class="bg-[#404249] p-2 rounded-md max-w-xs shadow flex self-start text-left text-white">
                                    <p>{{ entry.random }}</p>
                                    <p class="text-xs text-right flex items-end pl-2">{{ entry.time }}</p>
                                </div>
                            </div>

                            <div v-if="entry.random2" class="flex">
                                <div
                                    class="bg-[#404249] p-2 rounded-md max-w-xs shadow flex self-start text-left text-white">
                                    <p>{{ entry.random2 }}</p>
                                    <p class="text-xs text-right flex items-end pl-2">{{ entry.time }}</p>
                                </div>
                            </div>

                            <div v-if="entry.text" class="flex">
                                <div
                                    class="bg-[#404249] p-2 rounded-md max-w-xs shadow flex self-start text-left text-white">
                                    <p>{{ entry.text }}</p>
                                    <p class="text-xs text-right flex items-end pl-2">{{ entry.time }}</p>
                                </div>
                            </div>

                            <div v-if="entry.enlace" class="flex">
                                <div
                                    class="bg-[#404249] p-2 rounded-md max-w-xs shadow flex self-start text-left text-blue-400">
                                    <button @click="descargar">{{ entry.enlace }} </button>
                                    <p class="text-xs text-right flex items-end pl-2 text-white">{{ entry.time }}</p>
                                </div>
                            </div>
                        </div>

                    </div>


                    <!-- Opciones de Respuesta -->
                    <div v-if="showOptions" class="justify-end flex flex-wrap gap-2">
                        <button v-for="(option, index) in options" :key="index" @click="sendResponse(option)"
                            class="bg-green-300 text-green-800 px-4 py-2 rounded-md hover:bg-green-400 transition">
                            {{ option }}
                        </button>
                    </div>
                </section>
                <!-- Barra de Escritura -->
                <section class=" bg-[#313338] p-2  h-1/10 flex items-center ">
                    <form @submit.prevent="handleInput" class="flex gap-2 w-full">
                        <input type="text" v-model="currentInput"
                            class="bg-[#383a40] p-2 flex-grow rounded-md border border-[#383a40] outline-none focus:ring-2 focus:ring-green-400 text-white"
                            placeholder="Idatzi mezu bat..." :disabled="isDisabled" />
                        <button type="  "
                            class="bg-green-500 text-white px-4 py-2 rounded-md hover:bg-green-600 transition"
                            :disabled="isDisabled">
                            Bidali
                        </button>
                    </form>
                </section>
            </div>
        </div>
        <div v-else class="flex-grow inset-0 flex items-center justify-center bg-gray-900 bg-opacity-80">
            <div class="bg-white p-6 rounded-2xl shadow-lg w-96 text-center flex flex-col items-center">
                <!-- Ícono de cruz con animación -->
                <div class="flex justify-center mb-4">
                    <svg class="w-16 h-16 text-red-500 transition-transform duration-300"
                        :class="{ 'animate-shake': showShake }" xmlns="http://www.w3.org/2000/svg" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </div>
                <h2 class="text-xl font-semibold text-gray-800">Ez dago konexiorik</h2>
                <p class="text-gray-600 mt-2">Zure ordenagailuaren konexioa berrikusi eta saiatu berriro.</p>

                <!-- Botón de recarga -->
                <div class="flex justify-center items-center mt-4">
                    <button
                        class="mr-2 px-4 py-2 flex items-center gap-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition"
                        @click="reintentar" :disabled="isLoading">

                        <span>{{ isLoading ? "Berriro saiatzen..." : "Berriro saiatu" }}</span>
                    </button>
                    <i v-if="isLoading" class="fas fa-circle-notch animate-spinner"></i>

                </div>
            </div>
        </div>
    </div>
</template>


<script setup>
import { ref, reactive, onMounted, nextTick, computed } from "vue";
import { storeToRefs } from "pinia";
import { usePruebasStore } from "../../../stores/pruebasStore";
import { useSonidosStore } from "../../../stores/sonidosStore";
import { useAuthStore } from "../../../stores/authStore";
import { usePartidaStore} from "../../../stores/partidaStore";

const misterMisterio = "/media/jolastu/chat/MisterMisterio.webp"

const partida = usePartidaStore();
const pruebas = usePruebasStore();
const sonidos = useSonidosStore();
const authStore = useAuthStore();

const isLoading = ref(false);
const showShake = ref(false);

const props = defineProps({
    ethernet: {
        type: Boolean,
        default: '',
    },
});

const reintentar = () => {
    setTimeout(() => {

        isLoading.value = true;
    }, 400);

    setTimeout(() => {
        isLoading.value = false;
        showShake.value = true;
    }, 1500);
    showShake.value = false;
};

const ethernet = computed(() => props.ethernet);

const { user } = storeToRefs(authStore);

const username = user.value?.username;4

const prueba_id = partida.asmakizuna_id

const asmakizuna = pruebas.getPruebaDescripcion(prueba_id)

const solucion = pruebas.getSolucionPrueba(prueba_id);

const isDisabled = ref(true);

const chat = ref(null);

const isTyping = ref(false);

const emit = defineEmits(['close', 'openWindowDescarga']);

const displayedMessages = ref([]);

const showOptions = ref(false);

const history = reactive([]);

const currentInput = ref("");

const descargar = () => {
    emit('openWindowDescarga');
};

const historyContainer = ref(null);

const scrollToBottom = () => {
    nextTick(() => {
        if (historyContainer.value) {
            historyContainer.value.scrollTop = historyContainer.value.scrollHeight;
        }
    });
};

//pillar hora actual
const getCurrentTime = () => {
    const now = new Date();
    const hours = now.getHours().toString().padStart(2, '0'); 
    const minutes = now.getMinutes().toString().padStart(2, '0'); 
    return `${hours}:${minutes}`;
};

const users = [
    { name: "MisterMisterio" },
    { name: "Rucha74_" },
    { name: "Rafa_dias11" },
    { name: "PumpkinEater69" },
    { name: "Tiburon9871" },
    { name: "ElSucioDan" },
];

//mensajes principales
const messages = [
    { text: "karkarkar 😂😂😂", isUser: false, time: getCurrentTime() },
    { text: `itzelakoa zara, ${username}`, isUser: false, time: getCurrentTime() },
    { text: "hurrengoan esan dizudan jolasa  jolastuko dugu, bai?", isUser: false, time: getCurrentTime() },
    { img: "jugar.gif", isUser: false, time: getCurrentTime() },
];

//opciones de respuesta
const options = [
    "ez dut uste...",
    "zein zen jolasa? ez naiz gogoratzen",
    "noski baietz, bidali deskargatzeko linka",
];

//respuestas_1 de MisterMisterio por si fallas en la adivinanza
const respuestas = [
    "hori zen zure saiakerarik onena? Saiatu zara, behintzat",
    "karkar, hori ezin da izan! 😂",
    "zure erantzunak pasaportea behar du; hain urrun dago zuzenetik ✈️",
    "hori... interesgarria da, baina ez da zuzena",
    "...",
];

//respuestas_2 de MisterMisterio por si fallas en la adivinanza
const respuestas2 = [
    "saiatu berriro, txapeldun! 💪",
    "saiatu berriro!",
    "beste saiakera bat!",
    "beste aukera bat, zergatik ez? 😉",
];

//metodo que pilla una respuesta aleatoria del array de respuestas[]
const respuestaAleatoria = () => {
    if (respuestas.length > 0) {
        const randomIndex = Math.floor(Math.random() * respuestas.length);
        return respuestas[randomIndex];
    } else {
        return null;
    }
};

//metodo que pilla una respuesta aleatoria del array de respuestas2[]
const respuestaAleatoria2 = () => {
    if (respuestas2.length > 0) {
        const randomIndex = Math.floor(Math.random() * respuestas2.length);
        return respuestas2[randomIndex]; // Devuelve directamente la respuesta aleatoria
    } else {
        return null; // No hay respuestas disponibles
    }
};

//mostar los mensajes con 2,5 segundos entre mensajes para similular que los esta escribiendo
const showMessagesWithDelay = () => {
    isTyping.value = true;
    let index = 0;
    const delay = 2500;

    const showNextMessage = () => {
        if (index < messages.length) {
            displayedMessages.value.push(messages[index]);
            index++;
            sonidos.play("recibir");

            if (index === messages.length) {
                showOptions.value = true;
                scrollToBottom();
                isTyping.value = false;
            }
            setTimeout(showNextMessage, delay);
        }
    };
    setTimeout(showNextMessage, delay);
};

//metodo para manejar la respuesta del usuario a la adivinanza
const handleInput = () => {
    isTyping.value = true;
    isDisabled.value = true

    const userMessage = currentInput.value.trim();

    if (!userMessage) return;

    history.push({
        input: userMessage,
        isUser: true,
        time: getCurrentTime(),
    });
    sonidos.play("enviar");
    scrollToBottom();

    currentInput.value = "";

    if (userMessage.toUpperCase() === solucion.toUpperCase()) {
        setTimeout(() => {
            history.push({
                text: "oso ondo! hemen duzu esteka",
                time: getCurrentTime(),
            });
            sonidos.play("recibir");
            scrollToBottom();

            setTimeout(() => {
                history.push({
                    enlace: "flee.exe",
                    time: getCurrentTime(),
                });
                isTyping.value = false;

                sonidos.play("recibir");
                scrollToBottom();

            }, 2500);

        }, 2500);
    } else {
        setTimeout(() => {
            history.push({
                random: respuestaAleatoria(),
                time: getCurrentTime(),
            });
            sonidos.play("recibir");
            scrollToBottom();

            setTimeout(() => {
                history.push({
                    random2: respuestaAleatoria2(),
                    time: getCurrentTime(),
                });
                isTyping.value = false;
                isDisabled.value = false

                sonidos.play("recibir");
                scrollToBottom();

            }, 2500);

        }, 2500);
    }
};


// metodo para manejar las respuestas de MisterMisterio segun la opcion que elija el usuario
const sendResponse = (option) => {
    displayedMessages.value.push({
        text: option,
        isUser: true,
        time: getCurrentTime()
    });
    sonidos.play("enviar");
    scrollToBottom();

    showOptions.value = false;

    if (option == "noski baietz, bidali deskargatzeko linka") {
        isTyping.value = true;

        setTimeout(() => {
            displayedMessages.value.push({
                text: "jolasa 50 euro balio ditu, pirata bidaliko dizut hobeto",
                isUser: false,
                time: getCurrentTime(),
            });
            sonidos.play("recibir");
            scrollToBottom();

            setTimeout(() => {
                displayedMessages.value.push({
                    text: "baina bidali baino lehen, asmakizun hau egin behar duzu:",
                    isUser: false,
                    time: getCurrentTime(),
                });
                sonidos.play("recibir");
                scrollToBottom();

                setTimeout(() => {
                    displayedMessages.value.push({
                        text: `${asmakizuna}`,
                        isUser: false,
                        time: getCurrentTime(),
                    });
                    isTyping.value = false;
                    isDisabled.value = false;
                    sonidos.play("recibir");
                    scrollToBottom();

                }, 2500);

            }, 2500);

        }, 2500);


    } else if (option == "zein zen jolasa? ez naiz gogoratzen") {
        isTyping.value = true;

        setTimeout(() => {
            displayedMessages.value.push({
                text: "Flee! deitzen da baina 50 euro balio ditu, pirata bidaliko dizut hobeto",
                isUser: false,
                time: getCurrentTime(),
            });
            sonidos.play("recibir");
            scrollToBottom();

            setTimeout(() => {
                displayedMessages.value.push({
                    text: "baina bidali baino lehen, asmakizun hau egin behar duzu:",
                    isUser: false,
                    time: getCurrentTime(),
                });
                sonidos.play("recibir");
                scrollToBottom();

                setTimeout(() => {
                    displayedMessages.value.push({
                        text: `${asmakizuna}`,
                        isUser: false,
                        time: getCurrentTime(),
                    });
                    isDisabled.value = false;
                    isTyping.value = false;
                    sonidos.play("recibir");
                    scrollToBottom();

                }, 2500);

            }, 2500);

        }, 2500);


    } else {
        isTyping.value = true;
        setTimeout(() => {
            displayedMessages.value.push({
                text: "karkarkar, galtzeari beldur?",
                isUser: false,
                time: getCurrentTime(),
            });

            sonidos.play("recibir");
            scrollToBottom();

            setTimeout(() => {
                displayedMessages.value.push({
                    text: "jolasa 50 euro balio ditu, pirata bidaliko dizut jolastu nahi baduzu",
                    isUser: false,
                    time: getCurrentTime(),
                });
                sonidos.play("recibir");
                scrollToBottom();

                setTimeout(() => {
                    displayedMessages.value.push({
                        text: "baina bidali baino lehen, asmakizun hau egin behar duzu:",
                        isUser: false,
                        time: getCurrentTime(),
                    });
                    sonidos.play("recibir");
                    scrollToBottom();
                    setTimeout(() => {
                        displayedMessages.value.push({
                            text: `${asmakizuna}`,
                            isUser: false,
                            time: getCurrentTime(),
                        });
                        sonidos.play("recibir");
                        scrollToBottom();

                        isDisabled.value = false;
                        isTyping.value = false;
                    }, 2500);

                }, 2500);

            }, 2500);

        }, 2500);
    }
};

onMounted(() => {
    if (ethernet.value === true) {
        showMessagesWithDelay();
        getCurrentTime()

    }
});

</script>
