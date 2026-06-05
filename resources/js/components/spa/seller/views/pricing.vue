<template>
    <div class="new-product">
        <panel-header :icon="currentRouteData ? currentRouteData.icon : ''" :title="'قیمت گذاری'"/>
        <my-list
            ref="myList"
            model="product"
            :show-params-bar="false"
            :show-sorting="false"
            :api-url="apiUrl"
            :api-token="apiToken"
            :fields="fields"
            :append-params="appendParams"
            table-class="table"
            detailRowComponent="pricing-detail-row"
            search
        >
            <!---------------------top--------------------->
            <template slot="top" slot-scope="{onSearch,resetFilter,onFilter}">
                <div class="row">
                    <div class="col-12 mt-3 mb-3 header-container">
                        <div class="input-group panel-search-box m-0">
                            <input @keyup.enter="onSearch" placeholder="جستجو" type="text" class="form-control"
                                   v-model="appendParams.q"
                                   name="q">
                            <div class="input-group-append">
                                <button class="btn" type="submit" @click="onSearch">
                                    <i class="it it-search"></i>
                                </button>
                            </div>
                        </div>
                        <div class="filters-box d-flex align-items-center justify-content-between">
                            فقط قیمت گذاری نشده توسط شما
                            <my-single-scroll-check :value="appendParams.just_not_priced"
                                                    @change="v => onFilter(v,{name:'just_not_priced'})"
                                                    v-model="appendParams.just_not_priced"></my-single-scroll-check>
                        </div>
                    </div>
                    <template v-for="(cOption) in filters">
                        <template>
                            <div class="col-sm-12 col-lg-4 mt-2 mb-1">
                                <my-select
                                    :disabled-title="cOption['disabledTitle']"
                                    :vSelectData="reformatVSelectData(cOption['label'],cOption['options']())"
                                    @change="v => onFilter(v,cOption)"
                                    :value="appendParams[cOption['name']]"
                                    :params="appendParams"
                                />
                            </div>
                            <template v-if="cOption.relations !== undefined">
                                <template v-for="relation in cOption.relations">
                                    <div class="col-sm-12  col-lg-4  mt-2 mb-1">
                                        <my-select
                                            :disabled-title="relation['disabledTitle']"
                                            :vSelectData="reformatVSelectData(relation['label'],relation['options']())"
                                            @change="v => onFilter(v,relation)"
                                            :value="appendParams[relation['name']]"
                                            :params="appendParams"
                                        />
                                    </div>
                                </template>
                            </template>
                        </template>
                    </template>
                </div>
            </template>
            <!---------------------top--------------------->
            <template slot="custom-actions" slot-scope="props">
                <template v-if="desktop">
                    <template v-if="props.rowData.details.user_priced">
                        <div class="cursor-pointer d-flex justify-content-center align-items-center">
                            <template v-if="props.rowData.details.price_status!== 's'">
                                <div class="btn-box red-color"
                                     @click="$refs.pricing.showDestroyingPriceBox(props.rowData,props.searchedIds)"
                                     v-wave>
                                    <i class="it it-trash-icon"></i>
                                </div>
                                <div class="btn-box blue-color"
                                     @click="$refs.pricing.showPricingBox(props.rowData,props.searchedIds)"
                                     v-wave>
                                    <i class="it it-edit-icon"></i>
                                </div>
                            </template>
                            <template v-else>
                                <div class="btn-box red-color disabled"
                                     v-wave>
                                    <i class="it it-trash-icon"></i>
                                </div>
                                <div class="btn-box blue-color disabled"
                                     v-wave>
                                    <i class="it it-edit-icon"></i>
                                </div>
                            </template>


                        </div>
                    </template>
                    <template v-else>
                        <div class="cursor-pointer d-flex justify-content-center align-items-center">
                            <div class="btn-box green-color"
                                 @click="$refs.pricing.showPricingBox(props.rowData,props.searchedIds)" v-wave>
                                <i class="it it-add"></i>
                            </div>
                        </div>
                    </template>
                </template>
                <template v-else>
                    <div class="cursor-pointer d-flex justify-content-center align-items-center">

                        <template v-if="props.rowData.details.user_priced">
                            <template v-if="props.rowData.details.price_status!== 's'">
                                <div class="btn-box blue-color ml-0"
                                     @click="$refs.pricing.showPricingBox(props.rowData,props.searchedIds)" v-wave>
                                    <i class="it it-edit-icon"></i>
                                </div>
                            </template>
                            <template v-else>
                                <div class="btn-box blue-color disabled ml-0" v-wave>
                                    <i class="it it-edit-icon"></i>
                                </div>
                            </template>
                        </template>
                        <template v-else>
                            <div class="btn-box green-color ml-0"
                                 @click="$refs.pricing.showPricingBox(props.rowData,props.searchedIds)" v-wave>
                                <i class="it it-add"></i>
                            </div>
                        </template>
                        <arrow-button
                            :current-data-id="props.rowData.id"
                            @clicked="onRowData(props.rowData)"></arrow-button>
                    </div>
                </template>
            </template>
            <template slot="name" slot-scope="props">
                <div class="d-flex justify-content-between">
                    <div class="d-flex flex-column">
                        <div class="product-name mt-0 mb-0">
                            <ul>
                                <li class="d-flex align-items-center">
                                    <a :href="props.rowData.link" target="_blank">
                                        <img
                                            :src=" props.rowData.image ?  props.rowData.image.url['icon_webp'] : ''"
                                            :alt=" props.rowData.image ? ( props.rowData.image.alt ?  props.rowData.image.alt :  props.rowData.name) : ''"
                                            :title=" props.rowData.image ? ( props.rowData.title ?  props.rowData.image.title :  props.rowData.title) : ''"
                                            width="49" height="45" class="thumb">

                                    </a>
                                </li>
                                <li class="d-flex flex-column num-en justify-content-center"
                                    :class="[desktop ? 'ml-3' : 'ml-1 mr-1']">
                                    <span class="text-box">{{ props.rowData.name }}</span>
                                    <div class="fade-text">
                                        <template
                                            v-for="(category,index) in props.rowData.details.product_category_inheritance">
                                            <span>{{ category }}</span>
                                            <span
                                                v-if="!checkLastCategory(props.rowData.details.product_category_inheritance,index)">
                                                <span class="it it-arrow-left mr-1"></span>
                                            </span>
                                        </template>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="d-flex justify-content-center align-items-center">
                        <div class="d-none d-xl-flex flex-column links-box justify-content-around">
                            <a title="لینک آی تی بازار" :href="$store.state.siteUrl + 'p_'+props.rowData.id+'.aspx'"
                               target="_blank">
                                <i class="it it-review"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <a v-if="props.rowData.url" :href="props.rowData.url" class="btn btn-sm btn-info" target="_blank">
                    <i class="fa fa-globe"></i>
                </a>
            </template>
            <template slot="sellers_count" slot-scope="props">
        <span class="sellers-box">
          {{ props.rowData.sellers_count }}
          فروشگاه
        </span>
            </template>
            <template slot="amount" slot-scope="props">
                <template v-if="props.rowData.amount">
                    {{ props.rowData.amount.toLocaleString() }}
                    ت
                </template>
                <template v-else>
                    ناموجود
                </template>
            </template>
            <template slot="user_amount" slot-scope="props">
                <template v-if="props.rowData.user_amount">
                    <div class="d-flex justify-content-center">
                        <span class="d-flex align-items-center">
                               {{ props.rowData.user_amount.toLocaleString() }}
                            ت
                        </span>
                        &nbsp;
                        <template v-if="props.rowData.details.priced_by === 'MAN'">
                            <i class="it it-user-login d-flex align-items-center" style="margin-top: -5px;"></i>
                        </template>
                        <template v-else>
                            <i class="it it-bot-icon-75 price-icon-bot  d-flex align-items-center"></i>
                        </template>
                    </div>
                </template>
                <template v-else>
                    —
                </template>
            </template>
        </my-list>
        <pricing-actions
            ref="pricing"
            @reload="$refs.myList.$refs.vuetable.reload()"
        />
    </div>
</template>

<script>
import pricingActions from "../components/pricingActions";

import panelHeader from "../components/panelHeader";

import myList from '../components/myList'

import store from "../../../../store/store";

import arrowButton from "../components/arrowButton";

import mySingleScrollCheck from "../../../common/mySingleScrollCheck";

import mySelect from "../../../common/mySelect";

import Vue from "vue";

import pricingDetailRow from "../components/pricingDetailRow"

Vue.component('pricingDetailRow', pricingDetailRow);

export default {
    name: 'pricing',
    components: {
        pricingActions,
        myList,
        panelHeader,
        arrowButton,
        mySingleScrollCheck,
        mySelect
    },
    data: function () {
        let self = this;
        return {
            desktop: '',
            pageInfos: null,
            apiToken: localStorage.getItem('token'),
            loadingAjax: false,
            appendParams: {
                parent_category_id: '', category_id: '', brand_id: '', per_page: 10, q: '', just_not_priced: false
            },
            filters: [
                {
                    name: 'parent_category_id',
                    label: 'دسته بندی',
                    disabledTitle: 'نتیجه ای پیدا نشد!',
                    options: function () {
                        return self.currentFilters.categories;
                    },
                    relations: [
                        {
                            name: 'category_id',
                            label: 'زیر دسته',
                            disabledTitle: 'ابتدا دسته بندی را انتخاب کنید!',
                            options: function () {
                                return self.currentFilters.subcategories.filter(function (el) {
                                    if (el.parent_id === self.appendParams['parent_category_id']) return el;
                                });
                            }
                        },
                        {
                            name: 'brand_id',
                            label: 'برند',
                            disabledTitle: 'ابتدا زیر دسته را انتخاب کنید!',
                            options: function () {
                                let category_id = self.appendParams['category_id'];
                                return self.currentFilters.brands.filter(function (el) {
                                    if (el.category_id === category_id) return el;
                                });
                            }
                        }
                    ],
                },
            ],
            currentFilters: {
                categories: [],
                subcategories: [],
                brands: [],
                attributes: [],
                price: {
                    minPrice: null, //fixed
                    maxPrice: null, //fixed
                    dMinPrice: null, //equal to the parameter min_price value
                    dMaxPrice: null, //equal to the parameter max_price value
                }
            },
        };
    },
    props: {
        currentRouteData: {
            type: Object,
            default() {
                return null;
            },
        },
        'brands': {
            type: Array,
            default() {
                return [{text: 'سامسونگ', value: 1, category_id: 4}, {
                    text: 'سامسونگ',
                    value: 1,
                    category_id: 6
                }, {text: 'هواوی', value: 2, category_id: 5}];
            }
        },
        'categories': {
            type: Array,
            default() {
                return [{text: 'خدمات شبکه و آی تی', value: 2}, {text: 'لپتاپ', value: 1}, {text: 'دوربین', value: 3}];
            }
        },
        'subcategories': {
            type: Array,
            default() {
                return [
                    {text: 'دوربین دست دوم', value: 6, parent_id: 3},
                    {text: 'لپ تاپ دست دوم', value: 5, parent_id: 1},
                    {text: ' خدمات شبکه و آی تی', value: 7, parent_id: 1},
                    {text: 'هنسفری', value: 4, parent_id: 2}
                ];
            }
        },
    },
    computed: {
        fields: function () {
            if (this.desktop) {
                return [
                    {
                        name: '__sequence',
                        title: 'ردیف',
                        titleClass: 'text-center title-box border-0 padding-left-0 p-3',
                        dataClass: 'text-center border-top border-bottom-0 align-middle pt-2 pb-2',
                        width: '1%',
                    },

                    {
                        name: '__slot:name',
                        title: 'کالا',
                        titleClass: 'text-center title-box border-0 padding-right-0  p-3',
                        dataClass: 'text-right border-top border-bottom-0 align-middle pt-2 pb-2 padding-right-0',
                    },
                    {
                        name: '__slot:sellers_count',
                        title: 'فروشندگان',
                        titleClass: 'text-center title-box border-0  p-3',
                        dataClass: 'text-center border-top border-bottom-0 align-middle pt-2 pb-2',
                    },
                    {
                        name: '__slot:amount',
                        title: 'کمترین قیمت',
                        titleClass: 'text-center title-box border-0 pre-white-space  p-3',
                        dataClass: 'text-center border-top border-bottom-0 align-middle amount-box pt-0 pb-0',
                    },
                    {
                        name: '__slot:user_amount',
                        title: 'قیمت من',
                        titleClass: 'text-center title-box border-0 pre-white-space  p-3',
                        dataClass: 'text-center border-top border-bottom-0 align-middle amount-box pt-0 pb-0',
                    },
                    {
                        name: '__slot:custom-actions',
                        title: 'عملیات',
                        titleClass: 'text-center title-box border-0  p-3',
                        dataClass: 'text-center border-top border-bottom-0 align-middle pt-2 pb-2',
                        width: '1%',
                    },
                ]
            } else {
                return [
                    {
                        name: '__slot:name',
                        title: 'p',
                        titleClass: 'text-center title-box border-0 padding-right-0 d-none  p-3',
                        dataClass: 'text-right border-top border-bottom-0 align-middle pr-2 pl-0 pt-2 pb-2 padding-right-0',
                    },
                    {
                        name: '__slot:custom-actions',
                        title: 'm',
                        titleClass: 'text-center title-box border-0 p-3 d-none  p-3',
                        dataClass: 'text-center d-flex justify-content-end border-top border-bottom-0 align-middle pt-2 pb-2',
                        width: '1%',
                    },
                ]
            }
        },
        apiUrl: function () {
            return store.state.siteUrl + 'api/seller-dashboard/get-seller-searched-products';
        },
    },
    methods: {
        reformatVSelectData(placeholder, data, type) {
            const vSelectData = {
                showWithPlaceholder: true,
                placeholder: '',
                clearable: true,
                multiple: type,
                searchable: false,
                components: {
                    mySelect,
                    Deselect: {
                        render: createElement => createElement('span', {
                            attrs: {class: 'it it-close select-close-icon'}
                        },),
                    },
                    // OpenIndicator: {
                    //  render: createElement => createElement('span', '🔽'),
                    //},
                },
                options: {
                    format: {
                        optionLabelName: 'text',
                        optionValueName: 'value',
                    },
                    data: [
                        {text: 'One', value: 1},
                    ]
                },
                pagination: false,// or pagination:false
            };
            vSelectData.placeholder = placeholder;
            vSelectData.options.data = data;
            if (data.length > 15) {
                vSelectData.searchable = true;
            }
            return vSelectData;
        },
        onRowData(data) {
            if (!this.desktop) {
                let other = false;
                let currentRow = this.$refs.myList.$refs.vuetable.visibleDetailRows;
                if (currentRow.length) {
                    if (currentRow.indexOf(data.id) < 0) {
                        other = true;
                    }
                }
                if (!currentRow.length || !other) {
                    if (!this.$root.$data.showVueTableRowData) {
                        this.$root.$data.showVueTableRowData = data.id;
                        this.$refs.myList.viewItem(data.id)
                    } else {
                        this.$root.$data.showVueTableRowData = 0;
                        setTimeout(() => {
                            this.$refs.myList.viewItem(data.id)
                        }, 500)
                    }
                } else {
                    this.$root.$data.showVueTableRowData = data.id;
                    this.$refs.myList.viewItem(data.id)
                    setTimeout(() => {
                        this.$refs.myList.viewItem(currentRow[0])
                    }, 500)
                }
            }
        },
        async getFilters(v) {
            try {
                this.loadingFiltersMode = true;
                await axios.get('get-seller-searched-filters', {
                    params: {q: v}
                }).then(response => {
                    this.currentFilters = response.data;
                });
                this.loadingFiltersMode = false;
            } catch (e) {
                this.$root.checkAuthorized(e);
            }
        },
        strChanged(v) {
            this.appendParams.parent_category_id = '';
            this.appendParams.category_id = '';
            this.appendParams.brand_id = '';
            this.getFilters(v);
        },
        /*********************/
        checkLastCategory(obj, index) {
            let ind = Math.abs(index);
            let result = Object.keys(obj).map((key) => [Number(key), obj[key]]);
            return result[result.length - 1][0] === ind;
        },
        /**********************/
        closeRowDetails(delay) {
            this.$root.$data.showVueTableRowData = 0;
            if (this.desktop) {
                let currentRow = this.$refs.myList.$refs.vuetable.visibleDetailRows;
                if (currentRow.length) {
                    if (delay) {
                        setTimeout(() => {
                            this.$refs.myList.viewItem(currentRow[0])
                        }, delay)
                    } else {
                        this.$refs.myList.viewItem(currentRow[0])
                    }
                }
            }
        }
    },
    watch: {
        '$root.$data.desktop': {
            handler: function (val) {
                this.desktop = val;
            },
        },
        desktop() {
            this.closeRowDetails(500);
            this.$refs.myList.normalizeFields()
            setTimeout(() => {
                this.$refs.myList.normalizeFields()
            }, 50);
        }
    },
    mounted() {
        if (localStorage.getItem('requestedQ')) {
            this.appendParams.q = localStorage.getItem('requestedQ');
            localStorage.removeItem('requestedQ')
        }
        this.closeRowDetails(false);
        this.desktop = this.$root.$data.desktop;
        this.getFilters(this.appendParams.q);
    },
}
</script>

<style lang="scss" scoped>
.panel-search-box {
    height: 46px;
    border-radius: 5px;
    background-color: #f8f8f8;
    width: 66%;

    input {
        height: 46px;
        border: unset;
        background-color: transparent;
    }

    .it-search {
        transform: rotateY(180deg);
        color: #989898;
        font-size: 15px;
        font-weight: bolder;
    }
}

.filters-box {
    width: 34%;
    padding-right: 29px;
}

.header-container {
    display: flex;
    justify-content: center;
    align-items: center;
}

@media(max-width: 992px) {
    .header-container {
        display: block;
    }
    .filters-box {
        width: 100%;
        padding-right: 0;
        padding-top: 25px;
    }
    .panel-search-box {
        width: 100%;
    }
}

/*********************/
.price-icon-bot {
    font-size: 17px;
}

.cursor-pointer {
    display: flex;
    align-items: center;
    cursor: pointer;
    justify-content: center;
}

/**********************/
.delete-btn {
    top: 0;
    bottom: 0;
    margin-top: auto;
    margin-bottom: auto;
    display: flex;
    justify-content: center;
    align-items: center;
    right: -35px;
    color: white;
    background-color: rgb(206, 29, 36) !important;

    &:hover {
        color: white;
    }
}

.pricing-btn-box {
    cursor: pointer;
    width: 114px;
    height: 35px;
    border-radius: 5px;
    box-shadow: 0 2px 5px 0 rgba(0, 0, 0, 0.15);
    overflow: hidden;
    color: white;

    ul {
        list-style-type: none;
        padding: 0;
        margin: 0;
        width: 100%;
        height: 100%;
        display: flex;
        flex-direction: row;
        align-items: center;

        li {
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .btn-ico {
            width: 30px;
        }

        .btn-txt {
            width: calc(100% - 30px);
        }
    }
}

/**********************/


.rotate {
    transform: rotate(180deg);
}

.arrow-down-btn {
    transition: all 0.5s ease;
}

.category-inheritance {
    font-size: 12px;
    font-weight: normal;
    font-stretch: normal;
    font-style: normal;
    line-height: 1.67;
    letter-spacing: normal;
    text-align: right;
    color: #3d3c3c;
}

.modal {
    width: 300px;
    padding: 30px;
    box-sizing: border-box;
    background-color: #fff;
    font-size: 20px;
    text-align: center;
}

.padding-left-0 {
    padding-left: 0 !important;
}

.padding-right-0 {
    padding-right: 0 !important;
}

.pre-white-space {
    white-space: pre;
}

table {
    font-size: 15px;

    tbody {
        tr {
            transition: all 0.2s ease;
        }
    }
}

.amount-box {
    font-size: 18px;
}

.sellers-box, .title-box, .amount-box {
    font-size: 15px;
    font-weight: 500;
    font-stretch: normal;
    font-style: normal;
    letter-spacing: normal;
    text-align: right;
}

.sellers-box {
    color: #3d3c3c;
}

.title-box {
    color: #000;

    .lowest-price-currency {
        font-size: 12px
    }
}

@media(max-width: 991px) {
    .category-inheritance {
        display: none;
    }
}

.it-arrow-left {
    font-size: 8px;
    color: #3d3c3c;
}
</style>
