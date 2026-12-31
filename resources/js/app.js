import './bootstrap';
import siteSearch from './site-search';

const registerSiteSearch = (Alpine) => Alpine.data('siteSearch', siteSearch);

if (window.Alpine) {
    registerSiteSearch(window.Alpine);
} else {
    document.addEventListener('alpine:init', () => registerSiteSearch(window.Alpine));
}
