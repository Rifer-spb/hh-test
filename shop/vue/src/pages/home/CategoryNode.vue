<template>
  <li class="category-node">
    <div class="category-name">{{ category.name }}</div>

    <ul v-if="category.products && category.products.length" class="products">
      <li v-for="product in category.products" :key="product.id" class="product">
        <span class="product-name">{{ product.name }}</span>
        <span class="product-price">{{ product.price }} ₽</span>

        <button
          v-if="!isInCart(product.id)"
          class="add-to-cart"
          type="button"
          @click="$emit('add-to-cart', product.id)"
        >
          В корзину
        </button>

        <div v-else class="in-cart-controls">
          <button class="qty-btn" type="button" @click="$emit('add-to-cart', product.id)">
            +1
          </button>
          <span class="qty">{{ getQuantity(product.id) }}</span>
          <button class="remove-btn" type="button" @click="$emit('remove-from-cart', product.id)">
            Удалить
          </button>
        </div>
      </li>
    </ul>

    <ul v-if="category.children && category.children.length" class="children">
      <CategoryNode
        v-for="child in category.children"
        :key="child.id"
        :category="child"
        :cart-items="cartItems"
        @add-to-cart="$emit('add-to-cart', $event)"
        @remove-from-cart="$emit('remove-from-cart', $event)"
      />
    </ul>
  </li>
</template>

<script>
export default {
  name: 'CategoryNode',
  props: {
    category: {
      type: Object,
      required: true,
    },
    cartItems: {
      type: Array,
      default: () => [],
    },
  },
  emits: ['add-to-cart', 'remove-from-cart'],
  setup(props) {
    const isInCart = (productId) => {
      const id = Number(productId);
      return props.cartItems.some((item) => Number(item.id) === id);
    };

    const getQuantity = (productId) => {
      const id = Number(productId);
      const item = props.cartItems.find((item) => Number(item.id) === id);
      return item ? item.quantity ?? 1 : 0;
    };

    return {
      isInCart,
      getQuantity,
    };
  },
};
</script>

<style scoped>
.category-node {
  list-style: none;
  position: relative;
  padding-left: 20px;
  margin: 4px 0;
}

.category-node::before {
  content: '';
  position: absolute;
  left: 0;
  top: 0;
  bottom: 0;
  width: 1px;
  background: #d0d7de;
}

.category-node::after {
  content: '';
  position: absolute;
  left: 0;
  top: 16px;
  width: 12px;
  height: 1px;
  background: #d0d7de;
}

.category-name {
  font-weight: 600;
  color: #1f2328;
  padding: 4px 0;
  cursor: default;
}

.products {
  list-style: none;
  padding-left: 12px;
  margin: 4px 0;
}

.product {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 4px 8px;
  border-radius: 6px;
  color: #57606a;
  font-size: 14px;
  transition: background 0.15s ease;
}

.product:hover {
  background: #f6f8fa;
}

.product-name {
  flex: 1;
}

.product-price {
  color: #1a7f37;
  font-variant-numeric: tabular-nums;
  white-space: nowrap;
}

.add-to-cart {
  padding: 4px 10px;
  font-size: 13px;
  font-weight: 500;
  color: #fff;
  background: #1f883d;
  border: none;
  border-radius: 6px;
  cursor: pointer;
  transition: background 0.15s ease, transform 0.1s ease;
  white-space: nowrap;
}

.add-to-cart:hover {
  background: #1a7f37;
}

.add-to-cart:active {
  transform: scale(0.96);
}

.in-cart-controls {
  display: flex;
  align-items: center;
  gap: 6px;
}

.qty-btn,
.remove-btn {
  padding: 4px 8px;
  font-size: 13px;
  border-radius: 6px;
  cursor: pointer;
  border: 1px solid #d0d7de;
  background: #f6f8fa;
  color: #1f2328;
  transition: background 0.15s ease;
}

.qty-btn:hover {
  background: #eaeef2;
}

.remove-btn {
  color: #cf222e;
  border-color: #cf222e;
  background: #fff;
}

.remove-btn:hover {
  background: #ffebe9;
}

.qty {
  min-width: 20px;
  text-align: center;
  font-weight: 600;
  color: #1f2328;
}

.children {
  list-style: none;
  padding-left: 8px;
  margin: 0;
}
</style>
