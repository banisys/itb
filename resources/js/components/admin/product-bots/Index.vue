<template>
    <my-list
            :init-data="initData"
            model="ProductBot"
            :api-url="apiUrl"
            :fields="fields"
            :user="user"
            :append-params="appendParams"
            :default-custom-actions="['view', 'update', 'delete']"
            search
            :filters="filters"
            detail-row-component="product-bot-detail-row">

        <template slot="domain" slot-scope="props">
            <a v-if="can('update')" :href="apiUrl + '/' + props.rowData.id + '/edit'">
                {{ props.rowData.domain }}
            </a>
            <slot v-else>{{ props.rowData.domain }}</slot>
        </template>

    </my-list>
</template>

<script>
    import Vue from 'vue';

    import ProductBotDetailRow from './DetailRow';
    Vue.component('product-bot-detail-row', ProductBotDetailRow);

    export default {
        components: {},
        data () {
            let self = this;

            return {
                fields: [
                    {
                        name: '__sequence',
                        title: 'ردیف',
                        titleClass: 'text-center',
                        dataClass: 'text-center',
                        width: '1%',
                    },
                    {
                        name: '__checkbox',
                        titleClass: 'text-center',
                        dataClass: 'text-center',
                        width: '1%',
                    },
                    {
                        name: '__slot:domain',
                        title: 'دامنه',
                        sortField: 'domain',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-left',
                    },
                    {
                        name: 'name_selector',
                        title: 'سلکتور نام کالا',
                        titleClass: 'text-left nowrap',
                        sortField: 'name_selector',
                        dataClass: 'text-left',
                    },
                    {
                        name: 'title_selector',
                        title: 'سلکتور عنوان کالا',
                        titleClass: 'text-left nowrap',
                        sortField: 'title_selector',
                        dataClass: 'text-left',
                    },
                    {
                        name: 'cfield_selector',
                        title: 'سلکتور فیلدها',
                        sortField: 'cfield_selector',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-left',
                    },
                    {
                        name: '__slot:custom-actions',
                        title: 'عملیات',
                        titleClass: 'text-left',
                        dataClass: 'text-center nowrap',
                        width: '1%',
                    },
                    {
                        name: 'id',
                        title: 'شناسه',
                        sortField: 'id',
                        titleClass: 'text-center',
                        dataClass: 'text-center',
                        width: '80px',
                    },
                ],
                appendParams: {},
                filters: [],
            };
        },
        props: {
            'init-data': {
                type: Object,
            },
            'user': {
                type: Object,
                required: true
            },
        },
        methods: {
            can (action, model) {
                if (this.$children[0]) {
                    return this.$children[0].can(action, model);
                }

                return false;
            },
            loadBotTester () {
                let self = this;

                let bot = function () {
                    this.url = '';
                    let ME = this;

                    this.setUrl = function (value) {
                        ME.url = value;
                    };

                    this.getValue = function (selector) {
                        console.log('Getting data from URL: ' + ME.url);

                        axios['post'](self.$root.siteUrl + 'admin/bot-tester', {url: ME.url, selector: selector})
                            .then(function (response) {
                                console.log(response.data);
                            })
                            .catch(function (error) {
                                console.log(error.response);
                            });
                    }
                };

                window.BotTester = new bot();
            },
        },
        computed: {
            apiUrl () {
                return this.$root.siteUrl + 'admin/product-bots';
            },
        },
    }
</script>
