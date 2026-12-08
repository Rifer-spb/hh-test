import { postRequest, getRequest } from './axios';
import {
  AUTH_LOGIN_URL,
  AUTH_LOGOUT_URL,
} from "./constants";
import { useCookies } from "vue3-cookies";

const { cookies } = useCookies();

export function loginRequest(formData) {
  return postRequest(AUTH_LOGIN_URL, formData, {
    headers: {
      'Content-Type': 'application/json',
      'X-Requested-With': 'XMLHttpRequest',
      Authorization: `Bearer ${cookies.get('token')}`
    }
  });
}

export function logoutRequest() {
  return getRequest(AUTH_LOGOUT_URL, {
    headers: {
      'Content-Type': 'application/json',
      'X-Requested-With': 'XMLHttpRequest',
      Authorization: `Bearer ${cookies.get('token')}`
    }
  });
}
