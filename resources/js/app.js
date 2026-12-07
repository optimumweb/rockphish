import './bootstrap';

// Alpine.js powers Breeze's auth/admin UI (nav dropdown, modals).
import Alpine from 'alpinejs';
window.Alpine = Alpine;
Alpine.start();

// AOS powers the on-scroll animations on the public (Bulma) pages.
import AOS from 'aos';
window.AOS = AOS;
