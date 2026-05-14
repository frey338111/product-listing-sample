import './bootstrap';

import Alpine from 'alpinejs';
import { createApp } from 'vue';
import HomepageApp from './components/HomepageApp.vue';

window.Alpine = Alpine;

Alpine.start();

const homepageElement = document.getElementById('homepage-app');

if (homepageElement) {
    createApp(HomepageApp, {
        isAuthenticated: homepageElement.dataset.isAuthenticated === 'true',
        loginUrl: homepageElement.dataset.loginUrl,
        logoutUrl: homepageElement.dataset.logoutUrl,
    }).mount(homepageElement);
}
