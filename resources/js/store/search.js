export default {
    namespaced: true,
    state: {
        placeholder: 'نام محصول یا دسته بندی را وارد کنید',
        mode: 'elastic',
        suggestions: true,
        migration: true,
        changed: false,
        params: {
            q: ''
        }
    },
    mutations: {
        // SET_PRODUCTS(state, products) {
        //     console.log('products')
        //     state.products = products
        // }
    },
    actions: {
        // setProductsFromSSR({ commit }, products) {
        //     commit('SET_PRODUCTS', products)
        // }
    },
    getters: {
        //placeholder: state => state.placeholder
    }
}
