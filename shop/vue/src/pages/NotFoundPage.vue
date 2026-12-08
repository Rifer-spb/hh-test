<template>
  <layout-legacy>
    <h1>Страница не найдена</h1>
    <div>
      <p>Страница которую вы запрашиваете не существует</p>
    </div>
  </layout-legacy>
</template>

<script>
import LayoutLegacy from "../layouts/DefaultLayout.vue";

export default {
    name: "NotFoundView",
    components: {
        LayoutLegacy
    }
}
</script>

<style scoped>

</style>
