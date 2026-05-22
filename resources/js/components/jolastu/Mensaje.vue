<template>
    <section class="w-full h-full fixed bottom-0 flex justify-end items-end z-50" @click.self="cerrar">
    <div class="bg-black/85 text-white px-8 py-6 text-center w-full h-1/5 flex items-center justify-center ">
      <p>Beste gauzak egin behar ditut lehenengo...</p>
    </div>
  </section>
  </template>
  
  <script setup>
  const emit = defineEmits(['cerrarMensaje']);
  
  const cerrar = () => {
    emit('cerrarMensaje');
  };
  </script>
  