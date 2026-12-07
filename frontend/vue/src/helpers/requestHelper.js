import { BASE_URL } from "../store/constants";

const config = {
  baseURL: `${process.env.VUE_APP_API_URL}/`,
  headers: {
    'Content-Type': 'application/json',
    'X-Requested-With': 'XMLHttpRequest',
    'Authorization': `Bearer ${cookies.get('token')}`
  }
};

export const getRequest = (endpoint, options) => {
  return fetch(`${BASE_URL}${endpoint}`, options);
};
