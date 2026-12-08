import { useCookies } from 'vue3-cookies';

const { cookies } = useCookies();

const state = () => ({
  isLoggedIn: cookies.isKey('token'),
});

const getters = {};

const actions = {};

const mutations = {};

export default {
  namespaced: true,
  state,
  getters,
  actions,
  mutations
}
