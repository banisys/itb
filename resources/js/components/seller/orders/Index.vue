<template>
    <my-list model="Order"
            :api-url="apiUrl"
            :fields="fields"
            :append-params="appendParams"
            :per-pages="[10, 20, 50]"
            table-class="table-responsive table-sm table-hover"
            detail-row-component="order-detail-row">

        <div slot="order_num" slot-scope="props">
            <a href="#" @click.prevent="fullViewItem(props.rowData, props.rowIndex)">
                {{ props.rowData.order_num }}
            </a>
        </div>

    </my-list>
</template>

<script>
    export default {
        data() {
            let self = this;
            return {
                init: false,
                loadingAjax: false,
                order_statuses: {'created': 'پرداخت نشده', 'paid': 'پرداخت شده'},
                statuses: {'p': 'فعال', 'u': 'غیر فعال'},
                product_orderable_types: {'banner': 'بنر', 'membership': 'عضویت'},
                fields: [{
                    name: '__sequence',
                    title: 'ردیف',
                    titleClass: 'text-center',
                    dataClass: 'text-center',
                    width: '1%',
                }, {
                    name: '__slot:order_num',
                    title: 'شماره سفارش',
                    sortField: 'order_num',
                    titleClass: 'text-center nowrap',
                    dataClass: 'text-center',
                }, {
                    name: 'created_at',
                    title: 'تاریخ ایجاد',
                    sortField: 'created_at',
                    titleClass: 'text-center nowrap',
                    dataClass: 'text-center num-fa en',
                }, {
                    name: 'amount',
                    title: 'مبلغ (تومان)',
                    sortField: 'amount',
                    titleClass: 'text-center nowrap',
                    dataClass: 'text-center num-fa',
                    callback: function (val) {
                        return val.toLocaleString();
                    }
                }, {
                    name: 'order_status',
                    title: 'وضعیت سفارش',
                    sortField: 'order_status',
                    titleClass: 'text-center nowrap',
                    dataClass: 'text-center',
                    callback: function (val) {
                        return self.order_statuses[val];
                    }
                }, {
                    name: 'product_orderable_type',
                    title: 'نوع سرویس',
                    sortField: 'product_orderable_type',
                    titleClass: 'text-center nowrap',
                    dataClass: 'text-center',
                    callback: function (val) {
                        return self.product_orderable_types[val];
                    }
                }],
                css: {
                    table: {
                        tableClass: 'table',
                        ascendingIcon: 'fa fa-sort-asc',
                        descendingIcon: 'fa fa-sort-desc'
                    },
                    pagination: {
                        wrapperClass: 'pagination',
                        activeClass: 'active',
                        disabledClass: 'disabled',
                        pageClass: 'page',
                        linkClass: 'link',
                        icons: {
                            first: 'fa fa-angle-double-right',
                            prev: 'fa fa-angle-right',
                            next: 'fa fa-angle-left',
                            last: 'fa fa-angle-double-left',
                        },
                    },
                    icons: {
                        first: 'glyphicon glyphicon-step-backward',
                        prev: 'glyphicon glyphicon-chevron-left',
                        next: 'glyphicon glyphicon-chevron-right',
                        last: 'glyphicon glyphicon-step-forward',
                    },
                },
                sortOrder: [
                    {field: 'id', sortField: 'id', direction: 'asc'}
                ],
                appendParams: {per_page: 10, q: '', order_status: '', product_orderable_type: ''},
                paginationData: null,
                selectedCount: 0,
            };
        },
        props: {
            data: Object,
            message: String,
        },
        computed: {
            apiUrl: function () {
                return this.$root.siteUrl + 'seller/orders';
            },
        },
        methods: {
            fullViewItem: function (data, index) {
                let self = this;
                window.location = self.apiUrl + '/' + data.id;
            },
        }
    }
</script>
