<template>
    <my-list
            :init-data="initData"
            model="SellerProduct"
            :api-url="apiUrl"
            :fields="fields"
            :append-params="appendParams"
            :default-custom-actions="['view', 'update']"
            search
            :filters="filters"
            :sort-order="[{field: 'api_sellers_products.id', sortField: 'api_sellers_products.id', direction: 'asc'}]"
            detail-row-component="seller-seller-product-detail-row">

        <template slot="top" slot-scope="props">
            <div v-if="loadingAjax" class="loading-ajax">در حال بارگذاری...</div>
        </template>

        <template slot="name" slot-scope="props">
            <a :href="props.rowData.url" target="_blank">
                {{ props.rowData.name }}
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

        <template slot="status" slot-scope="props">
            <div :title="statuses[props.rowData.status]['title']">
                <span class="">{{ statuses[props.rowData.status]['label'] }}</span>
            </div>
        </template>

        <template slot="extra-actions" slot-scope="props">
            <button v-if="props.rowData.status === 'readed'" class="btn btn-primary" @click.prevent="selectItem(props.rowData, props.rowIndex)">
                <i class="fa fa-share-square-o"></i>
                ارسال جهت امکان سنجی
            </button>
            <button v-if="props.rowData.status === 'connected'" class="btn btn-info" @click.prevent="pricing(props.rowData, props.rowIndex)">
                <i class="fa fa-dollar"></i>
                قیمت گذاری
            </button>
        </template>

        <template slot="custom-actions" slot-scope="props">
            <button class="btn btn-sm btn-primary" title="جزئیات" @click.prevent="viewItem(props.rowData, props.rowIndex)">
                <i class="fa fa-eye"></i></button>
            <button class="btn btn-sm btn-danger" title="حذف" @click.prevent="deleteItem(props.rowData, props.rowIndex)">
                <i class="fa fa-trash"></i></button>

        </template>

        <div slot="filters">
            <button class="btn btn-primary" @click.prevent="bSelect">
                <i class="fa fa-share-square-o"></i>
                ارسال جهت امکان سنجی
            </button>
        </div>

    </my-list>
</template>

<script>
    import Vue from 'vue';

    import sellerSellerProductDetailRow from './DetailRow';
    Vue.component('seller-seller-product-detail-row', sellerSellerProductDetailRow);


    export default {
        components: {},
        data: function () {
            let self = this;

            return {
                statuses: {
                    'readed': {label: 'منتظر ارسال جهت امکان سنجی', title: 'می توانید این کالا را انتخاب و جهت امکان سنجی برای کارشناس ارسال کنید.'},
                    'selected': {label: 'منتظر امکان سنجی', title: 'برای کارشناس ارسال شده و منتظر امکان سنجی است.'},
                    'rejected': {label: 'رد شده', title: 'ادمین، کالا را بررسی و بدلایلی آن را رد کرده. کالای رد شده از چرخه خارج می شود و امکان ارسال مجدد آن نیست.'},
                    'connected': {label: 'منتظر قیمت گذاری', title: 'کالا آماده قیمت گذاری توسط شماست.'},
                    'approved': {label: 'تایید شده', title: 'کالا پذیرفته شده و در لیست ساخت توسط کارشناس قرار گرفته است.'},
                    'published': {label: 'منتظر قیمت گذاری', title: 'کالا آماده قیمت گذاری توسط شماست.'},
                },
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
                        name: '__slot:name',
                        title: 'کالای سایت من',
                        sortField: 'name',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-left',
                    },
                    {
                        name: '__slot:product_name',
                        title: 'کالای آی تی بازار',
                        sortField: 'product_id',
                        titleClass: 'text-center nowrap',
                        dataClass: 'text-center',
                    },
                    {
                        name: '__slot:status',
                        title: 'وضعیت',
                        sortField: 'status',
                        titleClass: 'text-center nowrap',
                        dataClass: 'text-center',
                    },
                    {
                        name: '__slot:extra-actions',
                        title: '',
                        titleClass: 'text-left',
                        dataClass: 'text-center nowrap',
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
                appendParams: {status: ''},
                filters: [
                ],
            };
        },
        props: {
            'init-data': {
                type: Object,
            },
        },
        methods: {
            refresh () {
                this.$children[0].$refs.vuetable.refresh();
            },
            selectItem: function (data, index) {
                let self = this;

                self.loadingAjax = true;
                axios['post'](self.apiUrl + '/' + data.id + '/select')
                    .then(function (response) {
                        self.loadingAjax = false;
                        self.refresh();

                        self.$root.toastr.success('برای کارشناس ارسال شد.');
                    })
                    .catch(function (error) {
                        self.loadingAjax = false;

                        if (error.response) {
                            self.$root.toastr.error(error.response.statusText);
                        }
                    });
            },
            viewItem: function (data, index) {
                return this.$children[0].viewItem(data, index);
            },
            deleteItem: function (data, index) {
                return this.$children[0].deleteItem(data, index);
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

                        axios['post'](self.apiUrl + '/b-select', {items: items})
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
            }
        },
        computed: {
            apiUrl: function () {
                return this.$root.siteUrl + 'seller/seller-products';
            },
        },
        mounted: function () {
            //window.SP = this;
        }
    }
</script>
