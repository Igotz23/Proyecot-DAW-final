<template>
  <body class="h-screen bg-gradient-to-b from-zinc-900 to-fuchsia-950 flex justify-center flex-col">
    <router-link to="/" class="self-center"><img :src="flee" alt="Flee!" class="h-16 mb-5"></router-link>
    <div class="flex flex-col self-center bg-white w-3/4 lg:w-1/3 rounded-xl ">
      <h2 class="text-2xl font-black p-4 px-6">Saioa Hasi</h2>
      <form @submit.prevent="login" class="flex flex-col mx-5">
        <input type="email" v-model="form.correo" placeholder="E-Mail" class="p-2 border rounded-sm" required>
        <input type="password" v-model="form.password" placeholder="Pasahitza" class="mt-2 p-2 border rounded-sm" required>

        <div class="flex justify-center mt-3">
          <button type="submit" class="bg-zinc-900 text-white m-3 w-fit p-2 px-10 rounded-2xl block hover:bg-zinc-800">Saioa Hasi</button>
        </div>
      </form>
    </div>
    <div class="flex flex-row justify-center pt-4 text-white text-base">
      <p>Ez daukazu erabiltzailerik?<router-link to="/register" class="font-semibold text-blue-700 ">Kontua Sortu</router-link></p> 
    </div>
    <p v-if="error" class="text-red-500 mt-2 text-center">{{ error }}</p>
  </body>
</template>


<script setup>
  import { ref } from 'vue';
  import { useAuthStore } from '../stores/authStore';
  
  const flee = "/media/Flee_logo.png"

  const authStore = useAuthStore();
  const form = ref({
    correo: '',
    password: '',
  });
  const error = ref(null);

  const login = async () => {
    try {
      error.value = null;
      await authStore.login(form.value);
    } catch (err) {
      error.value = "Emaila edo pasahitza okerra.";
    }
  }
</script>