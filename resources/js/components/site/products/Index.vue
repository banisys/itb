<template>
    <div>
        <my-list
                :init-data="initData"
                :api-url="apiUrl"
                :fields="fields"
                :search="search"
                :sort-fields="sortFields"
                :sort-order="sortOrder"
                :use-state="false"
                :append-params="appendParams"
                row-class="col-xl-3 col-lg-3 col-md-4 col-sm-6"
                table-class="table-div"
                :show-top-pagination="false"
                @onLoaded="onLoaded"
        >

            <template slot="card" slot-scope="props">
                <div class="product-thumb">
                    <a :href="props.rowData.link" :rel="rel(props.rowData)">

                        <img :src="$root.siteUrl + 'images/' + 'images-bg.png'"
                             :data-src="props.rowData.image ? props.rowData.image.url['small'] : ''"
                             :alt="props.rowData.image ? (props.rowData.image.alt ? props.rowData.image.alt : props.rowData.name) : ''"
                             :title="props.rowData.image ? (props.rowData.image.title ? props.rowData.image.title : props.rowData.title) : ''"
                             width="164" height="150" class="thumb lazyload">
                        <noscript><img :src="props.rowData.image ? props.rowData.image.url['small'] : ''"
                                       :alt="props.rowData.image ? (props.rowData.image.alt ? props.rowData.image.alt : props.rowData.name) : ''"
                                       :title="props.rowData.image ? (props.rowData.image.title ? props.rowData.image.title : props.rowData.title) : ''"
                                       width="164" height="150" class="thumb"/></noscript>
                    </a>

                    <div class="caption">
                        <a :href="props.rowData.link" :rel="rel(props.rowData)">
                        {{ props.rowData.name }}
                        </a>
                    </div>

                    <div class="prices">
                        <div class="max">
                            <i class="fa fa-caret-up text-danger"></i>
                            <template v-if="props.rowData.max_price">
                                <span class="val">{{ props.rowData.max_price.amount.toLocaleString() }}</span>
                                <span class="cur">تومان</span>
                            </template>
                            <template v-else>
                                <span class="val">ناموجود</span>
                                <span class="cur"></span>
                            </template>
                        </div>
                        <div class="min">
                            <i class="fa fa-caret-down text-success"></i>
                            <template v-if="props.rowData.min_price">
                                <span class="val">{{ props.rowData.min_price.amount.toLocaleString() }}</span>
                                <span class="cur">تومان</span>
                            </template>
                            <template v-else>
                                <span class="val">ناموجود</span>
                                <span class="cur"></span>
                            </template>
                        </div>
                    </div>


                </div>
            </template>

            <div slot="filters" class="input-group">
                <div slot="filters" class="input-group">
                    <ul :class="'form-control select-brands' + (expandBrands ? ' focus' : '')">
                        <li>
                            <a href="#" @click.prevent="expandBrands = !expandBrands">
                                {{ activeBrand ? activeBrand.page_title : 'انتخاب برند' }}
                                <i class="fa fa-caret-down"></i>
                            </a>
                            <ul :style="'display:' + (expandBrands ? 'block' : 'none') + ';'">
                                <li v-for="brand in allbrands">
                                    <a :href="brand.link" @click="selectBrand(brand)" class="text-truncate"
                                       :title="category ? category.name + ' ' + brand.page_title : ''">
                                        {{ brand.page_title }}</a>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </div>

        </my-list>


        <template v-if="showBottomBrands">
            <slot></slot>

            <div class="category-brands-list">
                <div class="row no-gutters">
                    <div v-for="brand in allbrands" class="col-xl-2 col-lg-2 col-md-2 col-sm-3 col-4">
                        <a :href="brand.link" class="btn btn-sm btn-outline-secondary text-truncate"
                           :title="category ? category.name + ' ' + brand.page_title : ''">
                            {{ brand.page_title }}
                        </a>
                    </div>
                </div>
            </div>
        </template>

    </div>
</template>

<script>
    import SeoSelect from "../../SeoSelect";
    export default {
        components: {SeoSelect},
        data: function () {
            let self = this;

            return {
                fields: [
                    {
                        name: '__slot:card',
                        title: '',
                    },
                ],
                sortOrder: [{field: 'last_price_updated_at', sortField: '-1', direction: ''}],
                appendParams: {},
                sortFields: [
                    {'sortField': '-1', 'text': 'بروزرسانی', 'direction': '', 'selected': true},
                    {'sortField': '-2', 'text': 'جدید ترین', 'direction': ''},
                    {'sortField': '3', 'text': 'حروف الفبا', 'direction': ''},
                    {'sortField': '-4', 'text': 'محبوب ترین', 'direction': ''},
                    /*{'sortField': 'min_price', 'text': 'ارزان ترین', 'direction': 'asc'},
                    {'sortField': 'max_price', 'text': 'گران ترین', 'direction': 'desc'},*/
                ],
                expandBrands: false,
                activeBrand: null,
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
            },
            'show-bottom-brands': {
                type: Boolean,
                default() {
                    return false;
                }
            },
            category: {
                type: Object,
                default() {
                    return null;
                }
            }
        },
        methods: {
            rel (data) {
                if (data.rel) {
                    return data.rel;
                } else if (data.robots === 'noindex, follow') {
                    return 'nofollow';
                }
            },
            selectBrand: function (brand) {
                this.activeBrand = brand;
                this.expandBrands = false;
            },
            onLoaded() {
                $('.vuetable .lazyloaded').each(function (i, el) {
                    lazySizes.loader.unveil(el);
                })
            }
        },
        created: function () {
            //window.P = this;

        }
    }
</script>
