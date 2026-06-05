<template>
    <div>
        <!-- filter-bar -->
        <div class="filter-bar">
            <div class="form-inline">
                <div class="input-group">
                    <input type="text" v-model="moreParams.q" class="form-control" placeholder="نام محصول، عنوان صفحه، کلمات کلیدی، توضیحات متا، توضیحات">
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
                    <select v-model="moreParams.category_id" class="form-control" @change="doFilter">
                        <option value="">فیلتر دسته بندی</option>

                        <optgroup v-for="category in categories" :label="category.name">
                            <slot v-for="child in category.children">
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

                <div class="input-group">
                    <select v-model="moreParams.brand_id" class="form-control" @change="doFilter">
                        <option value="">فیلتر برند</option>
                        <option v-for="brand in brands" :value="brand.id">{{ brand.name }}</option>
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
                  detail-row-component="product-detail-row"
                  :append-params="moreParams"
                  :data="paginationData"
                  @vuetable:checkbox-toggled-all="onSelectData"
                  @vuetable:checkbox-toggled="onSelectData"
                  @vuetable:loaded="onLoaded"
                  @vuetable:loading="onLoadingData"
                  @vuetable:pagination-data="onPaginationData">

            <div slot="image" slot-scope="props">
                <img v-if="props.rowData.image" :src="props.rowData.image.url['icon']" class="icon-image" />
            </div>

            <div slot="name" slot-scope="props">
                <a v-if="$root.can('update', 'Product')" href="#" @click.prevent="editItem(props.rowData, props.rowIndex)">
                    {{ props.rowData.name }}
                </a>
                <slot v-else>{{ props.rowData.name }}</slot>
            </div>

            <div slot="publish" slot-scope="props">
                <a v-if="$root.can('status', 'Product')" href="#"
                   :class="'custom-actions btn btn-sm btn-' + $root.statusesColor[props.rowData.status]"
                   @click.prevent="publishItem(props.rowData, props.rowIndex)">
                    <i :class="'fa fa-' + $root.statusesIcon[props.rowData.status]"></i>
                </a>
                <span v-else :class="'custom-actions btn btn-sm disabled btn-' + $root.statusesColor[props.rowData.status]">
                    <i :class="'fa fa-' + $root.statusesIcon[props.rowData.status]"></i>
                </span>
            </div>

            <div slot="custom-actions" class="custom-actions" slot-scope="props">
                <button v-if="$root.can('view', 'Product')" class="btn btn-sm btn-primary" @click="viewItem(props.rowData, props.rowIndex)">
                    <i class="fa fa-eye"></i></button>
                <button v-if="$root.can('update', 'Product')" class="btn btn-sm btn-primary" @click="editItem(props.rowData, props.rowIndex)">
                    <i class="fa fa-pencil"></i></button>
                <button v-if="$root.can('delete', 'Product')" class="btn btn-sm btn-danger" @click="destroyItem(props.rowData, props.rowIndex)">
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

        <div v-if="loadingAjax" class="loading-ajax">در حال بارگذاری...</div>
    </div>
</template>

<script>
    import Vue from 'vue';

    import ProductDetailRow from './DetailRow';
    Vue.component('product-detail-row', ProductDetailRow);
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
                        name: '__slot:image',
                        title: '',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-center',
                    },
                    {
                        name: '__slot:name',
                        title: 'نام محصول',
                        sortField: 'name',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-left',
                    },
                    {
                        name: 'created_at_fa',
                        title: 'تاریخ ایجاد',
                        sortField: 'created_at',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-center en',
                    },
                    {
                        name: 'clicks',
                        title: 'تعداد بازدید',
                        sortField: 'clicks',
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
                moreParams: {per_page: 10, q: '', status: '', category_id: '', brand_id: ''},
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
            categories: Array,
            brands: Array,
        },
        computed: {
            apiUrl: function () {
                return this.$root.siteUrl + 'admin/products';
            }
        },
        methods: {
            onPaginationData(paginationData) {
                let self = this;

                //self.$refs.pagination.setPaginationData(paginationData);
                //self.$refs.paginationInfo.setPaginationData(paginationData);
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
                this.$root.onLoaded(this);
            },
            onSelectData: function (isChecked, dataItem) {
                this.selectedCount = this.$refs.vuetable.selectedTo.length;
            },
            doFilter: function () {
                this.$root.doFilter(this);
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
        },
        created: function () {
            this.$root.onPageCreated(this);
            //window.products = this;
        },
    }
</script>

<style scoped>

</style>
