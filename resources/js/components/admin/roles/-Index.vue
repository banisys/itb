<template>
    <div>
        <!-- filter-bar -->
        <div class="filter-bar">
            <div class="form-inline">
                <div class="input-group">
                    <input type="text" v-model="moreParams.q" class="form-control" placeholder="عنوان">
                    <div class="input-group-append">
                        <button class="btn btn-primary" type="button" @click="doFilter">جستجو</button>
                        <button class="btn btn-outline-secondary" type="button" @click="resetFilter">پاک سازی</button>
                    </div>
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
                  detail-row-component="role-detail-row"
                  :append-params="moreParams"
                  :data="paginationData"
                  @vuetable:checkbox-toggled-all="onSelectData"
                  @vuetable:checkbox-toggled="onSelectData"
                  @vuetable:loaded="onLoaded"
                  @vuetable:loading="onLoadingData"
                  @vuetable:pagination-data="onPaginationData">


            <div slot="name" slot-scope="props">
                <slot v-if="[1, 2, 3, 4].indexOf(props.rowData.id) === -1">
                    <a v-if="$root.can('update', 'Role')" href="#" @click.prevent="editItem(props.rowData, props.rowIndex)">
                        {{ props.rowData.name }}
                    </a>
                    <slot v-else>{{ props.rowData.name }}</slot>
                </slot>
                <slot v-else>{{ props.rowData.name }}</slot>
            </div>

            <div slot="active-users" slot-scope="props">
                <slot v-if="props.rowData.id !== 4">
                    <a href="#" class="btn btn-sm btn-success rounded-circle" @click.prevent="showActiveUsers(props.rowData, props.rowIndex)">
                        {{ props.rowData.active_users_count }}
                    </a>
                </slot>
            </div>

            <div slot="block-users" slot-scope="props">
                <slot v-if="props.rowData.id !== 4">
                    <a href="#" class="btn btn-sm btn-danger rounded-circle" @click.prevent="showBlockUsers(props.rowData, props.rowIndex)">
                        {{ props.rowData.block_users_count }}
                    </a>
                </slot>
            </div>

            <div slot="custom-actions" class="custom-actions" slot-scope="props">
                <button v-if="$root.can('view', 'Role')" class="btn btn-sm btn-primary" @click="viewItem(props.rowData, props.rowIndex)">
                    <i class="fa fa-eye"></i></button>
                <slot v-if="[1, 2, 3, 4].indexOf(props.rowData.id) === -1">
                    <button v-if="$root.can('update', 'Role')" class="btn btn-sm btn-primary" @click="editItem(props.rowData, props.rowIndex)">
                        <i class="fa fa-pencil"></i></button>
                    <button v-if="$root.can('delete', 'Role')" class="btn btn-sm btn-danger" @click="destroyItem(props.rowData, props.rowIndex)">
                        <i class="fa fa-trash"></i></button>
                </slot>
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

    import RoleDetailRow from './DetailRow';
    Vue.component('role-detail-row', RoleDetailRow);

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
                        title: 'عنوان',
                        sortField: 'name',
                        titleClass: 'text-left',
                        dataClass: 'text-left nowrap',
                    },
                    {
                        name: '__slot:active-users',
                        title: 'تعداد کاربران فعال',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-center',
                        width: '1%',
                    },
                    {
                        name: '__slot:block-users',
                        title: 'تعداد کاربران محدود شده',
                        titleClass: 'text-left nowrap',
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
                moreParams: {per_page: 10, q: ''},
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
                return this.$root.siteUrl + 'admin/roles';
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
            bDestroy: function (bclear) {
                this.$root.bDestroy(this, bclear);
            },
            showActiveUsers: function (data, index) {
                localStorage.setItem('/admin/users', JSON.stringify({role_id: data.id, active: 1}));
                window.location = '/admin/users';
            },
            showBlockUsers: function (data, index) {
                localStorage.setItem('/admin/users', JSON.stringify({role_id: data.id, active: 0}));
                window.location = '/admin/users';
            },
        },
        mounted: function () {
            this.$root.onPageMounted(this);
        },
        created: function () {
            this.$root.onPageCreated(this);
            //window.OO = this;
        },
    }
</script>

<style scoped>

</style>
