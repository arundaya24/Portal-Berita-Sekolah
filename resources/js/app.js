import './bootstrap';
import Alpine from 'alpinejs';
import { initSpaNavigation } from './spa-navigation';
import { createBm3AiWidget } from './bm3-ai';

window.Alpine = Alpine;
window.createBm3AiWidget = createBm3AiWidget;

Alpine.start();

document.addEventListener('DOMContentLoaded', () => {
    initSpaNavigation();
});
