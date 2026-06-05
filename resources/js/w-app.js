import './w-bootstrap'
import Vue from "vue";
import Jquery from 'jquery';
window.Vue = Vue;
window.jQuery = Jquery;

//Vue.component('myCarousel', require('./components/myCarousel'));
//Vue.component('mobileSearchLogo', require('./components/mobileSearchLogo'));
import myCarousel from './components/myCarousel';
import mobileSearchLogo from './components/mobileSearchLogo';
import NewsLetterForm from './components/NewsLetterFrom';
import searchHeaderBox from './components/site/search/components/headerBox';
import OtpLoginForm from './components/site/layout/login-or-register/components/OtpAuthentication'
import OtpModal from './components/site/layout/login-or-register/components/OtpModal'
import LoginOrRegister from  './components/site/layout/login-or-register/Index'
import SiteHeader from './components/site/layout/Header/Index'
import store from "./store/store";

import myMixin from './components/myMixin.js';
//
import 'lazysizes';

if (jQuery('#app').length > 0) {
    const app = new Vue({
        el: '#app',
        store: store,
        components: {
            mobileSearchLogo,
            NewsLetterForm,
            searchHeaderBox,
            myCarousel,
            OtpModal,
            LoginOrRegister,
            OtpLoginForm,
            SiteHeader
        },
        mixins: [myMixin],
        data() {
            return {
                //siteUrl: document.querySelector('#base') ? document.querySelector('#base').value : '',
                siteUrl: document.querySelector('meta[name="base"]') ? document.querySelector('meta[name="base"]').content : '',
            };
        },
        mounted () {
            //console.log('app');
        }
    });
}

if (jQuery('#app-1').length > 0) {
    const app1 = new Vue({
        el: '#app-1',
        components: {
            OtpModal,
            LoginOrRegister,
            OtpLoginForm,
            myCarousel,
            NewsLetterForm,
            searchHeaderBox,
            mobileSearchLogo,
            SiteHeader
        },
        data() {
            return {
                //siteUrl: document.querySelector('#base') ? document.querySelector('#base').value : '',
                siteUrl: document.querySelector('meta[name="base"]') ? document.querySelector('meta[name="base"]').content : '',
            };
        },
        mounted () {
            //console.log('app-1');
        }
    });
}
