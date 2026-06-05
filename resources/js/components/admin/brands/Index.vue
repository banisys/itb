<template>
    <my-list
            :init-data="initData"
            model="Brand"
            :api-url="apiUrl"
            :fields="fields"
            :user="user"
            :append-params="appendParams"
            :default-custom-actions="['view', 'update', 'delete']"
            search
            :filters="filters"
            detail-row-component="brand-detail-row">


        <template slot="image" slot-scope="props">
            <img v-if="props.rowData.image" :src="props.rowData.image.url['icon']" class="icon-image"/>
        </template>

        <template slot="name" slot-scope="props">
            <a v-if="can('update')" :href="apiUrl + '/' + props.rowData.id + '/edit'">
                {{ props.rowData.name }}
            </a>
            <slot v-else>{{ props.rowData.name }}</slot>
        </template>

        <template slot="publish" slot-scope="props" :title="statuses[props.rowData.status]['title']">
            <a v-if="can('status')" href="#"
               :class="'custom-actions btn btn-sm ' + statuses[props.rowData.status]['color']"
               @click.prevent="publishItem(props.rowData, props.rowIndex)">
                <i :class="'fa ' + statuses[props.rowData.status]['icon']"></i>
            </a>
            <span v-else :class="'custom-actions btn btn-sm disabled ' + statuses[props.rowData.status]['color']">
                    <i :class="'fa ' + statuses[props.rowData.status]['icon']"></i>
                </span>
        </template>

    </my-list>
</template>

<script>
    import Vue from 'vue';

    import BrandDetailRow from './DetailRow';
    Vue.component('brand-detail-row', BrandDetailRow);

    export default {
        components: {},
        data: function () {
            let self = this;

            return {
                statuses: {
                    'p': {color: 'btn-success', icon: 'fa-check-circle'},
                    'u': {color: 'btn-danger', icon: 'fa-times-circle'},
                },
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
                        name: '__slot:image',
                        title: '',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-center',
                    },
                    {
                        name: '__slot:name',
                        title: 'نام برند',
                        sortField: 'name',
                        titleClass: 'text-left',
                        dataClass: 'text-left',
                    },
                    {
                        name: 'page_title',
                        title: 'عنوان مرورگر',
                        sortField: 'page_title',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-center',
                    },
                    {
                        name: '__slot:publish',
                        title: 'انتشار',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-center',
                        width: '70px',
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
                appendParams: {status: '', parent_category_id: '', category_id: ''},
                filters: [
                    {
                        name: 'status',
                        label: 'وضعیت انتشار',
                        options: function () {
                            return [
                                {text: 'منتشر شده', value: 'p'},
                                {text: 'منتشر نشده', value: 'u'}
                            ];
                        }
                    },
                    {
                        name: 'parent_category_id',
                        label: 'همه دسته ها',
                        options: function () {
                            return self.allcategories;
                        },
                        relations: [
                            {
                                name: 'category_id',
                                label: 'همه زیردسته ها',
                                options: function () {
                                    return self.allsubcategories.filter(function (el) {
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
            'allcategories': {
                type: Array,
                default() {
                    return [];
                }
            },
            'allsubcategories': {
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
                return this.$root.siteUrl + 'admin/brands';
            },
        },
        created: function () {

        }
    }
</script>
