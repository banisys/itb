<template>
    <div>
        <!-- filter-bar -->
        <div class="filter-bar">
            <div class="form-inline">
                <div class="input-group">
                    <input type="text" v-model="moreParams.q" class="form-control" placeholder="نام محصول">
                    <div class="input-group-append">
                        <button class="btn btn-primary" type="button" @click="doFilter">جستجو</button>
                        <button class="btn btn-outline-secondary" type="button" @click="resetFilter">پاک سازی</button>
                    </div>
                </div>
                <div class="input-group">
                    <select v-model="moreParams.status" class="form-control" @change="doFilter">
                        <option value="">همه قیمت ها</option>
                        <option value="p">فعال</option>
                        <option value="u">غیر فعال</option>
                    </select>
                </div>
            </div>
        </div>
        <!-- filter-bar -->

        <!-- list-view -->
        <vuetable ref="vuetable"
                  :api-url="$root.siteUrl + apiUrl"
                  :fields="fields"
                  pagination-path=""
                  :css="css.table"
                  :sort-order="sortOrder"
                  :multi-sort="true"
                  detail-row-component="bank-detail-row"
                  :append-params="moreParams"
                  :data="paginationData"
                  @vuetable:checkbox-toggled-all="onSelectData"
                  @vuetable:checkbox-toggled="onSelectData"
                  @vuetable:loaded="onLoaded"
                  @vuetable:loading="onLoadingData"
                  @vuetable:pagination-data="onPaginationData">

            <div slot="product_name" slot-scope="props">
                <a v-if="props.rowData.product" href="#" @click.prevent="editItem(props.rowData, props.rowIndex)">
                    {{ props.rowData.product.name }}
                </a>
            </div>

            <div slot="publish" slot-scope="props">
                <a v-if="$root.can('status', 'Bank')" href="#"
                   :class="'custom-actions btn btn-sm btn-' + $root.statusesColor[props.rowData.status]"
                   @click.prevent="publish(props.rowData, props.rowIndex)">
                    <i :class="'fa fa-' + $root.statusesIcon[props.rowData.status]"></i>
                </a>
                <span v-else :class="'custom-actions btn btn-sm disabled btn-' + $root.statusesColor[props.rowData.status]">
                    <i :class="'fa fa-' + $root.statusesIcon[props.rowData.status]"></i>
                </span>
            </div>

            <div slot="custom-actions" class="custom-actions" slot-scope="props">
                <button class="btn btn-sm btn-primary" @click="viewItem(props.rowData, props.rowIndex)">
                    <i class="fa fa-eye"></i></button>
                <button class="btn btn-sm btn-primary" @click="editItem(props.rowData, props.rowIndex)">
                    <i class="fa fa-pencil"></i></button>
                <button class="btn btn-sm btn-danger" @click="deleteItem(props.rowData, props.rowIndex)">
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
    import BankDetailRow from './DetailRow';

    Vue.component('bank-detail-row', BankDetailRow);

    export default {
        components: {},
        data: function () {
            let self = this;

            return {
                init: false,
                apiUrl: 'seller/prices',
                loadingAjax: false,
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
                        dataClass: 'text-left nowrap',
                    },
                    {
                        name: 'last_update',
                        title: 'بروزرسانی',
                        sortField: 'updated_at',
                        titleClass: 'text-left',
                        dataClass: 'text-center nowrap',
                        callback: function (val) {
                            val = val.split(' ');
                            return val[0] + ' ' + self.last_update_labels[val[1]];
                        }
                    },
                    {
                        name: 'amount',
                        title: 'قیمت (تومان)',
                        sortField: 'amount',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-center',
                        callback: function (val) {
                            return val.toLocaleString();
                        }
                    },
                    {
                        name: 'clicks',
                        title: 'بازدید',
                        sortField: 'clicks',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-center',
                    },
                    {
                        name: '__slot:publish',
                        title: 'فعال',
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
                moreParams: {per_page: 10, q: '', status: '', category_id: ''},
                paginationData: null,
                selectedCount: 0,
                batchActions: [
                    {
                        name: 'delete',
                        label: 'حذف',
                        callback: self.batchDelete
                    },
                    {
                        name: 'publish',
                        label: 'منتشر',
                        callback: self.batchPublish
                    },
                    {
                        name: 'unpublish',
                        label: 'عدم انتشار',
                        callback: self.batchUnpublish
                    }
                ],
            };
        },
        props: {
            'data': Object,
            'categories': Array,
            'sub-categories': Array,
            'brands': Array,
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

                self.moreParams.q = '';
                self.moreParams.status = '';
                self.$refs.vuetable.refresh();
            },
            viewItem: function (data, index) {
                let self = this;

                self.$refs.vuetable.toggleDetailRow(data.id);
            },
            editItem: function (data, index) {
                let self = this;

                window.location = self.$root.siteUrl + self.apiUrl + '/' + data.id + '/edit';
            },
            deleteItem: function (data, index) {
                let self = this;

                self.$swal({
                    title: 'حذف شود؟ آیا مطمئن هستید؟',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'بله، حذف کن!',
                    cancelButtonText: 'انصراف',
                }).then(function () {
                    axios['delete'](self.apiUrl + '/' + data.id)
                        .then(function (response) {
                            self.$refs.vuetable.refresh();
                            self.$root.toastr.success('با موفقیت حذف شد.');
                        })
                        .catch(function (error) {
                            if (error.response) {
                                self.$root.toastr.error(error.response.data);
                            }
                        });
                });
            },
            publish: function (data, index) {
                let self = this;

                axios['post'](self.apiUrl + '/' + data.id + '/publish',)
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
            batchDelete: function (bclear) {
                let self = this;
                let ids = self.$refs.vuetable.selectedTo;

                self.$dialog.confirm(ids.length + ' آیتم حذف خواهد شد. آیا مطمئن هستید؟',
                    {okText: 'بلی', cancelText: 'خیر'})
                    .then(function () {
                        self.$refs.vuetable.selectedTo = [];
                        self.selectedCount = 0;
                        bclear();

                        axios['post'](self.apiUrl + '/bdelete', {ids: ids})
                            .then(function (response) {
                                self.$refs.vuetable.refresh();

                                if (response.data.success)
                                    self.$root.toastr.success(response.data.success);
                                if (response.data.error)
                                    self.$root.toastr.error(response.data.error);
                            })
                            .catch(function (error) {
                                if (error.response) {
                                    self.$root.toastr.error(error.response.data);
                                }
                            });
                    })
                    .catch(function () {
                        self.$refs.vuetable.selectedTo = [];
                        self.selectedCount = 0;
                        bclear();
                    });
            },
            batchPublish: function (bclear) {
                let self = this;
                let ids = self.$refs.vuetable.selectedTo;

                self.$dialog.confirm(ids.length + ' آیتم منتشر خواهد شد. آیا مطمئن هستید؟',
                    {okText: 'بلی', cancelText: 'خیر'})
                    .then(function () {
                        self.$refs.vuetable.selectedTo = [];
                        self.selectedCount = 0;
                        bclear();

                        axios['post'](self.apiUrl + '/bpublish', {ids: ids})
                            .then(function (response) {
                                self.$refs.vuetable.refresh();

                                if (response.data.success)
                                    self.$root.toastr.success(response.data.success);
                                if (response.data.error)
                                    self.$root.toastr.error(response.data.error);
                            })
                            .catch(function (error) {
                                if (error.response) {
                                    self.$root.toastr.error(error.response.data);
                                }
                            });
                    })
                    .catch(function () {
                        self.$refs.vuetable.selectedTo = [];
                        self.selectedCount = 0;
                        bclear();
                    });
            },
            batchUnpublish: function (bclear) {
                let self = this;
                let ids = self.$refs.vuetable.selectedTo;

                self.$dialog.confirm(ids.length + ' آیتم از انتشار خارج خواهد شد. آیا مطمئن هستید؟',
                    {okText: 'بلی', cancelText: 'خیر'})
                    .then(function () {
                        self.$refs.vuetable.selectedTo = [];
                        self.selectedCount = 0;
                        bclear();

                        axios['post'](self.apiUrl + '/bunpublish', {ids: ids})
                            .then(function (response) {
                                self.$refs.vuetable.refresh();

                                if (response.data.success)
                                    self.$root.toastr.success(response.data.success);
                                if (response.data.error)
                                    self.$root.toastr.error(response.data.error);
                            })
                            .catch(function (error) {
                                if (error.response) {
                                    self.$root.toastr.error(error.response.data);
                                }
                            });
                    })
                    .catch(function () {
                        self.$refs.vuetable.selectedTo = [];
                        self.selectedCount = 0;
                        bclear();
                    });
            },
        },
        mounted: function () {
            let self = this;

            // Sow message
            if (self.message) {
                self.$root.toastr.success(self.message);
            }

            //Init user for using in authorization
            self.$root.user = self.user;

            // Preload data for increase performance
            self.$refs.vuetable.tableData = self.data.data;

            //window.TEST = this;
        },
        created: function () {
            let self = this;

            // read filters data
            let ls = JSON.parse(localStorage.getItem(self.apiUrl));
            if (ls) {
                if (ls.q)
                    self.moreParams.q = ls.q;
            }
        }
    }
</script>

<style scoped>

</style>
