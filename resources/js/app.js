import './bootstrap';
import Alpine from 'alpinejs';
import siteSearch from './site-search';

Alpine.data('siteSearch', siteSearch);
window.Alpine = Alpine;
Alpine.start();
