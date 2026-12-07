import axios from 'axios';
import { useCookies } from "vue3-cookies";
axios.defaults.withCredentials = true;

const { cookies } = useCookies();

const cacheRequests = {};
const cacheUtils = {
  getUniqueUrl: function (config) {
    return config.url + '&' + config.method;
  },
  isException: function(url) {
    if(
      url.includes("upload") ||
      url.includes("order-images") ||
      url.includes("order-doc-status") ||
      url.includes("filter") ||
      url.includes("header-top") ||
      url.includes("messenger")
    ) {
      return true;
    } else {
      return false;
    }
  },
  isCached: function (config) {
    const uniqueUrl = this.getUniqueUrl(config);
    return cacheRequests[uniqueUrl] !== undefined;
  },
  setCache: function(config) {
    const uniqueUrl = this.getUniqueUrl(config);
    cacheRequests[uniqueUrl] = config;
  },
  getCachedResponse: function (config) {
    const uniqueUrl = this.getUniqueUrl(config);
    return cacheRequests[uniqueUrl];
  },
  getError: function(config) {
    const uniqueUrl = this.getUniqueUrl(config);
    console.log(`cache url: ${uniqueUrl}`);
    const skipXHRError = new Error('skip');
    skipXHRError.isSkipXHR = true;
    skipXHRError.requestConfig = config;
    return skipXHRError;
  }
};

const config = {
  baseURL: `${process.env.VUE_APP_API_URL}/`,
  headers: {
    'Content-Type': 'application/json',
    'X-Requested-With': 'XMLHttpRequest'
  }
};

const httpClient = axios.create(config);

httpClient.interceptors.request.use(function (config) {
  config.headers.Authorization = `Bearer ${cookies.get('token')}`;
  if(cacheUtils.isException(config.url)) {
    return config;
  }
  if (!cacheUtils.isCached(config)) {
    config.isFinished = false;
    cacheUtils.setCache(config);
    return config;
  } else {
    const cacheConfig = cacheUtils.getCachedResponse(config);
    if(!cacheConfig.isFinished) {
      throw cacheUtils.getError(config);
    } else {
      config.isFinished = false;
      cacheUtils.setCache(config);
      return config;
    }
  }
});

httpClient.interceptors.response.use(
  response => {
    response.config.isFinished = true;
    cacheUtils.setCache(response.config);
    return response;
  },
  error => {
    console.log(error);
    return Promise.reject(error);
  }
);

export default httpClient
