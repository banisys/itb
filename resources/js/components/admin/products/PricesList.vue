<template>
    <div>
        <div v-if="$root.loading" class="loading-ajax">در حال دریافت اطلاعات...</div>

        <div v-if="$root.can('delete', 'Price', user)" class="row pt-3">
            <div class="col-xx-4 col-el-4 col-xl-4 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label class="col-sm-4 col-form-label"><strong>قیمت گذاری</strong></label>
                    <div class="col-sm-8">
                        <div class="itb-radio-1">
                            <div>
                                <input id="lock-pricing-1" type="radio" value="1" name="lock_pricing"
                                       v-model="pricing"
                                       @click.prevent="enablePricing"
                                       :disabled="$root.loading">
                                <label for="lock-pricing-1">فعال</label>
                            </div>
                            <div>
                                <input id="lock-pricing-0" type="radio" value="0" name="lock_pricing"
                                       v-model="pricing"
                                       @click.prevent="disablePricing"
                                       :disabled="$root.loading">
                                <label for="lock-pricing-0" class="radio-red">غیرفعال</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <template v-if="pricing === '1'">
            <hr/>
            <my-list
                :init-data="null"
                model="Seller"
                :api-url="apiUrl"
                :fields="fields"
                :user="user"
                :append-params="appendParams"
                :default-custom-actions="[]"
                search
                table-class="table-responsive"
                :load-on-start="false"
                :use-state="false"
                :filters="filters">

                <template slot="store_name" slot-scope="props">
                    {{ props.rowData.user.seller.store_name }}
                    <a v-if="props.rowData.user.seller.link" :href="props.rowData.user.seller.link" target="_blank"><i
                        class="fa fa-external-link"></i></a>
                </template>

                <template slot="website" slot-scope="props">
                    <div v-if="props.rowData.user.seller.website">
                        {{ props.rowData.user.seller.website }}
                        <a :href="props.rowData.user.seller.website" target="_blank" rel="nofollow noopener noreferrer"><i
                            class="fa fa-external-link"></i></a>
                    </div>

                </template>

                <span slot="amount" slot-scope="props">
                {{ props.rowData.amount.toLocaleString() }}
            </span>

                <template slot="custom-actions" slot-scope="props">
                    <button v-if="can('delete', 'Price')" class="btn btn-sm btn-danger" title="حذف قیمت این فروشگاه"
                            @click.prevent="deleteItem(props.rowData, props.rowIndex)">
                        <i class="fa fa-trash"></i></button>
                </template>

                <template slot="filters">
                    <div>
                        <seller-by-id-input @action="addSeller" button pre="افزودن به پنل"
                                            title="برای افزودن کالا به پنل فروشگاه، شناسه فروشگاه را وارد و اینتر کنید!">
                        </seller-by-id-input>
                    </div>
                    <div class="mr-auto">
                        <product-by-id-input @action="transferToProduct" button pre="انتقال قیمت ها به"
                                             color="btn-danger"
                                             title="برای انتقال قیمت هابه کالای دیگر، شناسه کالا را وارد و اینتر کنید!">
                        </product-by-id-input>
                    </div>
                </template>

            </my-list>
        </template>
    </div>
</template>

<script>
import SellerByIdInput from "./../sellers/SellerByIdInput";
import ProductByIdInput from "./ProductByIdInput";

export default {
    name: 'admin-products-prices-list',
    components: {SellerByIdInput, ProductByIdInput},
    data: function () {
        let self = this;

        return {
            loaded: false,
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
                    name: '__slot:store_name',
                    title: 'فروشگاه',
                    titleClass: 'text-left',
                    dataClass: 'text-left',
                },
                {
                    name: '__slot:website',
                    title: 'وب سایت',
                    titleClass: 'text-left',
                    dataClass: 'text-center',
                },
                {
                    name: '__slot:amount',
                    title: 'قیمت (تومان)',
                    sortField: 'amount',
                    titleClass: 'text-left',
                    dataClass: 'text-center nowrap',
                },
                {
                    name: '__slot:custom-actions',
                    title: 'عملیات',
                    titleClass: 'text-left',
                    dataClass: 'text-center nowrap',
                    width: '1%',
                },
                {
                    name: 'user.seller.id',
                    title: 'شناسه',
                    titleClass: 'text-center',
                    dataClass: 'text-center',
                    width: '80px',
                },
            ],
            appendParams: {},
            filters: [],
            pricing: '1',
        };
    },
    props: {
        'user': {
            type: Object,
            required: true
        },
        'product-id': {
            type: Number,
            required: true
        },
        'product': {
            type: Object,
            default() {
                return null;
            }
        }
    },
    computed: {
        apiUrl: function () {
            return this.$root.siteUrl + 'admin/products/' + this.productId + '/prices';
        },
    },
    methods: {
        can: function (action, model) {
            if (this.$children[0]) {
                return this.$children[0].can(action, model);
            }

            return false;
        },
        refresh() {
            if (this.$children[0] && this.$children[0].$refs && this.$children[0].$refs.vuetable) {
                this.$children[0].$refs.vuetable.refresh();
            }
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

                    axios['delete'](self.$root.siteUrl + 'admin/prices/' + data.id)
                        .then(function (response) {
                            self.loadingAjax = false;

                            self.refresh();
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
        transferToProduct(e, product) {
            if (!product) {
                return false;
            }

            let self = this;

            self.loadingAjax = true;
            axios['post'](self.$root.siteUrl + 'admin/products/' + self.productId + '/transfer-prices-to', {product_id: product.id})
                .then(function (response) {
                    self.loadingAjax = false;

                    self.$root.toastr.success(response.data.message);
                    self.refresh();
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
        addSeller(e, seller) {
            if (!seller) {
                return false;
            }

            let self = this;

            self.loadingAjax = true;

            axios['post'](self.$root.siteUrl + 'admin/sellers/' + seller.id + '/add-products', {product_ids: [self.productId]})
                .then(function (response) {
                    self.loadingAjax = false;


                    self.$root.toastr.success(response.data.message);
                    self.$children[0].$refs.vuetable.selectedTo = [];
                    self.selectedCount = 0;
                    self.refresh();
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
        load() {
            if (this.loaded === false) {
                this.refresh();
                this.loaded = true;
            }
        },
        enablePricing() {
            let self = this;

            window.setTimeout(function () {
                self.pricing = "1";

                axios['post'](self.$root.siteUrl + 'admin/products/' + self.productId + '/enable-pricing')
                    .then(function (response) {
                        window.setTimeout(function () {
                            self.refresh();
                        }, 0);
                    })
                    .catch(function (error) {
                        self.$root.fireError(error);
                    });
            }, 0);
        },
        disablePricing() {
            let self = this;

            self.$swal({
                title: 'تمام قیمت های فروشندگان روی این کالا حذف خواهد شد! ادامه می دهید؟',
                icon: 'error',
                showCancelButton: true,
                confirmButtonText: 'بله، غیر فعال کن!',
                cancelButtonText: 'انصراف',
            }).then(function (result) {
                if (result.value) {
                    self.pricing = "0";

                    axios['post'](self.$root.siteUrl + 'admin/products/' + self.productId + '/disable-pricing')
                        .then(function (response) {

                        })
                        .catch(function (error) {
                            self.$root.fireError(error);
                            self.enablePricing();
                        });
                }
            });
        }
    },
    mounted() {
        window.sellerslist = this;

        this.pricing = this.product.lock_pricing == "1" ? "0" : "1";
    }
}
</script>
