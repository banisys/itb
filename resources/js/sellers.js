import Vue from "vue"
import VueRouter from 'vue-router'
import store from "./store/store"
import './bootstrap'

import sellersPage from "./components/spa/sellers/Index"
import SellersPageBreadcrumb from "./components/spa/sellers/components/SellerBreadcrumb"
import OtpModal from "./components/site/layout/login-or-register/components/OtpModal"
import searchHeaderBox from "./components/site/search/components/headerBox"
import LoginOrRegister from "./components/site/layout/login-or-register/Index"
import VWave from 'v-wave'
import myMixin from './components/myMixin.js'
import mobileMenu from './components/site/home/mobile-menu/Index'
import SiteHeader from './components/site/layout/Header/Index'

window.Vue = Vue
Vue.use(VueRouter)
Vue.use(VWave)

const routes = [
  {
    path: "/sellers",
    name: "sellers",
    component: sellersPage
  },
  {
    path: "/sellers/:state",
    name: "sellers.state",
    component: sellersPage
  },
  {
    path: "/sellers/:state/:city",
    name: "sellers.city",
    component: sellersPage
  },
]

const router = new VueRouter({
  routes,
  mode: 'history',
  scrollBehavior() {
    document.getElementById('app').scrollIntoView({ behavior: 'smooth' });
  }
});


const app = new Vue({
  data: function () {
    return {
      siteUrl: document.head.querySelector('meta[name="base"]') ? document.head.querySelector('meta[name="base"]').content : '',
    }
  },
  store: store,
  mixins: [
    myMixin,
  ],
  el: '#app',
  router,
  methods: {

  },
  components: {
    sellersPage,
    SellersPageBreadcrumb,
    OtpModal,
    searchHeaderBox,
    LoginOrRegister,
    mobileMenu,
    SiteHeader,
  },
  mounted() {

  },
  created() {

  }
});
