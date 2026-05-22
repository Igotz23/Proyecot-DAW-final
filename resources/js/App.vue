<template>
    <router-view></router-view>
</template>

<script setup>
import { useAuthStore } from './stores/authStore';
import { onMounted } from 'vue';

import { useTemasStore } from "./stores/temasStore";

// Cargar el usuario autenticado al iniciar la app
const temasStore = useTemasStore();

onMounted(() => {
    temasStore.initTheme();

});
</script>

