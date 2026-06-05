<template>
    <div class="prices-list">
        <panel-header :icon="currentRouteData ? currentRouteData.icon : ''" :title="'لیست کالاهای قیمت گذاری شده'"/>
        <!--        XX => min-width: 1500px-->
        <!--        EL => (min-width: 1300px) and (max-width: 1499px)-->
        <!--        XL => (min-width: 1200px) and (max-width: 1299px)-->
        <!--        LG => (min-width: 992px) and (max-width: 1199px)-->
        <!--        MD => (min-width: 768px) and (max-width: 991px)-->
        <!--        SM => (min-width: 576px) and (max-width: 767px)-->
        <!--        TM => (min-width: 360px) and (max-width: 575px)-->
        <!--        XS => (max-width: 359px)-->
        <div class="row">
            <div class="col-xx-6 col-lg-12 mt-3">
                <div class="warning-box d-flex align-items-center">
                    <ul>
                        <li v-for="msg in pricing_infos" class="d-flex align-items-center justify-content-start">
                            <span class="it it-arrow-left"></span>
                            <span>&nbsp; {{ msg }}</span>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="col-xx-6 col-lg-12">
                <div class="row">
                    <div class="col-md-3 col-6 mt-3">
                        <div class="detail-box">
                            <div class="title-box  d-flex justify-content-center align-items-center gray-bg-color">
                                حداکثر کالای مجاز
                            </div>
                            <div class="content-box d-flex justify-content-center align-items-center">
                                {{ prices_count }}/{{ max_prices_count }}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6 mt-3">
                        <div class="detail-box">
                            <div class="title-box  d-flex justify-content-center align-items-center green-bg-color">
                                کالای فعال
                            </div>
                            <div class="content-box d-flex justify-content-center align-items-center">
                                {{ published_prices_count }}/{{ prices_count }}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6 mt-3">
                        <div class="detail-box">
                            <div class="title-box d-flex justify-content-center align-items-center red-bg-color">
                                کالای غیر فعال
                            </div>
                            <div class="content-box d-flex justify-content-center align-items-center">
                                {{ unpublished_prices_count }}/{{ prices_count }}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6 mt-3">
                        <div class="detail-box">
                            <div class="title-box d-flex justify-content-center align-items-center yellow-bg-color">
                                کالای معلق
                            </div>
                            <div class="content-box d-flex justify-content-center align-items-center">
                                {{ suspended_prices_count }}/{{ prices_count }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <my-list
            ref="myList"
            model="product"
            :api-url="apiUrl"
            :api-token="apiToken"
            :fields="fields"
            :append-params="appendParams"
            :default-custom-actions="['view', 'update', 'delete']"
            search
            :per-pages="[{text:'نمایش تا 10 نتیجه',value:10},{text:'نمایش تا 30 نتیجه',value:30},{text:'نمایش تا 90 نتیجه',value:90},{text:'نمایش تا 270 نتیجه',value:270}]"
            table-class="table-responsive table-sm table-hover"
            :filters="filters"
            :sort-order="[{sortField: 'clicks', direction: 'desc', field: 'clicks'}]"
            detail-row-component="prices-list-detail-row"
            :sorting-options="options"
        >
            <template slot="top" slot-scope="{onSearch,resetFilter,onFilter}">
                <div class="search-box">
                    <div class="row">
                        <div class="mt-3 col-xx-6 col-xl-3 col-md-12 col-tm-12">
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
                        </div>
                        <div class="mt-3 col-xx-2 col-xl-3 col-md-4 col-tm-12">
                            <div @click.prevent="resetFilter"
                                 class="advanced-search-box d-flex justify-content-between align-items-center overflow-hidden"
                                 v-wave>
                                <div class="advanced-search-text-box d-flex justify-content-center align-items-center">
                                    پاکسازی فیلترها
                                </div>
                                <div class="advanced-search-icon-box  d-flex justify-content-center align-items-center">
                                    <span class="it it-trash-icon red-color"></span>
                                </div>
                            </div>
                        </div>
                        <div class="mt-3 col-xx-2 col-xl-3 col-md-4 col-tm-12">
                            <div @click="showFilters = ! showFilters"
                                 class="advanced-search-box  d-flex justify-content-between align-items-center overflow-hidden"
                                 v-wave>
                                <div class="advanced-search-text-box d-flex justify-content-center align-items-center">
                                    جستجوی پیشرفته
                                </div>
                                <div class="advanced-search-icon-box  d-flex justify-content-center align-items-center">
                                    <span class="it it-filter blue-color"></span>
                                </div>
                            </div>
                        </div>
                        <div class="mt-3 col-xx-2 col-xl-3 col-md-4 col-tm-12">
                            <div @click.prevent="uSPrices"
                                 class="blue-bg-color advanced-search-box d-flex justify-content-between align-items-center overflow-hidden"
                                 v-wave>
                                <div
                                    class="advanced-search-text-box d-flex justify-content-center align-items-center text-white">
                                    بروزرسانی قیمت ها
                                </div>
                                <div class="advanced-search-icon-box  d-flex justify-content-center align-items-center">
                                    <span class="it it-history text-white"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <template>
                    <my-modal
                        :modal-key="'advanced-search-modal'"
                        :open="showFilters"
                        :show-type="'slideDown'"
                    >
                        <div class="filters-box col-xx-8 col-xl-10 col-sm-12 position-relative overflow-hidden">
                            <div class="row">
                                <div class="col-12">
                                    <pop-up-header-box class="pl-4" @close="showFilters = ! showFilters"
                                                       title="جستجوی پیشرفته"/>
                                </div>
                            </div>
                            <div class="row pt-4 pr-3 pl-3 filters-container">
                                <template v-for="filter in filters">
                                    <div class="col-sm-6 col-lg-4 mb-3">
                                        <label>{{ filter['label'] }}</label>
                                        <my-select
                                            :disabled-title="filter['disabledTitle']"
                                            :vSelectData="reformatVSelectData(filter['label'],filter['options'](),false,true)"
                                            @change="v => onFilter(v,filter)"
                                            :value="appendParams[filter['name']]"
                                            :params="appendParams"
                                        />
                                    </div>
                                    <template v-if="filter.relations !== undefined">
                                        <template v-for="relation in filter.relations">
                                            <div class="col-sm-6  col-lg-4 mb-3">
                                                <label>{{ relation['label'] }}</label>
                                                <my-select
                                                    :disabled-title="relation['disabledTitle']"
                                                    :vSelectData="reformatVSelectData(relation['label'],relation['options'](),false,true)"
                                                    @change="v => onFilter(v,relation)"
                                                    :value="appendParams[relation['name']]"
                                                    :params="appendParams"
                                                />
                                            </div>
                                        </template>
                                    </template>
                                </template>
                            </div>
                            <div class="row pr-3 pl-3 filters-btn-container">
                                <div class="form-group col-12 d-flex justify-content-end m-0">
                                    <div type="submit" @click="showFilters = ! showFilters" :class="'blue-btn'"
                                         class="store-btn" v-wave>
                                        اعمال فیلتر
                                    </div>
                                </div>
                            </div>
                        </div>
                    </my-modal>
                </template>
            </template>
            <template slot="product_name" slot-scope="props">
                <div class="d-flex justify-content-between">
                    <div class="d-flex flex-column">
                        <div class="product-name mt-0 mb-0">
                            <ul>
                                <li class="d-flex align-items-center">
                                    <a :href="props.rowData.product.link" target="_blank">
                                        <img
                                            :src=" props.rowData.product.image ?  props.rowData.product.image.url['icon_webp'] : ''"
                                            :alt=" props.rowData.product.image ? ( props.rowData.product.image.alt ?  props.rowData.product.image.alt :  props.rowData.product.name) : ''"
                                            :title=" props.rowData.product.image ? ( props.rowData.product.title ?  props.rowData.product.image.title :  props.rowData.product.title) : ''"
                                            width="49" height="45" class="thumb">
                                    </a>
                                </li>
                                <li class="d-flex flex-column num-en justify-content-center"
                                    :class="[desktop ? 'ml-3' : 'ml-1 mr-1']">
                                    <span class="text-box">{{ props.rowData.product.name }}</span>
                                    <div class="d-none d-xl-block">
                                        <span v-if="props.rowData.guaranty"
                                              class="fade-text text-left">گارانتی {{ props.rowData.guaranty.name }} به مدت {{
                                                props.rowData.guaranty_duration
                                            }} ماه</span><span v-else class="fade-text text-left"> بدون گارانتی </span>
                                    </div>
                                    <div class="d-block d-xl-none num-fa">
                                        <span v-if="props.rowData.amount" class="fade-text text-left">{{
                                                props.rowData.amount.toLocaleString()
                                            }} تومان</span>
                                        <span v-else class="fade-text text-left"> بدون قیمت </span>
                                        <span>{{ props.rowData.last_update.split(' ')[0] }}</span>
                                        <span class="fade-text">{{
                                                last_update_labels[props.rowData.last_update.split(' ')[1]]
                                            }}</span>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="d-flex justify-content-center align-items-center">
                        <div class="d-none d-xl-flex flex-column links-box justify-content-around">
                            <a rel="nofollow noopener noreferrer" target="_blank" v-if="props.rowData.url"
                               :href="props.rowData.url"
                               title="لینک فروشگاه شما">
                                <i class="it it-store"></i>
                            </a>
                            <a rel="nofollow noopener noreferrer" target="_blank" v-else-if="props.rowData.bot_url"
                               :href="props.rowData.bot_url"
                               title="لینک فروشگاه شما">
                                <i class="it it-store"></i>
                            </a>
                            <a title="لینک آی تی بازار"
                               :href="$store.state.siteUrl + 'p_'+props.rowData.product.id+'.aspx'"
                               target="_blank">
                                <i class="it it-review"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </template>
            <template slot="last_update" slot-scope="props">
                <div class="d-flex flex-column">
                    <span>
                        {{ props.rowData.last_update.split(' ')[0] }}
                    </span>
                    <span class="fade-text">
                        {{ last_update_labels[props.rowData.last_update.split(' ')[1]] }}
                    </span>
                </div>
            </template>
            <div slot="updated_at" slot-scope="props">
                {{ props.rowData.updated_at_fa.substr(0, 10) }}
            </div>
            <div slot="amount" slot-scope="props">
                <template v-if="props.rowData.status !== 's'">
                    <my-money-input
                        class="d-flex"
                        :title="last_updated_by[props.rowData.last_updated_by]['title']"
                        :icon-class="props.rowData.last_updated_by === 'MAN' ? 'it it-user-login' : 'it it-bot-icon-75'"
                        :value="props.rowData.amount.toString()"
                        @change="(v) => changePrice(v, props.rowData, props.rowIndex)"
                    />
                </template>
                <template v-else>
                    <my-money-input
                        :disabled="true"
                        class="d-flex"
                        :title="last_updated_by[props.rowData.last_updated_by]['title']"
                        :icon-class="props.rowData.last_updated_by === 'MAN' ? 'it it-user-login' : 'it it-bot-icon-75'"
                        :value="props.rowData.amount.toString()"
                        @change="(v) => changePrice(v, props.rowData, props.rowIndex)"
                    />
                </template>
            </div>
            <div slot="num_violations" slot-scope="props" class="font-weight-bold">
            <span :class="[violationStatuses[props.rowData.num_violations]['color']]">
                {{ props.rowData.num_violations }}
            </span>
            </div>
            <template slot="robot" slot-scope="props">
            <span v-if="props.rowData.bot_url" :title="bot_statuses[props.rowData.bot_status]['title'] +
                (props.rowData.bot_status === 'r' ? ' (' + rejectBotComments[props.rowData.reject_bot_comment] + ')' : '')"
                  :class="[bot_statuses[props.rowData.bot_status]['color']]">
                    <i :class="['fa', 'fa-lg', bot_statuses[props.rowData.bot_status]['icon']]"></i>
            </span>
                <span v-else title="بدون ربات">
                <i :class="['it', 'it-warning-icon gray-color']"></i>
            </span>
            </template>
            <template slot="custom-actions" slot-scope="props">
                <template v-if="desktop">
                    <div class="d-flex pl-2 pr-2 actions-container">
                        <div
                            v-if="props.rowData.status !== 's'"
                            class="btn-box"
                            :title="statuses[props.rowData.status]['title']"
                            @click.prevent="publishItem(props.rowData, props.rowIndex)"
                            :class="[statuses[props.rowData.status]['color']]"
                            v-wave>
                            <i :class="['it', statuses[props.rowData.status]['icon']]"></i>
                        </div>
                        <div
                            v-else
                            class="btn-box"
                            :class="[statuses[props.rowData.status]['color']]"
                            :title="statuses[props.rowData.status]['title']">
                            <i :class="['it', statuses[props.rowData.status]['icon']]"></i>
                        </div>
                        <template v-if="props.rowData.status !== 's'">
                            <div class="btn-box blue-color"
                                 @click="$refs.pricing.showPricingBox(props.rowData.product,[])"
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
                        <template v-if="props.rowData.status !== 's' && props.rowData.num_violations < 2">
                            <div class="btn-box red-color" title="حذف"
                                 @click="$refs.pricing.showDestroyingPriceBox(props.rowData.product,[])"
                                 v-wave
                            >
                                <i class="it it-trash-icon"></i>
                            </div>
                        </template>
                        <template v-else>
                            <div class="btn-box red-color disabled">
                                <i class="it it-trash-icon"></i>
                            </div>
                        </template>
                    </div>
                </template>
                <template v-else>
                    <div class="cursor-pointer d-flex justify-content-center align-items-center">
                        <div v-if="props.rowData.status !== 's'" class="btn-box blue-color ml-0"
                             @click="$refs.pricing.showPricingBox(props.rowData.product,[])"
                             v-wave>
                            <i class="it it-edit-icon"></i>
                        </div>
                        <div v-else class="btn-box blue-color ml-0 disabled"
                             v-wave>
                            <i class="it it-edit-icon"></i>
                        </div>

                        <arrow-button
                            :current-data-id="props.rowData.id"
                            @clicked="onRowData(props.rowData)"></arrow-button>
                    </div>
                </template>
            </template>
        </my-list>
        <pricing-actions
            ref="pricing"
            @setData="pricingInfos"
            @reload="$refs.myList.$refs.vuetable.reload()"
        />
    </div>
</template>

<script>
import pricingActions from "../components/pricingActions";

import myMoneyInput from '../components/myMoneyInput';

import myList from '../components/myList'

import panelHeader from "../components/panelHeader";

import store from "../../../../store/store";

import arrowButton from "../components/arrowButton";

import Vue from 'vue';

import pricesListDetailRow from '../components/pricesListDetailRow';

Vue.component('prices-list-detail-row', pricesListDetailRow);

/****to parent****/
import mySelect from "../../../common/mySelect";
import popUpHeaderBox from "../components/popUpHeaderBox";
import myModal from "../components/myModal";

export default {
    name: 'pricesList',
    components: {
        myMoneyInput,
        myList,
        panelHeader,
        arrowButton,
        pricingActions,

        /***to parent***/
        mySelect,
        myModal,
        popUpHeaderBox
    },
    data: function () {
        let self = this;
        return {
            showFilters: false,
            /******to parent******/
            max_prices_count: 0,
            prices_count: 0,
            published_prices_count: 0,
            suspended_prices_count: 0,
            unpublished_prices_count: 0,
            pricing_infos: [],
            desktop: '',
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
            apiToken: localStorage.getItem('token'),
            options: [
                //////updated_at
                {
                    value: 'updated_at|desc',
                    text: 'بروزرسانی <span class="it it-back arrow-top"></span',
                    sortingOrder: {"sortField": "updated_at", "direction": "desc", "field": "__slot:last_update"}
                },
                {
                    value: 'updated_at|asc',
                    text: 'بروزرسانی  <span class="it it-back arrow-bottom"></span',
                    sortingOrder: {"sortField": "updated_at", "direction": "asc", "field": "__slot:last_update"}
                },
                //////amount
                {
                    value: 'amount|desc',
                    text: 'قیمت  <span class="it it-back arrow-top"></span',
                    sortingOrder: {"sortField": "amount", "direction": "desc", "field": "__slot:amount"}
                },
                {
                    value: 'amount|asc',
                    text: 'قیمت  <span class="it it-back arrow-bottom"></span',
                    sortingOrder: {"sortField": "amount", "direction": "asc", "field": "__slot:amount"}
                },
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
                //////clicks
                {
                    value: 'clicks|desc',
                    text: 'بازدید  <span class="it it-back arrow-top"></span',
                    sortingOrder: {"sortField": "clicks", "direction": "desc", "field": "clicks"}
                },
                {
                    value: 'clicks|asc',
                    text: 'بازدید  <span class="it it-back arrow-bottom"></span',
                    sortingOrder: {"sortField": "clicks", "direction": "asc", "field": "clicks"}
                },
            ],
            ////////////////////////pricing
            pageInfos: null,
            isShow: false,
            showPModal: false,
            showMModal: false,
            showDModal: false,
            currentRowData: null,
            currentData: {},
            searchedIds: null,
            ////////////////////////pricing


            /////////////own////////////
            loadingAjax: false,
            violationStatuses: {
                '0': {color: 'green-color', icon: 'fa-check-circle', title: ''},
                '1': {color: 'text-info', icon: 'fa-info-circle', title: ''},
                '2': {color: 'yellow-color', icon: 'fa-exclamation-triangle', title: ''},
                '3': {color: 'red-color', icon: 'fa-times-circle', title: ''},
                '4': {color: 'text-secondary', icon: 'fa-minus-circle', title: ''},
            },
            statuses: {
                'p': {color: 'green-color', icon: 'it-check_circle_outline', title: 'فعال'},
                'u': {color: 'red-color', icon: ' it-cancel1', title: 'غیر فعال'},
                's': {color: 'yellow-color', icon: 'it-remove_circle_outline', title: 'معلق'},
            },
            bot_statuses: {
                'a': {color: 'green-color', icon: 'fa-check-circle', title: 'تایید شده'},
                'p': {color: 'yellow-color', icon: 'fa-clock-o', title: 'منتظر بررسی'},
                'r': {color: 'red-color', icon: 'fa-times-circle', title: 'رد شده'},
            },
            rejectBotComments: {
                'bot-reject-comment-not-same': 'عدم تطابق کالا',
                'bot-reject-comment-redirect': 'ریدایرکت شدن لینک',
                'bot-reject-comment-differ-links': 'یکسان نبودن لینک ربات و لینک کالا',
                'bot-reject-comment-404-error': 'خطای 404',
                'bot-reject-comment-wrong-link': 'لینک اشتباه',
                'bot-reject-comment-not-response': 'عدم دریافت پاسخ مناسب از سرور و بازنشدن لینک',
                'bot-reject-no-online-buy': 'عدم امکان خرید اینترنتی',
                'bot-reject-stock-product': 'کالای استوک',
                'bot-reject-no-match-picture': 'عدم تطابق عکس با کالا',
                'bot-reject-no-part-number': 'فاقد پارت نامبر',
                'bot-reject-un-real-price': 'قیمت غیر واقعی',
                'bot-reject-defect-information': 'نقص اطلاعات'
            },
            last_updated_by: {
                'MAN': {color: 'btn-info', icon: 'fa-user', title: 'کاربر'},
                'BOT': {color: 'btn-success', icon: 'fa-android', title: 'ربات'},
            },
            last_update_labels: {
                'y': 'سال قبل',
                'm': 'ماه قبل',
                'd': 'روز قبل',
                'h': 'ساعت قبل',
                'i': 'دقیقه قبل',
                's': 'ثانیه قبل',
            },
            appendParams: {
                per_page: 10, status: '', bot_status: '', product_id: '', parent_category_id: '', category_id: '',
                brand_id: '', num_violations: '', last_updated_by: '', manual_prices: ''
            },

            filters: [
                {
                    name: 'status',
                    label: 'وضعیت انتشار',
                    disabledTitle: 'نتیجه ای پیدا نشد!',
                    options: function () {
                        return [
                            {text: 'فعال', value: 'p'},
                            {text: 'غیر فعال', value: 'u'},
                            {text: 'معلق', value: 's'},
                        ];
                    }
                },
                {
                    name: 'bot_status',
                    label: 'وضعیت ربات',
                    disabledTitle: 'نتیجه ای پیدا نشد!',
                    options: function () {
                        return [
                            {text: 'تایید شده', value: 'a'},
                            {text: 'منتظر بررسی', value: 'p'},
                            {text: 'رد شده', value: 'r'},
                        ];
                    }
                },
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
                {
                    name: 'num_violations',
                    label: 'وضعیت تخلف',
                    disabledTitle: 'نتیجه ای پیدا نشد!',
                    options: function () {
                        return [
                            {text: 'بدون تخلف', value: '0'},
                            {text: 'یک بار', value: '1'},
                            {text: 'دو بار', value: '2'},
                            {text: 'سه بار', value: '3'},
                            {text: 'چهار بار', value: '4'},
                        ];
                    }
                },
                {
                    name: 'last_updated_by',
                    label: 'بروزرسانی توسط',
                    disabledTitle: 'نتیجه ای پیدا نشد!',
                    options: function () {
                        return [
                            {text: 'ربات', value: 'BOT'},
                            {text: 'کاربر', value: 'MAN'},
                        ];
                    }
                },
                {
                    name: 'manual_prices',
                    label: 'نوع افزودن',
                    disabledTitle: 'نتیجه ای پیدا نشد!',
                    options: function () {
                        return [
                            {text: 'دستی', value: 'manual'},
                            {text: 'ربات سایت خوان', value: 'bot'},
                        ];
                    }
                },
            ],
        };
    },
    props: {
        currentRouteData: {
            type: Object,
            default() {
                return null;
            },
        },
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
        analytics: {
            type: String,
            default() {
                return '';
            }
        }
    },
    methods: {
        reformatVSelectData(placeholder, data, type, clearable) {
            const vSelectData = {
                placeholder: '',
                clearable: clearable,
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
        ///////////change to parent

        pricingInfos(array) {
            this.max_prices_count = array.max_prices_count
            this.prices_count = array.prices_count
            this.published_prices_count = array.published_prices_count
            this.suspended_prices_count = array.suspended_prices_count
            this.unpublished_prices_count = array.unpublished_prices_count
            this.pricing_infos = array.pricing_infos
        },
        showPricingBox(data, ids) {
            if (this.pageInfos.status === 'approved') {
                this.currentRowData = data;
                this.searchedIds = ids;
                this.showPModal = true;
            } else {
                this.showMModal = true;
            }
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
        /***********************/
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
        /****************new****************/
        refresh() {
            let self = this;

            if (self.$refs.myList && self.$refs.myList) {
                self.$refs.myList.getState();
                //self.$refs.myList.$refs.vuetable.reload();
            }
        },
        publishItem: function (data, index) {
            return this.$refs.myList.publishItem(data, index);
        },
        deleteItem: function (data, index) {
            return this.$refs.myList.deleteItem(data, index);
        },
        editItem: function (data, index) {
            return this.$refs.myList.editItem(data, index);
        },
        viewItem: function (data, index) {
            return this.$refs.myList.viewItem(data, index);
        },
        changePrice: function (v, data) {
            data.amount = v;
            this.uSPrice([data.id]);
        },
        uSPrice: function (arr) {
            let self = this;
            let ids = arr;
            let items = [];
            ids.forEach(function (id) {
                let found = self.$refs.myList.$refs.vuetable.tableData.find(function (el) {
                    if (el.id === id) return el;
                })
                if (found) {
                    items.push({id: found.id, amount: found.amount});
                }
            });
            self.loadingAjax = true;

            /*self.$root.gtag('event', 'Click', {
                'event_category': 'UpdatePrice',
                'event_label': self.analytics,
                'event_value': ids.length
            });*/

            axios['post']('update-seller-prices', {items: items})
                .then(function (response) {
                    self.loadingAjax = false;
                    self.refresh();
                    if (response.data.success) {
                        self.$root.toastr.success(response.data.success);
                    }
                    if (response.data.error) {
                        self.$root.toastr.error(response.data.error);
                    }
                    if (response.data.warning) {
                        self.$root.toastr.warning(response.data.warning);
                    }
                }).catch((error) => {
                self.$root.checkAuthorized(error);
                self.loadingAjax = false;
                if (error.response) {
                    if (error.response.status === 403) {
                        self.$root.toastr.error('شما مقدور به آپدیت قیمت ها نیستید، لطفا وضعیت حساب کاربری خود را چک کنید!');
                    } else {
                        self.$root.toastr.error(error.response.statusText);
                    }
                }
            });
        },

        uSPrices: function (bClear) {
            let self = this;
            let ids = self.$refs.myList.$refs.vuetable.selectedTo;
            let found = null;
            let items = [];
            ids.forEach(function (id) {
                found = self.$refs.myList.$refs.vuetable.tableData.find(function (el) {
                    if (el.id === id) return el;
                });
                if (found) {
                    items.push({id: found.id, amount: found.amount});
                }
            });
            if (ids.length === 0) {
                self.$swal({
                    title: 'خطا!',
                    text: 'ابتدا، یک یا چند قیمت را انتخاب کنید.',
                    icon: 'error',
                    showCancelButton: false,
                    confirmButtonText: 'متوجه شدم!',
                });
                return false;
            }
            self.$swal({
                title: ids.length + ' آیتم بروزرسانی خواهد شد. ادامه می دهید؟',
                icon: 'info',
                showCancelButton: true,
                confirmButtonText: 'ادامه می دهم',
                cancelButtonText: 'انصراف',
            }).then(function (result) {
                if (result.value) {
                    self.loadingAjax = true;

                    /*self.$root.gtag('event', 'Click', {
                        'event_category': 'UpdatePrice',
                        'event_label': self.analytics,
                        'event_value': ids.length
                    });*/

                    axios['post']('update-seller-prices', {items: items})
                        .then(function (response) {
                            self.loadingAjax = false;
                            self.refresh();
                            if (response.data.error) {
                                self.$root.toastr.error(response.data.error);
                            }
                            if (response.data.warning) {
                                self.$root.toastr.warning(response.data.warning);
                            }
                            if (response.data.success) {
                                self.$root.toastr.success(response.data.success);
                                self.$refs.myList.$refs.vuetable.selectedTo = [];
                                self.selectedCount = 0;
                                bClear();
                            }
                        })
                        .catch((error) => {
                            self.$root.checkAuthorized(error);
                            self.loadingAjax = false;
                            if (error.response) {
                                if (error.response.status === 403) {
                                    self.$root.toastr.error('شما مقدور به آپدیت قیمت ها نیستید، لطفا وضعیت حساب کاربری خود را چک کنید!');
                                } else {
                                    self.$root.toastr.error('', error.response.statusText);
                                }
                            }
                        });
                }
            }).catch(function () {
                self.$refs.myList.$refs.vuetable.selectedTo = [];
                self.selectedCount = 0;
                bClear();
            });
        },
        doFilterProduct: function (val) {
            this.appendParams.product_id = val;
            this.$refs.myList.doFilter();
        },
        checked() {
            alert('here')
        }
    },
    computed: {
        fields: function () {
            if (this.desktop) {
                return [
                    {
                        name: '__sequence',
                        title: '—',
                        titleClass: 'text-center title-box border-0 checkbox-box  p-2  position-relative',
                        dataClass: 'text-center border-top border-bottom-0 align-middle  p-0 ',
                        width: '1%',
                    },
                    {
                        name: '__checkbox',
                        titleClass: 'text-center title-box checkbox-box border-0   p-0  position-relative',
                        dataClass: 'text-center checkbox-box border-top border-bottom-0 align-middle pt-2 pb-2',
                        width: '1%',
                    },
                    {
                        name: '__slot:product_name',
                        title: 'کالا',
                        titleClass: 'text-center title-box border-0 text-nowrap p-3  position-relative',
                        dataClass: 'text-left border-top border-bottom-0 align-middle pt-2 pb-2',
                    },
                    {
                        name: '__slot:last_update',
                        title: 'بروزرسانی',
                        sortField: 'updated_at',
                        titleClass: 'text-center title-box border-0  p-3 position-relative',
                        dataClass: 'text-center border-top border-bottom-0 align-middle pt-2 pb-2',
                    },
                    {
                        name: '__slot:amount',
                        title: 'قیمت',
                        sortField: 'amount',
                        titleClass: 'text-center title-box border-0 text-nowrap p-3 position-relative',
                        dataClass: 'text-center border-top border-bottom-0 align-middle pt-2 pb-2',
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
                        name: 'clicks',
                        title: 'بازدید',
                        sortField: 'clicks',
                        titleClass: 'text-center title-box border-0  p-3 position-relative',
                        dataClass: 'text-center border-top border-bottom-0 align-middle pt-2 pb-2',
                        callback(val) {
                            return val.toLocaleString();
                        }
                    },
                    {
                        name: '__slot:robot',
                        title: 'ربات',
                        titleClass: 'text-center title-box border-0 p-3 position-relative',
                        dataClass: 'text-center border-top border-bottom-0 align-middle pt-2 pb-2',
                        width: '70px',
                    },
                    {
                        name: '__slot:custom-actions',
                        title: 'عملیات',
                        titleClass: 'text-center title-box border-0 p-3',
                        dataClass: 'text-center border-top border-bottom-0 align-middle pt-2 pb-2',
                        width: '1%',
                    },
                ];
            } else {
                return [
                    {
                        name: '__checkbox',
                        titleClass: 'text-center title-box checkbox-box border-0 p-3 rounded',
                        dataClass: 'text-center checkbox-box border-top border-bottom-0 align-middle pt-2 pb-2',
                        width: '1%',
                    },
                    {
                        name: '__slot:product_name',
                        title: 'کالا',
                        titleClass: 'text-center title-box border-0 text-nowrap p-3 opacity-0',
                        dataClass: 'text-left border-top border-bottom-0 align-middle pt-2 pb-2',
                    },
                    {
                        name: '__slot:custom-actions',
                        title: '—',
                        titleClass: 'text-center title-box border-0 p-3 opacity-0',
                        dataClass: 'text-center d-flex justify-content-end border-top border-bottom-0 align-middle pt-2 pb-2',
                        width: '1%',
                    },
                ]
            }
        },
        apiUrl: function () {
            return store.state.siteUrl + 'api/seller-dashboard/get-seller-related-prices-products';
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
        },
    },
    mounted() {
        this.closeRowDetails(false);
        this.desktop = this.$root.$data.desktop;
        this.getFilters(this.appendParams.q);
        // setTimeout(() => {
        //     $('.test').appendTo($('.checkbox-box'));
        // }, 1000);

    },
}
</script>

<style>
.form-select .vs__dropdown-menu {
    z-index: 1000;
    position: absolute;
    max-height: 150px !important;
}
</style>

<style lang="scss" scoped>
.filters-container {
    //margin-bottom: 40px;
    margin-bottom: 30px;
}

.filters-btn-container {
    margin: 0;
    left: 0;
    right: 0;
    position: absolute;
    bottom: 0;
    width: 100%;
    display: flex;
    justify-content: center;
    align-items: center;
    background-color: white;
    padding-top: 10px;
    padding-bottom: 10px;
    //box-shadow: 0 -1px 2px 0 rgba(0, 0, 0, 0.12);
    z-index: 50;
    //position: fixed;
    .store-btn {
        //margin: auto;
        margin-bottom: 15px;
    }
}

@media(max-width: 575px) {
    .filters-container {
        margin-bottom: 40px;
    }
    .filters-btn-container {
        position: fixed;
        box-shadow: 0 -1px 2px 0 rgba(0, 0, 0, 0.12);

        .store-btn {
            margin: auto;
        }
    }
}


.custom-actions {
    width: max-content;
}

.filters-box {
    background-color: white;
    padding: 0 10px 30px 10px;
    border-radius: 5px;
    margin: auto;
}

.btn-box {
    cursor: pointer
}


.warning-box {
    height: 100%;
    width: 100%;
    border-radius: 5px;
    background-color: #fffcee;
    padding: 0 10px;
    font-size: 14px;
    font-weight: normal;
    font-stretch: normal;
    font-style: normal;
    line-height: 1.79;
    letter-spacing: normal;
    text-align: right;
    color: #000;
    overflow-x: auto;

    ul {
        min-width: max-content;
        list-style-type: none;
        padding: 0;
        margin: 0;

        li {
            width: 100%;
        }
    }
}

.links-box {
    padding-right: 15px;
    transition: all 0.5s ease;

    span {
        cursor: pointer;

        &:hover {
            color: #d10808;
        }
    }
}

/********* here ***********/

.price-icon-bot {
    font-size: 17px;
}

/**********************/
.rotate {
    transform: rotate(180deg);
}

.arrow-down-btn {
    transition: all 0.5s ease;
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


.it-arrow-left {
    font-size: 8px;
    color: #3d3c3c;
}
</style>
