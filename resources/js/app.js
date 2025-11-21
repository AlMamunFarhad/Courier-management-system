import { createApp } from 'vue';
import router from '@/router/index.js'; 
import App from '@/App.vue'; 

import 'bootstrap';
import 'bootstrap/dist/css/bootstrap.min.css';
import "bootstrap-icons/font/bootstrap-icons.css";

// Global components
import StatsCard from '@/pages/StatsCard.vue';
import PackagesTable from '@/pages/PackagesTable.vue';
import PackageModal from '@/pages/PackageModal.vue';
import AssignCourierModal from '@/pages/AssignCourierModal.vue';

const app = createApp(App); 

app.component('StatsCard', StatsCard);
app.component('PackagesTable', PackagesTable);
app.component('PackageModal', PackageModal);
app.component('AssignCourierModal', AssignCourierModal);

if (router) app.use(router);

app.mount('#app');
