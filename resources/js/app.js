import './bootstrap';
import { createApp } from 'vue';
import { createPinia } from 'pinia';
import DashboardApp from './components/DashboardApp.vue';

// Create Pinia store
const pinia = createPinia();

// Create Vue app
const app = createApp(DashboardApp);

// Use plugins
app.use(pinia);

// Mount app
app.mount('#app');
