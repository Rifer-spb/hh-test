import { getRequest } from './axios';
import { PRODUCTS_URL } from "./constants";
import { useCookies } from "vue3-cookies";

const { cookies } = useCookies();

export function searchRequest(params = {}) {
  const getParams = new URLSearchParams(params).toString();

  return getRequest(`${PRODUCTS_URL}?${getParams}`, {
    headers: {
      'Content-Type': 'application/json',
      'X-Requested-With': 'XMLHttpRequest',
      Authorization: `Bearer ${cookies.get('token')}`
    }
  });
}
