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
            detail-row-component="url-meta-category-prices-detail-row">

        <template slot="url" slot-scope="props">
            <a v-if="can('update')" :href="apiUrl + '/' + props.rowData.id + '/edit'">
                {{ props.rowData.url }}
            </a>
            <slot v-else>{{ props.rowData.url }}</slot>
            <a :href="props.rowData.url" target="_blank"><i class="fa fa-external-link"></i></a>
        </template>

        <template slot="category" slot-scope="props">
            <span v-if="props.rowData.category">
                {{ props.rowData.category.name }}
            </span>
        </template>

    </my-list>
</template>

<script>
    import Vue from 'vue';

    import UrlMetaCategoryPricesDetailRow from './DetailRow';
    Vue.component('url-meta-category-prices-detail-row', UrlMetaCategoryPricesDetailRow);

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
                        name: '__slot:category',
                        title: 'کتگوری',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-center',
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
                appendParams: {parent_category_id: '', category_id: ''},
                filters: [
                    {
                        name: 'parent_category_id',
                        label: 'انتخاب کتگوری',
                        options: function () {
                            return self.allCategories;
                        },
                        relations: [
                            {
                                name: 'category_id',
                                label: 'انتخاب سابکتگوری',
                                options: function () {
                                    return self.allSubcategories.filter(function (el) {
                                        if (el.parent_id === self.appendParams['parent_category_id']) return el;
                                    });
                                }
                            },
                        ],
                    },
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
            'all-categories': {
                type: Array,
                default() {
                    return [];
                }
            },
            'all-subcategories': {
                type: Array,
                default() {
                    return [];
                }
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
                return this.$root.siteUrl + 'admin/category-prices-url-metas';
            },
        },
    }
</script>
