<template>
    <my-list
            :init-data="initData"
            :api-url="apiUrl"
            :fields="fields"
            :search="search"
            :sort-fields="sortFields"
            :sort-order="sortOrder"
            :use-state="false"
            :filters="filters"
            :append-params="appendParams"
            row-class="col-xl-3 col-lg-3 col-md-4 col-sm-6"
            table-class="table-div"
            :show-top-pagination="false"
    >

        <template slot="card" slot-scope="props">
            <div class="product-thumb">
                <a :href="props.rowData.link">
                    <img :src="props.rowData.image ? props.rowData.image.url['small'] : ''"
                         :alt="props.rowData.image ? (props.rowData.image.alt ? props.rowData.image.alt : props.rowData.name) : ''"
                         :title="props.rowData.image ? (props.rowData.image.title ? props.rowData.image.title : props.rowData.title) : ''" width="164" height="150" class="thumb">
                    <div class="caption">{{ props.rowData.name }}</div>
                    <div class="prices">
                        <div class="max">
                            <i class="fa fa-caret-up text-danger"></i>
                            <span class="val">{{ props.rowData.max_price ? props.rowData.max_price.amount.toLocaleString() : 0 }}</span> <span class="cur">تومان</span>
                        </div>
                        <div class="min">
                            <i class="fa fa-caret-down text-success"></i>
                            <span class="val">{{ props.rowData.min_price ? props.rowData.min_price.amount.toLocaleString() : 0 }}</span> <span class="cur">تومان</span>
                        </div>
                    </div>
                </a>
            </div>
        </template>

    </my-list>
</template>

<script>
    export default {
        components: {},
        data: function () {
            let self = this;

            return {
                fields: [
                    {
                        name: '__slot:card',
                        title: '',
                    },
                ],
                sortOrder: [{field: 'id', sortField: 'id', direction: 'desc'}],
                appendParams: {parent_category_id: '', category_id: '', brand_id: ''},
                sortFields: [
                    {'sortField': 'id', 'text': 'جدید ترین', 'direction': 'desc'},
                    {'sortField': 'name', 'text': 'حروف الفبا', 'direction': 'asc'},
                    {'sortField': 'clicks', 'text': 'محبوب ترین', 'direction': 'desc'},
                    /*{'sortField': 'min_price', 'text': 'ارزان ترین', 'direction': 'asc'},
                    {'sortField': 'max_price', 'text': 'گران ترین', 'direction': 'desc'},*/
                ],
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
            initData: {
                type: Object,
            },
            'api-url': {
                type: String,
                required: true,
            },
            allbrands: {
                type: Array,
                default() {
                    return [];
                }
            },
            allcategories: {
                type: Array,
                default() {
                    return [];
                }
            },
            allsubcategories: {
                type: Array,
                default() {
                    return [];
                }
            },
            'search': {
                type: Boolean,
                default() {
                    return true;
                }
            }
        },
        created: function () {
            //window.P = this;
        }
    }
</script>
