import { defineStore } from "pinia";
import axios from "axios";
import router from '../router';

export const useAuthStore = defineStore("auth", {
    state: () => ({
        user: null,
        isLoggedIn: false,
        token: localStorage.getItem('token') || null
    }),
    getters: {
        isAdmin: (state) =>  state.user?.rol === 'admin',
    },
    actions: {
        async init() {
            const token = localStorage.getItem('token');
            if (token) {
                axios.defaults.headers.common['Authorization'] = `Bearer ${token}`;
                await this.checkAuth();
            }
        },
        setUser(userData) {
            if (!userData || !userData.token || !userData.user) {
                throw new Error('Invalid user data');
            }
            this.user = userData.user;
            this.token = userData.token;
            this.isLoggedIn = true;
            localStorage.setItem('token', userData.token);
            axios.defaults.headers.common['Authorization'] = `Bearer ${userData.token}`;
        },
        async checkAuth() {
            try {
                const response = await axios.get('api/user');
                this.user = response.data.user;
                this.isLoggedIn = true;
            } catch (error) {
                if (error.response?.status === 401) {
                    await this.logout();
                }
                throw error;
            }
        },
        async login(credentials){
            try {
                const response = await axios.post('/login', credentials);
                if (response.data && response.data.token) {
                    this.setUser(response.data);
                    router.push("/");
                } else {
                    throw new Error('Invalid response format');
                }
            } catch (error) {
                console.error("Error en el login:", error.response?.data || error);
                throw error;
            }
        },
        async logout() {
            try{
                await axios.post('/logout');
                this.user = null;
                this.isLoggedIn = false;
                this.token = null;
                localStorage.removeItem('token');
                delete axios.defaults.headers.common['Authorization'];
                router.push("/login");
            }catch (error){
                throw error;
            } finally {
                this.user = null;
                this.isLoggedIn = false;
                this.token = null;
                localStorage.removeItem('token');
                delete axios.defaults.headers.common['Authorization'];
                router.push("/login");
            }
        }
    },
});
 