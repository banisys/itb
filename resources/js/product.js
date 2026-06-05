import './bootstrap'
import Vue from "vue";
import Toastr from "toastr";

// Mixin
import myMixin from './components/myMixin.js';

// lazysizes
import 'lazysizes';

// Vue
window.Vue = Vue;


// ======================================= seller spa =======================================
import logoutSellerMixin from './components/spa/seller/components/logoutSellerMixin';
// ======================================= seller spa =======================================
// VueSweetalert2
import VueSweetalert2 from 'vue-sweetalert2';

Vue.use(VueSweetalert2);
import 'sweetalert2/dist/sweetalert2.min.css';

import Categories from './components/Categories';
import NewsLetterForm from './components/NewsLetterFrom';
import ProductImages from './components/ProductImages';
import ProductButtonSellers from './components/ProductButtonSellers';
import Product from './components/Product';
import ProductChart from './components/ProductChart';
import Banners from './components/Banners';
import ItTakhfif from './components/it-takhfif/Index';
import ProductButtons from './components/ProductButtons';
import ProductPrices from './components/ProductPrices';
import SuspendPrice from './components/SuspendPrice';
import ProductPricesOldTitle from './components/ProductPricesOldTitle';
import ProductFaqs from './components/ProductFaqs';
import ProductComments from './components/ProductComments';
import TabProducts from './components/TabProducts';
import RelatedArticles from './components/site/RelatedArticles';
import ProductSameProducts from './components/ProductSameProducts';
import searchHeaderBox from './components/site/search/components/headerBox';
import mobileMenu from './components/site/home/mobile-menu/Index';
import ProsAndCons from './components/ProsAndCons';
import OtpLoginForm from './components/site/layout/login-or-register/components/OtpAuthentication'
import OtpModal from './components/site/layout/login-or-register/components/OtpModal'
import LoginOrRegister from './components/site/layout/login-or-register/Index'
import SiteHeader from './components/site/layout/Header/Index'

/****************VueX*************/
import store from "./store/store";

const app = new Vue({
    store: store,
    mixins: [
        myMixin
    ],
    components: {
        OtpModal,
        LoginOrRegister,
        OtpLoginForm,
        Categories,
        NewsLetterForm,
        ProductImages,
        ProductButtonSellers,
        Product,
        ProductChart,
        Banners,
        ItTakhfif,
        ProductButtons,
        ProductPrices,
        SuspendPrice,
        ProductPricesOldTitle,
        ProductFaqs,
        ProductComments,
        TabProducts,
        RelatedArticles,
        ProductSameProducts,
        searchHeaderBox,
        logoutSellerMixin,
        ProsAndCons,
        mobileMenu,
        SiteHeader
    },
    el: '#app',
    data() {
        return {
            toastr: Toastr,
            siteUrl: document.head.querySelector('meta[name="base"]') ? document.head.querySelector('meta[name="base"]').content : '',
            loading: false,
            lazy1_loaded: false,
            lazy2_loaded: false,
            lazy3_loaded: false,
            lazy4_loaded: false,
            banners: [],
            prices_snapshot: {},
            online_prices: [],
            offline_prices: [],
            comments: [],
            articles: [],
            min_price: null,
            max_price: null,
            prices_valid_until: null,
            is_favorite: false,
            must_announce: false,
            related_top_products: [],
            user: null,
            faqs: [],
            old: true,
            loaded: 0,
            role: 'G',
            it_takhfif: [],
            same_products: [],
            price: null,
            last_price: null,
            sort_field: 'updated_timestamp',
            direction: 'desc',
            //<==
            windowInnerWidth: null,
            desktop: true,
            permissions: typeof permissions !== 'undefined' ? permissions : null,
            mounted: false,

        };
    },
    methods: {
        checkWindowSize() {
            this.windowInnerWidth = window.innerWidth;
            window.innerWidth < 992 ? this.desktop = false : this.desktop = true;
        },
        checkAuthorized(error) {
            if (error.response && error.response.status === 401) {
                localStorage.removeItem('token');
                localStorage.removeItem('basicInfos')
                setTimeout(() => {
                    document.location.href = '/seller/logout';
                }, 100);
            }
        },
        onResize() {
            if (this.mounted) {
                this.checkWindowSize()
            }
        },

    },
    created() {
        if (this.toastr) {
            this.toastr.options.newestOnTop = true;
            this.toastr.options.positionClass = 'toast-top-center';
        }
    },
    mounted() {
        if (typeof window.permissions !== "undefined") {
            window.permissions = null;
        }
        this.mounted = true;
        this.checkWindowSize()
        setTimeout(() => {
            this.checkWindowSize()
        }, 500);
        window.addEventListener('resize', this.onResize);
    },
});

