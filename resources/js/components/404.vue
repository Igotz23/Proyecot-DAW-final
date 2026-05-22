<template>
    <body class="min-h-screen bg-gradient-to-b from-zinc-900 to-fuchsia-950 flex flex-col items-center justify-center">
        <router-link to="/" class="mb-10">
            <img :src="flee" alt="Flee!" class="h-20">
        </router-link>
        
        <div class="text-center">
            <h1 class="text-6xl font-bold text-white mb-4">404</h1>
            <h2 class="text-2xl text-white mb-8">Orria ez da aurkitu</h2>
            <router-link 
                to="/" 
                class="bg-white text-black px-6 py-3 rounded-full font-semibold hover:bg-zinc-200 transition-colors duration-300"
            >
                Hasierara Bueltatu
            </router-link>
        </div>
    </body>
</template>

<script setup>
const flee = "/media/Flee_logo.png"
</script>