<template>
    <my-list :init-data="initData"
            model="Transaction"
            :api-url="apiUrl"
            :fields="fields"
            :user="user"
            :append-params="appendParams"
            :default-custom-actions="['view']"
            search
            :filters="filters"
            table-class="table-responsive table-hover table-sm"
            detail-row-component="transaction-detail-row">

        <template slot="store_name" slot-scope="props">
            <template v-if="props.rowData.user && props.rowData.user.seller">
                {{ props.rowData.user.seller.store_name }}
                <a v-if="props.rowData.user.seller.link" :href="props.rowData.user.seller.link" target="_blank">
                    <i class="fa fa-external-link"></i>
                </a>
            </template>
        </template>

        <template slot="verified" slot-scope="props">
            <span :class="verified[props.rowData.verified]['color']"
                  :title="verified[props.rowData.verified]['title']">
                <i :class="['fa', 'fa-lg', [verified[props.rowData.verified]['icon']]]"></i>
            </span>
        </template>

    </my-list>
</template>

<script>
    import Vue from 'vue';
    //
    import TransactionDetailRow from './DetailRow';
    Vue.component('transaction-detail-row', TransactionDetailRow);

    export default {
        components: {},
        data: function () {
            return {
                verified: {
                    0: {color: 'text-danger', icon: 'fa-times-circle', title: 'ایجاد شده'},
                    1: {color: 'text-success', icon: 'fa-check-circle', title: 'پرداخت شده'},
                },
                fields: [{
                    name: '__sequence',
                    title: 'ردیف',
                    titleClass: 'text-center',
                    dataClass: 'text-center',
                    width: '1%',
                }, {
                    name: '__checkbox',
                    titleClass: 'text-center',
                    dataClass: 'text-center',
                    width: '1%',
                }, {
                    name: 'paid_at',
                    title: 'تاریخ',
                    titleClass: 'text-center nowrap',
                    dataClass: 'text-center ltr',
                }, {
                    name: 'transaction_reference_id',
                    title: 'شناسه ارجاع تراکنش',
                    titleClass: 'text-center nowrap',
                    dataClass: 'text-center',
                }, {
                    name: 'reference_number',
                    title: 'شماره ارجاع',
                    titleClass: 'text-center nowrap',
                    dataClass: 'text-center',
                }, {
                    name: 'trace_number',
                    title: 'شماره پیگیری',
                    titleClass: 'text-center nowrap',
                    dataClass: 'text-center',
                }, {
                    name: '__slot:store_name',
                    title: 'فروشگاه',
                    titleClass: 'text-center',
                    dataClass: 'text-center text-nowrap',
                }, {
                    name: 'cost',
                    title: 'مبلغ کل (تومان)',
                    titleClass: 'text-center nowrap',
                    dataClass: 'text-center',
                    callback (cost) {
                        return cost.toLocaleString();
                    }
                }, {
                    name: 'cost_paid',
                    title: 'مبلغ پرداخت شده (تومان)',
                    titleClass: 'text-center nowrap',
                    dataClass: 'text-center',
                    callback (cost_paid) {
                        return cost_paid.toLocaleString();
                    }
                }, {
                    name: '__slot:verified',
                    title: 'وضعیت تراکنش',
                    titleClass: 'text-center nowrap',
                    dataClass: 'text-center',
                }, {
                    name: 'bank_message',
                    title: 'پیام درگاه',
                    titleClass: 'text-center',
                    dataClass: 'text-center text-nowrap',
                }, {
                    name: 'ad.title',
                    title: 'عنوان آگهی',
                    titleClass: 'text-center text-nowrap',
                    dataClass: 'text-center',
                }, {
                    name: 'bank',
                    title: 'درگاه',
                    titleClass: 'text-center nowrap',
                    dataClass: 'text-center',
                }, {
                    name: 'description',
                    title: 'ملاحظات',
                    titleClass: 'text-center',
                    dataClass: 'text-center text-nowrap',
                }, {
                    name: '__slot:custom-actions',
                    title: 'عملیات',
                    titleClass: 'text-center',
                    dataClass: 'text-center nowrap',
                    width: '1%',
                }, {
                    name: 'id',
                    title: 'شناسه',
                    titleClass: 'text-center',
                    dataClass: 'text-center',
                    width: '80px',
                }],
                appendParams: {verified: ''},
                filters: [{
                    name: 'verified',
                    label: 'فیلتر وضعیت',
                    options: function () {
                        return [
                            {text: 'پرداخت شده', value: 1},
                            {text: 'ایجاد شده', value: 0}
                        ];
                    }
                }],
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
                return this.$root.siteUrl + 'admin/transactions';
            },
        },
    }
</script>
