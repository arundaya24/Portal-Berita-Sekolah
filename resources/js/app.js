import './bootstrap';
import Alpine from 'alpinejs';
import { initSpaNavigation } from './spa-navigation';

window.Alpine = Alpine;
Alpine.start();

document.addEventListener('DOMContentLoaded', () => {
    initSpaNavigation();
});
