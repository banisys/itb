<template>
    <my-list
            :init-data="initData"
            model="UrlMeta"
            :api-url="apiUrl"
            :fields="fields"
            :user="user"
            :append-params="appendParams"
            :default-custom-actions="['view', 'update', 'delete']"
            search
            :filters="filters"
            detail-row-component="url-meta-detail-row">

        <template slot="url" slot-scope="props">
            <a v-if="can('update')" :href="apiUrl + '/' + props.rowData.id + '/edit'">
                {{ props.rowData.url }}
            </a>
            <slot v-else>{{ props.rowData.url }}</slot>
            <a :href="props.rowData.url" target="_blank"><i class="fa fa-external-link"></i></a>
        </template>

    </my-list>
</template>

<script>
    import Vue from 'vue';

    import UrlMetaDetailRow from './DetailRow';

    Vue.component('url-meta-detail-row', UrlMetaDetailRow);

    export default {
        components: {},
        data: function () {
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
                        name: '__slot:url',
                        title: 'آدرس صفحه',
                        sortField: 'url',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-left',
                    },
                    {
                        name: 'page_title',
                        title: 'عنوان مرورگر',
                        sortField: 'page_title',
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
                filters: [
                ],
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
            can: function (action, model) {
                return this.$children[0].can(action, model);
            },
            publishItem: function (data, index) {
                return this.$children[0].publishItem(data, index);
            },
        },
        computed: {
            apiUrl: function () {
                return this.$root.siteUrl + 'admin/url-metas';
            },
        },
    }
</script>
