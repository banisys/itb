<template>
    <my-list
            :init-data="initData"
            model="Order"
            :api-url="apiUrl"
            :fields="fields"
            :user="user"
            :append-params="appendParams"
            :default-custom-actions="['view']"
            search
            :filters="filters"
            table-class="table-responsive table-hover table-sm"
            detail-row-component="order-detail-row">

        <template slot="updated_at" slot-scope="props">
            {{ props.rowData.updated_at }}
        </template>

        <template slot="store_name" slot-scope="props">
            <template v-if="props.rowData.user && props.rowData.user.seller">
                {{ props.rowData.user.seller.store_name }}
                <a v-if="props.rowData.user.seller.link" :href="props.rowData.user.seller.link" target="_blank">
                    <i class="fa fa-external-link"></i>
                </a>
            </template>
        </template>

        <template slot="order_status" slot-scope="props">
            <span :class="order_statuses[props.rowData.order_status]['color']"
                  :title="order_statuses[props.rowData.order_status]['title']">
                <i :class="['fa', 'fa-lg', [order_statuses[props.rowData.order_status]['icon']]]"></i>
            </span>
        </template>

        <template slot="product_orderable_type" slot-scope="props">
            <span v-if="props.rowData.product_orderable_type">
                {{ product_orderable_types[props.rowData.product_orderable_type]['title'] }}
            </span>
        </template>

        <template slot="product_orderable_title" slot-scope="props">
            <span v-if="props.rowData.product_orderable">
                {{ props.rowData.product_orderable.title }}
            </span>
            <span v-else>
                پرداخت دلخواه
            </span>
        </template>

    </my-list>
</template>

<script>
    import Vue from 'vue';
    //
    import OrderDetailRow from './DetailRow';
    Vue.component('order-detail-row', OrderDetailRow);

    export default {
        components: {},
        data: function () {
            let self = this;

            return {
                order_statuses: {
                    'paid': {color: 'text-success', icon: 'fa-check-circle', title: 'پرداخت شده'},
                    'created': {color: 'text-danger', icon: 'fa-times-circle', title: 'ایجاد شده'},
                },
                product_orderable_types: {
                    'banner': {title: 'بنر'},
                    'membership': {title: 'عضویت'},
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
                        name: '__slot:updated_at',
                        title: 'تاریخ',
                        sortField: 'updated_at',
                        titleClass: 'text-center nowrap',
                        dataClass: 'text-center',
                    },
                    {
                        name: 'order_num',
                        title: 'شماره سفارش',
                        sortField: 'order_num',
                        titleClass: 'text-center nowrap',
                        dataClass: 'text-center',
                    },
                    {
                        name: '__slot:store_name',
                        title: 'فروشگاه',
                        titleClass: 'text-center',
                        dataClass: 'text-center',
                    },
                    {
                        name: 'amount',
                        title: 'مبلغ (تومان)',
                        sortField: 'amount',
                        titleClass: 'text-center nowrap',
                        dataClass: 'text-center',
                        callback (amount) {
                            return amount.toLocaleString();
                        }
                    },
                    {
                        name: '__slot:product_orderable_type',
                        title: 'نوع سرویس',
                        sortField: 'product_orderable_type',
                        titleClass: 'text-center nowrap',
                        dataClass: 'text-center',
                    },
                    {
                        name: '__slot:product_orderable_title',
                        title: 'نام سرویس',
                        titleClass: 'text-center nowrap',
                        dataClass: 'text-center',
                    },
                    {
                        name: '__slot:order_status',
                        title: 'وضعیت سفارش',
                        sortField: 'order_status',
                        titleClass: 'text-center nowrap',
                        dataClass: 'text-center',
                    },
                    {
                        name: '__slot:custom-actions',
                        title: 'عملیات',
                        titleClass: 'text-center',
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
                appendParams: {order_status: '', product_orderable_type: ''},
                filters: [
                    {
                        name: 'order_status',
                        label: 'فیلتر وضعیت',
                        options: function () {
                            return [
                                {text: 'پرداخت شده', value: 'paid'},
                                {text: 'ایجاد شده', value: 'created'}
                            ];
                        }
                    },
                    {
                        name: 'product_orderable_type',
                        label: 'فیلتر نوع سرویس',
                        options: function () {
                            return [
                                {text: 'عضویت', value: 'membership'},
                                {text: 'بنر', value: 'banner'},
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
            can: function (action, model) {
                return this.$children[0].can(action, model);
            },
            publishItem: function (data, index) {
                return this.$children[0].publishItem(data, index);
            },
        },
        computed: {
            apiUrl: function () {
                window.O = this;
                return this.$root.siteUrl + 'admin/orders';
            },
        },
    }
</script>
