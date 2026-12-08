import { createApp } from 'vue';
import App from './components/App.vue';
import store from './store';
import router from './router';
import axios from 'axios';
import VueAxios from 'vue-axios';
import Toaster from "@meforma/vue-toaster";
import breadcrumbs from 'vue-3-breadcrumbs';
import { RouterLink,  RouterView } from 'vue-router';

import 'bootstrap/dist/css/bootstrap.css';
import './assets/css/reset.css';
import './assets/css/style.css';

RouterLink.compatConfig = {
  MODE: 3,
};
RouterView.compatConfig = {
  MODE: 3,
};

const root = createApp(App);

root
  .use(router)
  .use(store)
  .use(VueAxios, axios)
  .use(Toaster, { position: 'top' })
  .use(breadcrumbs, {
    includeComponent: true // {boolean} [includeComponent=false] - Include global breadcrumbs component or not
  })

  .mount('#app');
