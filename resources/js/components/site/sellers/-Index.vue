<template>
    <div>
        <!-- filter-bar -->
        <div class="filter-bar">
            <div class="form-inline">

                <div class="input-group">
                    <input type="text" v-model="moreParams.q" class="form-control" placeholder="نام، نام مدیر، تلفن، آدرس و ...">
                    <div class="input-group-append">
                        <button class="btn btn-primary" type="button" @click="doFilter">جستجو</button>
                        <button class="btn btn-outline-secondary" type="button" @click="resetFilter">پاک سازی</button>
                    </div>
                </div>

                <div class="input-group">
                    <select v-model="moreParams.state_id" class="form-control" @change="doFilterStates">
                        <option value="">همه استان ها</option>
                        <option v-for="state in states" :value="state.id">{{ state.name }}</option>
                    </select>
                </div>

                <div class="input-group">
                    <select v-model="moreParams.city_id" class="form-control" @change="doFilterCities">
                        <option value="">همه شهرها</option>
                        <option v-for="city in availableCities" :value="city.id">{{ city.name }}</option>
                    </select>
                </div>

                <!--<div v-model="sortField" class="input-group">
                    <select class="form-control" @change="doSort">
                        <option value="">مرتب سازی بر اساس:</option>
                        <option value="store_name">حروف الفبا</option>
                    </select>
                </div>-->

            </div>
        </div>
        <!-- filter-bar -->

        <!-- list-view -->
        <vuetable v-if="showList"
                  ref="vuetable"
                  :api-url="apiUrl"
                  pagination-path=""
                  :append-params="moreParams"
                  :data="paginationData"
                  :sort-order="sortOrder"
                  :fields="fields"
                  @vuetable:loaded="onLoaded"
                  @vuetable:loading="onLoadingData"
                  @vuetable:pagination-data="onPaginationData">

            <div slot="div" slot-scope="props">
                <div class="card">
                    <div class="card-header"><h5><a :href="props.rowData.link">{{ props.rowData.store_name }}</a></h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-xl-3 col-lg-3 col-md-12 col-sm-12 col-12">LOGO</div>
                            <div class="col-xl-9 col-lg-9 col-md-12 col-sm-12 col-12">
                                <div class="row">
                                    <label class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12"><i
                                            class="fa fa-fw fa-user"></i>
                                        نام مدیر:</label>
                                    <div class="col-xl-8 col-lg-8 col-md-8 col-sm-12 col-12">
                                        {{ props.rowData.manager_name }}
                                    </div>
                                    <label class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12"><i
                                            class="fa fa-fw fa-envelope"></i>
                                        ایمیل مدیر:</label>
                                    <div class="col-xl-8 col-lg-8 col-md-8 col-sm-12 col-12">
                                        <slot v-if="props.rowData.manager_email === '!'">
                                            <a title="برای رویت آدرس ایمیل ابتدا وارد حساب کاربری خود شوید" :href="$root.siteUrl + 'login'">******</a>
                                        </slot>
                                        <slot v-else>
                                            {{ props.rowData.manager_email }}
                                        </slot>
                                    </div>
                                    <label class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12"><i
                                            class="fa fa-fw fa-user"></i>
                                        نام مسئول:</label>
                                    <div class="col-xl-8 col-lg-8 col-md-8 col-sm-12 col-12">
                                        {{ props.rowData.operator_name }}
                                    </div>
                                    <label class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12"><i
                                            class="fa fa-fw fa-envelope"></i>
                                        ایمیل مسئول:</label>
                                    <div class="col-xl-8 col-lg-8 col-md-8 col-sm-12 col-12">
                                        <slot v-if="props.rowData.operator_email === '!'">
                                            <a title="برای رویت آدرس ایمیل ابتدا وارد حساب کاربری خود شوید" :href="$root.siteUrl + 'login'">******</a>
                                        </slot>
                                        <slot v-else>
                                            {{ props.rowData.operator_email }}
                                        </slot>
                                    </div>
                                    <label class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12"><i
                                            class="fa fa-fw fa-globe"></i>
                                        آدرس سایت:</label>
                                    <div class="col-xl-8 col-lg-8 col-md-8 col-sm-12 col-12">
                                        {{ props.rowData.website }}
                                    </div>
                                    <label class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12"><i
                                            class="fa fa-fw fa-map-marker"></i>
                                        آدرس پستی:</label>
                                    <div class="col-xl-8 col-lg-8 col-md-8 col-sm-12 col-12">
                                        {{ props.rowData.user.city.state.name }}،
                                        {{ props.rowData.user.city.name }}،
                                        {{ props.rowData.address }}
                                    </div>
                                    <label class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12"><i
                                            class="fa fa-fw fa-phone"></i>
                                        شماره تلفن:</label>
                                    <div class="col-xl-8 col-lg-8 col-md-8 col-sm-12 col-12">
                                        {{ props.rowData.tel }}
                                    </div>
                                    <label class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12"><i
                                            class="fa fa-fw fa-fax"></i>
                                        فکس:</label>
                                    <div class="col-xl-8 col-lg-8 col-md-8 col-sm-12 col-12">
                                        {{ props.rowData.fax }}
                                    </div>
                                    <label class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12"><i
                                            class="fa fa-fw fa-mobile"></i>
                                        شماره موبایل:</label>
                                    <div class="col-xl-8 col-lg-8 col-md-8 col-sm-12 col-12">
                                        {{ props.rowData.user.mobile }}
                                    </div>
                                    <label class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12"><i
                                            class="fa fa-fw fa-comment"></i>
                                        شرح فعالیت:</label>
                                    <div class="col-xl-8 col-lg-8 col-md-8 col-sm-12 col-12">
                                        {{ props.rowData.activity_description }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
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
    export default {
        components: {
            'select-list': require('./../../../components/mySelect'),
            'vuetable': require('./../../../components/vuetable-2/myVuetable'),
            'vuetablePagination': require('./../../../components/vuetable-2/myVuetablePagination'),
            'vuetablePaginationInfo': require('./../../../components/vuetable-2/myVuetablePaginationInfo'),
        },
        data: function () {
            let self = this;

            return {
                showList: false,
                moreParams: {per_page: 10, q: '', state_id: '', city_id: ''},
                loadingAjax: false,
                paginationData: null,
                fields: [
                    {
                        name: '__slot:div',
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
                activeStateId: 0,
                sortOrder: [
                    {sortField: 'store_name', direction: 'asc'}
                ],
                sortField: 'store_name',
            };
        },
        watch: {
            sortField: function () {
                this.sortOrder.sortField = this.sortField;
            }
        },
        computed: {
            apiUrl: function () {
                return this.$root.siteUrl + '_16.aspx';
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
        props: {
            states: Array,
            cities: Array,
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
                let self = this;

                if (self.showList)
                    self.loadingAjax = true;
            },
            onLoaded: function () {
                let self = this;

                self.loadingAjax = false;
            },
            doSort: function (e) {
                this.doFilter();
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

                localStorage.setItem(self.apiUrl,
                    JSON.stringify({q: self.moreParams.q, state_id: self.moreParams.state_id, city_id: self.moreParams.city_id}));

                self.showList = true;
                jQuery('#statesList').hide();

                if (self.$refs.vuetable)
                    self.$refs.vuetable.refresh();
            },
            resetFilter: function () {
                let self = this;

                self.moreParams.q = '';
                self.moreParams.state_id = '';
                self.moreParams.city_id = '';

                localStorage.removeItem(self.apiUrl);
                window.location = self.apiUrl;
            },
        },
        created: function () {
            let self = this;

            // read filters data
            let ls = JSON.parse(localStorage.getItem(self.apiUrl));
            if (ls) {
                if (ls.q)
                    self.moreParams.q = ls.q;
                if (ls.state_id) {
                    self.moreParams.state_id = parseInt(ls.state_id);
                    self.activeStateId = self.moreParams.state_id;
                }
                if (ls.city_id)
                    self.moreParams.city_id = parseInt(ls.city_id);

                if (ls.q || ls.state_id || ls.city_id)
                    self.doFilter();
            }

        }
    }
</script>

<style type="text/css">
    .table.vuetable thead th {
        display: none !important;
    }

    .table.vuetable td {
        border: none !important;
    }

</style>
