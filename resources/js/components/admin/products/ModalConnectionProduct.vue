<template>
    <div class="modal fade" id="connectionProductModal" tabindex="-1" role="dialog"
         aria-labelledby="connectionProductModalLabel"
         aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="connectionProductModalLabel">
                        <template v-if="sellerProduct">
                            {{ sellerProduct.name }}
                            <a :href="sellerProduct.url" target="_blank" rel="nofollow noopener noreferrer">
                                <i class="fa fa-external-link"></i>
                            </a>
                        </template>
                    </h5>

                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <!-- list-view -->
                    <my-list
                            :use-state="false"
                            :load-on-start="false"
                            :user="user"
                            :init-data="initData"
                            model="Product"
                            :api-url="apiUrl"
                            :fields="fields"
                            :append-params="appendParams"
                            :default-custom-actions="[]"
                            search
                            :filters="filters"
                            detail-row-component="modal-product-detail-row"
                    >

                        <template slot="image" slot-scope="props">
                            <img v-if="props.rowData.image" :src="props.rowData.image.url['icon']"
                                 class="icon-image"/>
                        </template>

                        <template slot="name" slot-scope="props">
                            <a :href="props.rowData.link" target="_blank">
                                {{ props.rowData.name }}
                                <i class="fa fa-external-link"></i>
                            </a>
                        </template>

                        <template slot="price_id" slot-scope="props">
                            <template v-if="props.rowData.price_id">
                                دارد
                            </template>
                        </template>


                        <template slot="custom-actions" class="custom-actions" slot-scope="props">
                            <button class="btn btn-sm btn-primary" data-dismiss="modal"
                                    @click.prevent="connectItem(props.rowData, props.rowIndex)">
                                <i class="fa fa-exchange"></i> متصل شود؟
                            </button>
                        </template>


                        <template slot="top">
                            <div class="form-inline">
                                <div class="custom-control custom-checkbox" v-for="(query, index) in queries">
                                    <input type="checkbox" name="query[]" :id="'query' + '-' + index"
                                           class="custom-control-input" :value="query" :checked="index < 2 ? 'checked' : ''" />
                                    <label :for="'query' + '-' + index" class="custom-control-label">{{ query }}</label>
                                </div>
                            </div>
                            <hr />
                            <button class="btn btn-primary" @click.prevent="autoSuggest">
                                <i class="fa fa-superpowers"></i>
                                جستجوی هوشمند
                            </button>
                            <hr />
                        </template>
                    </my-list>
                    <!-- list-view -->
                </div>
                <div class="modal-footer">
                    <div class="">
                        <select class="form-control bg-danger text-white" @change.prevent="reject">
                            <option value="">به دلیل ... رد شود؟</option>
                            <option value="undependent">کالای نامربوط</option>
                            <option value="other">دلایل دیگر</option>
                        </select>
                    </div>

                    <button class="btn btn-info" @click.prevent="approve" data-dismiss="modal">
                        <i class="fa fa-check-circle-o"></i>
                        تایید شود؟
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
    export default {
        components: {},
        data () {
            let self = this;

            return {
                itemSelected: null,
                fields: [
                    {
                        name: '__sequence',
                        title: 'ردیف',
                        titleClass: 'text-center',
                        dataClass: 'text-center',
                        width: '1%',
                    },
                    {
                        name: '__slot:image',
                        title: '',
                        titleClass: 'text-left nowrap',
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
                        name: '__slot:price_id',
                        title: 'قیمت',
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
                appendParams: {seller_product_id: '', parent_category_id: '', category_id: '', brand_id: ''},
                filters: [
                    {
                        name: 'parent_category_id',
                        label: 'همه دسته ها',
                        options: function () {
                            return self.allCategories;
                        },
                        relations: [
                            {
                                name: 'category_id',
                                label: 'همه زیردسته ها',
                                options: function () {
                                    return self.allSubcategories.filter(function (el) {
                                        if (el.parent_id === self.appendParams['parent_category_id']) return el;
                                    });
                                }
                            },
                            {
                                name: 'brand_id',
                                label: 'همه برندها',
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
                ],
            };
        },
        props: {
            'init-data': {
                type: Object,
            },
            'user': {
                type: Object,
                required: true,
            },
            'seller-product': {
                type: Object,
                default () {
                    return null;
                }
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
        watch: {

        },
        computed: {
            apiUrl () {
                return this.$root.siteUrl + 'admin/products';
            },
            queries () {
                if (this.sellerProduct) {
                    let n = this.sellerProduct.name.replaceArray(['.', '/', '&', '+', '-'], [' ', ' ', ' ', ' ', ' ']);

                    return n.split(' ');
                }

                return [];
            }
        },
        methods: {
            connectItem (data, index) {
                this.$emit('connect', this.sellerProduct.id, data.id);
            },
            approve () {
                this.$emit('approve', this.sellerProduct);
            },
            reject () {
                let el = event.target;

                this.$emit('reject', this.sellerProduct, undefined, el);
                $('#connectionProductModal').modal('hide');
            },
            autoSuggest () {
                let self = this;


                let el_query = $('input[name="query[]"]:checked');
                let s = '';
                el_query.each(function (i, el) {
                    s = s + ' ' + el.value;
                });


                self.appendParams.seller_product_id = self.sellerProduct.id;
                //self.appendParams.parent_category_id = '';
                //self.appendParams.category_id = '';
                //self.appendParams.brand_id = '';
                self.appendParams.q = '';
                self.appendParams.s = s;

                self.$children[0].$refs.vuetable.refresh();
            }
        },
        mounted () {
            //window.CC = this;
        }
    }
</script>
