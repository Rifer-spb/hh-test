import { getRequest } from './axios';
import { CATEGORIES_URL } from "./constants";
import { useCookies } from "vue3-cookies";

const { cookies } = useCookies();

export function getAllRequest() {
  return getRequest(`${CATEGORIES_URL}`, {
    headers: {
      'Content-Type': 'application/json',
      'X-Requested-With': 'XMLHttpRequest',
      Authorization: `Bearer ${cookies.get('token')}`
    }
  });
}
