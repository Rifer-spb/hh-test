<template>
  <div class="header">
    <div class="container">
      <div class="right">
        <ul>
          <template v-if="isLoggedIn">
            <li><router-link to="/cart">Корзина ({{ cartItemCount }})</router-link></li>
            <li><a href="/auth/logout" @click="handleLogout">Выйти</a></li>
          </template>
          <li v-else><router-link to="/auth">Войти</router-link></li>
        </ul>
      </div>
      <div class="left">
        <div class="logo"><router-link to="/">HH Test</router-link></div>
      </div>
      <div class="clear"></div>
    </div>
  </div>
</template>

<script>
import { useStore } from "vuex";
import { logoutRequest } from "@/api/auth";
import { useCookies } from "vue3-cookies";
import {computed} from "vue";

export default {
  name: 'HeaderComponent',
  setup() {
    const store = useStore();
    const { cookies } = useCookies();
    const isLoggedIn = store.state.auth.isLoggedIn;

    const handleLogout = (e) => {
      e.preventDefault();
      logoutRequest()
        .then(response => {
          if (response.data) {
            cookies.remove('token');
            window.location.href = '/';
          }
        })
        .catch(err => console.log(err));
    }

    return {
      isLoggedIn,
      handleLogout,
      cartItemCount: computed(() => store.getters['cart/getTotalQuantity'])
    }
  }
}
</script>

<style scoped>

  .header {
    width: 100%;
    background-color: #ffffff;
    box-shadow: 0 0 5px rgba(0,0,0,0.2);
    position: fixed;
    top: 0;
    left: 0;
    z-index: 3;
  }

  .header .logo {
    font-size: 21px;
    padding: 10px 5px;
  }

  .header .right {
    float: right;
  }

  .header .right>ul>li>a {
    font-size: 21px;
    padding: 10px 5px;
    display: block;
  }

  .header .right>ul>li {
    float: left;
  }

</style>
