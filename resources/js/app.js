import './bootstrap';
import '../css/app.css';

import Alpine from 'alpinejs';

import $ from 'jquery';
import 'slick-carousel';
import 'slick-carousel/slick/slick.css';
import 'slick-carousel/slick/slick-theme.css';

// Expose jQuery globally
window.$ = window.jQuery = $;

// Initialize Alpine.js
window.Alpine = Alpine;
Alpine.start();
