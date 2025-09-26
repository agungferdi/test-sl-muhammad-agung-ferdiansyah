import './bootstrap';
import { createApp } from 'vue';
import { createRouter, createWebHistory } from 'vue-router';
import App from './components/App.vue';
import { routes } from './routes';

// Create router
const router = createRouter({
    history: createWebHistory(),
    routes,
});

// Create Vue app
const app = createApp(App);
app.use(router);
app.mount('#app');
