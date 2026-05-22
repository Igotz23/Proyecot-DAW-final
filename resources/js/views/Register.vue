<template>
  <body class="h-screen bg-gradient-to-b from-zinc-900 to-fuchsia-950 flex justify-center flex-col">
    <router-link to="/" class="self-center"><img :src="flee" alt="Flee!" class="h-16 mb-5"></router-link>
    <div class="flex flex-col self-center bg-white  w-3/4 lg:w-1/3 rounded-xl ">
      <h2 class="text-2xl font-black p-4 px-6">Kontua Sortu</h2>
      <form @submit.prevent="register" class="flex flex-col mx-5">
        <input type="text" placeholder="Erabiltzailea" v-model="form.username" class="p-2 border rounded-sm" required>
        <input type="email" placeholder="E-Mail" v-model="form.correo" class="mt-2 p-2 border rounded-sm" required>
        <input type="password" placeholder="Pasahitza" v-model="form.password" class="mt-2 p-2 border rounded-sm" required>
        <input type="password" placeholder="Pasahitza Konfirmatu" v-model="form.password_confirmation" class="mt-2 p-2 border rounded-sm" required>
        <input type="hidden" v-model="form.rol">
      
        <div class="mt-2 bg-gray-200 p-2 rounded-md">
          <label for="Argazkia" class="block text-black mb-2">Perfil argazkia</label>
          <input type="file" id="Argazkia" @change="handleFileUpload" class="w-full  file:mr-1 file:py-2  file:rounded-md file:border-0 file:text-sm file:bg-white file:text-black hover:file:bg-zinc-100">
        </div>
        <div class="flex justify-center mt-3">
          <button type="submit" class="bg-zinc-900 text-white m-3 w-fit p-2 px-10 rounded-2xl block hover:bg-zinc-800">Sortu</button>
        </div>
      </form>
    </div>
    <div class="flex justify-center mt-2 flex-row text-white 0 text-base ">
          <p>Badaukazu erabiltzailea?<router-link to="/login" class="font-semibold text-blue-700"> Saioa Hasi</router-link></p> 
        </div>
    <div v-if="success" class="message w-1/3 mt-2 p-4 bg-green-100 text-green-700 rounded-xl ">{{ success }}</div>
    <div v-if="error.length" class="message bg-red-100 text-red-700 border-red-400 w-1/3 mt-2 p-4 rounded-xl">
      {{error}}
    </div>
  </body>
</template>

<script setup>
import axios from 'axios';
import { ref } from 'vue';
import { useRouter } from 'vue-router';

const flee = "/media/Flee_logo.png"

const error = ref([]);
const success = ref(null);
const router = useRouter();

const form = ref({
  username: '',
  correo: '',
  password: '',
  password_confirmation: '',
  imagen: null,
  rol: '',
});

const handleFileUpload = (e) => {
  form.value.imagen = e.target.files[0];
};

const register = async () => {
  error.value = [];
  success.value = null;

  try {
    const formData = new FormData();
    formData.append("username", form.value.username);
    formData.append("correo", form.value.correo);
    formData.append("password", form.value.password);
    formData.append("password_confirmation", form.value.password_confirmation);
    formData.append("rol", form.value.rol || "user"); // Valor por defecto

    if (form.value.imagen) {
      formData.append("imagen", form.value.imagen);
    }

    const response = await axios.post("/register", formData, {
      headers: {
        "Content-Type": "multipart/form-data",
      },
    });

    success.value = response.data.message;

    if (success.value) {
      setTimeout(() => {
        router.push('/login');
      }, 2000);
    }

  } catch (err) {
    if (err.response && err.response.data.errors) {
      error.value = Object.values(err.response.data.errors)
        .flat()
        .map(e => (typeof e === 'string' ? e : e.toString()));
    } else {
      error.value = "Errorea datuak sartzean.";
    }
  }
};
</script>
