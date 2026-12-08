<template>
  <ul class="category-tree">
    <CategoryNode
      v-for="category in categories"
      :key="category.id"
      :category="category"
      :cart-items="cartItems"
      @add-to-cart="handleAddToCart"
      @remove-from-cart="handleRemoveFromCart"
    />
  </ul>
</template>

<script>
import {ref, onMounted, computed} from "vue";
import {searchRequest} from "@/api/products";
import {getAllRequest} from "@/api/categories";
import CategoryNode from "./CategoryNode.vue";
import {useStore} from "vuex";

function mergeProductsIntoTree(tree, products) {
  const nodesById = new Map();

  const walk = (nodes) => {
    for (const node of nodes) {
      if (!node.products) node.products = [];
      nodesById.set(node.id, node);
      if (node.children?.length) walk(node.children);
    }
  };
  walk(tree);

  for (const product of products) {
    for (const cat of product.categories ?? []) {
      const node = nodesById.get(cat.id);
      if (node) {
        node.products.push(product);
      }
    }
  }

  return tree;
}

export default {
  name: 'HomePage',
  components: {
    CategoryNode
  },
  setup() {
    const store = useStore();
    const categories = ref([]);
    const cartItems = ref([]);

    const loadData = async () => {
      try {
        const [categoriesRes, productsRes] = await Promise.all([
          getAllRequest(),
          searchRequest(),
        ]);

        const categoriesTree = categoriesRes.data ?? [];
        const products = productsRes.data ?? [];

        categories.value = mergeProductsIntoTree(categoriesTree, products);
      } catch (err) {
        console.error(err);
      }
    }

    const handleAddToCart = (productId) => {
      store.dispatch('cart/addItem', productId);
    }

    const handleRemoveFromCart = (productId) => {
      store.dispatch('cart/dropItem', productId);
    }

    onMounted(() => {
      loadData();
    });

    return {
      categories,
      handleAddToCart,
      handleRemoveFromCart,
      cartItems: computed(() => store.getters['cart/getItems']),
    };
  }
}
</script>

<style>

</style>
