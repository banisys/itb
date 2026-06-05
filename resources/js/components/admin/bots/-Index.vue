<template>
    <div>
        <!-- filter-bar -->
        <div class="filter-bar">
            <div class="form-inline">

                <div class="input-group">
                    <input type="text" v-model="moreParams.q" class="form-control"
                           title="نام فروشگاه، آدرس وب سایت"
                           placeholder="نام فروشگاه، آدرس وب سایت">
                    <div class="input-group-append">
                        <button class="btn btn-primary" type="button" @click="doFilter">جستجو</button>
                        <button class="btn btn-outline-secondary" type="button" @click="resetFilter">پاک سازی</button>
                    </div>
                </div>

                <div class="input-group">
                    <select v-model="moreParams.status" class="form-control" @change="doFilter">
                        <option value="">فیلتر وضعیت</option>
                        <option value="a">تایید شده</option>
                        <option value="p">منتظر تایید</option>
                        <option value="r">رد شده</option>
                    </select>
                </div>

                <div class="input-group">
                    <select v-model="moreParams.currency" class="form-control" @change="doFilter">
                        <option value="">فیلتر واحد پول</option>
                        <option value="r">ریال</option>
                        <option value="t">تومان</option>
                    </select>
                </div>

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
                  detail-row-component="bot-detail-row"
                  :append-params="moreParams"
                  :data="paginationData"
                  @vuetable:checkbox-toggled-all="onSelectData"
                  @vuetable:checkbox-toggled="onSelectData"
                  @vuetable:loaded="onLoaded"
                  @vuetable:loading="onLoadingData"
                  @vuetable:pagination-data="onPaginationData">

            <div slot="store" slot-scope="props">
                <a v-if="$root.can('update', 'Bot')" href="#" @click.prevent="editItem(props.rowData, props.rowIndex)">
                    {{ props.rowData.user.seller.store_name }}
                </a>
                <slot v-else>{{ props.rowData.user.seller.store_name }}</slot>
            </div>

            <div slot="website" slot-scope="props">
                <a v-if="props.rowData.user.seller.website" :href="props.rowData.user.seller.website" target="_blank">
                    {{ props.rowData.user.seller.website }} <i class="fa fa-external-link"></i>
                </a>
            </div>

            <div slot="status" slot-scope="props">
                <span
                        :class="'custom-actions btn btn-sm btn-' + statuses[props.rowData.status]['color']"
                        :title="statuses[props.rowData.status]['title']">
                    <i :class="'fa fa-' + statuses[props.rowData.status]['icon']"></i>
                </span>
            </div>

            <div slot="custom-actions" class="custom-actions" slot-scope="props">
                <button v-if="$root.can('view', 'Bot')" class="btn btn-sm btn-primary" @click="viewItem(props.rowData, props.rowIndex)">
                    <i class="fa fa-eye"></i></button>
                <button v-if="$root.can('update', 'Bot')" class="btn btn-sm btn-primary" @click="editItem(props.rowData, props.rowIndex)">
                    <i class="fa fa-pencil"></i></button>
                <button v-if="$root.can('delete', 'Bot')" class="btn btn-sm btn-danger" @click="destroyItem(props.rowData, props.rowIndex)">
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

    import BotDetailRow from './DetailRow';
    Vue.component('bot-detail-row', BotDetailRow);

    export default {
        components: {

        },
        data: function () {
            let self = this;

            return {
                init: false,
                loadingAjax: false,
                statuses: {
                    'a': {color: 'success', title: 'تایید شده', icon: 'check-circle'},
                    'r': {color: 'danger', title: 'رد شده', icon: 'times-circle'},
                    'p': {color: 'warning', title: 'منتظر بررسی', icon: 'clock-o'},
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
                        name: '__slot:store',
                        title: 'فروشگاه',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-left',
                    },
                    {
                        name: 'user.name',
                        title: 'فروشنده',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-center',
                    },
                    {
                        name: 'currency',
                        title: 'واحد پول',
                        sortField: 'currency',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-center',
                        callback: function (val) {
                            switch (val) {
                                case 'r':
                                    return 'ریال';
                                case 't':
                                    return 'تومان';
                                default:
                                    return '';
                            }
                        }
                    },
                    {
                        name: 'period',
                        title: 'دوره زمانی',
                        sortField: 'period',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-center',
                    },
                    {
                        name: '__slot:website',
                        title: 'وب سایت',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-right en',
                    },
                    {
                        name: '__slot:status',
                        title: 'وضعیت روبات',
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
                moreParams: {per_page: 10, q: '', status: '', currency: '', user_id: ''},
                paginationData: null,
                selectedCount: 0,
            };
        },
        props: {
            data: Object,
            user: Object,
        },
        computed: {
            apiUrl: function () {
                return this.$root.siteUrl + 'admin/bots';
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
            viewItem: function (data, index) {
                this.$root.viewItem(this, data, index);
            },
            editItem: function (data, index) {
                this.$root.editItem(this, data, index);
            },
            destroyItem: function (data, index) {
                this.$root.destroyItem(this, data, index);
            },
            publishItem: function (data, index) {
                this.$root.publishItem(this, data, index);
            },
        },
        mounted: function () {
            this.$root.onPageMounted(this);
        },
        created: function () {
            this.$root.onPageCreated(this);
            //window.bot = this;
        },
    }
</script>

<style scoped>

</style>
