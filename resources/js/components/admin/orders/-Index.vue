<template>
    <div>
        <!-- filter-bar -->
        <div class="filter-bar">
            <div class="form-inline">
                <div class="input-group">
                    <input type="text" v-model="moreParams.q" class="form-control" placeholder="نام، صاحب حساب، شماره">
                    <div class="input-group-append">
                        <button class="btn btn-primary" type="button" @click="doFilter">جستجو</button>
                        <button class="btn btn-outline-secondary" type="button" @click="resetFilter">پاک سازی</button>
                    </div>
                </div>
                <div class="input-group">
                    <select v-model="moreParams.order_status" class="form-control" @change="doFilter">
                        <option value="">فیلتر وضعیت</option>
                        <option v-for="(label, index) in order_statuses" :value="index">
                            {{ label }}
                        </option>
                    </select>
                </div>
                <div class="input-group">
                    <select v-model="moreParams.product_orderable_type" class="form-control" @change="doFilter">
                        <option value="">فیلتر نوع سرویس</option>
                        <option v-for="(label, index) in product_orderable_types" :value="index">
                            {{ label }}
                        </option>
                    </select>
                </div>

                <!-- batch actions -->
                <batch-actions :disabled="!selectedCount" :actions="batchActions">
                </batch-actions>
                <!-- batch actions -->
            </div>
        </div>
        <!-- filter-bar -->

        <!-- list-view -->
        <vuetable ref="vuetable"
                  :api-url="apiUrl"
                  :fields="fields"
                  pagination-path=""
                  :css="css.table"
                  :sort-order="sortOrder"
                  :multi-sort="true"
                  detail-row-component="order-detail-row"
                  :append-params="moreParams"
                  :data="paginationData"
                  :rowClass="onRowClass"
                  @vuetable:checkbox-toggled-all="onSelectData"
                  @vuetable:checkbox-toggled="onSelectData"
                  @vuetable:loaded="onLoaded"
                  @vuetable:loading="onLoadingData"
                  @vuetable:pagination-data="onPaginationData">

            <div slot="created_at" slot-scope="props" :title="props.rowData.created_at_fa.substr(11, 8)">
                <a v-if="$root.can('update', 'Comment')" href="#" @click.prevent="editItem(props.rowData, props.rowIndex)">
                    {{ props.rowData.created_at_fa.substr(0, 10) }}
                </a>
                <slot v-else>{{ props.rowData.created_at_fa.substr(0, 10) }}</slot>
            </div>

            <div slot="publish" slot-scope="props">
                <a v-if="$root.can('status', 'Order')" href="#"
                   :class="'custom-actions btn btn-sm btn-' + $root.statusesColor[props.rowData.status]"
                   @click.prevent="publishItem(props.rowData, props.rowIndex)">
                    <i :class="'fa fa-' + $root.statusesIcon[props.rowData.status]"></i>
                </a>
                <span v-else :class="'custom-actions btn btn-sm disabled btn-' + $root.statusesColor[props.rowData.status]">
                    <i :class="'fa fa-' + $root.statusesIcon[props.rowData.status]"></i>
                </span>
            </div>

            <div slot="tariff" slot-scope="props">
                {{ props.rowData.productOrderable ? props.rowData.productOrderable.price : '' }}
            </div>

            <div slot="service" slot-scope="props">service</div>

            <div slot="custom-actions" class="custom-actions" slot-scope="props">
                <button v-if="$root.can('view', 'Order')" class="btn btn-sm btn-primary" @click="viewItem(props.rowData, props.rowIndex)">
                    <i class="fa fa-eye"></i></button>
                <button v-if="$root.can('update', 'Order')" class="btn btn-sm btn-primary" @click="editItem(props.rowData, props.rowIndex)">
                    <i class="fa fa-pencil"></i></button>
                <button v-if="$root.can('delete', 'Order')" class="btn btn-sm btn-danger" @click="destroyItem(props.rowData, props.rowIndex)">
                    <i class="fa fa-trash"></i></button>
            </div>

            <div slot="tableFooter" class="vuetable-pagination">
                <vuetable-pagination ref="pagination"
                                     :css="css.pagination"
                                     @vuetable-pagination:change-page="onChangePage"
                ></vuetable-pagination>
                <vuetable-pagination-info ref="paginationInfo"
                                          info-class="pagination-info"
                ></vuetable-pagination-info>

            </div>
        </vuetable>
        <!-- list-view -->

        <div v-if="loadingAjax" class="loading-ajax">در حال دریافت اطلاعات...</div>
    </div>
</template>

<script>
    import Vue from 'vue';

    import OrderDetailRow from './DetailRow';
    Vue.component('order-detail-row', OrderDetailRow);

    import VueSweetAlert from 'vue-sweetalert2';
    Vue.use(VueSweetAlert);

    export default {
        components: {

        },
        data: function () {
            let self = this;

            return {
                init: false,
                loadingAjax: false,
                product_orderable_types: {
                    'banner': 'بنر',
                    'membership': 'عضویت',
                },
                order_statuses: {
                    'created': 'ایجاد شده',
                    'paid': 'پرداخت شده',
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
                        name: '__slot:created_at',
                        title: 'تاریخ',
                        sortField: 'created_at',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-left',
                    },
                    {
                        name: 'user.name',
                        title: 'کاربر',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-center',
                    },
                    {
                        name: 'product_orderable_type',
                        title: 'نوع سرویس',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-center',
                        callback: function (val) {
                            return self.product_orderable_types[val];
                        },
                    },
                    {
                        name: '__slot:tariff',
                        title: 'تعرفه',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-center',
                    },
                    {
                        name: '__slot:service',
                        title: 'سرویس',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-center',
                    },
                    {
                        name: 'amount',
                        title: 'مبلغ سفارش',
                        sortField: 'amount',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-center',
                        callback: function (val) {
                            return val.toLocaleString();
                        },
                    },
                    {
                        name: 'order_status',
                        title: 'وضعیت',
                        sortField: 'order_status',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-center',
                        callback: function (val) {
                            return self.order_statuses[val];
                        },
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
                moreParams: {per_page: 10, q: '', product_orderable_type: '', order_status: ''},
                paginationData: null,
                selectedCount: 0,
                batchActions: [
                    {
                        name: 'bDestroy',
                        label: 'حذف',
                        callback: self.bDestroy
                    },
                ],
            };
        },
        props: {
            data: Object,
            user: Object,
        },
        computed: {
            apiUrl: function () {
                return this.$root.siteUrl + 'admin/orders';
            }
        },
        methods: {
            onPaginationData(paginationData) {
                let self = this;

                self.$refs.pagination.setPaginationData(paginationData);
                self.$refs.paginationInfo.setPaginationData(paginationData);
            },
            onChangePage(page) {
                this.$refs.vuetable.changePage(page)
            },
            onLoadingData: function () {
                if (this.init)
                    this.loadingAjax = true;

                this.init = true;
            },
            onLoaded: function () {
                this.loadingAjax = false;
                window.scrollTo(0, 0);
            },
            onSelectData: function (isChecked, dataItem) {
                this.selectedCount = this.$refs.vuetable.selectedTo.length;
            },
            doFilter: function () {
                let self = this;

                self.$refs.vuetable.refresh();
            },
            resetFilter: function () {
                this.$root.resetFilter(this);
            },
            onRowClass: function (data, index) {
                return data.order_status;
            },
            viewItem: function (data, index) {
                this.$root.viewItem(this, data, index);
            },
            editItem: function (data, index) {
                this.$root.editItem(this, data, index);
            },
            destroyItem: function (data, index) {
                this.$root.destroyItem(this, data, index);
            },
            bDestroy: function (bclear) {
                this.$root.bDestroy(this, bclear);
            },
        },
        mounted: function () {
            this.$root.onPageMounted(this);
        },
        created: function () {
            this.$root.onPageCreated(this);
        },
    }
</script>

<style scoped>

</style>
