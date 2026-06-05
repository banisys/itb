<template>
    <div :class="listClass">

        <slot name="top"></slot>


        <!-- filter-bar -->
        <div class="filter-bar">
            <div class="form-inline">

                <div v-if="search" class="input-group">
                    <input type="text" :placeholder="searchLabel" :title="searchLabel" v-model="appendParams.q"
                           class="form-control" v-on:keydown.enter.prevent='onSearch' />
                    <div class="input-group-append">
                        <button class="btn btn-info" type="button" @click.prevent="onSearch">جستجو</button>
                        <button class="btn btn-outline-secondary" type="button" @click.prevent="resetFilter">پاک سازی</button>
                    </div>
                </div>

                <template v-for="filter in filters" class="input-group">
                    <template v-if="!filter['hide']">
                        <div class="input-group">
                            <select v-model="appendParams[filter['name']]" class="form-control" @change="onFilter(filter)"
                                    :title="filter['label']"
                                    :disabled="filter['disabled'] === true">
                                <option value="">{{ filter['label'] }}</option>
                                <option v-for="option in filter['options']()" :value="option.value" :class="'text-truncate ' + (option.status !== undefined && !option.status ? 'text-danger' : 'text-dark')"
                                        :title="option.text">{{ option.text}}
                                </option>
                            </select>
                        </div>

                        <template v-if="filter.relations !== undefined">
                            <div v-for="relation in filter.relations" class="input-group">
                                <select v-model="appendParams[relation['name']]" class="form-control" @change="onFilter(relation)"
                                        :title="relation['label']"
                                        :disabled="filter['disabled'] === true">
                                    <option value="">{{ relation['label'] }}</option>
                                    <option v-for="opt in relation['options']()" :value="opt.value" class="text-truncate"
                                            :title="opt.text">{{ opt.text }}
                                    </option>
                                </select>
                            </div>
                        </template>
                    </template>

                    <!--
                    <template v-else>
                        <select class="form-control" @change="onRelatingFilter(filter['name'], $event.target.value)">
                            <option value="">{{ filter['label'] }}</option>
                            <option v-for="option in filter['options']" :value="option.value">{{ option.text }}</option>
                        </select>
                    </template>-->
                </template>

                <div v-if="sortFields.length > 0" class="input-group">
                    <select class="form-control" @change="doSort">
                        <option value="">مرتب سازی بر اساس</option>
                        <option v-for="field in sortFields"
                                :value="field.sortField + '|' + field.direction">{{ field.text }}
                        </option>
                    </select>
                </div>

                <my-batch-actions v-if="batchActions.length > 0" :disabled="!selectedCount"
                                  :actions="batchActions"></my-batch-actions>

                <slot name="filters"></slot>

            </div>
        </div>
        <!-- filter-bar -->


        <!-- params-bar -->
        <div v-if="showParamsBar">
            <template v-for="(value, param) in appendParams">
                <template v-if="value !== ''">
                    <template v-if="['per_page', 'q'].indexOf(param) === -1">
                        <div class="filters-values m-1">
                            <div class="filters-values-h pr-1 pl-1 bg-secondary text-white">{{ getFilterLabel(param) }}</div>
                            <div class="filters-values-b m-1">
                                <div @click.prevent="removeParam(param)" class="btn btn-outline-secondary btn-sm mb-1 btn-block text-left">
                                    <i class="fa fa-close text-dark"></i>
                                    <template v-if="param === 'store_color'">
                                        <span class="btn btn-color float-left color-badge" :style="'margin:4px 5px !important;background-color:#' + getValueLabel(param, value)"></span>
                                    </template>
                                    <template v-else>
                                        {{ getValueLabel(param, value) }}
                                    </template>
                                </div>
                            </div>
                        </div>
                    </template>
                </template>
            </template>
        </div>
        <!-- params-bar -->

        <slot name="bottomFilters"></slot>

        <hr />

        <div v-if="showTopPagination" class="vuetable-pagination-top">
            <vuetable-pagination ref="paginationTop" :css="css.pagination"
                                 @vuetable-pagination:change-page="onChangePage"
            ></vuetable-pagination>


            <vuetable-pagination-info ref="paginationInfoTop"
                                      no-data-template=""
                                      info-template="نمایش {from} تا {to} از {total} آیتم"
                                      info-class="pagination-info"
                                      class="mr-1"
            ></vuetable-pagination-info>

            <div v-if="pageNumber === true && $refs.vuetable && $refs.vuetable.tablePagination" class="page-number">
                صفحه
                <input type="text" v-model="$refs.vuetable.tablePagination.current_page" class="form-control"
                       @keyup.enter="onChangePage"/>
                از
                {{ $refs.vuetable.tablePagination.last_page }}
            </div>

            <div v-if="perPages !== null" class="per-page">
                <select v-model="appendParams.per_page" class="form-control" @change="onPage">
                    <option v-for="opt in perPages" :value="opt">{{ opt }}</option>
                </select>
            </div>


        </div>

        <vuetable ref="vuetable"
                  :load-on-start="loadOnStart"
                  :no-data-template="noDataTemplate"
                  :api-url="apiUrl"
                  :fields="fields"
                  :css="css.table"
                  :http-options="{headers: {'X-Requested-With': 'XMLHttpRequest', Authorization: 'Bearer ' + apiToken}}"
                  :sort-order="sortingOrder"
                  pagination-path=""
                  :multi-sort="false"
                  :tableHeight="tableHeight"
                  :append-params="appendParams"
                  @vuetable:row-clicked="onRowClicked"
                  @vuetable:loaded="onLoaded"
                  @vuetable:loading="onLoadingData"
                  @vuetable:pagination-data="onPaginationData"
                  @vuetable:checkbox-toggled-all="onSelectData"
                  @vuetable:checkbox-toggled="onSelectData"
                  @vuetable:load-error="onLoadError"
                  :row-class="rowClass"
                  :detail-row-component="detailRowComponent"
        >

            <template v-for="(field, fieldIndex) in fields" v-if="isSpecialField(field.name)"
                      :slot="extractArgs(field.name)" slot-scope="props">

                <template v-if="extractArgs(field.name) === 'custom-actions'">
                    <div class="custom-actions">
                        <slot :name="extractArgs(field.name)"
                              :row-data="props.rowData" :row-index="props.rowIndex"
                        ></slot>
                        <template v-for="action in defaultCustomActions">
                            <button v-if="can(action)"
                                    :title="actions[action]['title']"
                                    :class="'btn btn-sm ' + actions[action]['class']"
                                    @click.prevent="actions[action]['callback'](props.rowData, props.rowIndex)">
                                <i :class="'fa ' + actions[action]['icon']"></i></button>
                        </template>
                    </div>
                </template>

                <template v-else>
                    <slot :name="extractArgs(field.name)"
                          :row-data="props.rowData" :row-index="props.rowIndex"
                    ></slot>
                </template>

            </template>


        </vuetable>

        <div v-if="showBottomPagination" class="vuetable-pagination">
            <vuetable-pagination ref="pagination" :css="css.pagination"
                                 @vuetable-pagination:change-page="onChangePage">
            </vuetable-pagination>
            <vuetable-pagination-info ref="paginationInfo"
                                      no-data-template=""
                                      info-template="نمایش {from} تا {to} از {total} آیتم"
                                      info-class="pagination-info"
                                      class="mr-1"
            ></vuetable-pagination-info>


            <div v-if="perPages !== null" class="per-page">
                <select v-model="appendParams.per_page" class="form-control" @change="onPage">
                    <option v-for="opt in perPages" :value="opt">{{ opt }}</option>
                </select>
            </div>

            <div v-if="pageNumber === true && $refs.vuetable && $refs.vuetable.tablePagination" class="page-number">
                صفحه
                <input type="text" v-model="$refs.vuetable.tablePagination.current_page" class="form-control"
                       @keyup.enter="onChangePage"/>
                از
                {{ $refs.vuetable.tablePagination.last_page }}
            </div>

        </div>

        <div v-if="loadingAjax" class="loading-ajax">در حال بارگذاری...</div>
    </div>
</template>

<script>
    import Vue from 'vue';

    import Vuetable from 'vuetable-2/src/components/Vuetable';
    import VuetablePagination from 'vuetable-2/src/components/VuetablePagination';
    import VuetablePaginationInfo from 'vuetable-2/src/components/VuetablePaginationInfo';

    //import VueSweetAlert from 'vue-sweetalert2';

    //Vue.use(VueSweetAlert);
    //
    import MyBatchActions from "./myBatchActions";

    export default {
        name: 'my-list',
        components: {
            Vuetable,
            VuetablePagination,
            VuetablePaginationInfo,
            MyBatchActions,
        },
        data: function () {
            let self = this;

            return {
                silent: false,
                loadingAjax: false,
                selectedCount: 0,
                actions: {
                    'view': {'class': 'btn-dark', 'icon': 'fa-eye', callback: self.viewItem, 'title': 'جزئیات'},
                    'update': {'class': 'btn-success', 'icon': 'fa-pencil', callback: self.editItem, 'title': 'ویرایش'},
                    'delete': {'class': 'btn-danger', 'icon': 'fa-trash', callback: self.deleteItem, 'title': 'حذف'},
                },
                css: {
                    table: {
                        tableClass: 'table table-responsive ' + self.tableClass,
                        ascendingIcon: 'fa fa-sort-asc',
                        descendingIcon: 'fa fa-sort-desc'
                    },
                    pagination: {
                        wrapperClass: 'pagination',
                        activeClass: 'active',
                        disabledClass: 'disabled',
                        pageClass: 'page-link',
                        linkClass: 'page-link',
                        icons: {
                            first: 'fa fa-angle-double-right',
                            prev: 'fa fa-angle-right',
                            next: 'fa fa-angle-left',
                            last: 'fa fa-angle-double-left',
                        },
                    },
                },
                sortingOrder: [
                    {field: 'id', sortField: 'id', direction: 'asc'}
                ],
                //moreParams: {per_page: 20, q: ''},
                //showOptions: true,//
            };
        },
        props: {
            'id': {
                type: String,
                default() {
                    return 'list';
                }
            },
            showParamsBar: {
                type: Boolean,
                default() {
                    return true;
                }
            },
            apiUrl: {
                type: String,
                required: true
            },
            apiToken: {
                type: String,
                default() {
                    return '';
                }
            },
            fields: {
                type: Array,
                required: true
            },
            'no-data-template': {
                type: String,
                default() {
                    return 'هیچ موردی یافت نشد!';
                }
            },
            'sort-order': {
                type: Array,
                default() {
                    return [{field: 'id', sortField: 'id', direction: 'asc'}];
                }
            },
            sortFields: {
                type: Array,
                default() {
                    return [];
                }
            },
            'show-params-bar': {
                type: Boolean,
                default() {
                    return true;
                }
            },
            detailRowComponent: {
                type: String
            },
            appendParams: {
                type: Object,
                default() {
                    return {per_page: 20, q: ''}
                }
            },
            filters: {
                type: Array,
                default() {
                    return [];
                }
            },
            initData: {
                type: Object,
            },
            useState: {
                type: Boolean,
                default() {
                    return true;
                }
            },
            loadOnStart: {
                type: Boolean,
                default() {
                    return false;
                }
            },
            tableHeight: {
                type: String,
                default: null
            },
            rowClass: {
                type: [String, Function],
                default: ''
            },
            tableClass: {
                type: String,
                default: ''
            },
            'list-class': {
                type: String,
                default() {
                    return '';
                }
            },
            'batch-actions': {
                type: Array,
                default() {
                    return [];
                }
            },
            'show-top-pagination': {
                type: Boolean,
                default() {
                    return true;
                }
            },
            'show-bottom-pagination': {
                type: Boolean,
                default() {
                    return true;
                }
            },
            'user': Object,
            'default-custom-actions': {
                type: Array,
                default() {
                    return [];
                }
            },
            'model': String,
            'search': Boolean,
            'search-label': {
                type: String,
                default() {
                    return 'جستجو';
                }
            },
            perPages: {
                type: Array,
                default() {
                    return null;
                }
            },
            'page-number': {
                type: Boolean,
                default() {
                    return true;
                }
            },
            'auto-refresh': {
                type: Boolean,
                default() {
                    return true;
                }
            },
            'hard-refresh-onreset': {
                type: Boolean,
                default() {
                    return true;
                }
            }
        },
        computed: {},
        methods: {
            refresh(callback, silent) {
                if (typeof(silent) === 'boolean') {
                    this.silent = silent;
                }

                //console.log(this.app);
                this.$refs.vuetable.reload();


                if (typeof callback === 'function') {
                    callback();
                }
            },
            extractName(string) {
                return string.split(':')[0].trim();
            },
            isSpecialField(fieldName) {
                return fieldName.slice(0, 2) === '__';
            },
            extractArgs(string) {
                return string.split(':')[1]
            },
            onLoadingData: function () {
                let self = this;

                if (!self.silent) {
                    self.loadingAjax = true;
                    self.$emit('loading');
                }
            },
            onLoaded: function () {
                this.loadingAjax = false;

                // Set last state for using on page refresh
                if (this.useState)
                    this.setState();

                if (this.$root.initTooltips) {
                    this.$root.initTooltips();
                }

                this.silent = false;
                this.$emit('onLoaded');
            },
            onRowClicked: function (data, index) {
                let self = this;
                self.$emit('row-clicked', data, index);
            },
            onPaginationData(paginationData) {
                if (this.showTopPagination === true) {
                    this.$refs.paginationTop.setPaginationData(paginationData);
                    this.$refs.paginationInfoTop.setPaginationData(paginationData);
                }
                if (this.showBottomPagination === true) {
                    this.$refs.pagination.setPaginationData(paginationData);
                    this.$refs.paginationInfo.setPaginationData(paginationData);
                }
            },
            onChangePage(page) {
                let self = this;

                if (page && page.target) {
                    page = page.target.value;
                }

                self.$refs.vuetable.changePage(page);
            },
            can: function (action, model) {
                let self = this;

                if (model === undefined)
                    model = self.model;

                if (!self.user)
                    return false;

                if (!self.user.role.permissions[model])
                    return false;

                if (!self.user.role.permissions[model][action])
                    return false;

                return true;
            },
            resetFilter: function () {
                let self = this;

                for (let attr in self.appendParams) {
                    if (self.appendParams.hasOwnProperty(attr)) {
                        self.appendParams[attr] = '';
                    }
                }

                localStorage.removeItem(self.apiUrl);

                if (self.hardRefreshOnreset) {
                    window.location = window.location;
                } else  {
                    if (self.autoRefresh) {
                        self.$refs.vuetable.refresh();
                    } else {
                        self.$refs.vuetable.setData({});
                    }
                }

                self.$emit('on-reset');
            },
            onSearch() {
                let self = this;

                self.doFilter();
                self.$refs.vuetable.refresh();
            },
            onFilter(filter) {
                let self = this;

                self.doFilter(filter);
                if (self.autoRefresh) {
                    self.$refs.vuetable.refresh();
                } else {
                    self.$refs.vuetable.setData({});
                }

                self.$emit('on-filter', filter);
            },
            onPage() {
                let self = this;

                self.doFilter();
                self.$refs.vuetable.refresh();
            },
            doFilter: function (filter) {
                let self = this;

                if (filter !== undefined && filter.relations !== undefined) {
                    filter.relations.forEach(function (relation) {
                        self.appendParams[relation.name] = '';
                    });

                    self.$emit('onRelatingFilter', filter.name);


                    //window.setTimeout(function () {
                    // self.reRenderFilterOptions();
                    //}, 1000);
                }
            },
            /*onRelatingFilter: function (name, value) {
                this.$emit('onRelatingFilter', name, value);
            },*/
            viewItem: function (data, index) {
                this.$refs.vuetable.toggleDetailRow(data.id);
            },
            editItem: function (data, index) {
                window.location = this.apiUrl + '/' + data.id + '/edit';
            },
            deleteItem: function (data, index) {
                let self = this;

                self.$swal({
                    title: 'حذف شود؟ آیا مطمئن هستید؟',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'بله، حذف کن!',
                    cancelButtonText: 'انصراف',
                }).then(function (result) {
                    if (result.value) {
                        self.loadingAjax = true;

                        axios['delete'](self.apiUrl + '/' + data.id)
                            .then(function (response) {
                                self.loadingAjax = false;

                                self.getState();
                                self.$root.toastr.success('با موفقیت حذف شد.');
                            })
                            .catch(function (error) {
                                self.loadingAjax = false;

                                if (error.response) {
                                    self.$root.toastr.error(error.response.statusText);
                                }
                            });
                    }
                });
            },
            publishItem: function (data, index) {
                let self = this;

                self.loadingAjax = true;
                axios['post'](self.apiUrl + '/' + data.id + '/publish',)
                    .then(function (response) {
                        self.loadingAjax = false;

                        self.getState();
                        self.$root.toastr.success('با موفقیت بروزرسانی شد.');
                    })
                    .catch(function (error) {
                        self.loadingAjax = false;

                        if (error.response) {
                            if (error.response.data && error.response.data.message) {
                                self.$root.toastr.error(error.response.data.message);
                            } else {
                                self.$root.toastr.error(error.response.statusText);
                            }
                        }
                    });
            },
            reRenderFilterOptions: function () {
                //console.log('reRenderFilterOptions');
                //this.showOptions = false;
                //this.showOptions = true;
            },
            setState: function () {
                let self = this;

                let state = {
                    appendParams: self.appendParams,
                    currentPage: self.$refs.vuetable.currentPage,
                    sortOrder: self.$refs.vuetable.sortOrder,
                };

                localStorage.setItem(self.apiUrl, JSON.stringify(state));

                /*console.log('setState');
                console.log(self.apiUrl);
                console.log(state);*/
            },
            getState: function () {
                let self = this;

                let state = JSON.parse(localStorage.getItem(self.apiUrl));

                if (state) {
                    for (let attr in self.appendParams) {
                        if (state.appendParams.hasOwnProperty(attr)) {
                            self.appendParams[attr] = state.appendParams[attr];
                        }
                    }

                    for (let attr in self.sortOrder) {
                        if (state.sortOrder.hasOwnProperty(attr)) {
                            self.sortOrder[attr] = state.sortOrder[attr];
                        }
                    }

                    Vue.nextTick(function () {
                        //self.$refs.vuetable.refresh();

                        self.$refs.vuetable.currentPage = state.currentPage;
                        self.$refs.vuetable.loadData();
                    });
                } else {
                    Vue.nextTick(() => self.$refs.vuetable.refresh());
                }
            },
            doSort: function (e) {
                let self = this;
                let v = e.target.value.split('|');

                self.sortingOrder[0].sortField = v[0];
                self.sortingOrder[0].direction = v[1];

                self.$refs.vuetable.refresh();
            },
            onSelectData: function (isChecked, dataItem) {
                this.selectedCount = this.$refs.vuetable.selectedTo.length;
                this.$emit('onSelectData', isChecked, dataItem);
            },
            getFilterLabel (param) {
                let result = this.filters.find(function (el) {
                    return el.name === param;
                });

                if (result) {
                    return result.label;
                } else {
                    for (let i = 0; i < this.filters.length; i++) {
                        if (this.filters[i].relations) {
                            result = this.filters[i].relations.find(function (el) {
                                return el.name === param;
                            });
                        }
                    }
                }
                if (result) {
                    return result.label;
                }


                let ret = {
                    'user_id': 'کاربر',
                    'product_id': 'کالا',
                    'sb_category_id': 'کتگوری فروشگاه',
                    'store_id': 'فروشگاه',
                };
                return ret[param];
            },
            getValueLabel (param, value) {
                //console.log(param);
                //console.log(value);
                let ret;
                let result = this.filters.find(function (el) {
                    return el.name === param;
                });

                if (result) {
                    ret = result.options().find(function (el) {
                        return el.value === value;
                    });

                    if (ret) {
                        return ret.text;
                    }
                } else {
                    for (let i = 0; i < this.filters.length; i++) {
                        if (this.filters[i].relations) {
                            result = this.filters[i].relations.find(function (el) {
                                return el.name === param;
                            });
                        }
                    }

                    if (result) {
                        ret = result.options().find(function (el) {
                            return el.value === value;
                        });

                        if (ret) {
                            return ret.text;
                        }
                    }
                }

                if (['user_id', 'sb_category_id', 'store_id'].indexOf(param) !== -1) {
                    return 'id: ' + value;
                }

                return value;
            },
            removeParam (param) {
                let self = this;

                self.appendParams[param] = '';

                if (self.autoRefresh) {
                    this.$refs.vuetable.refresh();
                } else {
                    self.$refs.vuetable.setData({});
                }

                self.$emit('on-remove-param', param);
            },
            onLoadError(error) {
                this.$emit('load-error', error);
            },
        },
        mounted: function () {
            let self = this;
            let ls = JSON.parse(localStorage.getItem(self.apiUrl));

            // Preload data for increase performance
            if (self.initData) {
                //console.log('p');
                self.$refs.vuetable.setData(self.initData);
            }

            //window.LIST = this;
        },
        created: function () {
            let self = this;

            if (self.sortOrder)
                self.sortingOrder = self.sortOrder;

            if (self.appendParams) {
                self.appendParams['q'] = self.appendParams['q'] ? self.appendParams['q'] : '';
                self.appendParams['per_page'] = self.appendParams['per_page'] ? self.appendParams['per_page'] : 20;
            }

            // Load last state
            if (self.useState)
                self.getState();

            self.$root.user = self.user;

            self.$root[self.id] = this;

           //window.P = self;
        }
    }
</script>

