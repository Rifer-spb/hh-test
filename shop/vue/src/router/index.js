import { createRouter, createWebHistory } from "vue-router";
import store from '../store';
import routes from "./routes";

const router = createRouter({
  history: createWebHistory(),
  routes,
});

router.beforeEach((to, from, next) => {
  const isLoggedIn = store.state.auth.isLoggedIn;

  if (to.meta.auth && !isLoggedIn && to.path !== '/auth') {
    next('/auth');
    return;
  }

  if (!to.meta.auth && isLoggedIn && to.path !== '/') {
    next('/');
    return;
  }

  next();
});

router.afterEach((to, from) => {
  window.scrollTo(0, 0);
});


export default router
