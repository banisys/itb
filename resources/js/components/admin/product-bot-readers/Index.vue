<template>
    <my-list
            :init-data="initData"
            model="ProductBotReader"
            :api-url="apiUrl"
            :fields="fields"
            :user="user"
            :append-params="appendParams"
            :default-custom-actions="['view', 'update', 'delete']"
            search
            :filters="filters"
            detail-row-component="product-bot-reader-detail-row">

        <template slot="store_name" slot-scope="props">
            <a v-if="can('update')" :href="apiUrl + '/' + props.rowData.id + '/edit'">
                {{ props.rowData.user.seller.store_name }}
            </a>
            <template v-else>{{ props.rowData.user.seller.store_name }}</template>
            <a v-if="props.rowData.user.seller.link" :href="props.rowData.user.seller.link" target="_blank">
                <i class="fa fa-external-link"></i>
            </a>
        </template>

        <template slot="website" slot-scope="props">
            {{ props.rowData.user.seller.website }}
            <a :href="props.rowData.user.seller.website" target="_blank" rel="nofollow noopener noreferrer"><i class="fa fa-external-link"></i></a>
        </template>

        <template slot="products_list_link_type" slot-scope="props">
            <template v-if="['sitemap', 'html'].indexOf(props.rowData.products_list_link_type) !== -1 && props.rowData.products_list_link" >
                <a :href="props.rowData.products_list_link" target="_blank" rel="nofollow noopener noreferrer">
                    {{ props.rowData.products_list_link_type }}
                    <i class="fa fa-external-link"></i>
                </a>
            </template>
            <template v-else>
                {{ props.rowData.products_list_link_type }}
            </template>
        </template>

        <div slot="status" slot-scope="props">
            <span :title="statuses[props.rowData.status]['title']"
                    :class="['custom-actions', statuses[props.rowData.status]['color']]">
                <i :class="['fa', 'fa-lg', statuses[props.rowData.status]['icon']]"></i>
            </span>
        </div>

        <template slot="count" slot-scope="props">
            <span>
                {{ props.rowData.crawled_count }}
                /
                {{ props.rowData.total_count }}
            </span>
        </template>

        <div slot="active" slot-scope="props">
            <span :title="actives[props.rowData.active]['title']"
                  :class="['custom-actions', actives[props.rowData.active]['color']]">
                <i :class="['fa', 'fa-lg', actives[props.rowData.active]['icon']]"></i>
            </span>
        </div>

        <template slot="custom-actions" class="custom-actions" slot-scope="props">
            <template>
                <button v-if="can('_list', 'SellerProduct')" class="btn btn-sm btn-primary" title="لیست کالاها"
                        @click.prevent="viewProducts(props.rowData, props.rowIndex)">
                    <i class="fa fa-cubes"></i></button>
            </template>
        </template>
    </my-list>
</template>

<script>
    import Vue from 'vue';

    import ProductBotReaderDetailRow from './DetailRow';
    Vue.component('product-bot-reader-detail-row', ProductBotReaderDetailRow);

    export default {
        components: {},
        data () {
            let self = this;
            //
            return {
                statuses: {
                    'created': {color: 'text-black', icon: 'fa-clock-o', title: 'منتظر  یا در حال کراول'},
                    'crawled': {color: 'text-success', icon: 'fa-check-circle', title: 'کراول شده'},
                },
                actives: {
                    '0': {color: 'text-danger', icon: 'fa-times-circle', title: 'وضعیت عملیاتی: غیر فعال'},
                    '1': {color: 'text-success', icon: 'fa-check-circle', title: 'وضعیت عملیاتی: فعال'},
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
                        name: '__slot:store_name',
                        title: 'فروشگاه',
                        sortField: 'user_id',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-left',
                    },
                    {
                        name: '__slot:website',
                        title: 'وب سایت',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-center',
                    },
                    {
                        name: '__slot:products_list_link_type',
                        title: 'نوع لیست کالاها',
                        sortField: 'products_list_link_type',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-center',
                    },
                    {
                        name: '__slot:status',
                        title: 'وضعیت',
                        sortField: 'status',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-center',
                        width: '1%',
                    },
                    {
                        name: '__slot:count',
                        title: 'تعداد',
                        sortField: 'count',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-center nowrap en',
                        width: '1%',
                    },
                    {
                        name: '__slot:active',
                        title: 'فعال',
                        sortField: 'status',
                        titleClass: 'text-left',
                        dataClass: 'text-center',
                        width: '1%',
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
                appendParams: {products_list_link_type: '', status: '', active: ''},
                filters: [
                    {
                        name: 'products_list_link_type',
                        label: 'نوع لیست کالاها',
                        options: function () {
                            return [
                                {text: 'نقشه سایت', value: 'sitemap'},
                                {text: 'فید', value: 'feed'},
                                {text: 'HTML', value: 'html'},
                                {text: 'آپلود', value: 'upload'},
                            ];
                        }
                    },
                    {
                        name: 'status',
                        label: 'وضعیت',
                        options: function () {
                            return [
                                {text: 'منتظر کراول', value: 'created'},
                                {text: 'کراول شده', value: 'crawled'},
                            ];
                        }
                    },
                    {
                        name: 'active',
                        label: 'وضعیت عملیاتی',
                        options: function () {
                            return [
                                {text: 'فعال', value: '1'},
                                {text: 'غیر فعال', value: '0'},
                            ];
                        }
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
        },
        methods: {
            can (action, model) {
                if (this.$children[0]) {
                    return this.$children[0].can(action, model);
                }

                return false;
            },
            viewProducts (data, index) {
                let self = this;
                let key = 'admin/sellers-products';

                let state = {
                    'appendParams': {'user_id': data.user_id},
                    'currentPage': 1,
                    'sortOrder': [],
                };

                localStorage.setItem(self.$root.siteUrl + key, JSON.stringify(state));

                window.location = self.$root.siteUrl + key;
            },
        },
        computed: {
            apiUrl () {
                return this.$root.siteUrl + 'admin/product-bot-readers';
            },
        },
    }
</script>
