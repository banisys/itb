import './bootstrap';
import Vue from "vue";
window.Vue = Vue;

import VueRouter from 'vue-router';

Vue.use(VueRouter);

//import VueAxios from 'vue-axios';
//import axios from 'axios';

import App from './SPA';

//Vue.use(VueAxios, axios);


import VueSweetAlert from 'vue-sweetalert2';
import 'sweetalert2/dist/sweetalert2.min.css';

Vue.use(VueSweetAlert);

import MyList from './components/myList';
Vue.component('my-list', MyList);

// crm
import AdminCrmIndex from './components/spa/admin/crm/Index';
import AdminCrmMustContact from './components/spa/admin/crm/MustContact';
import AdminCrmMustContract from './components/spa/admin/crm/MustContract';
import AdminCrmMustFollowup from './components/spa/admin/crm/MustFollowup';
import AdminCrmMustExtend from './components/spa/admin/crm/MustExtend';
import AdminCrmMustContactForExtend from './components/spa/admin/crm/MustContactForExtend';
import AdminCrmMustCreateProduct from './components/spa/admin/crm/MustCreateProduct';
import AdminCrmMustUpdatePrice from './components/spa/admin/crm/MustUpdatePrice';
import AdminCrmMustActivateRobot from './components/spa/admin/crm/MustActivateRobot';

import AdminCrmFreeStores from './components/spa/admin/crm/FreeStores';
import AdminCrmRegisteredStores from './components/spa/admin/crm/RegisteredStores';
import AdminCrmPauseStores from './components/spa/admin/crm/PauseStores';
import AdminCrmPauseToFreeStores from './components/spa/admin/crm/PauseToFreeStores';
import AdminCrmBlackStores from './components/spa/admin/crm/BlackStores';

// banner-services
import BannerServicesIndex from './components/spa/admin/banner-services/Index';
import BannerServicesCreate from './components/spa/admin/banner-services/Create';
import BannerServicesEdit from './components/spa/admin/banner-services/Edit';

// banner-services/banners
import BannerServicesBannersCreate from './components/spa/admin/banner-services/banners/Create';
import BannerServicesBannersEdit from './components/spa/admin/banner-services/banners/Edit';

// membership-services
import MembershipServicesIndex from './components/spa/admin/membership-services/Index';
import MembershipServicesCreate from './components/spa/admin/membership-services/Create';
import MembershipServicesEdit from './components/spa/admin/membership-services/Edit';

// sales-experts
import SpaAdminSalesExpertsIndex from './components/spa/admin/sales-experts/Index';

const routes = [
    // crm
    {
        name: 'admin.crm.index',
        path: '/admin/crm/spa/index',
        component: AdminCrmIndex
    },
    {
        name: 'admin.crm.must-contact',
        path: '/admin/crm/spa/must-contact',
        component: AdminCrmMustContact
    },
    {
        name: 'admin.crm.must-contract',
        path: '/admin/crm/spa/must-contract',
        component: AdminCrmMustContract
    },
    {
        name: 'admin.crm.must-followup',
        path: '/admin/crm/spa/must-followup',
        component: AdminCrmMustFollowup
    },
    {
        name: 'admin.crm.must-extend',
        path: '/admin/crm/spa/must-extend',
        component: AdminCrmMustExtend
    },
    {
        name: 'admin.crm.must-contact-for-extend',
        path: '/admin/crm/spa/must-contact-for-extend',
        component: AdminCrmMustContactForExtend
    },
    {
        name: 'admin.crm.must-create-product',
        path: '/admin/crm/spa/must-create-product',
        component: AdminCrmMustCreateProduct
    },
    {
        name: 'admin.crm.must-update-price',
        path: '/admin/crm/spa/must-update-price',
        component: AdminCrmMustUpdatePrice
    },
    {
        name: 'admin.crm.must-activate-robot',
        path: '/admin/crm/spa/must-activate-robot',
        component: AdminCrmMustActivateRobot
    },
    {
        name: 'admin.crm.free-stores',
        path: '/admin/crm/spa/free-stores',
        component: AdminCrmFreeStores
    },
    {
        name: 'admin.crm.registered-stores',
        path: '/admin/crm/spa/registered-stores',
        component: AdminCrmRegisteredStores
    },
    {
        name: 'admin.crm.pause-stores',
        path: '/admin/crm/spa/pause-stores',
        component: AdminCrmPauseStores
    },
    {
        name: 'admin.crm.pause-to-free-stores',
        path: '/admin/crm/spa/pause-to-free-stores',
        component: AdminCrmPauseToFreeStores
    },
    {
        name: 'admin.crm.black-stores',
        path: '/admin/crm/spa/black-stores',
        component: AdminCrmBlackStores
    },

    // banner-services
    {
        name: 'banner-services.index',
        path: '/admin/banner-services/:store_id',
        component: BannerServicesIndex
    },
    {
        name: 'banner-services.create',
        path: '/admin/banner-services/:store_id/create',
        component: BannerServicesCreate,
    },
    {
        name: 'banner-services.edit',
        path: '/admin/banner-services/:id/edit',
        component: BannerServicesEdit
    },

    // banner-services/banners
    {
        name: 'banner-services.banners.create',
        path: '/admin/banner-services/banners/:banner_service_id/create',
        component: BannerServicesBannersCreate,
    },
    {
        name: 'banner-services.banners.edit',
        path: '/admin/banner-services/banners/:id/edit',
        component: BannerServicesBannersEdit
    },

    // membership-services
    {
        name: 'membership-services.index',
        path: '/admin/membership-services/:store_id',
        component: MembershipServicesIndex
    },
    {
        name: 'membership-services.create',
        path: '/admin/membership-services/:store_id/create',
        component: MembershipServicesCreate
    },
    {
        name: 'membership-services.edit',
        path: '/admin/membership-services/:id/edit',
        component: MembershipServicesEdit
    },

    // sales-experts
    {
        name: 'spa.admin.sales-experts.index',
        path: '/admin/sales-experts',
        component: SpaAdminSalesExpertsIndex
    },
];

const router = new VueRouter({mode: 'history', routes: routes});
const app = new Vue(Vue.util.extend({router}, App)).$mount('#app');
