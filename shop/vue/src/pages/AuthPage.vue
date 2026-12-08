<template>
  <default-layout>
    <div class="auth-page">
      <form @submit="handleLogin">
        <h1>Авторизация</h1>
        <div class="form-group">
          <input class="form-control" name="phone" placeholder="Введите номер телефона" v-model="phone"/>
          <p v-if="error !== ''" class="error">{{ error }}</p>
        </div>
        <button type="submit">Войти</button>
      </form>
    </div>
  </default-layout>
</template>

<script>
import DefaultLayout from "../layouts/DefaultLayout";
import { ref } from "vue";
import {loginRequest} from "@/api/auth";
import { useCookies } from 'vue3-cookies';

export default {
    name: 'HomePage',
    components: {
      DefaultLayout,
    },
    setup() {
      const phone = ref('');
      const error = ref('');
      const { cookies } = useCookies();

      const handleLogin = (e) => {
        e.preventDefault();

        loginRequest({ phone: phone.value.replace(/\D/g, '') })
          .then(response => {
            const data = response.data;

            if (!data) {
              return null;
            }

            phone.value = '';
            error.value = '';

            cookies.set('token', data.token);
            window.location.href = '/';
          })
          .catch(err => {
            console.log(err);
            if(err.response.status === 422) {
              error.value = err.response.data[0].message;
            }
          });
      };

      return {
        phone,
        error,
        handleLogin
      }
    }
}
</script>

<style>

.auth-page {
  max-width: 300px;
  margin: 0 auto;
}

</style>
