import HomeView from "../pages/home/HomePage";
import AuthPage from "../pages/AuthPage";
import CartPage from "../pages/cart/CartPage";
import NotFoundView from "../pages/NotFoundPage";

const routes = [
  { path: '/home', redirect: '/' },
  {
    path: '/',
    name: 'home',
    component: HomeView,
    meta: {
      auth: false
    }
  },
  {
    path: '/auth',
    name: 'auth',
    component: AuthPage,
    meta: {
      auth: false
    },
  },
  {
    path: '/cart',
    name: 'cart',
    component: CartPage,
    meta: {
      auth: true
    },
  },
  {
    path: '/:pathMatch(.*)*',
    name: 'not-found',
    component: NotFoundView
  },
];

export default routes
