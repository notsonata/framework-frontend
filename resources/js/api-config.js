// API Configuration
const API_CONFIG = {
    baseURL: import.meta.env.VITE_BACKEND_API_URL,
    adminBaseURL: import.meta.env.VITE_BACKEND_ADMIN_API_URL
};

if (!API_CONFIG.baseURL) {
    console.warn('VITE_BACKEND_API_URL is not set. API calls will fail.');
}

export default API_CONFIG;
