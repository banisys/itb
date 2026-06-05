<template>
    <div>
        <!-- filter-bar -->
        <div class="filter-bar">
            <div class="form-inline">
                <div class="input-group">
                    <input type="text" v-model="moreParams.q" class="form-control" placeholder="شناسه مدل">
                    <div class="input-group-append">
                        <button class="btn btn-primary" type="button" @click="doFilter">جستجو</button>
                        <button class="btn btn-outline-secondary" type="button" @click="resetFilter">پاک سازی</button>
                    </div>
                </div>
                <div class="input-group">
                    <select v-model="moreParams.user_id" class="form-control" @change="doFilter">
                        <option value="">فیلتر کاربر</option>
                        <option v-for="user in users" :value="user.id">{{ user.name }}</option>
                    </select>
                </div>
                <div class="input-group">
                    <select v-model="moreParams.action" class="form-control" @change="doFilter">
                        <option value="">فیلتر فعالیت</option>
                        <option value="created">ایجاد</option>
                        <option value="updated">ویرایش</option>
                        <option value="deleted">حذف</option>
                    </select>
                </div>
                <div class="input-group">
                    <select v-model="moreParams.actionable_type" class="form-control" @change="doFilter">
                        <option value="">فیلتر مدل</option>
                        <option v-for="(model, index) in models" :value="index">{{ model }}</option>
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
                  :append-params="moreParams"
                  :data="paginationData"
                  @vuetable:checkbox-toggled-all="onSelectData"
                  @vuetable:checkbox-toggled="onSelectData"
                  @vuetable:loaded="onLoaded"
                  @vuetable:loading="onLoadingData"
                  @vuetable:pagination-data="onPaginationData">

            <div slot="actionable_id" slot-scope="props">
                <a href="#" @click.prevent="findModelObject(props.rowData)">{{ props.rowData.actionable_id }}</a>
            </div>

            <div slot="custom-actions" class="custom-actions" slot-scope="props">
                <button v-if="$root.can('delete', 'UserAction')" class="btn btn-sm btn-danger" @click="destroyItem(props.rowData, props.rowIndex)">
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
                models: {
                    'setting': 'تنظیم',
                    'page': 'صفحه',
                    'module': 'ماژول',
                    'menu': 'منو',
                    'user': 'کاربر',
                    'role': 'گروه کاربری',
                    'product': 'محصول',
                    'category': 'دسته بندی محصول',
                    'brand': 'برند',
                    'guaranty': 'گارانتی',
                    'cfield': 'فیلد اضافه',
                    'tag': 'برچسب',
                    'comment': 'دیدگاه',
                    'message': 'پیغام',
                    'order': 'سفارش',
                    'payment': 'پرداخت',
                    'membershipservice': 'سرویس عضویت',
                    'bannerservice': 'سرویس بنر',
                    'link': 'لینک',
                    'linkcategory': 'دسته بندی لینک',
                    'membership': 'تعرفه عضویت',
                    'banner': 'تعرفه بنر',
                    'bank': 'بانک',
                    'state': 'استان',
                    'city': 'شهر',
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
                        name: 'created_at_fa',
                        title: 'تاریخ',
                        sortField: 'created_at',
                        titleClass: 'text-left',
                        dataClass: 'text-left en',
                    },
                    {
                        name: 'user.name',
                        title: 'نام کاربر',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-center',
                    },
                    {
                        name: 'actionable_type',
                        title: 'مدل',
                        sortField: 'actionable_type',
                        titleClass: 'text-left',
                        dataClass: 'text-center',
                        callback: function (value) {
                            for (let attr in self.models) {
                                if (attr === value)
                                    return self.models[attr];
                            }
                        }
                    },
                    {
                        name: '__slot:actionable_id',
                        title: 'شناسه مدل',
                        sortField: 'actionable_id',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-center',
                        width: '1%',
                    },
                    {
                        name: 'action',
                        title: 'نوع فعالیت',
                        sortField: 'action',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-center',
                        width: '1%',
                        callback: function (value) {
                            switch (value) {
                                case 'created':
                                    return 'ایجاد';
                                case 'updated':
                                    return 'ویرایش';
                                case 'deleted':
                                    return 'حذف';
                            }
                        }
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
                    {field: 'created_at', sortField: 'created_at', direction: 'desc'}
                ],
                moreParams: {per_page: 10, q: '', user_id: '', action: '', actionable_type: ''},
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
            users: Array,
            user: Object,
        },
        computed: {
            apiUrl: function () {
                return this.$root.siteUrl + 'admin/user-actions';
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
            destroyItem: function (data, index) {
                this.$root.destroyItem(this, data, index);
            },
            bDestroy: function (bclear) {
                this.$root.bDestroy(this, bclear);
            },
            findModelObject: function (data) {
                let listname = '';
                switch (data.actionable_type) {
                    case 'setting':
                    case 'page':
                    case 'module':
                    case 'menu':
                    case 'user':
                    case 'role':
                    case 'product':
                    case 'brand':
                    case 'tag':
                    case 'comment':
                    case 'message':
                    case 'order':
                    case 'payment':
                    case 'link':
                    case 'membership':
                    case 'banner':
                    case 'bank':
                    case 'state':
                        listname = data.actionable_type + 's';
                        break;
                    case 'membershipservice':
                        listname = 'membership-services';
                        break;
                    case 'bannerservice':
                        listname = 'banner-services';
                        break;
                    case 'cfield':
                        listname = 'c-fields';
                        break;
                    case 'city':
                        listname = 'cities';
                        break;
                    case 'category':
                        listname = 'categories';
                        break;
                    case 'guaranty':
                        listname = 'guaranties';
                        break;
                    case 'linkcategory':
                        listname = 'link-categories';
                        break;
                }

                localStorage.setItem(this.$root.siteUrl + 'admin/' + listname,
                    JSON.stringify({q: 'id:' + data.actionable_id}));

                window.location = this.$root.siteUrl + 'admin/' + listname;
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