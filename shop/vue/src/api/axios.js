import axios from 'axios';
import { BASE_URL, AUTH_REFRESH_TOKEN_URL } from "./constants";
import { useCookies } from "vue3-cookies";

const { cookies } = useCookies();
axios.defaults.withCredentials = true;

const httpClient = axios.create({
  baseURL: BASE_URL
});

const refreshClient = axios.create({
  baseURL: BASE_URL
});

let isRefreshing = false;
let failedQueue = [];

const processQueue = (error, token = null) => {
  failedQueue.forEach(prom => {
    if (error) {
      prom.reject(error);
    } else {
      prom.resolve(token);
    }
  });
  failedQueue = [];
};

httpClient.interceptors.response.use(
  response => response,
  async error => {
    const originalRequest = error.config;
    const response = error.response;

    if (originalRequest.url === AUTH_REFRESH_TOKEN_URL && response?.status === 401) {
      cookies.remove('token');
      window.location.href = '/';
      return Promise.reject(error);
    }

    if (response?.status === 401 && !originalRequest._retry) {
      if (isRefreshing) {
        return new Promise(function(resolve, reject) {
          failedQueue.push({ resolve, reject });
        }).then(token => {
          originalRequest.headers = originalRequest.headers || {};
          originalRequest.headers['Authorization'] = 'Bearer ' + token;
          return httpClient.request(originalRequest);
        }).catch(err => {
          return Promise.reject(err);
        });
      }

      originalRequest._retry = true;
      isRefreshing = true;

      try {
        const res = await refreshClient.get(AUTH_REFRESH_TOKEN_URL);
        const data = res.data.data || res.data;

        if (data && data.token) {
          cookies.set('token', data.token);

          originalRequest.headers = originalRequest.headers || {};
          originalRequest.headers['Authorization'] = 'Bearer ' + data.token;

          processQueue(null, data.token);

          return httpClient.request(originalRequest);
        } else {
          processQueue(new Error('Refresh token failed'));
          cookies.remove('token');
          window.location.href = '/';
          return Promise.reject(error);
        }
      } catch (refreshError) {
        processQueue(refreshError);
        cookies.remove('token');
        window.location.href = '/';
        return Promise.reject(refreshError);
      } finally {
        isRefreshing = false;
      }
    }

    return Promise.reject(error);
  }
);

export const getRequest = (endpoint, config) => {
  return httpClient.get(endpoint, config);
};

export const postRequest = (endpoint, data, config) => {
  return httpClient.post(endpoint, data, config);
};

export const deleteRequest = (endpoint, config) => {
  return httpClient.delete(endpoint, config);
};

export const updateRequest = (endpoint, data, config) => {
  return httpClient.put(endpoint, data, config);
};

export const putRequest = (endpoint, data, config) => {
  return httpClient.put(endpoint, data, config);
};

export const patchRequest = (endpoint, data, config) => {
  return httpClient.patch(endpoint, data, config);
};
