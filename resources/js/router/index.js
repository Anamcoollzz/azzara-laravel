import Vue from 'vue'; 
import VueRouter from 'vue-router';
import VueAxios from 'vue-axios';
import axios from 'axios';
import VueSweetalert2 from 'vue-sweetalert2'; 
// If you don't need the styles, do not connect
import 'sweetalert2/dist/sweetalert2.min.css';

Vue.use(VueRouter);
Vue.use(VueSweetalert2);
Vue.use(VueAxios, axios);
Vue.component('pagination', require('laravel-vue-pagination'));
 
import Login from '../auth/Login.vue';
import Register from '../auth/Register.vue';

import Dashboard from '../views/admin/Dashboard.vue';
import BarangIndex from '../views/admin/barang/BarangIndex.vue';
import BarangCreate from '../views/admin/barang/BarangCreate.vue';
import BarangEdit from '../views/admin/barang/BarangEdit.vue';
import PelangganIndex from '../views/admin/pelanggan/PelangganIndex.vue';
import PelangganEdit from '../views/admin/pelanggan/PelangganEdit.vue';

import TransaksiIndex from '../views/admin/transaksi/TransaksiIndex.vue';
import TransaksiCreate from '../views/admin/transaksi/TransaksiCreate.vue';
 
const routes = [
  {
      name: 'Login',
      path: '/',
      component: Login,
      meta: { guestOnly: true }
  },
  {
      name: 'Register',
      path: '/register',
      component: Register,
      meta: { guestOnly: true }
  },
  {
      name: 'Dashboard',
      path: '/dashboard',
      component: Dashboard,
      meta: { authOnly: true }
  },
  {
      name: 'BarangIndex',
      path: '/barang',
      component: BarangIndex,
      meta: { authOnly: true }
  },
  {
      name: 'BarangCreate',
      path: '/barangcreate',
      component: BarangCreate,
      meta: { authOnly: true }
  },
  {
      name: 'BarangEdit',
      path: '/barangedit/:id',
      component: BarangEdit,
      meta: { authOnly: true }
  },
  {
      name: 'PelangganIndex',
      path: '/pelanggan',
      component: PelangganIndex,
      meta: { authOnly: true }
  },
  {
      name: 'PelangganEdit',
      path: '/pelangganedit/:id',
      component: PelangganEdit,
      meta: { authOnly: true }
  },
  {
      name: 'TransaksiIndex',
      path: '/transaksi',
      component: TransaksiIndex,
      meta: { authOnly: true }
  },
  {
      name: 'TransaksiCreate',
      path: '/transaksicreate',
      component: TransaksiCreate,
      meta: { authOnly: true }
  }
];
 
const router = new VueRouter({ mode: 'history', routes: routes});

function isLoggedIn() {
  return localStorage.getItem("auth");
}

router.beforeEach((to, from, next) => {
  if (to.matched.some(record => record.meta.authOnly)) {
    // this route requires auth, check if logged in
    // if not, redirect to login page.
    if (!isLoggedIn()) {
      next({
        path: "/",
        query: { redirect: to.fullPath }
      });
    } else {
      next();
    }
  } else if (to.matched.some(record => record.meta.guestOnly)) {
    // this route requires auth, check if logged in
    // if not, redirect to login page.
    if (isLoggedIn()) {
      next({
        path: "/dashboard",
        query: { redirect: to.fullPath }
      });
    } else {
      next();
    }
  } else {
    next(); // make sure to always call next()!
  }
});

export default router;
