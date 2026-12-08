<template>
  <div class="cart">
    <div v-for="(group, groupIndex) in groups" :key="groupIndex" class="cart-group">
      <h3 class="group-title">Группа {{ groupIndex + 1 }}</h3>

      <ul class="product-list">
        <li v-for="product in group.products" :key="product.id" class="product-item">
          <span class="product-name">{{ product.name }}</span>

          <div class="product-prices">
            <span
              v-if="product.priceDiscount < Number(product.price)"
              class="price-old"
            >
              {{ formatPrice(product.price) }}
            </span>
            <span class="price-current">
              {{ formatPrice(product.priceDiscount) }}
            </span>
          </div>
        </li>
      </ul>

      <div class="group-total">
        Итого по группе: <strong>{{ formatPrice(group.totalPrice) }}</strong>
      </div>
    </div>

    <div class="cart-footer">
      <div v-if="delivery" class="delivery">
        Доставка:
        <span v-if="delivery.price === 0" class="free">Бесплатно</span>
        <span v-else>{{ formatPrice(delivery.price) }}</span>
      </div>

      <div v-if="personal_discount" class="personal-discount">
        Ваша персональная скидка: <strong>{{ personal_discount }}%</strong>
      </div>

      <div class="total">
        К оплате: <strong>{{ formatPrice(totalPrice) }}</strong>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'CartGroups',
  props: {
    groups: {
      type: Array,
      required: true,
      default: () => []
    },
    delivery: {
      required: false,
      type: Object,
    },
    totalPrice: {
      type: Number,
      required: true,
      default: 0
    },
    personal_discount: {
      type: Number,
      default: 0
    }
  },
  setup() {
    const formatPrice = (value) => {
      if (value === null || value === undefined) return '0';
      const num = Number(value);
      return new Intl.NumberFormat('ru-RU', {
        style: 'currency',
        currency: 'RUB',
        minimumFractionDigits: 0,
        maximumFractionDigits: 2
      }).format(num);
    };

    return {
      formatPrice
    };
  }
};
</script>

<style scoped>
.cart {
  max-width: 600px;
  margin: 0 auto;
  font-family: sans-serif;
  color: #1f2328;
}

.cart-group {
  border: 1px solid #d0d7de;
  border-radius: 8px;
  margin-bottom: 16px;
  padding: 16px;
  background: #fff;
}

.group-title {
  font-size: 14px;
  color: #57606a;
  margin: 0 0 12px 0;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.product-list {
  list-style: none;
  padding: 0;
  margin: 0 0 12px 0;
}

.product-item {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 8px 0;
  border-bottom: 1px dashed #eaeef2;
}

.product-item:last-child {
  border-bottom: none;
}

.product-name {
  flex: 1;
}

.product-prices {
  display: flex;
  align-items: center;
  gap: 8px;
}

.price-old {
  text-decoration: line-through;
  color: #8c959f;
  font-size: 13px;
}

.price-current {
  font-weight: 600;
  color: #1a7f37;
}

.group-total {
  text-align: right;
  font-size: 14px;
  color: #57606a;
  padding-top: 8px;
  border-top: 1px solid #d0d7de;
}

.cart-footer {
  padding: 16px;
  background: #f6f8fa;
  border-radius: 8px;
}

.delivery,
.personal-discount {
  display: flex;
  justify-content: space-between;
  margin-bottom: 8px;
  font-size: 14px;
  color: #57606a;
}

.free {
  color: #1a7f37;
  font-weight: 500;
}

.total {
  display: flex;
  justify-content: space-between;
  margin-top: 12px;
  padding-top: 12px;
  border-top: 1px solid #d0d7de;
  font-size: 18px;
  font-weight: 700;
}
</style>
