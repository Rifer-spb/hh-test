<template>
  <default-layout>
    <template v-if="isLoggedIn">
      <h1>Товары</h1>
      <Categories />
    </template>
  </default-layout>
</template>

<script>
import DefaultLayout from "../../layouts/DefaultLayout";
import Categories from "./Categories.vue";
import {useStore} from "vuex";

export default {
    name: 'HomePage',
    components: {
      DefaultLayout,
      Categories
    },
    setup() {
      const store = useStore();
      const isLoggedIn = store.state.auth.isLoggedIn;

      return {
        isLoggedIn
      }
    }
}
</script>

<style>

</style>
