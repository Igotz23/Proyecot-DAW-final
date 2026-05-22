<template>
    <section ref="historyContainer" class="h-full flex-grow mx-2 mb-2 bg-black p-1 text-white overflow-auto">
        <div>
            <p>
                Microsoft Windows [Versión 6.1.7601] <br />
                (c) Microsoft Corporation. Todos los derechos reservados.
            </p>
            <p class="text-white" v-html="descripcion">
            </p>
            <div v-for="(entry, index) in history" :key="index" class="mb-2">
                <label>C:\Users\{{ user.username }}></label>
                <span>{{ entry.input }}</span>
                <p v-if="entry.error" class="text-red-400 font-bold">{{ entry.error }}</p>
                <p v-else-if="entry.success" class="text-green-400 font-bold">{{ entry.success }}</p>
            </div>
            <form @submit.prevent="handleInput">
                <label>C:\Users\{{ user.username }}></label>
                <input type="text" class="bg-black text-white outline-none" v-model="currentInput" :disabled="disabled" />
            </form>
        </div>
    </section>
</template>

<script setup>
import { ref, reactive, nextTick } from "vue";
import { storeToRefs } from "pinia";
import { useProgresoPruebasStore } from "../../../stores/progresoPruebasStore";
import { usePruebasStore } from "../../../stores/pruebasStore";
import { useAuthStore } from "../../../stores/authStore";
import { usePartidaStore} from "../../../stores/partidaStore";

const partida = usePartidaStore();
const progresoPruebas = useProgresoPruebasStore();
const pruebas = usePruebasStore();
const authStore = useAuthStore();

const prueba_id = partida.kodea_id
const descripcion = pruebas.getPruebaDescripcion(prueba_id)
const soluzioa = pruebas.getSolucionPrueba(prueba_id);

const disabled = ref(false)

const { user } = storeToRefs(authStore);
const emit = defineEmits(["close"]);

const history = reactive([]);

const currentInput = ref("");

const historyContainer = ref(null);

//deslizar automaticamente 
const scrollToBottom = () => {
    nextTick(() => {
        if (historyContainer.value) {
            historyContainer.value.scrollTop = historyContainer.value.scrollHeight;
        }
    });
};

//comprobar solucion
const handleInput = () => {
    if (!currentInput.value.trim()) return; 

    if (currentInput.value === soluzioa) {
        history.push({
            input: currentInput.value,
            success: "Erantzun zuzena! Aplikazioa 5 segundotan itxiko da",
        });
        disabled.value = true
        progresoPruebas.completarPrueba(prueba_id);
        currentInput.value = "";
        scrollToBottom();

        setTimeout(() => {
            emit("close");
        }, 5000);
    } else {
        history.push({
            input: currentInput.value,
            error: "Erantzun okerra.",
        });
        currentInput.value = "";
        scrollToBottom();
    }
};
</script>
