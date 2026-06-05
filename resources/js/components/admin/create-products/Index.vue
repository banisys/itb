<template>
    <my-list
            :init-data="initData"
            model="CreateProduct"
            :api-url="apiUrl"
            :fields="fields"
            :user="user"
            :append-params="appendParams"
            :default-custom-actions="[]"
            search
            :filters="filters"
            table-class="table-responsive table-hover table-sm"
            detail-row-component="create-product-detail-row">


        <template slot="name" slot-scope="props">
            <template v-if="props.rowData.product_id && can('update')">
                <a :href="$root.siteUrl + 'admin/products/' + props.rowData.product_id + '/edit'">
                    {{ props.rowData.name }}
                </a>
            </template>
            <template v-else-if="!props.rowData.product_id && can('create')">
                <a href="#" @click.prevent="create(props.rowData, props.rowIndex)">
                    {{ props.rowData.name }}
                </a>
            </template>
            <a :href="props.rowData.url" target="_blank" rel="nofollow noopener noreferrer">
                <i class="fa fa-external-link"></i>
            </a>
        </template>

        <template slot="store_name" slot-scope="props">
            {{ props.rowData.user.seller.store_name }}
            <a v-if="props.rowData.user.seller.link" :href="props.rowData.user.seller.link" target="_blank">
                <i class="fa fa-external-link"></i>
            </a>
        </template>

        <template slot="product_name" slot-scope="props">
            <template v-if="props.rowData.product">
                {{ props.rowData.product.name }}
                <a :href="props.rowData.product.link" target="_blank">
                    <i class="fa fa-external-link"></i>
                </a>
            </template>
        </template>

        <template slot="custom-actions" slot-scope="props">
            <button v-if="props.rowData.product_id" class="btn btn-sm btn-info" title="ارسال به پنل ارجاع" @click.prevent="assignmentItem(props.rowData, props.rowIndex)">
                <i class="fa fa-share-square-o"></i></button>
            <template v-if="props.rowData.product_id && can('update')">
                <button class="btn btn-sm btn-success" title="ویرایش کالا" @click.prevent="edit(props.rowData, props.rowIndex)">
                    <i class="fa fa-pencil"></i></button>
            </template>
            <template v-else-if="!props.rowData.product_id && can('create')">
                <button class="btn btn-sm btn-warning" title="برگشت برای امکان سنجی" @click.prevent="selectItem(props.rowData, props.rowIndex)">
                    <i class="fa fa-share-square-o"></i></button>
                <button class="btn btn-sm btn-primary" title="ساخت کالا" @click.prevent="create(props.rowData, props.rowIndex)">
                    <i class="fa fa-magic"></i></button>
            </template>
        </template>

        <template slot="filters">
            <modal-select-seller
                    placeholder=""
                    button-caption="فیلتر فروشگاه"
                    :user="user"
                    :selected="null"
                    @change="doFilterUser"
            >
            </modal-select-seller>
            <modal-select-product
                    placeholder=""
                    button-caption="فیلتر کالا"
                    :user="user"
                    :selected="null"
                    @change="doFilterProduct"
                    :all-categories="allCategories"
                    :all-subcategories="allSubcategories"
                    :all-brands="allBrands"
            >
            </modal-select-product>

            <div class="mr-1">
                <button class="btn btn-warning" @click.prevent="bSelect">
                    <i class="fa fa-share-square-o"></i>
                    برگشت برای امکان سنجی
                </button>

                <button class="btn btn-info" @click.prevent="bAssignment">
                    <i class="fa fa-share-square-o"></i>
                    ارسال به پنل ارجاع
                </button>
            </div>

        </template>

    </my-list>
</template>

<script>
    import Vue from 'vue';

    import CreateProductDetailRow from './DetailRow';
    Vue.component('create-product-detail-row', CreateProductDetailRow);

    import ModalSelectSeller from "./../sellers/ModalSelectSeller";
    import ModalSelectProduct from "./../products/ModalSelectProduct";

    export default {
        components: {ModalSelectSeller, ModalSelectProduct},
        data () {
            let self = this;

            return {
                selected: null,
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
                        title: 'نام کالای فروشنده',
                        sortField: 'name',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-left',
                    },
                    {
                        name: '__slot:store_name',
                        title: 'فروشگاه',
                        sortField: 'user_id',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-center',
                    },
                    {
                        name: '__slot:product_name',
                        title: 'کالای آی تی بازار',
                        sortField: 'product_id',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-center',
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
                appendParams: {user_id: '', product_id: ''},
                filters: [

                ],
            };
        },
        props: {
            'init-data': {
                type: Object,
            },
            'user': {
                type: Object,
                required: true
            },
            'all-brands': {
                type: Array,
                default() {
                    return [];
                }
            },
            'all-categories': {
                type: Array,
                default() {
                    return [];
                }
            },
            'all-subcategories': {
                type: Array,
                default() {
                    return [];
                }
            },
        },
        methods: {
            refresh () {
                this.$children[0].$refs.vuetable.refresh();
            },
            can (action, model) {
                if (this.$children[0]) {
                    return this.$children[0].can(action, model);
                }

                return false;
            },
            doFilterUser (val) {
                this.appendParams.user_id = val;
                this.$children[0].onFilter();
            },
            doFilterProduct (val) {
                this.appendParams.product_id = val;
                this.$children[0].onFilter();
            },
            create (data, index) {
                let state = {
                    'sellerProduct': {
                        'id': data.id,
                        'url': data.url,
                        'name': data.name,
                    },
                };

                let url = this.apiUrl + '/create';
                localStorage.setItem(url, JSON.stringify(state));
                window.location = url;
            },
            edit (data, index) {
                window.location = this.$root.siteUrl + 'admin/products/' + data.product_id + '/edit';
            },
            bAssignment: function (bclear) {
                let self = this;
                let ids = self.$children[0].$refs.vuetable.selectedTo;
                let found = null;
                let items = [];

                ids.forEach(function (id) {
                    found = self.$children[0].$refs.vuetable.tableData.find(function (el) {
                        if (el.id === id) return el;
                    });

                    if (found) {
                        items.push({id: found.id});
                    }
                });

                if (ids.length === 0) {
                    self.$swal('خطا!', 'ابتدا، یک یا چند کالا را انتخاب کنید.', 'error');
                    return false;
                }

                self.$swal({
                    title: ids.length + ' آیتم برای پنل ارجاع، ارسال خواهد شد. ادامه می دهید؟',
                    icon: 'info',
                    showCancelButton: true,
                    confirmButtonText: 'بله، ادامه می دهم',
                    cancelButtonText: 'انصراف',
                }).then(function (result) {
                    if (result.value) {
                        self.loadingAjax = true;

                        axios['post'](self.apiUrl + '/b-assignment', {items: items})
                            .then(function (response) {
                                self.loadingAjax = false;

                                self.$children[0].$refs.vuetable.refresh();


                                self.$root.toastr.success(response.data.message);
                                self.$children[0].$refs.vuetable.selectedTo = [];
                                self.selectedCount = 0;
                                bclear();
                            })
                            .catch(function (error) {
                                self.loadingAjax = false;

                                if (error.response) {
                                    self.$root.toastr.error(error.response.statusText);
                                }
                            });
                    }
                }).catch(function () {
                    self.$children[0].$refs.vuetable.selectedTo = [];
                    self.selectedCount = 0;
                    bclear();
                });
            },
            bSelect: function (bclear) {
                let self = this;
                let ids = self.$children[0].$refs.vuetable.selectedTo;
                let found = null;
                let items = [];

                ids.forEach(function (id) {
                    found = self.$children[0].$refs.vuetable.tableData.find(function (el) {
                        if (el.id === id) return el;
                    });

                    if (found) {
                        items.push({id: found.id});
                    }
                });

                if (ids.length === 0) {
                    self.$swal('خطا!', 'ابتدا، یک یا چند کالا را انتخاب کنید.', 'error');
                    return false;
                }

                self.$swal({
                    title: ids.length + ' آیتم برای امکان سنجی ارسال خواهد شد. ادامه می دهید؟',
                    icon: 'info',
                    showCancelButton: true,
                    confirmButtonText: 'بله، ادامه می دهم',
                    cancelButtonText: 'انصراف',
                }).then(function (result) {
                    if (result.value) {
                        self.loadingAjax = true;

                        axios['post'](self.$root.siteUrl + 'admin/select-products/b-select', {items: items})
                            .then(function (response) {
                                self.loadingAjax = false;

                                self.$children[0].$refs.vuetable.refresh();

                                if (response.data.success) {
                                    self.$root.toastr.success(response.data.success);
                                    self.$children[0].$refs.vuetable.selectedTo = [];
                                    self.selectedCount = 0;
                                    bclear();
                                }
                                if (response.data.error)
                                    self.$root.toastr.error(response.data.error);
                            })
                            .catch(function (error) {
                                self.loadingAjax = false;

                                if (error.response) {
                                    self.$root.toastr.error(error.response.statusText);
                                }
                            });
                    }
                }).catch(function () {
                    self.$children[0].$refs.vuetable.selectedTo = [];
                    self.selectedCount = 0;
                    bclear();
                });
            },
            assignmentItem (data, index) {
                let self = this;

                self.loadingAjax = true;
                axios['post'](self.apiUrl + '/' + data.id + '/assignment')
                    .then(function (response) {
                        self.loadingAjax = false;
                        self.refresh();


                        self.$root.toastr.success(response.data.message);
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
            selectItem: function (data, index) {
                let self = this;

                self.loadingAjax = true;
                axios['post'](self.$root.siteUrl + 'admin/select-products/' + data.id + '/select')
                    .then(function (response) {
                        self.loadingAjax = false;
                        self.refresh();

                        self.$root.toastr.success('برای امکان سنجی ارسال شد.');
                    })
                    .catch(function (error) {
                        self.loadingAjax = false;

                        if (error.response) {
                            self.$root.toastr.error(error.response.statusText);
                        }
                    });
            },
        },
        computed: {
            apiUrl () {
                return this.$root.siteUrl + 'admin/create-products';
            },
        },
    }
</script>
