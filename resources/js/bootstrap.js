import axios from 'axios';
import API_CONFIG from './api-config';

window.axios = axios;

window.axios.defaults.baseURL = API_CONFIG.baseURL;
window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
