import axios from 'axios';

axios.defaults.baseURL = '/api'; // Laravel API prefix

axios.interceptors.request.use(config => {
    const token = localStorage.getItem('auth_token');
    if (token) config.headers.Authorization = `Bearer ${token}`;
    return config;
}, err => Promise.reject(err));

axios.interceptors.response.use(res => res, err => {
    if (err.response && err.response.status === 401) {
        localStorage.removeItem('auth_token');
        window.location.href = '/login';
    }
    return Promise.reject(err);
});

export default axios;
