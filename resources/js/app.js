import './bootstrap';
import { createApp } from "vue";

import App from "./App.vue";
import router from './router';
import store from './stores';
import { useAuthStore } from '@/stores/authStore';
import '@fortawesome/fontawesome-free/css/all.css';

const app = createApp(App);

app.use(store);
app.use(router);

const authStore = useAuthStore(); 
authStore.init();    

app.mount('#app');

