<template>
    <div>
        <!-- filter-bar -->
        <div class="filter-bar">
            <div class="form-inline">
                <div class="input-group">
                    <input type="text" v-model="moreParams.q" class="form-control" placeholder="نام، ایمیل">
                    <div class="input-group-append">
                        <button class="btn btn-primary" type="button" @click="doFilter">جستجو</button>
                        <button class="btn btn-outline-secondary" type="button" @click="resetFilter">پاک سازی</button>
                    </div>
                </div>
                <div class="input-group">
                    <select v-model="moreParams.role_id" class="form-control" @change="doFilter">
                        <option value="">فیلتر گروه کاربری</option>
                        <option v-for="role in roles" :value="role.id">{{ role.name }}</option>
                    </select>
                </div>
                <div class="input-group">
                    <select v-model="moreParams.active" class="form-control" @change="doFilter">
                        <option value="">فیلتر وضعیت</option>
                        <option value="1">فعال</option>
                        <option value="0">محدود شده</option>
                    </select>
                </div>
                <div class="input-group">
                    <select v-model="moreParams.gender" class="form-control" @change="doFilter">
                        <option value="">فیلتر جنسیت</option>
                        <option value="male">مرد</option>
                        <option value="female">زن</option>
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

            <div slot="name" slot-scope="props">
                <a v-if="$root.can('update', 'User')" href="#" @click.prevent="editItem(props.rowData, props.rowIndex)">
                    {{ props.rowData.name }}
                </a>
                <slot v-else>{{ props.rowData.name }}</slot>
            </div>

            <div slot="lastlogin_at" slot-scope="props">
                <span v-if="props.rowData.lastlogin_at_fa" :title="props.rowData.lastlogin_at_fa.substr(11, 8)">
                    {{ props.rowData.lastlogin_at_fa.substr(0, 10) }}
                </span>
                <span v-else>
                    هرگز
                </span>
            </div>

            <div slot="active" slot-scope="props">
                <span v-if="props.rowData.id !== 1 && props.rowData.id !== user.id">
                    <a v-if="$root.can('status', 'User')" href="#"
                       :class="'custom-actions btn btn-sm btn-' + $root.statusesColor[props.rowData.active]"
                       @click.prevent="active(props.rowData, props.rowIndex)">
                        <i :class="'fa fa-' + $root.statusesIcon[props.rowData.active]"></i>
                    </a>
                    <span v-else :class="'custom-actions btn btn-sm disabled btn-' + $root.statusesColor[props.rowData.active]">
                        <i :class="'fa fa-' + $root.statusesIcon[props.rowData.active]"></i>
                    </span>
                </span>
                <span v-else :class="'custom-actions btn btn-sm disabled btn-' + $root.statusesColor[props.rowData.active]">
                    <i :class="'fa fa-' + $root.statusesIcon[props.rowData.active]"></i>
                </span>
            </div>

            <div slot="custom-actions" class="custom-actions" slot-scope="props">
                <button v-if="$root.can('_list', 'UserAction') && props.rowData.role_id > 4"
                        class="btn btn-sm btn-secondary" @click="userActions(props.rowData, props.rowIndex)">فعالیت</button>
                <button v-if="$root.can('view', 'User')" class="btn btn-sm btn-primary" @click="viewItem(props.rowData, props.rowIndex)">
                    <i class="fa fa-eye"></i></button>
                <button v-if="$root.can('update', 'User')" class="btn btn-sm btn-primary" @click="editItem(props.rowData, props.rowIndex)">
                    <i class="fa fa-pencil"></i></button>
                <span v-if="props.rowData.id !== 1 && props.rowData.id !== user.id">
                    <button v-if="$root.can('delete', 'User')" class="btn btn-sm btn-danger" @click="destroyItem(props.rowData, props.rowIndex)">
                        <i class="fa fa-trash"></i></button>
                </span>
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
        components: {

        },
        data: function () {
            let self = this;

            return {
                init: false,
                loadingAjax: false,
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
                        name: '__slot:name',
                        title: 'نام',
                        sortField: 'name',
                        titleClass: 'text-left',
                        dataClass: 'text-left',
                    },
                    {
                        name: 'email',
                        title: 'ایمیل',
                        sortField: 'email',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-center',
                    },
                    {
                        name: 'city.name',
                        title: 'شهر',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-center',
                    },
                    {
                        name: 'role.name',
                        title: 'گروه کاربری',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-center nowrap',
                        width: '1%',
                    },
                    {
                        name: '__slot:lastlogin_at',
                        title: 'آخرین ورود',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-center nowrap',
                        width: '1%',
                    },
                    {
                        name: '__slot:active',
                        title: 'فعال یا محدود',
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
                moreParams: {per_page: 10, q: '', role_id: '', active: '', gender: '', state_id: '', city_id: ''},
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
            roles: Array,
            user: Object,
            states: Array,
            cities: Array,
        },
        computed: {
            apiUrl: function () {
                return this.$root.siteUrl + 'admin/users';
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