<template>
    <div class="card bg-light detail-row">
        <div class="card-body shadow-lg">
            <div v-if="loadingAjax" class="loading-ajax">در حال بارگذاری...</div>

            <!--
            <div class="custom-control custom-checkbox" v-for="(query, index) in queries">
                <input type="checkbox" name="query[]" :id="'query' + '-' + index"
                       class="custom-control-input" :value="query" :checked="index < 2 ? 'checked' : ''"/>
                <label :for="'query' + '-' + index" class="custom-control-label">{{ query }}</label>
            </div>
            -->

            <template>
                <!-- list -->
                <my-list
                    search
                    id="admin-possibility-products-duplicates-list"
                    :api-url="apiUrl"
                    :fields="fields"
                    :filters="filters"
                    :default-custom-actions="[]"
                    @onLoaded="onLoaded"
                    @on-reset="onReset"
                    @on-filter="onFilter"
                    @on-remove-param="onRemoveParam"
                    :use-state="false"
                    :load-on-start="false"
                    :append-params="appendParams"
                    :auto-refresh="false"
                    :hard-refresh-onreset="false"
                    table-class="table-responsive table-sm">

                    <template slot="top">
                        <template v-for="(query, index) in queries">
                            <button :class="['btn mr-1 mb-1', query['active'] ? 'btn-primary' : 'btn-secondary']"
                                    @click.prevent="setActive(query)">
                                {{ query['string'] }}
                            </button>
                        </template>
                    </template>

                    <template slot="bottomFilters">
                        <hr/>
                        <div class="alert alert-info row">
                            <div class="col-9">
                                <template v-if="total > 0">
                                    {{ total }} آیتم مشابه یافت شد. بررسی کنید که این کالا شبیه کدام یک از موارد زیر است. همچنین می توانید شناسه
                                    کالا را
                                    بصورت دستی در کادر روبرو وارد و اینتر کنید.
                                </template>
                                <template v-else>
                                    در صورتی که شناسه کالای مشابه را می دانید، بصورت دستی در کادر روبرو وارد و اینتر کنید.
                                </template>
                            </div>
                            <div class="col-3">
                                <product-by-id-input @action="connectByProduct" button pre="اتصال به" color="btn-primary">
                                </product-by-id-input>
                            </div>
                        </div>
                    </template>


                    <template slot="name" slot-scope="props">
                        <span :class="matchField('r_name', props.rowData) === true ? 'bg-warning' : ''">
                            {{ props.rowData.name }}
                        </span>
                        <a :href="props.rowData.link" target="_blank"><i class="fa fa-external-link"></i></a>
                    </template>

                    <template slot="title" slot-scope="props">
                        <span :class="matchField('r_title', props.rowData) === true ? 'bg-warning' : ''">
                            {{ props.rowData.title }}
                        </span>
                    </template>

                    <template slot="custom-actions" class="custom-actions" slot-scope="props">
                        <button class="btn btn-sm btn-primary" @click.prevent="connect(props.rowData)">
                            <i class="fa fa-link"></i> متصل شود
                        </button>
                    </template>

                </my-list>
                <!-- list -->

                <div>
                    <hr/>
                    <button class="btn btn-success float-left" @click.prevent="approve" :disabled="!loaded">تایید می شود که این کالا در سایت وجود
                        ندارد.
                    </button>
                    <select :disabled="!loaded" class="form-control bg-danger text-white float-right" @change.prevent="reject"
                            style="max-width:200px;display:inline-block;">
                        <option value="">به دلیل ... رد شود.</option>
                        <option value="undependent">کالای نامربوط</option>
                        <option value="notexist">ناموجود در سایت فروشنده</option>
                        <option value="httperror">خطا در سایت فروشنده</option>
                        <option value="other">دلایل دیگر</option>
                    </select>
                </div>
            </template>
        </div>
    </div>
</template>

<script>
    import ProductByIdInput from "../products/ProductByIdInput.vue";

    export default {
        name: 'possibility-product-detail-row',
        components: {ProductByIdInput},
        data() {
            let self = this;

            return {
                maxQueryCount: 8,
                queries: [],
                loadingAjax: false,
                total: 0,
                loaded: false,
                fields: [
                    {
                        name: '__sequence',
                        title: 'ردیف',
                        titleClass: 'text-center nowrap',
                        dataClass: 'text-center',
                        width: '1%',
                    },
                    {
                        name: '__slot:name',
                        title: 'نام کالا',
                        sortField: 'name',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-left',
                    },
                    {
                        name: '__slot:title',
                        title: 'عنوان کالا',
                        sortField: 'title',
                        titleClass: 'text-center nowrap',
                        dataClass: 'text-center',
                    },
                    {
                        name: '__slot:custom-actions',
                        title: 'عملیات',
                        titleClass: 'text-center nowrap',
                        dataClass: 'text-center nowrap',
                        width: '1%',
                    },
                    {
                        name: 'id',
                        title: 'شناسه',
                        sortField: 'id',
                        titleClass: 'text-center nowrap',
                        dataClass: 'text-center',
                        width: '80px',
                    },
                ],
                appendParams: {parent_category_id: '', category_id: '', brand_id: '',},
                allCategories: [],
                allSubcategories: [],
                allBrands: [],
                filters: [
                    {
                        name: 'parent_category_id',
                        label: 'دسته',
                        options: function () {
                            return self.allCategories;
                        },
                        relations: [
                            {
                                name: 'category_id',
                                label: 'زیردسته ها',
                                options: function () {
                                    return self.allSubcategories.filter(function (el) {
                                        if (el.parent_id === self.appendParams['parent_category_id']) return el;
                                    });
                                }
                            },
                            {
                                name: 'brand_id',
                                label: 'برند',
                                options: function () {
                                    let category_id = self.appendParams['category_id'];
                                    if (!category_id)
                                        category_id = self.appendParams['parent_category_id'];

                                    return self.allBrands.filter(function (el) {
                                        if (el.category_id === category_id) return el;
                                    });
                                }
                            }
                        ],
                    },
                ]
            };
        },
        props: {
            'row-data': {
                type: Object,
                required: true
            },
            'row-index': {
                type: Number
            }
        },
        watch: {
            queries() {
                let self = this;

                let q = '';
                self.queries.forEach(function (el) {
                    if (el.active) {
                        q = q + ' ' + el.string;
                    }
                });

                self.$children[0].$refs.vuetable.appendParams.q = q;
            }
        },
        computed: {
            apiUrl() {
                return this.$root.siteUrl + 'admin/possibility-products/' + this.rowData.id + '/check-duplicates';
            },
        },
        methods: {
            onReset() {
                this.queries = this.loadQueries();
                this.loaded = false;
            },
            onFilter() {
                console.log('onFilter');
                this.loaded = false;
            },
            onRemoveParam(param) {
                this.loaded = false;
            },
            loadQueries() {
                let self = this;

                if (this.rowData) {
                    let n = this.rowData.name.replaceArray(['.', '/', '&', '+', '-'], [' ', ' ', ' ', ' ', ' ']);

                    n = n.split(' ');

                    let result = [];
                    n.forEach(function (el, index) {
                        result.push({
                            'string': el,
                            'active': index < self.maxQueryCount ? 1 : 0,
                        });
                    });

                    return result;
                }

                return [];
            },
            setActive(query) {
                let self = this;
                let temp = self.queries;
                self.queries = [];

                query.active = !query.active;

                let cnt = 0;
                temp.forEach(function (el) {
                    if (el.active) {
                        cnt++;
                    }
                });

                let i = 0;
                if (cnt > self.maxQueryCount) {
                    temp.forEach(function (el) {
                        if (el.active && i < (cnt - self.maxQueryCount)) {
                            el.active = 0;
                            i++;
                        }
                    });
                }

                self.queries = temp;
            },
            onLoaded() {
                let self = this;
                self.loaded = true;

                if (self.$children[0] && self.$children[0].$refs && self.$children[0].$refs.pagination
                    && self.$children[0].$refs.pagination.tablePagination) {
                    self.total = self.$children[0].$refs.pagination.tablePagination.total;
                }
            },
            connectByProduct(e, product) {
                if (!product) {
                    return;
                }

                this.connect(product);
            },
            connect(product) {
                let self = this;
                let product_id = product.id;
                let sellerProduct_id = self.rowData.id;


                self.loadingAjax = true;
                axios['post'](self.$root.siteUrl + 'admin/possibility-products/' + sellerProduct_id + '/connect', {product_id: product_id})
                    .then(function (response) {
                        self.loadingAjax = false;

                        self.$root['admin-possibility-products-list'].$refs.vuetable.toggleDetailRow(sellerProduct_id);
                        self.$root['admin-possibility-products-list'].$refs.vuetable.refresh();

                        self.$root.toastr.success('متصل شد.');
                    })
                    .catch(function (error) {
                        self.loadingAjax = false;

                        if (error.response) {
                            self.$root.toastr.error(error.response.statusText);
                        }
                    });
            },
            matchField(field, data) {
                /*//console.log(field);
                //console.log(data);

                let self = this;
                let i, j;

                for (i = 0; i < 1; i++) {
                    for (j = 0; j < 255; j++) {
                        if (data[field + '_' + i + '_' + j] !== undefined && data[field + '_' + i + '_' + j] > 0) {
                            return true;
                        }
                    }
                }*/

                return false;
            },
            reject(e) {
                let self = this;
                let data = self.rowData;
                let admin_note = e.target.value;

                self.loadingAjax = true;
                axios['post'](self.$root.siteUrl + 'admin/possibility-products/' + data.id + '/reject', {admin_note: admin_note})
                    .then(function (response) {
                        self.loadingAjax = false;

                        if (response && response.data && response.data.message) {
                            self.$root.toastr.success(response.data.message);
                        }

                        self.$root['admin-possibility-products-list'].$refs.vuetable.toggleDetailRow(data.id);
                        self.$root['admin-possibility-products-list'].$refs.vuetable.refresh();
                    })
                    .catch(function (error) {
                        self.loadingAjax = false;

                        if (error.response) {
                            self.$root.toastr.error(error.response.statusText);
                        }
                    });
            },
            approve() {
                let self = this;
                let data = self.rowData;


                self.loadingAjax = true;
                axios['post'](self.$root.siteUrl + 'admin/possibility-products/' + data.id + '/approve')
                    .then(function (response) {
                        self.loadingAjax = false;

                        if (response && response.data && response.data.message) {
                            self.$root.toastr.success(response.data.message);
                        }

                        self.$root['admin-possibility-products-list'].$refs.vuetable.toggleDetailRow(data.id);
                        self.$root['admin-possibility-products-list'].$refs.vuetable.refresh();
                    })
                    .catch(function (error) {
                        self.loadingAjax = false;

                        if (error.response) {
                            self.$root.toastr.error(error.response.statusText);
                        }
                    });
            },
        },
        mounted() {
            let self = this;
            self.queries = self.loadQueries();

            self.allCategories = self.$parent.$parent.$parent.allCategories;
            self.allSubcategories = self.$parent.$parent.$parent.allSubcategories;
            self.allBrands = self.$parent.$parent.$parent.allBrands;

            //window.T1 = this;
        },
    }
</script>
