import axios from 'axios';
window.axios = axios;

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

// Add CSRF token to all Axios requests
window.axios.defaults.withCredentials = true;
window.axios.defaults.withXSRFToken = true;
