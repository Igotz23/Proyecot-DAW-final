<template>

    <body class="xl:h-screen bg-gradient-to-b from-zinc-900 to-fuchsia-950"
        :class="{ 'overflow-hidden pointer-events-none': isVisiblePartidas || isVisibleDificultad }">
        <div :class="{ 'blur-sm ': isVisiblePartidas || isVisibleDificultad }" class="xl:h-screen">
            <section class="flex flex-row justify-between p-2 items-center">
                <div class="flex-none">
                    <img :src="flee" alt="Flee!" class="h-16 mx-10">
                </div>
                <nav class="p-2">
                    <ul class="flex">
                        <li v-if="!authStore.user"
                            class="mx-8 transform transition-transform duration-300 hover:scale-105">
                            <router-link to="/login" class="text-white text-xl">Saioa Hasi</router-link>
                        </li>
                        <li v-if="!authStore.user"
                            class="mx-8 border rounded-2xl bg-white transform transition-transform duration-300 hover:scale-105 hidden sm:block">
                            <router-link to="/register" class="text-black text-xl m-4 font-semibold">Kontua
                                sortu</router-link>
                        </li>
                    </ul>
                </nav>
                <div v-if="authStore.user"
                    class="flex flex-row items-center gap-4 cursor-pointer transform transition-transform duration-300 hover:scale-105">
                    <span @click="toggleProfile" :style="{ backgroundImage: `url('${imageUrl}')` }"
                        class="bg-center bg-cover rounded-full h-10 w-10 inline-block mx-10"></span>
                </div>
            </section>

            <div v-if="showProfile"
                class="profile absolute right-0 top-16 text-white bg-gray-800 mx-10 xl:w-1/6 rounded-lg z-50">
                <div class="flex flex-row items-center gap-4 p-4">
                    <div>
                        <span :style="{ backgroundImage: `url('${imageUrl}')` }"
                            class="bg-center bg-cover rounded-full h-10 w-10 inline-block"></span>
                    </div>
                    <div>
                        <h3>{{ authStore.user.correo }}</h3>
                        <h3>@{{ authStore.user.username }}</h3>
                    </div>
                </div>
                <div>
                    <hr class="border-gray-600">
                    <a v-if="authStore.isAdmin" href="/admin"
                        class="flex flex-row items-center gap-4 rounded-lg hover:bg-gray-700 hover: p-2 cursor-pointer">
                        <img :src="adminTools" alt="Saioa Itxi" class="h-8 w-8">
                        <h3>Admin Tresnak</h3>
                    </a>
                    <hr class="border-gray-700">
                    <a @click="handleLogout"
                        class="flex flex-row items-center gap-4 rounded-lg hover:bg-gray-700 hover: p-2 cursor-pointer">
                        <img :src="signOut" alt="Saioa Itxi" class="h-8 w-8">
                        <h3>Saioa Itxi</h3>
                    </a>
                </div>
            </div>

            <section class="flex justify-around items-center flex-col  xl:h-4/6 xl:flex-row mt-10 xl:mt-0">
                <div class="w-5/6 xl:w-2/5 xl content-center mb-20">
                    <h3 class="font-semibold text-white text-3xl xl:text-5xl">Ausartzen zara?</h3><br>
                    <p class="text-white text-xl xl:text-xl">Badakizu nor den fidagaria zure bizitzan? Zure lagunek ez
                        dute ezertara jolasten, horregatik MisterMisteriorekin egon zara jolasten eta hitz egiten azken
                        hilabeteetan, honek nolabaiteko konfidantza ematen dizu, lasaitasuna.</p>
                </div>
                <Ranking></Ranking>
            </section>

            <section class="flex flex-col justify-center h-1/6 items-center m-16 xl:m-0 xl:flex-row">
                <button v-if="authStore.user" @click="crearPartida"
                    class="font-semibold rounded-3xl bg-black text-zinc-300 p-2 px-4 text-xl h-fit m-2 hover:bg-gray-900">Partida
                    berria</button>
                <button v-if="authStore.user" @click="cargarPartida"
                    class="font-semibold rounded-3xl bg-gray-400 p-2 px-4 text-xl h-fit m-2 hover:bg-gray-500">Kargatu
                    partida</button>
                <router-link v-if="!authStore.user" to="/login">
                    <button
                        class="font-semibold rounded-3xl bg-black text-zinc-300 p-2 px-8 text-xl h-fit m-2 hover:bg-gray-950">Jolastu</button>
                </router-link>
            </section>
        </div>
        <AppFooter></AppFooter>
        <Dificultad v-if="isVisibleDificultad" :isVisibleDificultad="isVisibleDificultad" @close="closeWindow"
            class="z-50"></Dificultad>
        <Partidas v-if="isVisiblePartidas" :isVisiblePartidas="isVisiblePartidas" @close="closeWindow" class="z-50">
        </Partidas>
    </body>
</template>

<script setup>
import { storeToRefs } from 'pinia';
import AppFooter from '../components/home/Footer.vue';
import Ranking from '../components/home/Ranking.vue';
import { useAuthStore } from "../stores/authStore";
import { ref, computed, onMounted } from 'vue';
import Partidas from '../components/home/Partidas.vue';
import { useRouter } from 'vue-router';
import Dificultad from "../components/home/Dificultad.vue"
import { useSonidosStore } from "../stores/sonidosStore";

const sonidos = useSonidosStore();

const flee = "/media/Flee_logo.png"
const adminTools = "/media/home/adminTools.png"
const signOut = "/media/home/signout.png"

const showProfile = ref(false);
const authStore = useAuthStore();
const router = useRouter();
const { user } = storeToRefs(authStore);

const imageUrl = computed(() => user.value?.imagen);

const isVisiblePartidas = ref(false);
const isVisibleDificultad = ref(false);

const closeWindow = () => {
    isVisiblePartidas.value = false;
    isVisibleDificultad.value = false;
};

const cargarPartida = () => {
    if (!authStore.user) {
        router.push('/login');
    } else {
        isVisiblePartidas.value = true;
    }
};

const crearPartida = async () => {
    if (!authStore.user) {
        router.push('/login');
    } else {
        isVisibleDificultad.value = true;
    }
};

const toggleProfile = () => {
    showProfile.value = !showProfile.value;
};

const handleLogout = () => {
    authStore.logout();
};

</script>
