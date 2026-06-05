<template>
    <my-list
            :init-data="initData"
            model="AssignmentProduct"
            :api-url="apiUrl"
            :fields="fields"
            :user="user"
            :append-params="appendParams"
            :default-custom-actions="[]"
            search
            :filters="filters"
            table-class="table-responsive table-hover table-sm"
            detail-row-component="assignment-product-detail-row">


        <template slot="name" slot-scope="props">
            {{ props.rowData.name }}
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

        <template slot="assign" slot-scope="props">
            <select v-if="!props.rowData.admin_id" class="form-control bg-primary text-white" @change.prevent="assign(props.rowData, props.rowIndex)">
                <option value=""></option>
                <option v-for="admin in allAdmins" :value="admin.value">{{ admin.text }}</option>
            </select>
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
                <select class="form-control bg-primary text-white" @change.prevent="bAssign">
                    <option value="">ارجاع به ؟</option>
                    <option v-for="admin in allAdmins" :value="admin.value">{{ admin.text }}</option>
                </select>
            </div>
        </template>

    </my-list>
</template>

<script>
    import Vue from 'vue';

    import AssignmentProductDetailRow from './DetailRow';
    Vue.component('assignment-product-detail-row', AssignmentProductDetailRow);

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
                        name: '__slot:assign',
                        title: 'ارجاع به ؟',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-center',
                        width: '70px',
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
            'all-admins': {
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
                this.$children[0].doFilter();
            },
            doFilterProduct (val) {
                this.appendParams.product_id = val;
                this.$children[0].doFilter();
            },
            bAssign () {
                let self = this;
                let ids = self.$children[0].$refs.vuetable.selectedTo;
                let el = event.target;


                if (ids.length === 0) {
                    self.$swal('خطا!', 'ابتدا، یک یا چند آیتم را انتخاب کنید.', 'error');
                    el.value = '';
                    return false;
                }


                self.$swal({
                    title: ids.length + ' آیتم به ' + '"' + el.options[el.selectedIndex].text + '"' + ' ارجاع خواهد شد. ادامه می دهید؟',
                    icon: 'info',
                    showCancelButton: true,
                    confirmButtonText: 'بله، ادامه می دهم',
                    cancelButtonText: 'انصراف',
                }).then(function (result) {
                    if (result.value) {
                        self.loadingAjax = true;

                        axios['post'](self.apiUrl + '/b-assign', {ids: ids, admin_id: el.value})
                            .then(function (response) {
                                self.loadingAjax = false;
                                el.value = '';
                                self.$children[0].$refs.vuetable.refresh();

                                if (response.data.success) {
                                    self.$root.toastr.success(response.data.success);
                                    self.$children[0].$refs.vuetable.selectedTo = [];
                                    self.selectedCount = 0;
                                }
                                if (response.data.error)
                                    self.$root.toastr.error(response.data.error);
                            })
                            .catch(function (error) {
                                self.loadingAjax = false;
                                el.value = '';

                                if (error.response) {
                                    self.$root.toastr.error(error.response.statusText);
                                }
                            });
                    }
                    else {
                        el.value = '';
                        self.$children[0].$refs.vuetable.selectedTo = [];
                        self.selectedCount = 0;
                    }
                }).catch(function () {
                    self.$children[0].$refs.vuetable.selectedTo = [];
                    self.selectedCount = 0;
                    el.value = '';
                });
            },
            assign (data, index, el) {
                let self = this;

                if (el === undefined) {
                    el = event.target;
                }


                self.loadingAjax = true;
                axios['post'](self.apiUrl + '/' + data.id + '/assign', {admin_id: el.value})
                    .then(function (response) {
                        self.loadingAjax = false;
                        el.value = '';
                        self.refresh();

                        self.$root.toastr.success('ارجاع داده شد.');
                    })
                    .catch(function (error) {
                        self.loadingAjax = false;
                        el.value = '';

                        if (error.response) {
                            self.$root.toastr.error(error.response.statusText);
                        }
                    });
            },
        },
        computed: {
            apiUrl () {
                //window.T = this;
                return this.$root.siteUrl + 'admin/assignment-products';
            },
        },
    }
</script>
