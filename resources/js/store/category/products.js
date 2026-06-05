export default {
    namespaced: true,
    state: {
        products: [],
        onAjax: false,
    },
    mutations: {
        SET_PRODUCTS(state, products) {
            console.log('products')
            state.products = products
        }
    },
    actions: {
        setProductsFromSSR({ commit }, products) {
            commit('SET_PRODUCTS', products)
        }
    },
    getters: {
        products: state => state.products
    }
}
