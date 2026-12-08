import {createStore} from 'vuex';
import auth from "./modules/auth";
import cart from "./modules/cart";

export default createStore({
  state: {},
  actions: {},
  mutations: {},
  getters: {},
  modules: {
    auth: auth,
    cart: cart,
  },
})
