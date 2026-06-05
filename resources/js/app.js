import './bootstrap';
import Vue from 'vue';
import Toastr from 'toastr';
import VueSweetalert2 from 'vue-sweetalert2';
import 'sweetalert2/dist/sweetalert2.min.css';
import 'lazysizes';
import store from "./store/store";
import {Slide} from 'vue-carousel';
import 'lazysizes';
//import myList from './components/myList';
import myMixin from './components/myMixin.js';
Vue.use(VueSweetalert2);
window.Vue = Vue;
//Vue.component('my-list', myList);


let permits = document.head.querySelector('meta[name="permissions"]');
const app = new Vue({
    store: store,
    mixins: [myMixin],
    components: {
        Score:() => import('./components/common/Score'),
        // common: BEGIN -----------------------------------------------------------------------------------------------
        Logo: () => import('./components/Logo'),
        MyList: () => import('./components/myList'),
        MyColorPicker: () => import('./components/MyColorPicker'),
        DatePicker: () => import('vue-persian-datetime-picker'),
        SiteHeader: () => import('./components/site/layout/Header/Index'),
        Slide,
        OtpAuthentication: () => import('./components/site/layout/login-or-register/components/OtpAuthentication'),
        OtpModal: () => import('./components/site/layout/login-or-register/components/OtpModal'),
        LoginOrRegister: () => import('./components/site/layout/login-or-register/Index'),
        otpLoginForm: () => import('./components/site/layout/login-or-register/components/OtpAuthentication'),
        hCategory: () => import('./components/site/home/HCategory'),
        hCarouselOne: () => import('./components/site/home/HCarouselOne'),
        hCarouselTwoDesktop: () => import('./components/site/home/HCarouselTwoDesktop'),
        hCarouselTreeDesktop: () => import('./components/site/home/HCarouselTwoDesktop'),
        hCarouselTwoMobile: () => import('./components/site/home/HCarouselTwoMobile'),
        myImage: () => import('./components/common/myImage'),
        //mobileMenu: () => import('./components/site/home/mobile-menu/Index'),
        toastrMessage: () => import('./components/myToastrMessage'),
        ItTakhfif: () => import('./components/it-takhfif/Index'),
        Categories: () => import('./components/Categories'),
        siteSearch: () => import('./components/site/search/index'),
        //searchHeaderBox: () => import('./components/site/search/components/headerBox'),
        RelatedArticles: () => import( './components/site/RelatedArticles'),
        MyMap: () => import('./components/MyMap'),
        mySelect: () => import( './components/mySelect'),
        categoriesTreeActiveCheck: () => import( './components/categoriesTreeActiveCheck'),
        myCarousel: () => import( './components/myCarousel'),
        MyArticles: () => import( './components/myArticles'),
        hSlider: () => import( './components/site/home/slider/Index'),
        SlideShow: () => import( './components/SlideShow'),
        MyObjectScore: () => import( './components/MyObjectScore'),
        MyMoneyInput: () => import( './components/MyMoneyInput'),
        MyPasargadThankYouPage: () => import( './components/MyPasargadThankYouPage'),
        SellersProductsUpdates: () => import( './components/SellersProductsUpdates'),
        PricesListLinks: () => import( './components/PricesListLinks'),
        ShowMore: () => import( './components/ShowMore'),
        Verifications: () => import( './components/Verifications'),
        EnhancedMedia: () => import( './components/EnhancedMedia'),
        CityPreCodeSetter: () => import( './components/CityPreCodeSetter'),
        mobileSearchLogo: () => import( './components/mobileSearchLogo'),
        SuspendPrice: () => import( './components/SuspendPrice'),
        SiteSubcategoryShortcut: () => import( './components/site/SubcategoryShortcut'),
        Banners: () => import('./components/Banners'),
        Banner: () => import('./components/Banner'),
        CategoryBanner:() => import('./components/site/categories/components/components/CategoryBanner'),
        // common: END -------------------------------------------------------------------------------------------------

        // product page: BEGIN -----------------------------------------------------------------------------------------
        ProductSameProducts: () => import( './components/ProductSameProducts'),
        ProductImages: () => import( './components/ProductImages'),
        ProductChart: () => import( './components/ProductChart'),
        ProductFaqs: () => import( './components/ProductFaqs'),
        ProductAnnounceMe: () => import( './components/ProductAnnounceMe'),
        ProductComments: () => import( './components/ProductComments'),
        myCommentForm: () => import( './components/myCommentForm'),
        ProductCommentForm: () => import( './components/ProductCommentForm'),
        ProductCommentsForm: () => import( './components/ProductCommentsForm'),
        ProductButtonSellers: () => import( './components/ProductButtonSellers'),
        ProductPricesOldTitle: () => import( './components/ProductPricesOldTitle'),
        Product: () => import( './components/Product'),
        ProductButtons: () => import( './components/ProductButtons'),
        ProsAndCons: () => import( './components/ProsAndCons'),
        ProductPrices: () => import( './components/ProductPrices'),
        myImageBox: () => import( './components/myImageBox'),
        TabProducts: () => import( './components/TabProducts'),
        // product page: END -------------------------------------------------------------------------------------------



        // categories page: BEGIN -----------------------------------------------------------------------------------------
        categoryFilters:() => import('./components/site/categories/filters'),
        // categories page: END -------------------------------------------------------------------------------------------



        // other pages: BEGIN ------------------------------------------------------------------------------------------
        SiteSellerList: () => import( './components/site/sellers/Index'),
        Sellers: () => import( './components/Sellers'),
        mySellerMessageForm: () => import( './components/MySellerMessageForm'),
        SiteGuarantyList: () => import( './components/site/guaranties/Index'),
        SiteProductList: () => import( './components/site/products/Index'),
        CategoryFaqs: () => import( './components/CategoryFaqs'),
        userUserMessageList: () => import( './components/user/user-messages/Index'),
        userAdminMessageList: () => import( './components/user/admin-messages/Index'),
        ContactUsForm: () => import('./components/ContactUsForm'),
        // other pages: END --------------------------------------------------------------------------------------------
    },
    el: '#app',
    data() {
        return {
            windowInnerWidth: null,
            desktop: true,
            permissions: typeof this.permissions !== 'undefined' ? this.permissions : null,
            user: null,
            toastr: Toastr,
            statusesIcon: {
                'p': 'check-circle', 'u': 'times-circle', 'a': 'archive', 't': 'trash',
                '0': 'times-circle', '1': 'check-circle'
            },
            statusesColor: {
                'p': 'success', 'u': 'danger', 'a': 'warning', 't': 'warning',
                '0': 'danger', '1': 'success'
            },
            //siteUrl: 'http://127.0.0.1/projects/itbazar.com/public_html/',
            //siteUrl: 'http://127.0.0.1/laravel/dashboard1/public/',
            //siteUrl: 'http://127.0.0.1:8000/',
            //siteUrl: 'https://itbtest.ir/',/////////
            siteUrl: document.head.querySelector('meta[name="base"]') ? document.head.querySelector('meta[name="base"]').content : '',
            app_url: '',
            loading: false,
            product: {
                lazy1_loaded: false,
            },
            mounted: false,


            //toastr: Toastr,
            //siteUrl: document.head.querySelector('base') ? document.head.querySelector('base').href : '',
            //loading: false,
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
            //user: null,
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
            //windowInnerWidth: null,
            //desktop: true,
            //permissions: typeof permissions !== 'undefined' ? permissions : null,
            //mounted: false,
        };
    },
    created: function () {
        if (this.toastr) {
            this.toastr.options.newestOnTop = true;
            this.toastr.options.positionClass = 'toast-top-center';
        }

        this.app_url = this.siteUrl.substr(0, this.siteUrl.length - 1);
    },
    mounted: function () {
        if (permits) {
            this.permissions = JSON.parse(permits.content);
        }
        this.mounted = true;
        this.checkWindowSize()
        setTimeout(() => {
            this.checkWindowSize()
        }, 500);
        window.addEventListener('resize', this.onResize);
    },
    methods: {
        /*************Taheri-Methods**************/
        checkWindowSize() {
            this.windowInnerWidth = window.innerWidth;
            window.innerWidth < 992 ? this.desktop = false : this.desktop = true;
        },
        onResize() {
            if (this.mounted) {
                this.checkWindowSize()
            }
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
        searchArrObj(key, val, arr, isNumeric) {
            for (let i = 0; i < arr.length; i++) {
                let v1;
                let v2;
                if (isNumeric && typeof isNumeric !== "undefined") {
                    v1 = parseInt(arr[i][key]);
                    v2 = parseInt(val);
                } else {
                    v1 = arr[i][key];
                    v2 = val;
                }
                if (v1 === v2) {
                    return arr[i];
                }
            }
        },
        /*************Taheri-Methods**************/
        can(action, model, user) {
            if (this.permissions) {
                if (!this.permissions[model]) {
                    return false;
                }
                return this.permissions[model][action];

            } else {
                if (!user) {
                    return false;
                }
                if (!user.role.permissions[model]) {
                    return false;
                }
                return user.role.permissions[model][action];

            }


        },
        refresh() {
            window.location = window.location;
        },
        findUserActions: function (actionable_id, actionable_type) {
            let key = 'admin/user-actions';

            localStorage.setItem(this.siteUrl + key,
                JSON.stringify({actionable_type: actionable_type, q: actionable_id}));

            window.location = this.siteUrl + key;
        },
        viewItem(sender, data, index) {
            sender.$refs.vuetable.toggleDetailRow(data.id);
        },
        editItem(sender, data, index) {
            window.location = sender.apiUrl + '/' + data.id + '/edit';
        },
        destroyItem(sender, data, index) {
            sender.$swal({
                title: 'حذف شود؟ آیا مطمئن هستید؟',
                type: 'warning',
                showCancelButton: true,
                confirmButtonText: 'بله، حذف کن!',
                cancelButtonText: 'انصراف',
            }).then(function () {
                axios['delete'](sender.apiUrl + '/' + data.id)
                    .then(function (response) {
                        sender.$refs.vuetable.refresh();
                        sender.$root.toastr.success('با موفقیت حذف شد.');
                    })
                    .catch(function (error) {
                        if (error.response) {
                            sender.$root.toastr.error(error.response.data);
                        }
                    });
            });
        },
        publishItem(sender, data, index) {
            axios['post'](sender.apiUrl + '/' + data.id + '/publish',)
                .then(function (response) {
                    data.status = data.status === 'u' ? 'p' : 'u';
                    sender.$refs.vuetable.refresh();
                    sender.$root.toastr.success('با موفقیت بروزرسانی شد.');
                })
                .catch(function (error) {
                    if (error.response) {
                        sender.$root.toastr.error(error.response.data);
                    }
                });
        },
        bDestroy(sender, bclear) {
            let self = this;
            let ids = sender.$refs.vuetable.selectedTo;

            sender.$swal({
                title: ids.length + ' آیتم حذف خواهد شد. آیا مطمئن هستید؟',
                type: 'warning',
                showCancelButton: true,
                confirmButtonText: 'بله، حذف کن!',
                cancelButtonText: 'انصراف',
            }).then(function () {
                sender.$refs.vuetable.selectedTo = [];
                sender.selectedCount = 0;
                bclear();

                axios['post'](sender.apiUrl + '/bdestroy', {ids: ids})
                    .then(function (response) {
                        sender.$refs.vuetable.refresh();

                        if (response.data.success)
                            sender.$root.toastr.success(response.data.success);
                        if (response.data.error)
                            sender.$root.toastr.error(response.data.error);
                    })
                    .catch(function (error) {
                        if (error.response) {
                            if (error.response.data && error.response.data.message)
                                sender.$root.toastr.error(error.response.data.message);
                            else if (error.response.data)
                                sender.$root.toastr.error(error.response.data);
                        }
                    });
            }).catch(function () {
                sender.$refs.vuetable.selectedTo = [];
                sender.selectedCount = 0;
                bclear();
            });
        },
        bPublish(sender, bclear) {
            let self = this;
            let ids = sender.$refs.vuetable.selectedTo;

            sender.$swal({
                title: ids.length + ' آیتم منتشر خواهد شد. آیا مطمئن هستید؟',
                type: 'warning',
                showCancelButton: true,
                confirmButtonText: 'بله، منتشر شود!',
                cancelButtonText: 'انصراف',
            }).then(function () {
                sender.$refs.vuetable.selectedTo = [];
                sender.selectedCount = 0;
                bclear();

                axios['post'](sender.apiUrl + '/bpublish', {ids: ids})
                    .then(function (response) {
                        sender.$refs.vuetable.refresh();

                        if (response.data.success)
                            sender.$root.toastr.success(response.data.success);
                        if (response.data.error)
                            sender.$root.toastr.error(response.data.error);
                    })
                    .catch(function (error) {
                        if (error.response) {
                            sender.$root.toastr.error(error.response.data);
                        }
                    });
            }).catch(function () {
                sender.$refs.vuetable.selectedTo = [];
                sender.selectedCount = 0;
                bclear();
            });
        },
        bUnpublish(sender, bclear) {
            let self = this;
            let ids = sender.$refs.vuetable.selectedTo;

            sender.$swal({
                title: ids.length + ' آیتم از انتشار خارج خواهد شد. آیا مطمئن هستید؟',
                type: 'warning',
                showCancelButton: true,
                confirmButtonText: 'بله، از انتشار خارج شود!',
                cancelButtonText: 'انصراف',
            }).then(function () {
                sender.$refs.vuetable.selectedTo = [];
                sender.selectedCount = 0;
                bclear();

                axios['post'](sender.apiUrl + '/bunpublish', {ids: ids})
                    .then(function (response) {
                        sender.$refs.vuetable.refresh();

                        if (response.data.success)
                            sender.$root.toastr.success(response.data.success);
                        if (response.data.error)
                            sender.$root.toastr.error(response.data.error);
                    })
                    .catch(function (error) {
                        if (error.response) {
                            sender.$root.toastr.error(error.response.data);
                        }
                    });
            }).catch(function () {
                sender.$refs.vuetable.selectedTo = [];
                sender.selectedCount = 0;
                bclear();
            });
        },
        onPageMounted: function (sender) {
            let self = this;

            //Init user for using in authorization
            self.user = sender.user;
////////
            // Preload data for increase performance
            if (!JSON.parse(localStorage.getItem(sender.apiUrl)))
                sender.$refs.vuetable.setData(sender.data);
        },
        onPageCreated: function (sender) {
            let self = this;

            // read filters data
            let ls = JSON.parse(localStorage.getItem(sender.apiUrl));
            if (ls) {
                if (ls.moreParams) {
                    for (let attr in ls.moreParams) {
                        if (ls.moreParams.hasOwnProperty(attr)) {
                            sender.moreParams[attr] = ls.moreParams[attr];
                        }
                    }
                }
            }


        },
        resetFilter: function (sender, callback) {
            let self = this;
/////
            for (let attr in sender.moreParams) {
                if (sender.moreParams.hasOwnProperty(attr)) {
                    sender.moreParams[attr] = '';
                }
            }

            localStorage.removeItem(sender.apiUrl);

            if (callback)
                callback();

            sender.$refs.vuetable.refresh();
        },
        doFilter: function (sender) {
            sender.$refs.vuetable.refresh();
        },
        onLoaded: function (sender) {
            sender.loadingAjax = false;
            //console.log(sender.$refs.vuetable.currentPage);

            let ls = JSON.parse(localStorage.getItem(sender.apiUrl));
            if (ls) {
                if (ls.currentPage) {
                    if (ls.currentPage !== sender.$refs.vuetable.currentPage) {
                        sender.$refs.vuetable.changePage(sender.$refs.vuetable.currentPage);
                    }
                }
            }

            let data = {
                currentPage: sender.$refs.vuetable.currentPage,
                moreParams: sender.moreParams
            };
            localStorage.setItem(sender.apiUrl, JSON.stringify(data));


            //window.O = sender;

            /*

            sender.$refs.vuetable.currentPage = 6;
            window.setTimeout(function () {
                sender.$refs.vuetable.gotoPage(3);
            }, 1000);
            localStorage.setItem(sender.apiUrl, JSON.stringify({
                moreParams: sender.moreParams,
                currentPage: sender.$refs.vuetable.currentPage,
            }));

            //console.log(sender.moreParams);
            //console.log(sender.$refs.vuetable.currentPage);
            /*localStorage.setItem(sender.apiUrl, JSON.stringify({
                moreParams: sender.moreParams,
                currentPage: sender.$refs.vuetable.currentPage
            }));*/
        },
        scrollTo: function (selector) {
            //console.log('ok');
            var $container = $('html');
            var $scrollTo = $(selector);
            $container.animate({
                scrollTop: $scrollTo.offset().top - $container.offset().top - 40
            });
        },
        viewList(key, filters) {
            let publicFilters = localStorage.getItem('public-filters');
            if (publicFilters) {
                publicFilters = JSON.parse(publicFilters);
            } else {
                publicFilters = {};
            }

            publicFilters[this.siteUrl + key] = filters;
            localStorage.setItem('public-filters', JSON.stringify(publicFilters));

            window.location = this.siteUrl + key;
        },
        test(e) {
            //console.log(e);
        },

    }
})