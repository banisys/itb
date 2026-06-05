<template>
    <div>
        <!-- filter-bar -->
        <div class="filter-bar">
            <div class="form-inline">
                <div class="input-group">
                    <input type="text" v-model="moreParams.q" class="form-control" placeholder="نام، عنوان، کلیدواژه، توضیحات">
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
                    <select v-model="moreParams.parent_id" class="form-control" @change="doFilter">
                        <option value="">فیلتر دسته بندی</option>

                        <optgroup v-for="parent in parents" :label="parent.name">
                            <slot v-for="child in parent.children">
                                <option :value="child.id" class="l0">{{ child.name }}</option>
                                <slot v-for="child1 in child.children">
                                    <option :value="child1.id" class="l1">&nbsp;&nbsp;&nbsp;&nbsp;{{ child1.name }}</option>
                                    <slot v-for="child2 in child1.children">
                                        <option :value="child2.id" class="l2">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;{{ child2.name }}</option>

                                    </slot>
                                </slot>
                            </slot>
                        </optgroup>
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
                  detail-row-component="category-detail-row"
                  :append-params="moreParams"
                  :data="paginationData"
                  @vuetable:checkbox-toggled-all="onSelectData"
                  @vuetable:checkbox-toggled="onSelectData"
                  @vuetable:loaded="onLoaded"
                  @vuetable:loading="onLoadingData"
                  @vuetable:pagination-data="onPaginationData">

            <div slot="image" slot-scope="props">
                <img v-if="props.rowData.image_menu" :src="props.rowData.image_menu.url" class="tiny-image" />
            </div>

            <div slot="name" slot-scope="props">
                <a v-if="$root.can('update', 'Category')" href="#" @click.prevent="editItem(props.rowData, props.rowIndex)">
                    {{ props.rowData.name }}
                </a>
                <slot v-else>{{ props.rowData.name }}</slot>
            </div>

            <div slot="children_count" slot-scope="props">
                <a v-if="$root.can('_list', 'Category')" href="#"
                   :class="'custom-actions btn btn-sm btn-secondary'"
                   @click.prevent="viewChildren(props.rowData, props.rowIndex)">
                    {{ props.rowData.children_count }}
                </a>
                <span v-else>
                    {{ props.rowData.children_count }}
                </span>
            </div>

            <div slot="publish" slot-scope="props">
                <a v-if="$root.can('status', 'Category')" href="#"
                   :class="'custom-actions btn btn-sm btn-' + $root.statusesColor[props.rowData.status]"
                   @click.prevent="publishItem(props.rowData, props.rowIndex)">
                    <i :class="'fa fa-' + $root.statusesIcon[props.rowData.status]"></i>
                </a>
                <span v-else :class="'custom-actions btn btn-sm disabled btn-' + $root.statusesColor[props.rowData.status]">
                    <i :class="'fa fa-' + $root.statusesIcon[props.rowData.status]"></i>
                </span>
            </div>

            <div slot="custom-actions" class="custom-actions" slot-scope="props">
                <button v-if="$root.can('view', 'Category')" class="btn btn-sm btn-primary" @click="viewItem(props.rowData, props.rowIndex)">
                    <i class="fa fa-eye"></i></button>
                <button v-if="$root.can('update', 'Category')" class="btn btn-sm btn-primary" @click="editItem(props.rowData, props.rowIndex)">
                    <i class="fa fa-pencil"></i></button>
                <button v-if="$root.can('delete', 'Category')" class="btn btn-sm btn-danger" @click="destroyItem(props.rowData, props.rowIndex)">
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

    import CategoryDetailRow from './DetailRow';
    Vue.component('category-detail-row', CategoryDetailRow);

    export default {
        components: {

        },
        data: function () {
            let self = this;

            return {
                init: false,
                loadingAjax: true,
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
                        name: '__slot:image',
                        title: '',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-center',
                    },
                    {
                        name: '__slot:name',
                        title: 'نام دسته بندی',
                        sortField: 'name',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-left',
                    },
                    {
                        name: 'page_title',
                        title: 'عنوان صفحه',
                        sortField: 'page_title',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-left',
                    },
                    {
                        name: 'ordering',
                        title: 'ترتیب',
                        sortField: 'ordering',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-center',
                        width: '80px',
                    },
                    {
                        name: '__slot:children_count',
                        title: 'تعداد زیر دسته ها',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-center nowrap',
                        sortField: 'children_count',
                        width: '100px',
                    },
                    {
                        name: '__slot:publish',
                        title: 'انتشار',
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
                    {field: 'ordering', sortField: 'ordering', direction: 'asc'}
                ],
                moreParams: {per_page: 10, q: '', parent_id: '', status: ''},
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
            parents: Array,
        },
        computed: {
            apiUrl: function () {
                return this.$root.siteUrl + 'admin/categories';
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
            viewChildren: function (data, index) {
                localStorage.setItem(this.$root.siteUrl + 'admin/categories', JSON.stringify({parent_id: data.id}));
                window.location = this.$root.siteUrl + 'admin/categories';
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
        },
        created: function () {
            this.$root.onPageCreated(this);
        },
    }
</script>

<style scoped>

</style>
