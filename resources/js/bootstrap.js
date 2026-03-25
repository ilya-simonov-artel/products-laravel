import axios from 'axios';
window.axios = axios;

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

// --- JWT token helpers ---
const ACCESS_TOKEN_KEY = 'access_token';

function getToken() {
  return localStorage.getItem(ACCESS_TOKEN_KEY);
}
function setToken(token) {
  localStorage.setItem(ACCESS_TOKEN_KEY, token);
}
function removeToken() {
  localStorage.removeItem(ACCESS_TOKEN_KEY);
}

axios.interceptors.request.use(config => {
  const token = getToken();
  if (token) {
    config.headers['Authorization'] = `Bearer ${token}`;
  }
  return config;
});

axios.interceptors.response.use(
  response => response,
  error => {
    if (error.response && [401, 403].includes(error.response.status)) {
      removeToken();
      if (!window.__jwt_redirected) {
        window.__jwt_redirected = true;
        setTimeout(() => window.location.replace('/login'), 0);
      }
      return Promise.reject(error);
    }
    return Promise.reject(error);
  }
);
