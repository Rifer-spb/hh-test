const state = () => ({
  name: 'cart',
  db: null,
  items: [],
});

const getters = {
  getItems(state) {
    return state.items;
  },
  getItemsCount(state) {
    return state.items.length;
  },
  getTotalQuantity(state) {
    return state.items.reduce((sum, item) => sum + (item.quantity ?? 1), 0);
  },
};

const actions = {
  initCart({ state, dispatch }) {
    return new Promise((resolve, reject) => {
      const openRequest = indexedDB.open(state.name, 1);

      openRequest.onupgradeneeded = function (event) {
        const db = event.target.result;
        state.db = db;
        if (!db.objectStoreNames.contains('cart')) {
          db.createObjectStore('cart', {
            keyPath: 'index',
            autoIncrement: true,
          });
        }
      };

      openRequest.onerror = function () {
        console.error('Error', openRequest.error);
        reject(openRequest.error);
      };

      openRequest.onsuccess = function () {
        state.db = openRequest.result;
        dispatch('initCartItems');
        resolve(true);
      };
    });
  },

  initCartItems({ state, commit }) {
    const objectStore = state.db
      .transaction('cart', 'readwrite')
      .objectStore('cart');
    const request = objectStore.getAll();
    request.onsuccess = function () {
      if (request.result) {
        commit(
          'setItems',
          request.result.map((item) => ({
            ...item,
            quantity: item.quantity ?? 1,
          }))
        );
      }
    };
  },

  addItem({ state, dispatch }, id) {
    const productId = parseInt(id);
    const objectStore = state.db
      .transaction('cart', 'readwrite')
      .objectStore('cart');

    const request = objectStore.getAll();
    request.onsuccess = function () {
      const existing = request.result.find((item) => item.id === productId);
      if (existing) {
        objectStore.put({
          ...existing,
          quantity: (existing.quantity ?? 1) + 1,
        });
      } else {
        objectStore.put({ id: productId, quantity: 1 });
      }
      dispatch('initCartItems');
    };
  },

  dropItem({ state, dispatch }, id) {
    const productId = parseInt(id);
    const objectStore = state.db
      .transaction('cart', 'readwrite')
      .objectStore('cart');
    const request = objectStore.getAll();
    request.onsuccess = function () {
      request.result.forEach((item) => {
        if (item.id === productId) {
          objectStore.delete(item.index);
        }
      });
      dispatch('initCartItems');
    };
  },

  dropItemByIndex({ state, dispatch }, itemIndex) {
    const objectStore = state.db
      .transaction('cart', 'readwrite')
      .objectStore('cart');
    const request = objectStore.get(itemIndex);
    request.onsuccess = function () {
      if (request.result) {
        objectStore.delete(itemIndex);
        dispatch('initCartItems');
      }
    };
  },

  clear({ state }) {
    const cartStore = state.db
      .transaction('cart', 'readwrite')
      .objectStore('cart');
    cartStore.clear();
    state.items.splice(0, state.items.length);
  },
};

const mutations = {
  setItems(state, items) {
    state.items = items;
  },
};

export default {
  namespaced: true,
  state,
  getters,
  actions,
  mutations,
};
