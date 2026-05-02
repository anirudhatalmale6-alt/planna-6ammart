import axios from 'axios';

// Base API configuration
const api = axios.create({
    baseURL: '/api',
    headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
    },
});

// Request interceptor to add auth token if available
api.interceptors.request.use(
    (config) => {
        const token = localStorage.getItem('token');
        if (token) {
            config.headers.Authorization = `Bearer ${token}`;
        }
        return config;
    },
    (error) => {
        return Promise.reject(error);
    }
);

// Response interceptor for error handling
api.interceptors.response.use(
    (response) => response,
    (error) => {
        if (error.response && error.response.status === 401) {
            // Handle unauthorized access
            localStorage.removeItem('token');
            window.location.href = '/login';
        }
        return Promise.reject(error);
    }
);

// API endpoints
export const businessSettingsApi = {
    getAll: () => api.get('/business-settings'),
    get: (id) => api.get(`/business-settings/${id}`),
};

export const modulesApi = {
    getAll: () => api.get('/modules'),
    get: (id) => api.get(`/modules/${id}`),
};

export const itemsApi = {
    getAll: (params) => api.get('/items', { params }),
    get: (id) => api.get(`/items/${id}`),
    search: (query) => api.get('/items/search', { params: { q: query } }),
};

export const categoriesApi = {
    getAll: () => api.get('/categories'),
    get: (id) => api.get(`/categories/${id}`),
};

export const storesApi = {
    getAll: () => api.get('/stores'),
    get: (id) => api.get(`/stores/${id}`),
};

export const authApi = {
    login: (credentials) => api.post('/auth/login', credentials),
    register: (userData) => api.post('/auth/register', userData),
    logout: () => api.post('/auth/logout'),
    me: () => api.get('/auth/me'),
};

export default api;