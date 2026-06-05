<template>
    <div>
        <!-- filter-bar -->
        <div class="filter-bar">
            <div class="form-inline">

                <div class="input-group">
                    <input type="text" v-model="moreParams.q" class="form-control"
                           placeholder="نام فروشگاه، وب سایت، نام مدیر، تلفن، فکس، ایمیل مدیر، آدرس، تلگرام، لینکداین، اینستاگرام"
                           title="نام فروشگاه، وب سایت، نام مدیر، تلفن، فکس، ایمیل مدیر، آدرس، تلگرام، لینکداین، اینستاگرام"
                    >
                    <div class="input-group-append">
                        <button class="btn btn-primary" type="button" @click="doFilter">جستجو</button>
                        <button class="btn btn-outline-secondary" type="button" @click="resetFilter">پاک سازی</button>
                    </div>
                </div>



                <div class="input-group">
                    <select v-model="moreParams.review_status" class="form-control" @change="doFilter">
                        <option value="">فیلتر بررسی</option>
                        <option value="a">تایید شده</option>
                        <option value="p">منتظر بررسی</option>
                        <option value="r">رد شده</option>
                    </select>
                </div>

                <div class="input-group">
                    <select v-model="moreParams.service_status" class="form-control" @change="doFilter">
                        <option value="">فیلتر سرویس</option>
                        <option value="1">فعال</option>
                        <option value="0">غیر فعال</option>
                    </select>
                </div>

                <div class="input-group">
                    <select v-model="moreParams.account_status" class="form-control" @change="doFilter">
                        <option value="">فیلتر اکانت</option>
                        <option value="1">فعال</option>
                        <option value="0">محدود شده</option>
                    </select>
                </div>

                <div class="input-group">
                    <select v-model="moreParams.robot_status" class="form-control" @change="doFilter">
                        <option value="">فیلتر روبات</option>
                        <option value="a">تایید شده</option>
                        <option value="p">منتظر بررسی</option>
                        <option value="r">رد شده</option>
                        <option value="n">ندارد</option>
                    </select>
                </div>

                <div class="input-group">
                    <select v-model="moreParams.state_id" class="form-control" @change="doFilterStates">
                        <option value="">فیلتر استان</option>
                        <option v-for="state in states" :value="state.id">{{ state.name }}</option>
                    </select>
                </div>

                <div class="input-group">
                    <select v-model="moreParams.city_id" class="form-control" @change="doFilterCities">
                        <option value="">فیلتر شهر</option>
                        <option v-for="city in availableCities" :value="city.id">{{ city.name }}</option>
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
                  detail-row-component="user-detail-row"
                  :append-params="moreParams"
                  :data="paginationData"
                  @vuetable:checkbox-toggled-all="onSelectData"
                  @vuetable:checkbox-toggled="onSelectData"
                  @vuetable:loaded="onLoaded"
                  @vuetable:loading="onLoadingData"
                  @vuetable:pagination-data="onPaginationData">

            <div slot="store_name" slot-scope="props">
                <a v-if="$root.can('update', 'Seller')" href="#"
                   @click.prevent="editItem(props.rowData, props.rowIndex)">
                    {{ props.rowData.store_name }}
                </a>
                <slot v-else>{{ props.rowData.store_name }}</slot>
            </div>

            <div slot="created_at" slot-scope="props" :title="props.rowData.created_at_fa.substr(11, 8)">
                {{ props.rowData.created_at_fa.substr(0, 10) }}
            </div>

            <div slot="lastlogin_at" slot-scope="props">
                <span v-if="props.rowData.lastlogin_at_fa" :title="props.rowData.lastlogin_at_fa.substr(11, 8)">
                    {{ props.rowData.lastlogin_at_fa.substr(0, 10) }}
                </span>
                <span v-else>
                    هرگز
                </span>
            </div>

            <div slot="service_start" slot-scope="props">
                <span v-if="props.rowData.user.membership_service && props.rowData.user.membership_service.start_at_fa"
                      :title="props.rowData.user.membership_service.start_at_fa.substr(11, 8)">
                    {{ props.rowData.user.membership_service.start_at_fa.substr(0, 10) }}
                </span>
            </div>

            <div slot="service_end" slot-scope="props">
                <span v-if="props.rowData.user.membership_service && props.rowData.user.membership_service.end_at_fa"
                      :title="props.rowData.user.membership_service.end_at_fa.substr(11, 8)">
                    {{ props.rowData.user.membership_service.end_at_fa.substr(0, 10) }}
                </span>
            </div>

            <div slot="review_status" slot-scope="props">
                <span :class="'custom-actions btn btn-sm btn-' + review_statuses[props.rowData.status]['color']"
                      :title="review_statuses[props.rowData.status]['title']">
                    <i :class="'fa fa-' + review_statuses[props.rowData.status]['icon']"></i>
                </span>
            </div>

            <div slot="service_status" slot-scope="props">
                <span v-if="props.rowData.user.membership_service" :class="'custom-actions btn btn-sm btn-' + service_statuses[props.rowData.user.membership_service.status]['color']"
                      :title="service_statuses[props.rowData.user.membership_service.status]['title']">
                    <i :class="'fa fa-' + service_statuses[props.rowData.user.membership_service.status]['icon']"></i>
                </span>
            </div>

            <div slot="account_status" slot-scope="props">
                <span :class="'custom-actions btn btn-sm btn-' + account_statuses[props.rowData.user.active]['color']"
                      :title="account_statuses[props.rowData.user.active]['title']">
                    <i :class="'fa fa-' + account_statuses[props.rowData.user.active]['icon']"></i>
                </span>
            </div>

            <div slot="robot_status" slot-scope="props">
                <span v-if="props.rowData.user.bot" :class="'custom-actions btn btn-sm btn-' + robot_statuses[props.rowData.user.bot.status]['color']"
                      :title="robot_statuses[props.rowData.user.bot.status]['title']">
                    <i :class="'fa fa-' + robot_statuses[props.rowData.user.bot.status]['icon']"></i>
                </span>
            </div>

            <div slot="prices_count" slot-scope="props">
                {{ props.rowData.pricing_count }} / {{ props.rowData.prices_count }}
            </div>

            <div slot="custom-actions" class="custom-actions" slot-scope="props">
                <button v-if="$root.can('_list', 'Price')" class="btn btn-sm btn-primary" title="قیمت محصولات"
                        @click="viewPrices(props.rowData, props.rowIndex)">
                    <i class="fa fa-cubes"></i></button>
                <button v-if="$root.can('view', 'Seller')" class="btn btn-sm btn-primary"
                        @click="viewItem(props.rowData, props.rowIndex)">
                    <i class="fa fa-eye"></i></button>
                <button v-if="$root.can('update', 'Seller')" class="btn btn-sm btn-primary"
                        @click="editItem(props.rowData, props.rowIndex)">
                    <i class="fa fa-pencil"></i></button>
                <button v-if="$root.can('delete', 'Seller')" class="btn btn-sm btn-danger"
                        @click="destroyItem(props.rowData, props.rowIndex)">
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

    import UserDetailRow from './DetailRow';
    Vue.component('user-detail-row', UserDetailRow);

    export default {
        components: {},
        data: function () {
            let self = this;

            return {
                init: false,
                loadingAjax: false,
                review_statuses: {
                    'a': {color: 'success', title: 'تایید شده', icon: 'check-circle'},
                    'r': {color: 'danger', title: 'رد شده', icon: 'times-circle'},
                    'p': {color: 'warning', title: 'منتظر بررسی', icon: 'clock-o'},
                },
                account_statuses: {
                    '1': {color: 'success', title: 'فعال', icon: 'check-circle'},
                    '0': {color: 'danger', title: 'محدود شده', icon: 'times-circle'},
                },
                robot_statuses: {
                    'a': {color: 'success', title: 'تایید شده', icon: 'check-circle'},
                    'r': {color: 'danger', title: 'رد شده', icon: 'times-circle'},
                    'p': {color: 'warning', title: 'منتظر بررسی', icon: 'clock-o'},
                },
                service_statuses: {
                    '1': {color: 'success', title: 'فعال', icon: 'check-circle'},
                    '0': {color: 'danger', title: 'غیر فعال', icon: 'times-circle'},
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
                        sortField: 'store_name',
                        titleClass: 'text-left',
                        dataClass: 'text-left',
                    },
                    {
                        name: 'user.name',
                        title: 'فروشنده',
                        titleClass: 'text-left',
                        dataClass: 'text-center',
                    },
                    {
                        name: 'manager_name',
                        title: 'مدیر',
                        sortField: 'manager_name',
                        titleClass: 'text-left',
                        dataClass: 'text-center',
                    },
                    {
                        name: '__slot:created_at',
                        title: 'عضویت',
                        titleClass: 'text-left',
                        dataClass: 'text-center nowrap',
                        width: '1%',
                    },
                    {
                        name: '__slot:lastlogin_at',
                        title: 'آخرین ورود',
                        titleClass: 'text-left',
                        dataClass: 'text-center nowrap',
                        width: '1%',
                    },
                    {
                        name: '__slot:service_start',
                        title: 'شروع سرویس',
                        titleClass: 'text-left',
                        dataClass: 'text-center nowrap',
                        width: '1%',
                    },
                    {
                        name: '__slot:service_end',
                        title: 'انقضای سرویس',
                        titleClass: 'text-left',
                        dataClass: 'text-center nowrap',
                        width: '1%',
                    },
                    {
                        name: '__slot:review_status',
                        title: 'بررسی',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-center',
                        width: '1%',
                    },
                    {
                        name: '__slot:service_status',
                        title: 'سرویس',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-center',
                        width: '1%',
                    },
                    {
                        name: '__slot:account_status',
                        title: 'اکانت',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-center',
                        width: '1%',
                    },
                    {
                        name: '__slot:robot_status',
                        title: 'روبات',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-center',
                        width: '1%',
                    },
                    {
                        name: '__slot:prices_count',
                        title: 'تعداد محصولات',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-center en',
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
                moreParams: {
                    per_page: 10, q: '', status: '', city_id: '', state_id: '', review_status: '',
                    service_status: '', account_status: '', robot_status: ''
                },
                paginationData: null,
                selectedCount: 0,
                activeStateId: 0,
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
            states: Array,
            cities: Array,
        },
        computed: {
            apiUrl: function () {
                return this.$root.siteUrl + 'admin/sellers';
            },
            availableCities: function () {
                let self = this;

                if (self.activeStateId === 0)
                    return [];

                return self.cities.filter(function (el) {
                    if (el.state_id === self.activeStateId) return el;
                });
            },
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
            doFilterStates: function (e) {
                this.activeStateId = parseInt(e.target.value);
                this.moreParams.city_id = '';
                this.doFilter();
            },
            doFilterCities: function (e) {
                this.doFilter();
            },
            doFilter: function () {
                let self = this;

                self.$refs.vuetable.refresh();
            },
            resetFilter: function () {
                this.$root.resetFilter(this);
            },
            userActions: function (data, index) {
                localStorage.setItem(this.$root.siteUrl + 'admin/user-actions', JSON.stringify({user_id: data.id}));
                window.location = this.$root.siteUrl + 'admin/user-actions';
            },
            active: function (data, index) {
                let self = this;

                axios['post'](self.apiUrl + '/' + data.id + '/active',)
                    .then(function (response) {
                        self.$refs.vuetable.refresh();
                        self.$root.toastr.success('با موفقیت بروزرسانی شد.');
                    })
                    .catch(function (error) {
                        if (error.response) {
                            self.$root.toastr.error(error.response.data);
                        }
                    });
            },
            viewItem: function (data, index) {
                this.$root.viewItem(this, data, index);
            },
            viewPrices: function (data, index) {
                let key = 'admin/prices';

                localStorage.setItem(this.$root.siteUrl + key,
                    JSON.stringify({user_id: data.user.id}));

                window.location = this.$root.siteUrl + key;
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
            //window.UU = this;
        },
    }
</script>

<style scoped>

</style>
