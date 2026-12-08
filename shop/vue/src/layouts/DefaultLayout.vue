<template>
  <div>
    <header-component />
    <main class="body">
      <div class="container">
        <slot/>
      </div>
    </main>
  </div>
</template>

<script>
import { useStore } from 'vuex';
import { computed } from 'vue';
import HeaderComponent from "@/components/HeaderComponent.vue";

export default {
    components: {
      HeaderComponent
    },
    setup() {
      const store = useStore();

      return {
        showAuth: computed(() => store.state.auth.display),
        loader: computed(() => store.state.loader)
      }
    }
}
</script>

<style>

  .body {
    margin-top: 41px;
    padding: 20px;
  }

</style>
