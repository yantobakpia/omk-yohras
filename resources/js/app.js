import './bootstrap';
import Alpine from 'alpinejs';
import siteSearch from './site-search';

window.Alpine = Alpine;

Alpine.data('siteSearch', siteSearch);

Alpine.start();
