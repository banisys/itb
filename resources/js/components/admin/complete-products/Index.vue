<template>
    <my-list
            :init-data="initData"
            model="CompleteProduct"
            :api-url="apiUrl"
            :fields="fields"
            :user="user"
            :append-params="appendParams"
            :default-custom-actions="[]"
            search
            :filters="filters"
            table-class="table-responsive table-hover table-sm"
            detail-row-component="complete-product-detail-row">

        <template slot="name" slot-scope="props">
            <template v-if="props.rowData.product_id && can('update')">
                <a :href="$root.siteUrl + 'admin/products/' + props.rowData.product_id + '/edit'">
                    {{ props.rowData.name }}
                </a>
            </template>
            <template v-else>
                {{ props.rowData.name }}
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
            <template v-if="can('status')">
                <button  class="btn btn-sm btn-success"
                         title="تکمیل شد؟" @click.prevent="completeItem(props.rowData, props.rowIndex)">
                    <i class="fa fa-check-square-o"></i></button>
            </template>
            <button v-if="props.rowData.product_id && can('update')" class="btn btn-sm btn-primary"
                    title="ویرایش و تکمیل کالا" @click.prevent="editProduct(props.rowData, props.rowIndex)">
                <i class="fa fa-pencil"></i></button>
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
        </template>


    </my-list>
</template>

<script>
    import Vue from 'vue';

    import CompleteProductDetailRow from './DetailRow';
    Vue.component('complete-product-detail-row', CompleteProductDetailRow);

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
            editProduct (data, index) {
                window.location = this.$root.siteUrl + 'admin/products/' + data.product_id + '/edit';
            },
            completeItem (data, index) {
                let self = this;

                self.loadingAjax = true;
                axios['post'](self.apiUrl + '/' + data.id + '/complete')
                    .then(function (response) {
                        self.loadingAjax = false;
                        self.refresh();

                        self.$root.toastr.success('تایید شد.');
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
        },
        computed: {
            apiUrl () {
                return this.$root.siteUrl + 'admin/complete-products';
            },
        },
    }
</script>
