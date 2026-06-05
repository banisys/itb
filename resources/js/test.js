import './bootstrap'
import Vue from 'vue';
window.Vue = Vue;

const app = new Vue({
    components: {
        TestMain: () => import('./components/test/Main.vue'),
        TestSub1: () => import('./components/test/Sub1.vue'),
        TestSub2: () => import('./components/test/Sub2.vue'),
        TestFaqs: () => import('./components/test/Faqs.vue'),
        TestComments: () => import('./components/test/Comments.vue'),
    },
    el: '#app',
    data(){
        return {
            siteUrl: document.head.querySelector('meta[name="base"]') ? document.head.querySelector('meta[name="base"]').content : '',
            loading: false,
        }
    },

});
