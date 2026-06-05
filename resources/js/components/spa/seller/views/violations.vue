<template>
    <div class="violations" style="transition: all 1s ease">
        <panel-header :icon="currentRouteData ? currentRouteData.icon : ''" :title="'لیست تعلیقات کالاها'"/>
        <div class="w-100 overflow-auto">
            <div class="alert-box alert-info mt-3">
                <ul>
                    <li>
                        <a><b>مرتبه اول:</b></a>
                        کالاهایی که برای مرتبه اول گزارش شده است، را در سریعترین زمان ممکن نسبت به حذف، ویرایش یا بروز
                        رسانی آنها اقدام نمایید.
                    </li>
                    <li>
                        <a><b>مرتبه دوم:</b></a>
                        کالاهایی که برای مرتبه دوم گزارش شده اند، به مدت

                        <template v-if="settings">
                            <b>{{ settings.y }} روز</b>
                        </template>

                        معلق شده و دیگر امکان حذف آنها نیست و تا پایان زمان تعلیق، امکان ویرایش یا بروزرسانی آنها
                        نیز
                        وجود ندارد.
                    </li>
                    <li><a><b>مرتبه سوم:</b></a>
                        کالاهایی که برای مرتبه سوم گزارش شده اند، به مدت
                        <template v-if="settings">
                            <b>{{ settings.z }} روز</b>
                        </template>
                        معلق شده و دیگر امکان حذف آنها نیست و تا پایان زمان تعلیق، امکان ویرایش یا بروزرسانی آنها
                        نیز
                        وجود ندارد.
                    </li>
                    <li><a><b>مرتبه چهارم:</b></a>
                        کالاهایی که برای مرتبه چهارم گزارش شده است، تا
                        <b>پایان مدت تفاهم نامه</b>
                        معلق شده و دیگر امکان حذف، ویرایش یا بروزرسانی آنها وجود نخواهد داشت.
                    </li>
                </ul>
            </div>
        </div>
        <div class="w-100 overflow-auto">
            <div class="alert-box alert-info mt-3" style="background-color: #f8f8f8;">
                <ul>
                    <li>
                        <a><b>نکته:</b></a>
                        بعد از پایان زمان تعلیق، کالا از تعلیق خارج شده ولی بصورت غیر فعال است که در این مرحله می
                        توانید
                        قیمت را با کلیک روی دکمه
                        &nbsp;
                        <div class="d-inline-block">
                            <div class="btn-box blue-color m-0" v-wave>
                                <i class="it it-edit-icon"></i>
                            </div>
                        </div>
                        &nbsp;
                        ویرایش یا بروزرسانی کرده و دوباره فعال کنید.
                    </li>
                </ul>
            </div>
        </div>
        <my-list
            ref="myList"
            :api-token="apiToken"
            :show-params-bar="false"
            :show-sorting="false"
            :sorting-positions="['top','bottom']"
            :per-pages-positions="['bottom']"
            :init-data="null"
            model="Violation"
            :api-url="apiUrl"
            :fields="fields"
            :append-params="appendParams"
            :filters="filters"
            :use-state="false"
            load-on-start
            table-class="table-responsive table-sm"
            :show-top-pagination="false"
            :sort-order="[{sortField: 'created_at', direction: 'asc', field: '__slot:created_at'}]"
            :sorting-options="options"
            detail-row-component="violations-detail-row"
            :per-pages="[{text:'نمایش تا 20 نتیجه',value:20},{text:'نمایش تا 30 نتیجه',value:30},{text:'نمایش تا 90 نتیجه',value:90},{text:'نمایش تا 270 نتیجه',value:270}]"
        >
            <!---------------------top--------------------->
            <template slot="top"
                      slot-scope="{onSearch,resetFilter,onFilter,doSort,sortingOrder,sortingReformatVSelectData}">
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
                            فقط قابل ویرایش ها
                            <my-single-scroll-check
                                :value="appendParams.only_editable"
                                @change="v => onFilter(v,{name:'only_editable'})"
                                v-model="appendParams.only_editable"></my-single-scroll-check>
                        </div>
                    </div>

                    <template v-for="filter in filters">
                        <div class="col-sm-12 col-lg-3 mt-2 mb-1">
                            <my-select
                                :vSelectData="reformatVSelectData(filter.label,filter.items)"
                                @change="v => onFilter(v,{name:filter.name})"
                            />
                        </div>
                    </template>

                    <div class="col-sm-12 col-lg-3 mt-2 mb-1">
                        <my-select
                            :vSelectData="sortingReformatVSelectData('ترتیب بندی',options,false,false)"
                            @change="doSort"
                            :value="sortingOrder[0].sortField + '|' + sortingOrder[0].direction"
                        />
                    </div>
                </div>
            </template>
            <!---------------------top--------------------->
            <template slot="product_name" slot-scope="props">
                <div class="d-flex justify-content-between">
                    <div class="d-flex flex-column">
                        <div class="product-name mt-0 mb-0">
                            <ul>
                                <li class="d-flex align-items-center">
                                    <a :href="props.rowData.price.product.link" target="_blank">
                                        <img
                                            :src=" props.rowData.price.product.image ?  props.rowData.price.product.image.url['icon_webp'] : ''"
                                            :alt=" props.rowData.price.product.image ? ( props.rowData.price.product.image.alt ?  props.rowData.price.product.image.alt :  props.rowData.price.product.name) : ''"
                                            :title=" props.rowData.price.product.image ? ( props.rowData.price.product.title ?  props.rowData.price.product.image.title :  props.rowData.price.product.title) : ''"
                                            width="49" height="45" class="thumb">
                                    </a>
                                </li>

                                <li class="d-flex flex-column num-en justify-content-center"
                                    :class="[desktop ? 'ml-3' : 'ml-1 mr-1']">
                                    <span class="text-box">{{ props.rowData.price.product.name }}</span>
                                </li>

                            </ul>
                        </div>
                    </div>
                    <div class="d-flex justify-content-center align-items-center">
                        <div class="d-none d-xl-flex flex-column links-box justify-content-around">
                            <a rel="nofollow noopener noreferrer" target="_blank" v-if="props.rowData.bot_url"
                               :href="props.rowData.bot_url"
                               title="لینک فروشگاه شما">
                                <i class="it it-store"></i>
                            </a>
                            <a v-if="props.rowData.price" title="لینک آی تی بازار"
                               :href="$store.state.siteUrl + 'p_' + props.rowData.price.product_id + '.aspx'"
                               target="_blank">
                                <i class="it it-review"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </template>
            <template slot="price_status" slot-scope="props">
            <span :title="priceStatuses[(props.rowData.price.status)]['title']"
                  :class="[priceStatuses[(props.rowData.price.status)]['color']]">
                <i :class="['fa', 'fa-lg', priceStatuses[(props.rowData.price.status)]['icon']]"></i>
            </span>
            </template>

            <template slot="created_at" slot-scope="props">
            <span v-if="props.rowData.created_at" class="en date-box" dir="ltr">
                {{ props.rowData.created_at }}
            </span>
            </template>

            <template slot="suspend_end_at" slot-scope="props">
            <span v-if="props.rowData.suspend_end_at" class="en date-box" dir="ltr">
                {{ props.rowData.suspend_end_at }}
            </span>
            </template>
            <template slot="custom-actions" slot-scope="props">
                <template v-if="desktop">
                    <div class="d-flex pl-2 pr-2 actions-container">
                        <!--@click="$refs.pricing.showPricingBox(props.rowData,props.searchedIds)"-->
                        <template v-if="props.rowData.price.product.details.price_status !== 's'">
                            <div
                                class="btn-box blue-color"
                                @click="$refs.pricing.showPricingBox(props.rowData.price.product,[])"
                                v-wave
                            >
                                <i class="it it-edit-icon"></i>
                            </div>
                        </template>
                        <template v-else>
                            <div class="btn-box blue-color disabled">
                                <i class="it it-edit-icon"></i>
                            </div>
                        </template>
                    </div>
                </template>
                <template v-else>
                    <div class="cursor-pointer d-flex justify-content-center align-items-center">

                        <template v-if="props.rowData.price.product.details.price_status !== 's'">
                            <div
                                class="btn-box blue-color"
                                @click="$refs.pricing.showPricingBox(props.rowData.price.product,[])"
                                v-wave
                            >
                                <i class="it it-edit-icon"></i>
                            </div>
                        </template>
                        <template v-else>
                            <div class="btn-box blue-color disabled">
                                <i class="it it-edit-icon"></i>
                            </div>
                        </template>

                        <arrow-button
                            :current-data-id="props.rowData.id"
                            @clicked="onRowData(props.rowData)"></arrow-button>
                    </div>
                </template>
            </template>
            <div slot="num_violations" slot-scope="props" class="font-weight-bold">
            <span :class="[violationStatuses[props.rowData.price.num_violations]['color']]">
                {{ props.rowData.price.num_violations }}
                <!--<i :class="['fa', violationStatuses[props.rowData.num_violations]['icon']]"></i>-->
            </span>
            </div>
        </my-list>
        <pricing-actions
            ref="pricing"
            @reload="$refs.myList.$refs.vuetable.reload()"
        />
    </div>
</template>

<script>
import panelHeader from "../components/panelHeader";
import myList from "../components/myList";
import store from "../../../../store/store";
import pricingActions from "../components/pricingActions";
import arrowButton from "../components/arrowButton";
import mySelect from "../../../common/mySelect";
import mySingleScrollCheck from "../../../common/mySingleScrollCheck";
import Vue from 'vue';
import violationsDetailRow from '../components/violationsDetailRow';

Vue.component('violations-detail-row', violationsDetailRow);
export default {

    name: "violations",
    components: {panelHeader, myList, store, pricingActions, arrowButton, mySelect, mySingleScrollCheck},
    data() {
        // cause
        return {
            settings: {
                y: 7,
                z: 30
            },
            filters: [
                {
                    items: [], //this.violationsCauses
                    label: 'دلیل تخلف',
                    name: 'violation_cause'
                },
                {
                    items: [
                        {
                            name: 'یک مرتبه',
                            value: 1,
                        },
                        {
                            name: 'دو مرتبه',
                            value: 2,
                        },
                        {
                            name: 'سه مرتبه',
                            value: 3,
                        },
                    ],
                    label: 'مرتبه ی تخلف',
                    name: 'violation_count'
                },
                {
                    items: [
                        {
                            name: 'معلق',
                            value: 's',
                        },
                        {
                            name: 'عدم انتشار',
                            value: 'u'
                        },
                        {
                            name: 'منتشر شده',
                            value: 'p',
                        },
                    ],
                    label: 'وضعیت کالا',
                    name: 'price_status'
                }
            ],
            showFilters: false,
            options: [
                //////num_violations
                {
                    value: 'num_violations|desc',
                    text: 'تخلف  <span class="it it-back arrow-top"></span',
                    sortingOrder: {"sortField": "num_violations", "direction": "desc", "field": "__slot:num_violations"}
                },
                {
                    value: 'num_violations|asc',
                    text: 'تخلف  <span class="it it-back arrow-bottom"></span',
                    sortingOrder: {"sortField": "num_violations", "direction": "asc", "field": "__slot:num_violations"}
                },
                //////created_at
                {
                    value: 'created_at|desc',
                    text: 'شروع تعلیق <span class="it it-back arrow-top"></span',
                    sortingOrder: {"sortField": "created_at", "direction": "desc", "field": "__slot:created_at"}
                },
                {
                    value: 'created_at|asc',
                    text: 'شروع تعلیق  <span class="it it-back arrow-bottom"></span',
                    sortingOrder: {"sortField": "created_at", "direction": "asc", "field": "__slot:created_at"}
                },
                //////suspend_end_at
                {
                    value: 'suspend_end_at|desc',
                    text: 'پایان تعلیق  <span class="it it-back arrow-top"></span',
                    sortingOrder: {"sortField": "suspend_end_at", "direction": "desc", "field": "__slot:suspend_end_at"}
                },
                {
                    value: 'suspend_end_at|asc',
                    text: 'پایان تعلیق  <span class="it it-back arrow-bottom"></span',
                    sortingOrder: {"sortField": "suspend_end_at", "direction": "asc", "field": "__slot:suspend_end_at"}
                },
                //////cause
                {
                    value: 'cause|desc',
                    text: 'علت  <span class="it it-back arrow-top"></span',
                    sortingOrder: {"sortField": "cause", "direction": "desc", "field": "cause"}
                },
                {
                    value: 'cause|asc',
                    text: 'علت  <span class="it it-back arrow-bottom"></span',
                    sortingOrder: {"sortField": "cause", "direction": "asc", "field": "cause"}
                },
            ],
            violationStatuses: {
                '0': {color: 'green-color', icon: 'fa-check-circle', title: ''},
                '1': {color: 'text-info', icon: 'fa-info-circle', title: ''},
                '2': {color: 'yellow-color', icon: 'fa-exclamation-triangle', title: ''},
                '3': {color: 'red-color', icon: 'fa-times-circle', title: ''},
                '4': {color: 'text-secondary', icon: 'fa-minus-circle', title: ''},
            },
            desktop: '',
            apiToken: localStorage.getItem('token'),
            selectedPrice: null,
            priceStatuses: {
                'u': {color: 'text-danger', icon: 'fa-times-circle', title: 'عدم انتشار'},
                'p': {color: 'text-success', icon: 'fa-check-circle', title: 'منتشر شده'},
                's': {color: 'text-warning', icon: 'fa-minus-circle', title: 'معلق'},
            },
            causes: {
                'fake_down': {title: 'پایین تر از قیمت قابل تحویل'},
                'fake_up': {title: 'بالاتر از قیمت واقعی'},
                'stoke': {title: 'کالای کارکرده'},
                'different': {title: 'برند متفاوت'},
                'guaranty': {title: 'عدم تطابق گارانتی'},
                'notexists': {title: 'عدم موجودی'},
                'notupdate': {title: 'عدم تطابق قیمت با سایت'},
                'notsame': {title: 'عدم تحویل کالا با قیمت اعلام شده'},
                'conflict_technical_specifications': {title: 'عدم تطابق مشخصات فنی'},
                'wronglink': {title: 'لینک اشتباه'},
                'fake': {title: 'قیمت غیر واقعی'},
            },
            appendParams: {num: '', 'type': 'prices', only_editable: false},
            violations: {}
        }
    },
    methods: {

        reformatVSelectData(placeholder, data, type, clearable) {
            const vSelectData = {
                placeholder: '',
                clearable: clearable,
                multiple: type,
                searchable: false,
                showWithPlaceholder: true,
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
                        optionLabelName: 'name',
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
        ///////////change to parent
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
        editPrice(data, index) {
            this.selectedPrice = data.price;
            $('#SellerPricesEdit' + this.num).modal();
        },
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
        },
        async getPageInfos() {
            try {
                this.$root.$data.generalLoadingMode = true;
                await axios.get('get-violations').then(response => {
                    this.filters[0].items = response.data.violations_causes;
                    this.settings = response.data.settings;
                });
                this.$root.$data.generalLoadingMode = false;
            } catch (e) {
                this.$root.checkAuthorized(e);
            }
        },
    },
    computed: {
        fields: function () {
            if (this.desktop) {
                let self = this;
                return [
                    {
                        name: '__sequence',
                        title: 'ردیف',
                        sortField: 'id',
                        titleClass: 'text-center title-box border-0 padding-left-0 p-3 nowrap',
                        dataClass: 'text-center border-top border-bottom-0 align-middle pt-2 pb-2',
                        width: '1%',
                    },
                    {
                        name: '__slot:product_name',
                        title: 'کالا',
                        titleClass: 'text-center title-box border-0 padding-right-0  p-3 nowrap',
                        dataClass: 'text-right border-top border-bottom-0 align-middle pt-2 pb-2 padding-right-0',
                    },
                    {
                        name: 'amount',
                        title: 'قیمت شما',
                        titleClass: 'text-center title-box border-0 pre-white-space  p-3 nowrap',
                        dataClass: 'text-center border-top border-bottom-0 align-middle amount-box pt-0 pb-0',
                        callback(val) {
                            return val.toLocaleString();
                        },
                        width: '1%',
                    },
                    {
                        name: '__slot:price_status',
                        title: 'وضعیت',
                        titleClass: 'text-center title-box border-0  p-3 nowrap',
                        dataClass: 'text-center border-top border-bottom-0 align-middle pt-2 pb-2',
                        width: '1%',
                    },
                    {
                        name: '__slot:num_violations',
                        title: 'تخلف',
                        sortField: 'num_violations',
                        titleClass: 'text-center title-box border-0 text-nowrap p-3 position-relative',
                        dataClass: 'text-center border-top border-bottom-0 align-middle pt-2 pb-2',
                        width: '1%',
                    },
                    {
                        name: '__slot:created_at',
                        title: 'شروع تعلیق',
                        sortField: 'created_at',
                        titleClass: 'text-center title-box border-0  p-3 nowrap',
                        dataClass: 'text-center border-top border-bottom-0 text-nowrap align-middle pt-2 pb-2',
                        width: '1%',
                    },
                    {
                        name: '__slot:suspend_end_at',
                        title: 'پایان تعلیق',
                        sortField: 'suspend_end_at',
                        titleClass: 'text-center title-box border-0  p-3 nowrap',
                        dataClass: 'text-center border-top border-bottom-0 text-nowrap align-middle pt-2 pb-2',
                        width: '1%',
                    },
                    {
                        name: 'cause',
                        title: 'علت',
                        titleClass: 'text-center title-box border-0  p-3 nowrap',
                        dataClass: 'text-center border-top border-bottom-0 align-middle pt-2 pb-2 responsive-text',
                        sortField: 'cause',
                        callback(val) {
                            return self.causes[val] ? self.causes[val]['title'] : '';
                        },
                    },
                    {
                        name: '__slot:custom-actions',
                        title: 'عملیات',
                        titleClass: 'text-center title-box border-0  p-3 nowrap',
                        dataClass: 'text-center border-top border-bottom-0 align-middle pt-2 pb-2',
                        width: '1%',
                    },
                ]
            } else {
                return [
                    {
                        name: '__slot:product_name',
                        title: 'کالا',
                        titleClass: 'text-center title-box border-0 text-nowrap p-3 d-none',
                        dataClass: 'text-left border-top border-bottom-0 align-middle pt-2 pb-2',
                    },
                    {
                        name: '__slot:custom-actions',
                        title: '—',
                        titleClass: 'text-center title-box border-0 p-3 d-none',
                        dataClass: 'text-center d-flex justify-content-end border-top border-bottom-0 align-middle pt-2 pb-2',
                        width: '1%',
                    },
                ]
            }
        },
        apiUrl() {
            return store.state.siteUrl + 'api/seller-dashboard/get-violations';
        },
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
        this.getPageInfos();
        this.desktop = this.$root.$data.desktop;
    },
    created() {
        //window.TE = this;
        this.appendParams.num = this.num;
    },
    props: {
        currentRouteData: {
            type: Object,
            default() {
                return null;
            },
        },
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

/**********/
.date-box {
    font-size: 14px;
}

.alert-info {
    border: unset;
    list-style-type: none;
    border-radius: 5px;
    background-color: #fffcee;
    /********/
    font-size: 13px;
    font-weight: normal;
    font-stretch: normal;
    font-style: normal;
    line-height: 1.92;
    letter-spacing: normal;
    text-align: right;
    color: #585858;

    ul {
        padding: 0;
        margin: 0;
        list-style-type: unset;
    }

    /********/
}

h2 {
    font-size: 130%;
}
</style>
<style>
html {
    scroll-behavior: smooth;
}
</style>