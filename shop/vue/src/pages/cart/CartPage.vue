<template>
  <default-layout>
    <h1>Корзина товаров</h1>

    <div class="filter-block">
      <label for="delivery-select" class="filter-label">Способ доставки:</label>
      <select
        id="delivery-select"
        class="filter-select"
        v-model="deliveryId"
        @change="getCart"
        name="deliveryId"
      >
        <option value="">Выберите доставку</option>
        <option
          v-for="delivery in deliveries"
          :key="delivery.id"
          :value="delivery.id"
        >
          {{ delivery.name }}
        </option>
      </select>
    </div>

    <div class="promo-block">
      <label for="promo-input" class="filter-label">Промокод:</label>
      <div class="promo-input-group">
        <input
          id="promo-input"
          type="text"
          class="promo-input"
          v-model="promoCode"
          placeholder="Введите промокод"
        />
        <button
          class="promo-btn"
          type="button"
          @click="getCart"
        >
          Применить
        </button>
      </div>
    </div>

    <CartGroups
      :groups="cartData.groups"
      :delivery="cartData.delivery"
      :total-price="cartData.totalPrice"
      :personal_discount="cartData.personal_discount"
    />

    <div class="cart-actions">
      <button class="continue-btn" type="button">Оформить</button>
    </div>
  </default-layout>
</template>

<script>
import DefaultLayout from "../../layouts/DefaultLayout";
import CartGroups from "./CartGroups.vue";
import {onMounted, ref} from "vue";
import { useStore } from "vuex";
import { watch } from "vue";
import { getCartRequest } from "@/api/cart";
import {getAllRequest} from "@/api/deliveries";

export default {
    name: 'CartPage',
    components: {
      DefaultLayout,
      CartGroups
    },
    setup() {
      const store = useStore();
      const cartData = ref({});
      const deliveryId = ref('');
      const promoCode = ref('');
      const deliveries = ref([]);
      const cartItems = ref([]);

      const getDeliveries = () => {
          getAllRequest()
            .then(response => {
              deliveries.value = response.data;
            })
            .catch(err => console.log(err));
      };

      const getCart = () => {
        getCartRequest({
          items: cartItems.value,
          delivery: deliveryId.value,
          promoCode: promoCode.value
        })
          .then(response => {
            console.log('Данные от сервера:', response.data);
            cartData.value = response.data;
          })
          .catch(err => console.log(err));
      }

      const loadData = () => {
        const items = store.state.cart.items.map(item => ({
          id: Number(item.id),
          quantity: item.quantity || 1
        }));

        if (items.length === 0) {
          return;
        }

        cartItems.value = items;
        getCart();
      };

      watch(
        () => store.state.cart.items,
        () => {
          loadData();
        },
        { deep: true, immediate: true }
      );

      onMounted(() => getDeliveries());

      return {
        cartData,
        deliveryId,
        promoCode,
        deliveries,
        getCart
      }
    }
}
</script>

<style>

/* Стили для селекта, который находится в этом компоненте */
.filter-block {
  display: flex;
  flex-direction: column;
  gap: 6px;
  margin-bottom: 24px;
  max-width: 600px;
  margin-left: auto;
  margin-right: auto;
}

.filter-label {
  font-size: 13px;
  font-weight: 500;
  color: #57606a;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.filter-select {
  appearance: none;
  -webkit-appearance: none;
  -moz-appearance: none;
  width: 100%;
  padding: 10px 40px 10px 14px;
  font-size: 14px;
  font-family: inherit;
  color: #1f2328;
  background-color: #fff;
  background-image: url("data:image/svg+xml;charset=US-ASCII,%3Csvg width='12' height='8' viewBox='0 0 12 8' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M1.41 0L6 4.59 10.59 0 12 1.41 6 7.41 0 1.41z' fill='%2357606a'/%3E%3C/svg%3E");
  background-repeat: no-repeat;
  background-position: right 14px center;
  background-size: 12px;
  border: 1px solid #d0d7de;
  border-radius: 8px;
  cursor: pointer;
  outline: none;
  transition: border-color 0.15s ease, box-shadow 0.15s ease;
}

.filter-select:hover {
  border-color: #8c959f;
}

.filter-select:focus {
  border-color: #0969da;
  box-shadow: 0 0 0 3px rgba(9, 105, 218, 0.15);
}

.filter-select:-moz-focusring {
  color: transparent;
  text-shadow: 0 0 0 #1f2328;
}

/* --- Блок промокода --- */
.promo-block {
  display: flex;
  flex-direction: column;
  gap: 6px;
  margin-bottom: 24px;
  max-width: 600px;
  margin-left: auto;
  margin-right: auto;
}

.promo-input-group {
  display: flex;
  gap: 8px;
  align-items: stretch;
}

.promo-input {
  flex: 1;
  padding: 10px 14px;
  font-size: 14px;
  font-family: inherit;
  color: #1f2328;
  background-color: #fff;
  border: 1px solid #d0d7de;
  border-radius: 8px;
  outline: none;
  transition: border-color 0.15s ease, box-shadow 0.15s ease;
}

.promo-input::placeholder {
  color: #8c959f;
}

.promo-input:hover {
  border-color: #8c959f;
}

.promo-input:focus {
  border-color: #0969da;
  box-shadow: 0 0 0 3px rgba(9, 105, 218, 0.15);
}

.promo-btn {
  padding: 10px 20px;
  font-size: 14px;
  font-weight: 500;
  color: #fff;
  background-color: #1f883d; /* Зеленый, как кнопки "В корзину" */
  border: none;
  border-radius: 8px;
  cursor: pointer;
  transition: background-color 0.15s ease, opacity 0.15s ease;
  white-space: nowrap;
}

.promo-btn:hover {
  background-color: #1a7f37;
}

.promo-btn:disabled {
  background-color: #8c959f;
  cursor: not-allowed;
  opacity: 0.7;
}

.promo-btn:active:not(:disabled) {
  transform: scale(0.98);
}

.promo-error {
  font-size: 13px;
  color: #cf222e; /* Красный цвет ошибки */
  margin-top: 4px;
}

.promo-success {
  font-size: 13px;
  color: #1a7f37; /* Зеленый цвет успеха */
  margin-top: 4px;
}

/* --- Кнопка "Продолжить" --- */
.cart-actions {
  max-width: 600px;
  margin: 24px auto 0;
  padding: 0 16px;
}

.continue-btn {
  display: block;
  width: 100%;
  padding: 14px 24px;
  font-size: 16px;
  font-weight: 600;
  color: #fff;
  background-color: #1f883d;
  border: none;
  border-radius: 8px;
  cursor: pointer;
  text-align: center;
  transition: background-color 0.15s ease, transform 0.1s ease;
}

.continue-btn:hover {
  background-color: #1a7f37;
}

.continue-btn:active {
  transform: scale(0.98);
}

.continue-btn:disabled {
  background-color: #8c959f;
  cursor: not-allowed;
  opacity: 0.7;
}

</style>
