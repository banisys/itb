<template>
    <div>

        <div v-if="selected" class="row">
            <div class="col-12">
                <div class="form-group row">
                    <label class="col-sm-2 col-form-label"><strong>نام کالا</strong></label>
                    <div class="col-sm-10">
                        <input type="hidden" name="product_id" :value="selected.id" />
						<input disabled="disabled" type="text" :value="selected.name" class="form-control">
                    </div>
                </div>
            </div>

            <div class="col-12">
                <div class="form-group row">
                    <label class="col-sm-2 col-form-label"><strong>دسته بندی</strong></label>
                    <div class="col-sm-10">
						<input disabled="disabled" type="text" :value="selected.category.name" class="form-control">
                    </div>
                </div>
            </div>

            <div class="col-12">
                <div class="form-group row">
                    <label class="col-sm-2 col-form-label"><strong>نام برند</strong></label>
                    <div class="col-sm-10">
                        <input disabled="disabled" type="text" :value="selected.brand.name" class="form-control">
                    </div>
                </div>
            </div>
        </div>

        <div style="text-align:center;margin:20px auto;">
            <!-- Button trigger modal -->
            <button type="button" class="btn btn-lg btn-primary" data-toggle="modal" data-target="#selectProductModal">
                جستجو و انتخاب کالا
            </button>
        </div>


        <!-- Modal -->
        <div class="modal fade" id="selectProductModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
             aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">جستجو و انتخاب کالا</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <!-- list-view -->
                        <my-list
                                model="Product"
                                :api-url="apiUrl"
                                :fields="fields"
                                :append-params="appendParams"
                                search
                                :filters="filters"
                                list-class="list-products"
                                >

                            <template slot="image" slot-scope="props">
                                <img v-if="props.rowData.image" :src="props.rowData.image.url['icon']" class="icon-image"/>
                            </template>

                            <template slot="name" slot-scope="props">
                                {{ props.rowData.name }}
                            </template>

                            <template slot="custom-actions" class="custom-actions" slot-scope="props">
                                <button v-if="props.rowData.lock_pricing == '0'"
                                        class="btn btn-sm btn-primary" data-dismiss="modal"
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

    </div>
</template>

<script>
    export default {
        data: function () {
            let self = this;
//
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
                        name: '__slot:image',
                        title: '',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-center',
                        width: '1%',
                    },
                    {
                        name: '__slot:name',
                        title: 'نام محصول',
                        sortField: 'name',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-left',
                    },
                    {
                        name: 'brand.name',
                        title: 'برند',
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
                appendParams: {status: '', parent_category_id: '', category_id: '', brand_id: ''},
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
        computed: {
            apiUrl: function () {
                return this.$root.siteUrl + 'seller/products';
            },
        },
        methods: {
            onSelectData: function (isChecked, dataItem) {
                this.selectedCount = this.$refs.vuetable.selectedTo.length;
            },
            selectItem: function (data, index) {
                this.selected = data;
                this.saveState();
            },
            saveState () {
                let self = this;
                let state = {
                    data: self.selected,
                };
                localStorage.setItem(self.$root.siteUrl + 'seller/prices/create', JSON.stringify(state));
            },
            loadState () {
                let self = this;
                let state = JSON.parse(localStorage.getItem(self.$root.siteUrl + 'seller/prices/create'));
                if (state) {
                    self.selected = state.data;
                    //console.log(self.selected);
                }
            },
        },
        mounted () {
            //window.O = this;
            let self = this;
            self.loadState();
        }
    }
</script>
