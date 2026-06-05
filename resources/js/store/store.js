import Vue from 'vue'
import Vuex from 'vuex'
import products from './category/products'
import search from './search'

Vue.use(Vuex)

export default new Vuex.Store({
    state: {
        comment_selected_id: null,
        user: null,
        token: null,
        //q: '',
        //changed: false,
        siteUrl: document.head.querySelector('meta[name="base"]')
            ? document.head.querySelector('meta[name="base"]').content
            : '',
        sellerPanelLoadingMode: false,
        loadingMode: false,
        categories: [],
        seller_orders: localStorage.getItem('seller_orders')
            ? JSON.parse(localStorage.getItem('seller_orders'))
            : []
    },
    mutations: {},
    actions: {},
    modules: {
        products,
        search
    }
})
