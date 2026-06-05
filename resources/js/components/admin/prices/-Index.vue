<template>
    <div>
        <button v-if="customer && customer.bot && customer.bot.status === 'a'" class="btn btn-info" @click="updateAllByBot">
            <i class="fa fa-android"></i>
            بروزرسانی همه قیمت ها به وسیله روبات
        </button>
        <hr />
        <!-- filter-bar -->
        <div class="filter-bar">

            <div class="form-inline">
                <div class="input-group">
                    <input type="text" v-model="moreParams.q" class="form-control"
                           placeholder="آدرس url، آدرس url روبات"
                           title="آدرس url، آدرس url روبات">
                    <div class="input-group-append">
                        <button class="btn btn-primary" type="button" @click="doFilter">جستجو</button>
                        <button class="btn btn-outline-secondary" type="button" @click="resetFilter">پاک سازی</button>
                    </div>
                </div>


                <div class="input-group">
                    <select v-model="moreParams.status" class="form-control" @change="doFilter">
                        <option value="">فیلتر وضعیت قیمت</option>
                        <option value="p">منتشر شده</option>
                        <option value="u">عدم انتشار</option>
                    </select>
                </div>

                <div class="input-group">
                    <select v-model="moreParams.bot_status" class="form-control" @change="doFilter">
                        <option value="">فیلتر وضعیت روبات</option>
                        <option value="a">تایید شده</option>
                        <option value="p">منتظر بررسی</option>
                        <option value="r">رد شده</option>
                    </select>
                </div>

            </div>



        </div>
        <!-- filter-bar --->

        <!-- list-view -->
        <vuetable ref="vuetable"
                  :api-url="apiUrl"
                  :fields="fields"
                  pagination-path=""
                  :css="css.table"
                  :sort-order="sortOrder"
                  :multi-sort="true"
                  detail-row-component="price-detail-row"
                  :append-params="moreParams"
                  :data="paginationData"
                  @vuetable:checkbox-toggled-all="onSelectData"
                  @vuetable:checkbox-toggled="onSelectData"
                  @vuetable:loaded="onLoaded"
                  @vuetable:loading="onLoadingData"
                  @vuetable:pagination-data="onPaginationData">

            <div slot="product_name" slot-scope="props">
                <a v-if="$root.can('update', 'Price')" href="#" @click.prevent="editItem(props.rowData, props.rowIndex)">
                    {{ props.rowData.product.name }}
                </a>
                <slot v-else>{{ props.rowData.product.name }}</slot>
            </div>

            <div slot="guaranty" slot-scope="props">
                <span v-if="props.rowData.guaranty">
                    {{ props.rowData.guaranty.name }}
                </span>
            </div>

            <div slot="amount" slot-scope="props" :class="amount_statuses[props.rowData.color]['color']">
                {{ props.rowData.amount.toLocaleString() }}
                <i :class="'fa fa-' + amount_statuses[props.rowData.color]['icon']"></i>
            </div>

            <div slot="status" slot-scope="props">
                <span :class="'custom-actions btn btn-sm btn-' + statuses[props.rowData.status]['color']"
                      :title="statuses[props.rowData.status]['title']">
                    <i :class="'fa fa-' + statuses[props.rowData.status]['icon']"></i>
                </span>
            </div>

            <div slot="bot_status" slot-scope="props">
                <span :class="'custom-actions btn btn-sm btn-' + bot_statuses[props.rowData.bot_status]['color']"
                      :title="bot_statuses[props.rowData.bot_status]['title']">
                    <i :class="'fa fa-' + bot_statuses[props.rowData.bot_status]['icon']"></i>
                </span>
            </div>

            <div slot="custom-actions" class="custom-actions" slot-scope="props">
                <button v-if="customer && canUpdateByBot(props.rowData, props.rowIndex)"
                        title="بروزرسانی قیمت به وسیله ی روبات"
                        class="btn btn-sm btn-info" @click="updateItemByBot(props.rowData, props.rowIndex)">
                    <i class="fa fa-android"></i></button>
                <button v-if="$root.can('view', 'Price')" class="btn btn-sm btn-primary" @click="viewItem(props.rowData, props.rowIndex)">
                    <i class="fa fa-eye"></i></button>
                <button v-if="$root.can('update', 'Price')" class="btn btn-sm btn-primary" @click="editItem(props.rowData, props.rowIndex)">
                    <i class="fa fa-pencil"></i></button>
                <button v-if="$root.can('delete', 'Price')" class="btn btn-sm btn-danger" @click="destroyItem(props.rowData, props.rowIndex)">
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

    import PriceDetailRow from './DetailRow';
    Vue.component('price-detail-row', PriceDetailRow);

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
                customer: null,
                last_update_labels: {
                    'y': 'سال قبل',
                    'm': 'ماه قبل',
                    'd': 'روز قبل',
                    'h': 'ساعت قبل',
                    'i': 'دقیقه قبل',
                    's': 'ثانیه قبل',
                },
                amount_statuses: {
                    'g': {icon: 'check-circle', color: 'text-success'},
                    'y': {icon: 'exclamation-triangle', color: 'text-warning'},
                    'r': {icon: 'times-circle', color: 'text-danger'},
                },
                statuses: {
                    'p': {color: 'success', title: 'منتشر شده', icon: 'check-circle'},
                    'u': {color: 'danger', title: 'عدم انتشار', icon: 'times-circle'},
                },
                bot_statuses: {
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
                        name: '__slot:product_name',
                        title: 'نام کالا',
                        titleClass: 'text-left',
                        dataClass: 'text-left',
                    },
                    {
                        name: 'product.category.name',
                        title: 'دسته',
                        titleClass: 'text-left',
                        dataClass: 'text-center',
                    },
                    {
                        name: 'product.brand.name',
                        title: 'برند',
                        titleClass: 'text-left',
                        dataClass: 'text-center',
                    },
                    {
                        name: '__slot:guaranty',
                        title: 'گارانتی',
                        titleClass: 'text-left',
                        dataClass: 'text-center',
                    },
                    {
                        name: 'guaranty_duration',
                        title: 'مدت گارانتی',
                        sortField: 'guaranty_duration',
                        titleClass: 'text-left',
                        dataClass: 'text-center',
                    },
                    {
                        name: '__slot:amount',
                        title: 'قیمت (تومان)',
                        sortField: 'amount',
                        titleClass: 'text-left',
                        dataClass: 'text-center nowrap',
                    },
                    {
                        name: 'last_update',
                        title: 'آخرین بروزرسانی',
                        sortField: 'updated_at',
                        titleClass: 'text-left',
                        dataClass: 'text-center nowrap',
                        callback: function (val) {
                            val = val.split(' ');
                            return val[0] + ' ' + self.last_update_labels[val[1]];
                        }
                    },
                    {
                        name: '__slot:status',
                        title: 'وضعیت قیمت',
                        titleClass: 'text-left',
                        dataClass: 'text-center',
                        width: '1%',
                    },
                    {
                        name: '__slot:bot_status',
                        title: 'وضعیت روبات',
                        sortField: 'bot_status',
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
                        PageClass: 'Page',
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
                moreParams: {per_Page: 10, q: '', user_id: '', product_id: '', bot_status: '', status: '', guaranty_id: ''},
                paginationData: null,
                selectedCount: 0,
            };
        },
        props: {
            user: Object,
            data: Object,
        },
        computed: {
            apiUrl: function () {
                return this.$root.siteUrl + 'admin/prices';
            }
        },
        methods: {
            onPaginationData(paginationData) {
                let self = this;

                self.$refs.pagination.setPaginationData(paginationData);
                self.$refs.paginationInfo.setPaginationData(paginationData);
            },
            onChangePage(Page) {
                this.$refs.vuetable.changePage(Page)
            },
            onLoadingData: function () {
                if (this.init)
                    this.loadingAjax = true;

                this.init = true;
            },
            onLoaded: function () {
                this.loadingAjax = false;
            },
            onSelectData: function (isChecked, dataItem) {
                this.selectedCount = this.$refs.vuetable.selectedTo.length;
            },
            doFilter: function () {
                let self = this;

                self.$refs.vuetable.refresh();
            },
            resetFilter: function () {
                let self = this;
                let user_id = self.moreParams.user_id;

                self.$root.resetFilter(this, function () {
                    localStorage.setItem(self.apiUrl,
                        JSON.stringify({user_id: user_id}));
                    self.moreParams.user_id = user_id;
                });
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
            updateAllByBot: function () {
                let self = this;

                self.loadingAjax = true;
                axios['post'](self.$root.siteUrl + 'admin/prices/' + self.moreParams.user_id + '/updateallbybot')
                    .then(function (response) {
                        self.loadingAjax = false;

                        self.$root.toastr.success('با موفقیت بروزرسانی شد.');
                        self.$refs.vuetable.refresh();
                        console.log(response.data);
                    })
                    .catch(function (error) {
                        self.loadingAjax = false;
                        if (error.response) {
                            self.$root.toastr.error('یک خطا رخ داد. دوباره سعی کنید!');
                            console.log(error.response.data);
                        }
                    });
            },
            updateItemByBot: function (data, index) {
                let self = this;

                self.loadingAjax = true;
                axios['put'](self.$root.siteUrl + 'admin/prices/' + data.id + '/updatebybot')
                    .then(function (response) {
                        self.loadingAjax = false;

                        self.$root.toastr.success('با موفقیت بروزرسانی شد.');
                        self.$refs.vuetable.refresh();
                        console.log(response.data);
                    })
                    .catch(function (error) {
                        self.loadingAjax = false;
                        if (error.response) {
                            self.$root.toastr.error('یک خطا رخ داد. دوباره سعی کنید!');
                            console.log(error.response.data);
                        }
                    });
            },
            canUpdateByBot: function (data, index) {
                let self = this;

                if (self.$root.can('update', 'Price')) {
                    if (self.customer.bot) {
                        if (self.customer.bot.status === 'a') {
                            if (data.bot_url) {
                                if (data.bot_status === 'a') {
                                    return data.color !== 'g';
                                }
                            }
                        }
                    }
                }

                return false;
            }
        },
        mounted: function () {
            this.$root.onPageMounted(this);

            let self = this;
            let user_id = self.moreParams.user_id;

            axios['get'](self.$root.siteUrl + 'admin/users/' + user_id)
                .then(function (response) {
                    if (response.data.user.seller) {
                        self.customer = response.data.user;
                        jQuery('#store_name').text(self.customer.seller.store_name);
                    }
                })
                .catch(function (error) {
                    if (error.response) {
                        console.log(error.response.data);
                    }
                });
        },
        created: function () {
            this.$root.onPageCreated(this);
            window.UU = this;
        },
    }
</script>

<style scoped>

</style>