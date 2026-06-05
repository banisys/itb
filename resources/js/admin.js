import './bootstrap';
import Vue from "vue";
import Toastr from 'toastr';

window.Vue = Vue;
import myList from './components/myList';

Vue.component('my-list', myList);
import myMixin from './components/myMixin.js';
import VueSweetalert2 from 'vue-sweetalert2';

Vue.use(VueSweetalert2);
import 'sweetalert2/dist/sweetalert2.min.css';
import 'lazysizes';
import VuePersianDatetimePicker from 'vue-persian-datetime-picker';
import store from "./store/store";
import {Slide} from "vue-carousel";

//import tinyMceEditor from './components/myTinyMceEditor.vue';
//Vue.component('tiny-mce-editor', tinyMceEditor);

Vue.component('date-picker', VuePersianDatetimePicker);
let permits = document.head.querySelector('meta[name="permissions"]');
const app = new Vue({
    store: store,
    mixins: [
        myMixin
    ],
    components: {
        OtpAuthentication: () => import('./components/site/layout/login-or-register/components/OtpAuthentication'),
        Slide,
        OtpModal: () => import('./components/site/layout/login-or-register/components/OtpModal'),
        LoginOrRegister: () => import('./components/site/layout/login-or-register/Index'),
        //=>authentication
        otpLoginForm: () => import('./components/site/layout/login-or-register/components/OtpAuthentication'),
        //=>homepage
        hSlider: () => import('./components/site/home/slider/Index'),
        hCategory: () => import('./components/site/home/HCategory'),
        hCarouselOne: () => import('./components/site/home/HCarouselOne'),
        hCarouselTwoDesktop: () => import('./components/site/home/HCarouselTwoDesktop'),
        hCarouselTreeDesktop: () => import('./components/site/home/HCarouselTwoDesktop'),
        hCarouselTwoMobile: () => import('./components/site/home/HCarouselTwoMobile'),
        myImage: () => import('./components/common/myImage'),
        itagahi: () => import('./components/itagahi/Index'),
        mobileMenu: () => import('./components/site/home/mobile-menu/Index'),
        //hCategoryTwo: () => import('./components/site/home/carousel-one/Index'),
        // ======================================= seller spa =======================================
        logoutSellerMixin: () => import('./components/spa/seller/components/logoutSellerMixin'),
        // ======================================= seller spa =======================================
        toastrMessage: () => import('./components/myToastrMessage'),
        MyMap: () => import('./components/MyMap'),
        //myList: () => import('./components/myList'),
        //datePicker: () => import('vue-persian-datetime-picker'),
        //permissionsTable: () => import('./components/myPermissionsTable'),
        //VueGoogleCharts: () => import('vue-google-charts'),
        PermissionsEditor: () => import('./components/PermissionsEditor'),
        MyMultiSelect: async () => await import('./components/myMultiSelect'),
        mySelect: () => import('./components/mySelect'),
        MyTinyMceEditor: () => import('./components/tinymce/myTinyMceEditor.vue'),
        uploadFile: () => import('./components/myUploadFile'),
        categoriesTreeActiveCheck: () => import('./components/categoriesTreeActiveCheck'),
        myRobotTest: () => import('./components/admin/bots/MyBotTester'),
        MyProductBotReaderTester: () => import('./components/admin/product-bot-readers/MyProductBotReaderTester'),
        myProductSelect: () => import('./components/myProductSelect'),
        mySend2Friends: () => import('./components/mySend2Friends'),
        myCommentForm: () => import('./components/myCommentForm'),
        ProductCommentForm: () => import('./components/ProductCommentForm'),
        ProductCommentsForm: () => import('./components/ProductCommentsForm'),
        mySellerMessageForm: () => import('./components/MySellerMessageForm'),
        myCarousel: () => import('./components/myCarousel'),
        SlideShow: () => import('./components/SlideShow'),
        mySpecialSuggestion: () => import('./components/mySpecialSuggestion'),
        myImageBox: () => import('./components/myImageBox'),
        myArticles: () => import('./components/myArticles'),
        mySelectCategoryBrand: () => import('./components/mySelectCategoryBrand'),
        AutoComplete: () => import('./components/AutoComplete'),
        MyObjectScore: () => import('./components/MyObjectScore'),
        ModalSelectSeller: () => import('./components/admin/sellers/ModalSelectSeller'),
        ModalSelectUser: () => import('./components/admin/users/ModalSelectUser'),
        ModalSelectFile: () => import('./components/admin/files/ModalSelectFile'),
        MyCharCounter: () => import('./components/myCharCounter'),
        //myList: () => import('./components/myList'),
        MyMoneyInput: () => import('./components/MyMoneyInput'),
        DateStartEnd: () => import('./components/DateStartEnd'),
        MyPasargadThankYouPage: () => import('./components/MyPasargadThankYouPage'),
        MyAdminProductByBot: () => import('./components/myAdminProductByBot'),
        ImportProductsFromCsv: () => import('./components/ImportProductsFromCsv'),
        SellerByIdInput: () => import('./components/admin/sellers/SellerByIdInput'),
        SellersProductsUpdates: () => import('./components/SellersProductsUpdates'),
        PricesListLinks: () => import('./components/PricesListLinks'),
        ShowMore: () => import('./components/ShowMore'),
        TabProducts: () => import('./components/TabProducts'),
        TabAds: () => import('./components/TabAds'),
        WonderSuggestions: () => import('./components/WonderSuggestions'),
        Verifications: () => import('./components/Verifications'),
        EnhancedMedia: () => import('./components/EnhancedMedia'),
        ProductImages: () => import('./components/ProductImages'),
        ProductChart: () => import('./components/ProductChart'),
        ProductFaqs: () => import('./components/ProductFaqs'),
        ProductPrices: () => import('./components/ProductPrices'),
        ProductAnnounceMe: () => import('./components/ProductAnnounceMe'),
        ProductComments: () => import('./components/ProductComments'),
        ProductButtonSellers: () => import('./components/ProductButtonSellers'),
        ProductPricesOldTitle: () => import('./components/ProductPricesOldTitle'),
        Product: () => import('./components/Product'),
        AdsBottomButtons: () => import('./components/AdsBottomButtons'),
        WalletPaymentModal: () => import('./components/WalletPaymentModal'),
        ItTakhfif: () => import('./components/it-takhfif/Index'),
        categories: () => import('./components/Categories'),
        Banners: () => import('./components/Banners'),
        // ======================================= Admin =======================================
        // ============ units management ============
        UnitsManagement: () => import('./components/admin/units/index'),
        FooterItems: () => import('./components/admin/footer-items/index'),
        CFieldValuesManagement: () => import('./components/admin/c-field-values/index'),
        // ============ units management ============
        // ============ api settings management ============
        WidgetSettingsManagement: () => import('./components/admin/widget-settings/Index'),
        // ============ api settings management ============
        Notify: () => import('./components/Notify'),
        adminMigration: () => import('./components/admin/_migration/Index'),
        adminSettingList: () => import('./components/admin/settings/Index'),
        adminPageList: () => import('./components/admin/pages/Index'),
        adminWidgetList: () => import('./components/admin/widgets/Index'),
        adminSpecialSuggestionList: () => import('./components/admin/special-suggestions/Index'),
        adminMenuList: () => import('./components/admin/menus/Index'),
        adminCalendar: () => import('./components/admin/calendar/Index'),
        adminUserList: () => import('./components/admin/users/Index'),
        adminSellerList: () => import('./components/admin/sellers/Index'),
        adminUserActionList: () => import('./components/admin/user-actions/Index'),
        adminRoleList: () => import('./components/admin/roles/Index'),
        adminViolationList: () => import('./components/admin/violations/Index'),
        adminUrlMetaList: () => import('./components/admin/url-metas/Index'),
        adminUrlMetaCategoryList: () => import('./components/admin/url-metas-category/Index'),
        adminUrlMetaCategoryPricesList: () => import('./components/admin/url-metas-category-prices/Index'),
        adminUrlMetaCategoryBrandList: () => import('./components/admin/url-metas-category-brand/Index'),
        adminUrlMetaCategoryBrandPricesList: () => import('./components/admin/url-metas-category-brand-prices/Index'),
        adminCategoryList: () => import('./components/admin/categories/Index'),
        adminCategoryCFieldList: () => import('./components/admin/category-c-fields/Index'),
        adminBrandList: () => import('./components/admin/brands/Index'),
        adminProductList: () => import('./components/admin/products/Index'),
        adminProductProsAndCons: () => import('./components/admin/products/ProsAndCons'),
        adminProductVariable: () => import('./components/admin/products/Variable'),
        adminProductDuplicateJoining: () => import('./components/admin/products/duplicate-joining/Index'),
        adminPassages: () => import('./components/admin/passages/Index'),
        adminModalSelectPassage: () => import('./components/admin/passages/ModalSelectPassage'),
        adminGuarantyList: () => import('./components/admin/guaranties/Index'),
        adminPriceList: () => import('./components/admin/prices/Index'),
        adminCFieldList: () => import('./components/admin/c-fields/Index'),
        adminTagList: () => import('./components/admin/tags/Index'),
        adminBotList: () => import('./components/admin/bots/Index'),
        botElementType: () => import('./components/admin/bots/BotElementType'),
        adminProductBotList: () => import('./components/admin/product-bots/Index'),
        adminCommentList: () => import('./components/admin/comments/Index'),
        adminMessageList: () => import('./components/admin/messages/Index'),
        adminUserReportList: () => import('./components/admin/user-reports/Index'),
        adminOrderList: () => import('./components/admin/orders/Index'),
        adminTransactionList: () => import('./components/admin/transactions/Index'),
        adminPaymentList: () => import('./components/admin/payments/Index'),
        adminMembershipServiceList: () => import('./components/admin/membership-services/Index'),
        adminBannerServiceList: () => import('./components/admin/banner-services/Index'),
        adminSliderServiceManagement: () => import('./components/admin/slider-services/Index'),
        adminLinkList: () => import('./components/admin/links/Index'),
        adminLinkCategoryList: () => import('./components/admin/link-categories/Index'),
        adminFilesList: () => import('./components/admin/files/Index'),
        adminMembershipList: () => import('./components/admin/memberships/Index'),
        adminBannerList: () => import('./components/admin/banners/Index'),
        adminCityList: () => import('./components/admin/cities/Index'),
        adminStateList: () => import('./components/admin/states/Index'),
        adminBankList: () => import('./components/admin/banks/Index'),
        adminFileList: () => import('./components/admin/files/Index'),
        adminProductBotReaderList: () => import('./components/admin/product-bot-readers/Index'),
        adminSellerProductList: () => import('./components/admin/sellers-products/Index'),
        adminSelectProductList: () => import('./components/admin/select-products/Index'),
        adminPossibilityProductList: () => import('./components/admin/possibility-products/Index'),
        adminCreateProductList: () => import('./components/admin/create-products/Index'),
        adminCreateProductForm: () => import('./components/admin/create-products/Form'),
        adminAssignmentProductList: () => import('./components/admin/assignment-products/Index'),
        adminCompleteProductList: () => import('./components/admin/complete-products/Index'),
        adminProductsPricesList: () => import('./components/admin/products/PricesList'),
        adminProductsFaqsList: () => import('./components/admin/products/FaqsList'),
        adminCategoriesFaqsList: () => import('./components/admin/categories/FaqsList'),
        adminPricesViolationsList: () => import('./components/admin/prices/ViolationsList'),
        adminSellersViolationsList: () => import('./components/admin/sellers/ViolationsList'),
        AdminSellersAssignToSalesExpertModal: () => import('./components/admin/sellers/AssignToSalesExpertModal'),
        AdminSellersAssignToSalesExpert: () => import('./components/admin/sellers/AssignToSalesExpert'),
        AdminSellersSalesExpertsList: () => import('./components/admin/sellers/SalesExpertsList'),
        AdminCrm: () => import('./components/admin/crm/Index'),
        AdminCrmFilesList: () => import('./components/admin/crm-files/Index'),
        AdminTestHome: () => import('./components/admin/test/Home'),
        AdminProductVariables: () => import('./components/admin/product-variables/Index'),
        CityPreCodeSetter: () => import('./components/CityPreCodeSetter'),
        adminCachekeyList: () => import('./components/admin/cachekeys/Index'),
        AdminInfosVerification: () => import('./components/admin/verification/index'),
        adminInvoiceList: () => import('./components/admin/invoices/InvoiceList.vue'),
        adminSellerServiceList: () => import('./components/admin/seller-services/SellerServiceList.vue'),
        adminDiscountCodeList: () => import('./components/admin/discount-codes/DiscountCodeList.vue'),
        adminDiscountCodeLogList: () => import('./components/admin/discount-code-logs/DiscountCodeLogList.vue'),
        adminSellerBankServiceList: () => import('./components/admin/seller-bank-services/SellerBankServiceList.vue'),
        adminSellerPaymentList: () => import('./components/admin/seller-payments/SellerPaymentList.vue'),
        //AdminLogoList: () => import('./components/admin/documents/Index'),
        //AdminLatLonList: () => import('./components/admin/documents/Index'),
        //AdminDocumentList: () => import('./components/admin/documents/Index'),
        /******here******/



        AdminAdList: () => import('./components/admin/ads/Index'),
        AdminSbBotList: () => import('./components/admin/sb-bots/Index'),
        // AdminSbBotEdit: () => import('./components/admin/sb-bots/Edit'),
        AdminSbProductList: () => import('./components/admin/sb-products/Index'),
        AdminSbProductEdit: () => import('./components/admin/sb-products/Edit'),
        AdminStoreRelationList: () => import('./components/admin/store-relations/Index'),
        AdminWalletsModal: () => import('./components/admin/wallets/Modal'),
        /*SbProductGuarantyChecker: () => import('./components/admin/SbProductGuarantyChecker'),
        SbProductAttributeChecker: () => import('./components/admin/SbProductAttributeChecker'),
        SbProductImageUploader: () => import('./components/admin/SbProductImageUploader'),
        SbProductCategoryBrandSelector: () => import('./components/admin/SbProductCategoryBrandSelector'),*/
        AdminCategoryGCfieldsList: () => import('./components/admin/categories/GCfieldsList'),
        AdminProductGCfieldsList: () => import('./components/admin/products/GCfieldsList'),

        AdminItTakhfifServicesIndex: () => import('./components/admin/it-takhfif-services/Index'),
        AdminItTakhfifServicesForm: () => import('./components/admin/it-takhfif-services/Form'),

        AdminCommentEdit: () => import('./components/admin/comments/Edit'),
        AdminCareerList: () => import('./components/admin/careers/Index'),
        AdminReportSettingList: () => import('./components/admin/report-settings/Index'),
        AdminReportTechWorkersList: () => import('./components/admin/reports/TechWorkers'),
        AdminReportTechWorkersChart: () => import('./components/admin/reports/TechWorkersChart'),
        AdminReportSaleWorkersList: () => import('./components/admin/reports/SaleWorkers'),
        AdminReportSalesChart: () => import('./components/admin/reports/SaleWorkersChart'),
        AdminReadDigikala: () => import('./components/admin/read/Digikala'),

        TicketingGroupsList: () => import('./components/admin/ticketing-groups/Index'),
        TicketsList: () => import('./components/admin/tickets/Index'),

        // ======================================= Seller =======================================
        sellerPriceList: () => import('./components/seller/prices/Index'),
        sellerUserMessageList: () => import('./components/seller/user-messages/Index'),
        sellerAdminMessageList: () => import('./components/seller/admin-messages/Index'),
        sellerPaymentList: () => import('./components/seller/payments/Index'),
        sellerOrdersIndex: () => import('./components/seller/orders/Index'),
        sellerBannerServiceList: () => import('./components/seller/banner-services/Index'),
        sellerMembershipServiceList: () => import('./components/seller/membership-services/Index'),
        sellerSellerProductList: () => import('./components/seller/seller-products/Index'),
        sellerViolationList: () => import('./components/seller/violations/Index'),
        SellerPricesEdit: () => import('./components/seller/prices/Edit'),
        SellerPricesViolationsList: () => import('./components/seller/prices/ViolationsList'),
        DocumentUploads: () => import('./components/DocumentUploads'),
        PreviousDocuments: () => import('./components/PreviousDocuments'),
        SellerAdList: () => import('./components/seller/ads/Index'),
        SellerAdCreate: () => import('./components/seller/ads/Create'),
        SellerAdEdit: () => import('./components/seller/ads/Edit'),
        SellerSbProductList: () => import('./components/seller/sb-products/Index'),
        SellerTransactionsIndex: () => import('./components/seller/transactions/Index'),


        // ======================================= User =======================================
        userUserMessageList: () => import('./components/user/user-messages/Index'),
        userAdminMessageList: () => import('./components/user/admin-messages/Index'),
        // TODO: uncomment it when user gets ready.
        // UserAdUploads: () => import('./components/user/ads/AdUploads'),
        // UserAdList: () => import('./components/user/ads/Index'),

        // ======================================= Site =======================================
        //== search ==//
        siteSearch: () => import('./components/site/search/index'),
        searchHeaderBox: () => import('./components/site/search/components/headerBox'),
        //== search ==//

        siteSellerList: () => import('./components/site/sellers/Index'),
        siteProductList: () => import('./components/site/products/Index'),
        siteGuarantyList: () => import('./components/site/guaranties/Index'),
        // MegaMenuCategories: () => import('./components/MegaMenuCategories'),
        Sellers: () => import('./components/Sellers'),
        mobileSearchLogo: () => import('./components/mobileSearchLogo'),
        SuspendPrice: () => import('./components/SuspendPrice'),
        NewsLetterForm: () => import('./components/NewsLetterFrom'),
        Banner: () => import('./components/Banner'),
        RelatedArticles: () => import('./components/site/RelatedArticles'),
        SiteSubcategoryShortcut: () => import('./components/site/SubcategoryShortcut'),
        AdImages: () => import('./components/AdImages'),
        SiteAdsIndex: () => import('./components/site/ads/index'),
        SiteAdsShow: () => import('./components/site/ads/show'),
        SiteAdsSearchBox: () => import('./components/site/ads/SearchBox'),
        ContactUsForm: () => import('./components/ContactUsForm'),
        ContactFaqList: () => import('./components/admin/faqs/ContactFaqList'),
        SiteFaqList: () => import('./components/admin/site-faqs/SiteFaqList'),
        SiteFaqData: () => import('./components/admin/site-faqs/SiteFaqData'),
        AdminLaboratoryMetas: () => import('./components/admin/laboratory/Metas'),
        AdminLaboratoryFindReplace: () => import('./components/admin/laboratory/FindReplace'),
        AdminLaboratoryGoogleSearch: () => import('./components/admin/laboratory/GoogleSearch'),
        AdminLaboratoryAccessibility: () => import('./components/admin/laboratory/Accessibility'),
        AdminTopBannerList: () => import('./components/admin/top-banners/Index'),
        AdminTopBannerForm: () => import('./components/admin/top-banners/Form'),
        CategoryFaqs: () => import('./components/CategoryFaqs'),
        AdminSmsLogList: () => import('./components/admin/sms-logs/Index'),

        crawlerBotList: () => import('./components/admin/crawler/bots/Index'),
        crawlerCategoryList: () => import('./components/admin/crawler/categories/Index'),
        crawlerProductList: () => import('./components/admin/crawler/products/Index'),

        promptList: () => import('./components/admin/crawler/prompts/Index'),
        crawlResourceList: () => import('./components/admin/crawler/crawl-resources/Index'),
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
            siteUrl: document.head.querySelector('base') ? document.head.querySelector('base').href : '',
            app_url: '',
            loading: false,
            product: {
                lazy1_loaded: false,
            },
            mounted: false,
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
        getCookies() {
            let pairs = document.cookie.split(";");
            let cookies = {};
            for (let i = 0; i < pairs.length; i++) {
                let pair = pairs[i].split("=");
                cookies[(pair[0] + '').trim()] = unescape(pair.slice(1).join('='));
            }
            return cookies;
        },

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