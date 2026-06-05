<template>
    <div class="input-group">
        <div class="input-group-prepend">
            <button class="btn btn-info" :disabled="selected !== null" type="button"
                    data-toggle="modal" data-target="#selectProductModal">فیلتر کالا</button>
        </div>
        <input :value="itemSelected ? itemSelected.name : ''" :title="itemSelected ? itemSelected.name : ''"
                type="text" disabled="disabled" class="form-control"
               :placeholder="placeholder" />
        <input type="hidden" name="product_id" :value="itemSelected ? itemSelected.product_id : ''" />

        <!-- Modal -->
        <div class="modal fade" id="selectProductModal" tabindex="-1" role="dialog" aria-labelledby="selectProductModalLabel"
             aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="selectProductModalLabel">جستجو و انتخاب کالا</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <!-- list-view -->
                        <my-list
                                :init-data="initData"
                                model="Product"
                                :api-url="apiUrl"
                                :fields="fields"
                                :append-params="appendParams"
                                :default-custom-actions="['view']"
                                search
                                :filters="filters"
                                detail-row-component="modal-product-detail-row"
                                list-class="list-products"
                        >

                            <template slot="image" slot-scope="props">
                                <img v-if="props.rowData.image" :src="props.rowData.image.url['icon']" class="icon-image"/>
                            </template>

                            <template slot="custom-actions" class="custom-actions" slot-scope="props">
                                <button class="btn btn-sm btn-primary" data-dismiss="modal"
                                        @click.prevent="selectItem(props.rowData, props.rowIndex)">
                                    <i class="fa fa-plus"></i> انتخاب
                                </button>
                            </template>

                        </my-list>
                        <!-- list-view -->
                    </div>
                </div>
            </div>
        </div>
        <!-- modal -->

    </div>
</template>

<script>
    import Vue from 'vue';

    import ModalSelectProductDetailRow from './ModalSelectProductDetailRow';
    Vue.component('modal-select-product-detail-row', ModalSelectProductDetailRow);

    export default {
        components: {},
        data: function () {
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
                        name: 'name',
                        title: 'نام کالا',
                        sortField: 'name',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-left',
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
                appendParams: {parent_category_id: '', category_id: '', brand_id: ''},
                filters: [
                    {
                        name: 'parent_category_id',
                        label: 'همه دسته ها',
                        options: function () {
                            return self.allcategories;
                        },
                        relations: [
                            {
                                name: 'category_id',
                                label: 'همه زیردسته ها',
                                options: function () {
                                    return self.allsubcategories.filter(function (el) {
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

                                    return self.allbrands.filter(function (el) {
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
            'selected': {
                type: Object,
                default () {
                    return null;
                }
            },
            'placeholder': {
                type: String,
                default() {
                    return '';
                }
            },
            'allbrands': {
                type: Array,
                default() {
                    return [];
                }
            },
            'allcategories': {
                type: Array,
                default() {
                    return [];
                }
            },
            'allsubcategories': {
                type: Array,
                default() {
                    return [];
                }
            },
        },
        watch: {
            itemSelected: function () {
                let self = this;

                this.$emit('change', self.itemSelected.id);
            }
        },
        computed: {
            apiUrl: function () {
                return this.$root.siteUrl + 'seller/products';
            },
        },
        methods: {
            selectItem: function (data, index) {
                this.itemSelected = data;
            },
        },
        mounted() {
            let self = this;

            self.appendParams.depend_order_id = self.dependOrderId;

            $('#box-modal-select-product').on('show.bs.modal', function (e) {
                self.$children[0].refresh();
            });

            //window.SSS = this;
        }
    }
</script>
