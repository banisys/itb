<template>
    <div class="container overflow-hidden" :style="[ ! desktop ? { padding:0, marginTop:0, marginBottom:'15px' } : '']">
        <h1 class="search-title" v-if="mainParams.q">
            نتیجه ی جستجو برای:
            <template v-if="mainParams.q">
                {{ mainParams.q }}
            </template>
            <template v-else>
                ()
            </template>
        </h1>
        <div class="row position-relative">
            <!------------------------>
            <div id="filters-box" class="col-xx-3 col-lg-4 col-lg-4 col-md-12 col-sm-12">
                <template v-if="desktop">
                    <filters
                        :class="[desktop ? 'row' : 'row slider-filters']"
                        :filters="currentFilters"
                        :params="mainParams"
                        :baseRequestsUrl="baseRequestsUrl"
                        :resetPrice="resetPrice"
                        :desktop="desktop"
                        :loadingFiltersMode="loadingFiltersMode"
                        @filters:changed="getData('filters')"
                        @filters:onPrice="getProducts('existence')"
                        @filters:onReset="resetData"
                        @filters:priceChanged="resetPrice=false"
                        @filters:onClear="refreshPrice"
                    ></filters>
                </template>
                <template v-else>
                    <my-modal
                        :open="showFilters"
                    >
                        <filters
                            style="padding-bottom: 80px"
                            :class="[desktop ? 'row' : 'slider-filters row pl-2 pr-2']"
                            :filters="currentFilters"
                            :params="mainParams"
                            :baseRequestsUrl="baseRequestsUrl"
                            :resetPrice="resetPrice"
                            :desktop="desktop"
                            :loadingFiltersMode="loadingFiltersMode"
                            @filters:changed="getData('filters')"
                            @filters:onReset="resetData"
                            @filters:priceChanged="resetPrice=false"
                            @filters:onClear="refreshPrice"
                            @close="showFilters = false"
                        ></filters>
                        <div
                            @click="showFilters=false"
                            class="apply-filters-box">
                            <button>اعمال فیلترها</button>
                        </div>
                    </my-modal>
                </template>
            </div>
            <!------------------------>
            <div class="col-xx-9 col-lg-8 col-lg-8 col-md-12 col-sm-12">
                <div class="col-sm-12 rounded bg-white pl-4 pr-4">
                    <div>
                        <div v-if="desktop" class="row pt-3 pb-3 position-relative border-bottom">
                            <div class="d-inline-block  pt-2 pb-2">
                                <div class="d-flex align-items-center justify-content-start">
                                    <i class="it it-sort-icon"></i>
                                    &nbsp;
                                    <span>مرتب سازی: </span>
                                </div>
                            </div>
                            <div class="d-inline-block">
                                <template v-if="mainParams.q">
                                    <button type="button" @click="onSort('most_relevant')"
                                            class="btn btn-sm ml-1 mt-1 mb-1"
                                            :class="[mainParams.sorting_type === 'most_relevant' ? 'btn-secondary' : 'btn-outline-secondary']">
                                        مرتبط‌ترین
                                    </button>
                                </template>

                                <button type="button" @click="onSort('newest')"
                                        class="btn btn-sm ml-1 mt-1 mb-1"
                                        :class="[mainParams.sorting_type === 'newest' ? 'btn-secondary' : 'btn-outline-secondary']">
                                    جدیدترین
                                </button>
                                <button type="button" @click="onSort('oldest')"
                                        class="btn btn-sm ml-1 mt-1 mb-1"
                                        :class="[mainParams.sorting_type === 'oldest' ? 'btn-secondary' : 'btn-outline-secondary']">
                                    قدیمی ترین
                                </button>
                                <button type="button" @click="onSort('cheapest')"
                                        class="btn btn-sm ml-1 mt-1 mb-1"
                                        :class="[mainParams.sorting_type === 'cheapest' ? 'btn-secondary' : 'btn-outline-secondary']">
                                    ارزان ترین
                                </button>
                                <button type="button" @click="onSort('costliest')"
                                        class="btn btn-sm ml-1 mt-1 mb-1"
                                        :class="[mainParams.sorting_type === 'costliest' ? 'btn-secondary' : 'btn-outline-secondary']">
                                    گران ترین
                                </button>
                            </div>
                            <div class="d-inline-block position-absolute pt-2 pb-2 text-secondary" style="left: 0">
                                <template v-if="currentData.total<2400">
                                    {{ currentData.total }}
                                    مورد یافت شد
                                </template>
                                <template v-else>
                                    نمایش
                                    تا
                                    {{ currentData.total }}
                                    مورد
                                </template>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-12" style="padding-left: 0.5rem;padding-right: 0.5rem" v-if="!desktop">
                                <div class="row pt-2 pb-2">
                                    <div class="col-6">
                                        <div class="d-inline-block  pt-2 pb-2" @click="showFilters = !showFilters"
                                             style="cursor: pointer">
                                            <div class="d-flex align-items-center justify-content-start">
                                                <i class="it it-filter"></i>
                                                &nbsp;
                                                <span>فیلتر ها</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6 text-right">
                                        <div class="d-inline-block  pt-2 pb-2" @click="showSorting = !showSorting"
                                             style="cursor: pointer">
                                            <div class="d-flex align-items-center justify-content-start">
                                                <i class="it it-sort-icon"></i>
                                                &nbsp;
                                                <span>مرتب سازی</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="border-top">
                                    <div class="row pt-2 pb-3">
                                        <div class="col-6 text-secondary d-flex">
                                            <template v-if="mainParams.q">نتیجه برای&nbsp;<span
                                                class="searched-text-box">"{{
                                                    mainParams.q
                                                }}"</span></template>
                                        </div>
                                        <div class="col-6 text-right text-secondary">
                                            <template v-if="currentData.total<2400">
                                                {{ currentData.total }}
                                                مورد یافت شد
                                            </template>
                                            <template v-else>
                                                نمایش
                                                تا
                                                {{ currentData.total }}
                                                مورد
                                            </template>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <template v-if="currentData.total">
                                <product
                                    :class="[desktop ? 'product-box pl-2 pr-2 pt-3 pb-3' : 'p-2']"
                                    :baseRequestsUrl=baseRequestsUrl
                                    v-for="(data,index) in currentData.data"
                                    :key="index"
                                    :data="data"
                                    :searchedIds="searchedIds"
                                    :desktop="desktop"
                                />
                            </template>
                            <template v-else>
                                <div class="m-auto pt-5 pb-5">

                                    <span v-if="loadingProductsMode">
                  در حال بارگذاری...
                                    </span>
                                    <span v-else>
               هیچ موردی یافت نشد!
                                    </span>
                                </div>
                            </template>
                        </div>
                    </div>
                    <div class="pagination-box row" :class="{'border-top' : desktop}">
                        <pagination
                            :paginationData="currentData"
                            :onEachSide="onEachSide"
                            :css="css.pagination"
                            @pagination:change-page="onChangePage"
                        >
                        </pagination>
                    </div>
                </div>
            </div>
        </div>
        <!------------------------>
        <sorting-box
            v-if="!desktop"
            @onSort="v => onSort(v)"
            @closed="showSorting = false"
            :sortingType="mainParams.sorting_type"
            :loadingProductsMode="loadingProductsMode"
            :open="showSorting"
            :desktop="desktop"
            :params="mainParams"
        ></sorting-box>
        <!------------------------>

        <div v-if="loadingProductsMode || loadingFiltersMode.length > 1" class="loading-ajax">در حال بارگذاری...</div>

    </div>
</template>

<script>
import Vue from "vue";
import VueModal from '@kouts/vue-modal'
import '@kouts/vue-modal/dist/vue-modal.css'

Vue.component('Modal', VueModal)
import filters from "./components/filters";

import product from "./components/product";

import pagination from "../../common/pagination"

import slideBar from "./components/slideBar";

import sortingBox from "./components/sortingBox";

import myModal from "./components/myModal";

export default {
    name: 'site-search',
    components: {filters, product, pagination, slideBar, sortingBox, myModal},
    data: function () {
        return {
            route: window.location.hash,
            inProgress: [],
            deleted: '',
            mounted: false,
            windowInnerHeight: window.innerHeight,
            windowInnerWidth: window.innerWidth,
            loadingProductsMode: false,
            loadingFiltersMode: ['general'],
            priceChangers: [],
            showFilters: false,
            showSorting: false,
            desktop: true,
            resetPrice: false,
            urlParams: [],
            searchedIds: [],
            mainParams: {
                q: "",
                per_page: 24,
                page: 1,
                max_price: 0,
                min_price: 0,
                existence: false,
                parent_category_id: null,
                category_id: null,
                brand_id: null,
                get_filters: true,
                sorting_type: 'most_relevant',
                attributes: [],
            },
            baseRequestsUrl: window.location.origin + '/api',
            currentData: {},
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
            products: [],
            css: {
                pagination: {
                    containerBoxClass: 'pagination-container',
                    wrapperMainBoxClass: '',
                    wrapperInfoBoxClass: '',
                    mainBoxClass: 'pagination-main-box rounded',
                    infoBoxClass: 'pagination-info-box',
                    activeClass: 'active-pagination-number-box',
                    disabledClass: 'disabled-pagination-arrow-box rounded',
                    pageClass: 'pagination-number-box pagination-btn rounded',
                    linkClass: 'pagination-arrow-box pagination-btn',
                    icons: {prev: '', next: '',},
                },
            },
            title: ''
        };
    },
    props: {
        launching_results: {
            type: Object,
            default() {
            }
        },
        launching_filters: {
            type: Object,
            default() {
            }
        },
    },
    methods: {
        refreshPrice(v) {
            this.deleted = v;
            this.mainParams.max_price = null
            this.mainParams.min_price = null
        },
        checkWindowSize() {
            this.windowInnerWidth = window.innerWidth;
            window.innerWidth < 992 ? this.desktop = false : this.desktop = true;
            if (this.desktop) {
                this.showFilters = false;
                this.showSorting = false;
            }
        },
        onResize() {
            if (this.mounted) {
                this.checkWindowSize()
            }
        },
        resetData() {
            let dParams = this.dParams();
            dParams.q = this.mainParams.q;
            if (!dParams.q) {
                dParams.sorting_type = 'newest';
            }
            this.mainParams = dParams;
            this.mainParams.get_filters = false;
            this.getProducts('reset-data');
            this.getFilters('price');
            //this.resetPriceSettings()
        },
        dParams() {
            return {
                q: "",
                per_page: 24,
                page: 1,
                max_price: 0,
                min_price: 0,
                existence: false,
                parent_category_id: null,
                category_id: null,
                brand_id: null,
                get_filters: true,
                sorting_type: 'most_relevant',
                attributes: [],
            }
        },
        onChangePage(page) {
            this.mainParams.total = this.currentData.total;
            this.mainParams.page = page;
            this.getProducts('on-change-page');
        },
        setUrlParams() {
            const url = new URL(window.location);
            Object.entries(this.mainParams).forEach(([key, value]) => {
                if (this.dParams()[key] !== value && key !== 'get_filters' && key !== 'total' && key !== 'type' && key !== 'attributes' && value !== "" && value !== null) {
                    if (key === 'max_price' || key === 'min_price') {
                        if (this.mainParams.existence) {
                            if (typeof value !== "undefined") {
                                url.searchParams.set(key, value)
                            }
                        } else {
                            url.searchParams.delete(key)
                        }
                    } else {
                        url.searchParams.set(key, value)
                    }
                } else {
                    if (key !== 'q') {
                        url.searchParams.delete(key)
                    } else if (!this.mainParams.q) {
                        url.searchParams.delete(key)
                    }
                }
            });
            //<=========== attr
            let attrValCount = 0;
            if (this.mainParams.attributes.length) {
                this.mainParams.attributes.forEach((v) => {
                    attrValCount += v.value.length;
                });
            }
            if (this.mainParams.attributes.length && attrValCount) {
                url.searchParams.set('attr', JSON.stringify(this.mainParams.attributes))
            } else {
                url.searchParams.delete('attr')
            }
            //<=========== attr
            window.history.pushState(this.mainParams, '', url);
        },
        getUrlParams() {
            const url = new URL(window.location);
            Object.entries(this.mainParams).forEach(([key, value]) => {
                if (url.searchParams.has(key)) {
                    let val = url.searchParams.get(key);
                    if (!isNaN(val) && val !== "") {
                        val = parseInt(val)
                    }
                    switch (val) {
                        case "false":
                            val = false;
                            break;
                        case "true":
                            val = true;
                            break;
                        default:
                            val
                    }
                    this.mainParams[key] = val;
                }
            });
            if (url.searchParams.has('attr')) {
                let attr = url.searchParams.get('attr');
                this.mainParams.attributes = JSON.parse(attr);
                //console.log(this.mainParams.attributes)
            }
            this.mainParams.get_filters = true;
        },
        setNewPriceData(price) {
            let minPrice = price.minPrice;
            let maxPrice = price.maxPrice;
            let dMinPrice = price.dMinPrice;
            let dMaxPrice = price.dMaxPrice;
            this.currentFilters.price = {
                minPrice: minPrice,
                maxPrice: maxPrice,
                dMinPrice: dMinPrice,
                dMaxPrice: dMaxPrice,
            }
            this.resetPrice = true
            this.mainParams.min_price = dMinPrice;
            this.mainParams.max_price = dMaxPrice;
            this.loadingFiltersMode = this.removeArrayByValue(this.loadingFiltersMode, 'price');
        },
        resetPriceSettings() {
            let dMinPrice = this.currentFilters.price.minPrice;
            let dMaxPrice = this.currentFilters.price.maxPrice;
            this.resetPrice = true;
            this.mainParams.min_price = dMinPrice
            this.mainParams.max_price = dMaxPrice
        },
        setPageData(results, filters) {
            if (results) {
                this.currentData = results.products;

                let urls = []
                for (let i = 0; i < 4; i++) {
                    urls.push(`${this.$store.state.siteUrl}p_${results.products.data[i]?.id}.aspx`)
                }

                this.$root.prerender(urls)
            }
            if (filters.status) {
                if (this.loadingFiltersMode.includes('parent-category') || this.loadingFiltersMode.includes('general')) {
                    this.loadingFiltersMode = this.removeArrayByValue(this.loadingFiltersMode, 'parent-category');
                    this.priceChangers = this.removeArrayByValue(this.priceChangers, 'parent-category');
                    this.currentFilters.categories = filters.categories;
                    this.currentFilters.subcategories = filters.subcategories;
                    this.setNewPriceData(filters.price);
                }
                if (this.loadingFiltersMode.includes('attribute') || this.loadingFiltersMode.includes('general')) {
                    this.loadingFiltersMode = this.removeArrayByValue(this.loadingFiltersMode, 'attribute');
                    this.priceChangers = this.removeArrayByValue(this.priceChangers, 'attribute');
                    /*******0020******/
                    this.currentFilters.attributes = filters.attributes;
                    /*******0020******/
                    this.setNewPriceData(filters.price);
                }
                if (this.loadingFiltersMode.includes('brand') || this.loadingFiltersMode.includes('general')) {
                    this.loadingFiltersMode = this.removeArrayByValue(this.loadingFiltersMode, 'brand');
                    this.priceChangers = this.removeArrayByValue(this.priceChangers, 'brand');
                    //this.currentFilters.attributes = filters.attributes;
                    this.currentFilters.brands = filters.brands;
                    this.setNewPriceData(filters.price);
                }
                if (this.loadingFiltersMode.includes('price')) {
                    this.loadingFiltersMode = this.removeArrayByValue(this.loadingFiltersMode, 'price');
                    this.setNewPriceData(filters.price);
                }
                this.loadingFiltersMode = this.removeArrayByValue(this.loadingFiltersMode, 'general');
            }
        },
        removeArrayByValue(arr) {
            var what, a = arguments, L = a.length, ax;
            while (L > 1 && arr.length) {
                what = a[--L];
                while ((ax = arr.indexOf(what)) !== -1) {
                    arr.splice(ax, 1);
                }
            }
            return arr;
        },
        async getProducts(from) {
            try {
                this.inProgress.push(from)
                this.loadingProductsMode = true;
                await axios.get(this.$store.state.siteUrl + 'api/search/products/public?page=' + this.mainParams.page, {
                    params: this.mainParams
                }).then(response => {
                    // response.data.filters
                    this.setPageData(response.data, {status: false});
                    this.setUrlParams();
                    // $('.breadcrumb-item').last().children('a').text(this.mainParams.q).attr("href", window.location.href)
                    //   this.getFilters('parent-category');
                });
                // if (from === 'general') {
                //   await this.getFilters('general')
                // }
                this.loadingProductsMode = false;
                this.inProgress = this.removeArrayByValue(this.inProgress, from);
            } catch (error) {
                this.loadingProductsMode = false;
                this.inProgress = this.removeArrayByValue(this.inProgress, from);
                if (error.response.status === 429) {
                    this.$root.toastr.error('درخواست بیش از حد مجاز!')
                } else {
                    this.$root.toastr.error('خطای غیر منتظره!')
                }
            }
        },
        async getFilters(type) {
            try {
                this.mainParams.type = type;
                if (!this.priceChangers.includes(this.mainParams.type) && this.mainParams.type !== 'price') {
                    this.priceChangers.push(this.mainParams.type);
                }
                if (!this.loadingFiltersMode.includes(this.mainParams.type)) {
                    this.loadingFiltersMode.push(this.mainParams.type);
                }
                await axios.get(this.$store.state.siteUrl + 'api/search/filters/public?page=' + this.mainParams.page, {
                    params: this.mainParams
                }).then(response => {
                    //response.data.filters
                    this.setPageData(null, response.data);
                    this.setUrlParams();
                });
            } catch (error) {
                this.loadingFiltersMode = [];
                if (error.response.status === 429) {
                    this.$root.toastr.error('درخواست بیش از حد مجاز!')
                } else {
                    this.$root.toastr.error('خطای غیر منتظره!')
                }
            }
        },
        getData(from) {
            if (from === 'filters') {
                this.mainParams.page = 1;
            }
        },
        async archiveSearchedString(q) {
            try {
                if (!q || q === '') {
                    return;
                }
                let searchedString = localStorage.getItem('searchedString');
                if (!searchedString) {
                    searchedString = {
                        searched: {
                            searchedSentences: [],
                            searchedWords: [],
                        },
                        suspended: [],
                    };
                } else {
                    searchedString = JSON.parse(searchedString)
                }
                searchedString.suspended = [];
                let txt = q;
                txt = txt.replace(/\s+/g, ' ').trim();
                const arr = txt.split(" ");
                if (!searchedString.searched.searchedSentences.includes(txt) && arr.length > 1) {
                    searchedString.searched.searchedSentences.push(txt);
                    searchedString.suspended.push(txt);
                }
                Array.from(arr).forEach((item) => {
                    if (!searchedString.searched.searchedWords.includes(item)) {
                        searchedString.searched.searchedWords.push(item);
                        searchedString.suspended.push(item);
                    }
                });
                if (searchedString.suspended.length) {
                    let response = await axios.post(this.$store.state.siteUrl + 'api' + '/search/searched',
                        {
                            suspended: searchedString.suspended,
                            searched: q
                        },);
                    this.searchedIds = response.data.ids;
                    localStorage.setItem('searchedString', JSON.stringify(searchedString))
                }
            } catch (error) {
            }
        },
        onSort(type) {
            // if (type === 'cheapest' || type === 'costliest') { }
            this.mainParams.page = 1;
            this.mainParams.sorting_type = type;
            this.getProducts('on-sort');
        },
        strChanged(q) {
            document.title = 'نتیجه ی جستجو برای ' + q + '-' + 'آی تی بازار';
            let url = new URL(window.location.origin + '/search')
            if (q) {
                url.searchParams.append('q', q);
                url.searchParams.set('q', q);
                this.archiveSearchedString(q);
            }
            window.history.pushState({}, null, url);
            this.mainParams.q = q;
        },
        allowToRun(arr) {
            let exists = false;
            arr.forEach((item, index) => {
                if (this.inProgress.includes(item)) {
                    exists = true;
                }
            });
            return !exists;
        },
        onLoad() {
            if (!this.mainParams.q) {
                if (this.mainParams.sorting_type === 'most_relevant') {
                    this.mainParams.sorting_type = 'newest';
                }
            }
            this.getUrlParams(); //=> Get params from the url
            this.mainParams.page = 1;
            this.getProducts('general'); //=> Get data from received params
            this.getFilters('general')
            if (this.mainParams.q) {
                this.archiveSearchedString(this.mainParams.q);
            }
            this.checkWindowSize()
            setTimeout(() => {
                this.checkWindowSize()
            }, 500);
        },
    },
    computed: {
        onEachSide() {
            if (window.innerWidth < 450) {
                return 1
            } else {
                return 2
            }
        },
        /************PARAMS***********/
        q() {
            return this.mainParams.q
        },
        parentCategoryId() {
            return this.mainParams.parent_category_id
        },
        categoryId() {
            return this.mainParams.category_id
        },
        brandId() {
            return this.mainParams.brand_id
        },
        attributes() {
            return this.mainParams.attributes
        },
        existence() {
            return this.mainParams.existence
        },
        /************PARAMS***********/
    },
    watch: {
        mainParams: {
            handler(v) {
                //console.log(v)
            },
            deep: true
        },
        q(v) {
            if (!v) {
                if (this.mainParams.sorting_type === 'most_relevant') {
                    this.mainParams.sorting_type = 'newest';
                }
            } else {
                this.mainParams.sorting_type = 'most_relevant';
            }

            if (v && v !== '') {
                if (this.allowToRun(['reset-data', 'general'])) {
                    this.getProducts('q');
                    this.getFilters('price');
                }
            } else {
                this.getProducts('q');
                this.getFilters('price')
            }


        },
        parentCategoryId(v) {
            if (v && v !== '') {
                if (this.allowToRun(['reset-data', 'general'])) {
                    this.mainParams.existence = false;
                    this.getProducts('parent-category');
                    this.getFilters('price')
                }
            } else if (this.deleted === 'parent-category') {
                this.getFilters('price')
            }
        },
        categoryId(v) {
            if (v && v !== '') {
                if (this.allowToRun(['reset-data', 'general'])) {
                    this.mainParams.existence = false;
                    this.getProducts('category');
                    this.getFilters('attribute')
                }
            } else if (this.deleted === 'category') {
                this.getFilters('price')
            }
        },
        priceChangers(v) {
            if (v && !v.length) {
                //this.refreshPrice();
            }
        },
        brandId(v) {
            if (v && v !== '') {
                if (this.allowToRun(['reset-data', 'general'])) {
                    this.mainParams.existence = false;
                    this.getProducts('brand-id');
                    this.getFilters('price');
                }
            } else if (this.deleted === 'brand') {
                this.getProducts('category');
                this.getFilters('price')
            }
        },
        attributes: {
            handler(v) {
                if (v && v !== '') {
                    if (this.allowToRun(['reset-data', 'general', 'parent-category', 'category'])) {
                        this.mainParams.existence = false;
                        this.getProducts('attribute');
                        this.getFilters('price');
                    }
                } else if (this.deleted === 'brand') {
                    this.getFilters('price')
                }
            },
            deep: true
        },
        existence() {
            if (this.allowToRun(['reset-data', 'general'])) {
                this.getProducts('existence');
            }
        },
        '$store.state.search.changed': function () {
            this.strChanged(this.$store.state.search.params.q)
        }
    },
    mounted() {
        //<====>
        //window.addEventListener('popstate', async (event) => {this.mainParams = this.dParams();}, false);
        this.mounted = true;
        //<====>
        this.onLoad()
        window.addEventListener('resize', this.onResize);

    },
    beforeDestroy() {
        window.removeEventListener('resize', this.onResize);
    },
}
</script>
<style lang="scss" scoped>
.search-title {
    font-size: 16px;
    font-weight: 500;
    font-stretch: normal;
    font-style: normal;
    line-height: 1.69;
    letter-spacing: normal;
    text-align: right;
    color: #000;
    width: 100%;
    text-overflow: ellipsis;
    overflow: hidden;
    height: max-content;
    white-space: nowrap;
}

.apply-filters-box {
    z-index: 1000;
    position: absolute;
    bottom: 0;
    width: 100%;
    margin: auto;
    justify-content: center;
    align-content: center;
    display: flex;
    padding: 20px 10px 20px 10px;
    box-shadow: 0 -1px 0px 0 rgba(0, 0, 0, .12);
    background-color: white;

    button {
        background-color: #a62626;
        border: 1px solid transparent;
        border-radius: .25rem;
        color: #fff;
        cursor: pointer;
        height: 2.5rem;
        outline: none;
        width: 100%;
    }
}

.cover {
    cursor: not-allowed;
    z-index: 1;
    position: absolute;
    background-color: black;
    opacity: 0.1;
    top: -2px;
    bottom: -2px;
    left: 0px;
    right: 0px;
}

.loading-ajax {
    top: 0;
    right: 0;
    left: 0;
    width: max-content;
    margin: auto;
}

.searched-text-box {
    width: 55px;
    display: inline-block;
    overflow: hidden;
    white-space: nowrap;
    text-overflow: ellipsis;
}

.it-sort-icon {
    transform: rotateY(180deg);
    font-size: 20px;
    font-weight: bolder;
}

/* XX => min-width: 1500px*/
/*EL => (min-width: 1300px) and (max-width: 1499px)*/
/*XL => (min-width: 1200px) and (max-width: 1299px)*/
/*LG => (min-width: 992px) and (max-width: 1199px)*/
/* MD => (min-width: 768px) and (max-width: 991px)*/
/* SM => (min-width: 576px) and (max-width: 767px)*/
/* TM => (min-width: 360px) and (max-width: 575px)*/
/* XS => (max-width: 359px)*/
.container {
    margin-top: 15px;
    margin-bottom: 15px;
}

.product-box {
    border-left: 1px solid #dee2e6;
    border-bottom: 1px solid #dee2e6;
}

.pagination-box {
    margin: -1px -15px auto -15px;
}

/*XS*/
@media (max-width: 359px) {
    .apply-filters-box {
        box-shadow: 0 -1px 2px 0 rgba(0, 0, 0, .12);
        position: fixed;
    }
    .filters-box {
        display: none;
    }
    .product-box:nth-child(n) {
        border-left: unset;
    }
}

/*XS*/
/*TM*/
@media (min-width: 360px) and (max-width: 575px) {
    .apply-filters-box {
        box-shadow: 0 -1px 2px 0 rgba(0, 0, 0, .12);
        position: fixed;
    }
    .filters-box {
        display: none;
    }
    .product-box:nth-child(n) {
        border-left: unset;
    }
}


/*TM*/
/*SM*/
@media (min-width: 576px) and (max-width: 767px) {
    .filters-box {
        display: none;
    }

    .product-box:nth-child(n) {
        border-left: unset;
    }
}

/*SM*/
/*MD*/
@media (min-width: 768px) and (max-width: 991px) {
    .filters-box {
        display: none;
    }
    .product-box:nth-child(2n) {
        border-left: unset;
    }
}

/*MD*/
/*LG*/
@media (min-width: 992px) and (max-width: 1199px) {
    .product-box:nth-child(2n) {
        border-left: unset;
    }
}

/*LG*/
/*XL*/
@media (min-width: 1200px) and (max-width: 1299px) {
    .product-box:nth-child(3n) {
        border-left: unset;
    }
}

/*XL*/
/*EL*/
@media (min-width: 1300px) and (max-width: 1499px) {
    .product-box:nth-child(3n) {
        border-left: unset;
    }
}

/*EL*/
/*XX*/
@media (min-width: 1500px) {
    .product-box:nth-child(4n) {
        border-left: unset;
    }
}

/*XX*/
</style>
