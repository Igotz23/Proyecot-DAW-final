import { createRouter, createWebHistory } from 'vue-router';
import { useAuthStore } from '../stores/authStore';
import Home from '../views/Home.vue';
import Jolastu from '../views/Jolastu.vue'
import Login from '../views/Login.vue';
import Register from '../views/Register.vue';
import NotFound from '../components/404.vue';

const routes = [
    { path: '/', name: 'Home', component: Home }, 
    { 
        path: '/escaperoom', 
        name: 'Jolastu', 
        component: Jolastu,
        beforeEnter: (to,from,next) => {
            if(localStorage.getItem('token')){
                next();
            }else{
                next('/login')
            }
        }
    },
    { 
        path: '/login', 
        name: 'Login', 
        component: Login,
        beforeEnter: (to,from,next) => {
            if(localStorage.getItem('token')){
                next('/');
            }else{
                next();
            }
        } 
    },
    { 
        path: '/register', 
        name: 'Register', 
        component: Register,
        beforeEnter: (to,from,next) => {
            if(localStorage.getItem('token')){
                next('/');
            }else{
                next();
            }
        } 
    },
    { path: '/:pathMatch(.*)*', name: 'NotFound', component: NotFound },
    
];

const router = createRouter({
    history: createWebHistory(),
    routes,
});

export default router;
