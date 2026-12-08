import { postRequest } from './axios';
import { CART_URL } from "./constants";
import { useCookies } from "vue3-cookies";

const { cookies } = useCookies();

export function getCartRequest(formData) {
  return postRequest(`${CART_URL}`, formData, {
    headers: {
      'Content-Type': 'application/json',
      'X-Requested-With': 'XMLHttpRequest',
      Authorization: `Bearer ${cookies.get('token')}`
    }
  });
}
