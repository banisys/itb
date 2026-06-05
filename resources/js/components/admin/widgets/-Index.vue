<template>
    <div>
        <!-- filter-bar -->
        <div class="filter-bar">
            <div class="form-inline">
                <div class="input-group">
                    <input type="text" v-model="moreParams.q" class="form-control" placeholder="عنوان، محتوا">
                    <div class="input-group-append">
                        <button class="btn btn-primary" type="button" @click="doFilter">جستجو</button>
                        <button class="btn btn-outline-secondary" type="button" @click="resetFilter">پاک سازی</button>
                    </div>
                </div>
                <div class="input-group">
                    <select v-model="moreParams.status" class="form-control" @change="doFilter">
                        <option value="">فیلتر وضعیت</option>
                        <option value="p">منتشر شده</option>
                        <option value="u">منتشر نشده</option>
                    </select>
                </div>
                <div class="input-group">
                    <select v-model="moreParams.position" class="form-control" @change="doFilter">
                        <option value="">فیلتر موقعیت</option>
                        <option v-for="(position, index) in positions" :value="index">{{ position }}</option>
                    </select>
                </div>
                <div class="input-group">
                    <select v-model="moreParams.type" class="form-control" @change="doFilter">
                        <option value="">فیلتر نوع</option>
                        <option v-for="(type, index) in types" :value="index">{{ type }}</option>
                    </select>
                </div>
                <div class="input-group">
                    <select v-model="moreParams.role_id" class="form-control" @change="doFilter">
                        <option value="">فیلتر گروه کاربری</option>
                        <option v-for="role in roles" :value="role.id">{{ role.name }}</option>
                    </select>
                </div>

                <!-- batch actions -->
                <batch-actions :disabled="!selectedCount" :actions="batchActions"></batch-actions>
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
                  detail-row-component="module-detail-row"
                  :append-params="moreParams"
                  :data="paginationData"
                  @vuetable:checkbox-toggled-all="onSelectData"
                  @vuetable:checkbox-toggled="onSelectData"
                  @vuetable:loaded="onLoaded"
                  @vuetable:loading="onLoadingData"
                  @vuetable:pagination-data="onPaginationData">

            <div slot="title" slot-scope="props">
                <a v-if="$root.can('update', 'Module')" href="#" @click.prevent="editItem(props.rowData, props.rowIndex)">
                    {{ props.rowData.title }}
                </a>
                <slot v-else>{{ props.rowData.title }}</slot>
            </div>

            <div slot="publish" slot-scope="props">
                <a v-if="$root.can('status', 'Module')" href="#"
                   :class="'custom-actions btn btn-sm btn-' + $root.statusesColor[props.rowData.status]"
                   @click.prevent="publishItem(props.rowData, props.rowIndex)">
                    <i :class="'fa fa-' + $root.statusesIcon[props.rowData.status]"></i>
                </a>
                <span v-else :class="'custom-actions btn btn-sm disabled btn-' + $root.statusesColor[props.rowData.status]">
                    <i :class="'fa fa-' + $root.statusesIcon[props.rowData.status]"></i>
                </span>
            </div>

            <div slot="custom-actions" class="custom-actions" slot-scope="props">
                <button v-if="$root.can('view', 'Module')" class="btn btn-sm btn-primary" @click="viewItem(props.rowData, props.rowIndex)">
                    <i class="fa fa-eye"></i></button>
                <button v-if="$root.can('update', 'Module')" class="btn btn-sm btn-primary" @click="editItem(props.rowData, props.rowIndex)">
                    <i class="fa fa-pencil"></i></button>
                <button v-if="$root.can('delete', 'Module')" class="btn btn-sm btn-danger" @click="destroyItem(props.rowData, props.rowIndex)">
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

    import ModuleDetailRow from './DetailRow';
    Vue.component('module-detail-row', ModuleDetailRow);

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
                        name: '__slot:title',
                        title: 'عنوان ماژول',
                        sortField: 'title',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-left',
                    },
                    {
                        name: 'position',
                        title: 'موقعیت',
                        sortField: 'position',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-center',
                    },
                    {
                        name: 'type',
                        title: 'نوع',
                        sortField: 'type',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-center',
                        callback: function (val) {
                            return self.types[val];
                        }
                    },
                    {
                        name: 'ordering',
                        title: 'ترتیب',
                        sortField: 'ordering',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-center',
                    },
                    {
                        name: '__slot:publish',
                        title: 'انتشار',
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
                moreParams: {per_page: 10, q: '', status: '', role_id: '', type: '', position: ''},
                paginationData: null,
                selectedCount: 0,
                batchActions: [
                    {
                        name: 'bDestroy',
                        label: 'حذف',
                        callback: self.bDestroy
                    },
                    {
                        name: 'bPublish',
                        label: 'منتشر',
                        callback: self.bPublish
                    },
                    {
                        name: 'bUnpublish',
                        label: 'عدم انتشار',
                        callback: self.bUnpublish
                    }
                ],
            };
        },
        props: {
            data: Object,
            user: Object,
            roles: Array,
            positions: Object,
            types: Object,
        },
        computed: {
            apiUrl: function () {
                return this.$root.siteUrl + 'admin/modules';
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
            bDestroy: function (bclear) {
                this.$root.bDestroy(this, bclear);
            },
            bPublish: function (bclear) {
                this.$root.bPublish(this, bclear);
            },
            bUnpublish: function (bclear) {
                this.$root.bUnpublish(this, bclear);
            },
        },
        mounted: function () {
            this.$root.onPageMounted(this);
            //window.OO = this;
        },
        created: function () {
            this.$root.onPageCreated(this);
        },
    }
</script>

<style scoped>

</style>
