import Vue from "vue";
import axios from 'axios' ;
import VueRouter from 'vue-router';
import store from "./store/store";
import Toastr from 'toastr';

import './bootstrap'

window.Vue = Vue;

Vue.use(VueRouter);

async function checkToken() {
    if (!localStorage.getItem('token')) {
        let response = await axios.get(store.state.siteUrl + 'seller/get-token');
        localStorage.setItem('token', response.data);
        store.state.token = response.data;
    } else {
        store.state.token = localStorage.getItem('token');
    }
}

const publicMiddleware = ({next}) => {
    checkToken().then(() => {
        axios.defaults.baseURL = store.state.siteUrl + 'api/seller-dashboard/';
        axios.defaults.headers.common['Authorization'] = 'Bearer ' + store.state.token;
        axios.defaults.headers.common['Accept'] = 'application/json';
    }).then(() => {
        next()
    });
};

import home from './components/spa/seller/views/home';
import pricing from './components/spa/seller/views/pricing';
import buyingService from './components/spa/seller/views/buyingService';
import sellerBasket from './components/spa/seller/views/sellerBasket';
import financial from './components/spa/seller/views/financial';
import checkInvoice from "./components/spa/seller/views/checkInvoice";
import pricesList from './components/spa/seller/views/pricesList';
import documents from './components/spa/seller/views/documents';
import storeInfos from './components/spa/seller/views/storeInfos';
import violations from './components/spa/seller/views/violations';
import password from './components/spa/seller/views/password';
import siteReaderBot from './components/spa/seller/views/siteReaderBot';
import priceReaderBot from './components/spa/seller/views/priceReaderBot';
import messages from './components/spa/seller/views/messages';
import support from './components/spa/seller/views/support';
import ticketingBox from "./components/spa/seller/views/ticketingBox";
import messagingBox from "./components/spa/seller/views/messagingBox";
import OtpModal from './components/site/layout/login-or-register/components/OtpModal';
import MobileMenu from './components/site/home/mobile-menu/Index'

const routes = [
    {
        path: "/seller",
        name: "home",
        component: home,
        meta: {
            middleware: publicMiddleware
        },
    },
    {
        path: "/seller/pricing", //done!
        name: "pricing",
        component: pricing,
        meta: {
            middleware: publicMiddleware
        },
    },
    {
        path: "/seller/prices-list", //done!
        name: "pricesList",
        component: pricesList,
        meta: {
            middleware: publicMiddleware
        },
    },
    {
        path: "/seller/documents", //done!
        name: "documents",
        component: documents,
        meta: {
            middleware: publicMiddleware
        },
    },
    {
        path: "/seller/store-infos", //done!
        name: "storeInfos",
        component: storeInfos,
        meta: {
            middleware: publicMiddleware
        },
    },
    {
        path: "/seller/violations", //done!
        name: "violations",
        component: violations,
        meta: {
            middleware: publicMiddleware
        },
    },
    {
        path: "/seller/basket", //done!
        name: "sellerBasket",
        component: sellerBasket,
        meta: {
            middleware: publicMiddleware
        },
    },
    {
        path: "/seller/invoices/:code", //done!
        name: "checkInvoice",
        component: checkInvoice,
        meta: {
            middleware: publicMiddleware
        },
    },
    {
        path: "/seller/buying-service", //done!
        name: "buyingService",
        component: buyingService,
        meta: {
            middleware: publicMiddleware
        },
    },
    {
        path: "/seller/financial", //done!
        name: "financial",
        component: financial,
        meta: {
            middleware: publicMiddleware
        },
    },
    //<===================
    {
        path: "/seller/messages",
        name: "messages",
        component: messages,
        meta: {
            middleware: publicMiddleware
        },
    },
    {
        path: "/seller/messaging/:id",
        name: "messaging",
        component: messagingBox,
        meta: {
            middleware: publicMiddleware
        },
    },
    //<===================
    {
        path: "/seller/tickets",
        name: "tickets",
        component: support,
        meta: {
            middleware: publicMiddleware
        },
    },
    {
        path: "/seller/ticketing/:id",
        name: "ticketing",
        component: ticketingBox,
        meta: {
            middleware: publicMiddleware
        },
    },
    //<===================


    {
        path: "/seller/password",
        name: "password",
        component: password,
        meta: {
            middleware: publicMiddleware
        },
    },
    {
        path: "/seller/price-reader-bot",
        name: "priceReaderBot",
        component: priceReaderBot,
        meta: {
            middleware: publicMiddleware
        },
    },

    {
        path: "/seller/site-reader-bot",
        name: "siteReaderBot",
        component: siteReaderBot,
        meta: {
            middleware: publicMiddleware
        },
    },

];

const router = new VueRouter({
    routes,
    mode: 'history',
    scrollBehavior() {
        document.getElementById('app').scrollIntoView({behavior: 'smooth'});
    }
});

router.beforeEach((to, from, next) => {
    if (to.meta.middleware) {
        to.meta.middleware({to, from, next});
    } else {
        next();
    }
});

/****************VWave****************/
import VWave from 'v-wave'

Vue.use(VWave)
/****************VWave****************/
/****************VueModal****************/
import VueModal from '@kouts/vue-modal'
import '@kouts/vue-modal/dist/vue-modal.css'

Vue.component('Modal', VueModal)
/****************VueModal****************/

/****************sweetalert2****************/
import VueSweetalert2 from 'vue-sweetalert2';
import 'sweetalert2/dist/sweetalert2.min.css';

Vue.use(VueSweetalert2);
/****************sweetalert2****************/

import myMixin from './components/myMixin.js';
import index from "./components/spa/seller/index"
import Categories from './components/Categories';
import NewsLetterForm from './components/NewsLetterFrom';
import searchHeaderBox from './components/site/search/components/headerBox';
// ======================================= seller spa =======================================
import logoutSellerMixin from './components/spa/seller/components/logoutSellerMixin';
// ======================================= seller spa =======================================
import SiteHeader from './components/site/layout/Header/Index'


const app = new Vue({
    data: function () {
        return {
            basicInfos: localStorage.getItem('basicInfos'),
            showVueTableRowData: 0,
            toastr: Toastr,
            mounted: false,
            desktop: true,
            relatedRef: null,
            requestedRef: null,
            windowInnerWidth: window.innerWidth,
            generalLoadingMode: false,
            baseInfos: null,
            generalMessagesCount: 0,
            systemMessagesCount: 0,
            unreadTicketsCount: 0,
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
        fireError(error) {
            this.$root.loading = false;
            if (error.response) {
                if (error.response.data && error.response.data.message) {
                    let msg = '<div class="ml-2"><div class="font-weight-bold">' + error.response.data.message + '</div>';
                    if (error.response.data.errors) {
                        msg = msg + '<ul class="mt-2">';
                        for (let attr in error.response.data.errors) {
                            if (error.response.data.errors.hasOwnProperty(attr)) {
                                error.response.data.errors[attr].forEach((txt) => {
                                    msg = msg + '<li>' + txt + '</li>';
                                });
                            }
                        }
                        msg = msg + '</ul></div>';
                    }
                    this.$root.toastr.error(msg);
                } else {
                    this.$root.toastr.error(error.response.statusText);
                }
            }
        },
        finishAxios(data, response) {
            const f = new Date();
            data.finish = f.getSeconds();
            let normalShow = true;
            if (data.unique_id !== response.data.uniqueId) {
                normalShow = false;
            }
            return normalShow;
        },
        checkDelay(data, max, delay) {
            if (data.finish - data.start <= max) {
                return delay
            }
            return 0;
        },
        startAxios(data) {
            const s = new Date();
            let start = s.getSeconds()
            data.unique_id = this.uniqueId(5);
            data.start = start;
        },
        uniqueId(length) {
            let result = '';
            let characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
            let charactersLength = characters.length;
            for (let i = 0; i < length; i++) {
                result += characters.charAt(Math.floor(Math.random() *
                    charactersLength));
            }
            return result;
        },
        checkWindowSize() {
            //this.windowInnerWidth = window.innerWidth;
            window.innerWidth < 1200 ? this.desktop = false : this.desktop = true;
            //this.desktop = true;
        },
        onResize() {
            if (this.mounted) {
                this.checkWindowSize()
            }
        },
        isObjEmpty(obj) {
            for (let prop in obj) {
                if (Object.prototype.hasOwnProperty.call(obj, prop)) {
                    return false;
                }
            }
            return true;
        },
        checkObj(item) {
            if (!this.isObjEmpty(item.$refs)) {
                if (Object.keys(item.$refs)[0] === this.requestedRef) {
                    this.relatedRef = item.$refs;
                } else {
                    if (item.$children.length) {
                        item.$children.forEach(this.checkObj);
                    }
                }
            } else if (item.$children.length) {
                item.$children.forEach(this.checkObj);
            }
        },
        getRefsDom(ref) {
            this.requestedRef = ref;
            const children = this.$children;
            children.forEach(this.checkObj);
            return this.relatedRef;
        },
        searchArrObj(key, val, arr) {
            for (let i = 0; i < arr.length; i++) {
                if (arr[i][key] === val) {
                    return arr[i];
                }
            }
        },
        checkAuthorized(error) {
            if (error.response && error.response.status === 401) {
                localStorage.removeItem('token');
                localStorage.removeItem('basicInfos')
                checkToken().then(r => location.reload())
            }
        },
        async checkStatistics() {
            let response = await axios.get(store.state.siteUrl + 'api/seller-dashboard/new-messages/count');
            this.systemMessagesCount = response.data.system_messages_count;
            this.generalMessagesCount = response.data.general_messages_count;
            this.unreadTicketsCount = response.data.unread_tickets_count;
        }
    },
    components: {
        index,
        Categories,
        NewsLetterForm,
        searchHeaderBox,
        logoutSellerMixin,
        SiteHeader,
        OtpModal,
        MobileMenu
    },
    mounted() {
        this.mounted = true;
        this.checkWindowSize()
        setTimeout(() => {
            this.checkWindowSize()
        }, 500);
        window.addEventListener('resize', this.onResize);
    },
    created() {
        if (this.toastr) {
            this.toastr.options.newestOnTop = true;
            this.toastr.options.positionClass = 'toast-top-center';
        }
    },
    watch: {
        $route() {
            this.checkStatistics();
        }
    }
});
