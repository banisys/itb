<template>
  <div class="pb-3">
    <panel-header :icon="currentRouteData ? currentRouteData.icon : ''" :title="'ربات سایت خوان'"/>
    <div>
      <div class="row">
        <div class="col-xx-6 col-lg-12 mt-3">
          <div class="row">
            <div class="col-6  sb-statistics-box">
              <div
                  class="s-b d-flex justify-content-around align-items-center flex-column pr-2 pl-2 h-100"
                  style="height: 100%;border: 2px solid #f1f1f1;">
                <div>کالا های انتخاب شده</div>
                <div class="progress-bar position-relative w-90">
                  <div
                      :style="{width:(statistics.stateStatusSelectS/statistics.max) * 100 + '%'}"
                      style="width: 0"
                      class="position-absolute">
                  </div>
                </div>
                <div class="s-b-num">{{ statistics.stateStatusSelectS }}/{{ statistics.max }}</div>
              </div>
            </div>
            <div class="col-6  sb-statistics-box">
              <div
                  class="s-b d-flex justify-content-around align-items-center flex-column pr-2 pl-2 h-100">
                <div>حداکثر تعداد تغییرات</div>
                <div class="progress-bar position-relative" style="width: 100%">

                  <div
                      :style="{width:(statistics.product_changes_count/statistics.max_product_changes_count) * 100 + '%'}"
                      style="width: 0"
                      class="position-absolute">
                  </div>
                </div>
                <div class="s-b-num">{{
                    statistics.product_changes_count
                  }}/{{ statistics.max_product_changes_count }}
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-xx-6 col-lg-12">
          <div class="row">
            <div class="col-md-3 col-6 mt-3">
              <div class="detail-box">
                <div class="title-box  d-flex justify-content-center align-items-center gray-bg-color">
                  کالاهای سایت شما
                </div>
                <div class="content-box d-flex justify-content-center align-items-center">
                  {{ statistics.all }}
                </div>
              </div>
            </div>
            <div class="col-md-3 col-6 mt-3">
              <div class="detail-box">
                <div class="title-box  d-flex justify-content-center align-items-center green-bg-color">
                  کالاهای قابل انتخاب
                </div>
                <div class="content-box d-flex justify-content-center align-items-center">
                  {{ statistics.stateStatusSelectPS }}
                </div>
              </div>
            </div>
            <div class="col-md-3 col-6 mt-3">
              <div class="detail-box">
                <div class="title-box d-flex justify-content-center align-items-center red-bg-color">
                  کالاهای رد دائم
                </div>
                <div class="content-box d-flex justify-content-center align-items-center">
                  {{ statistics.stateStatusSelectPR }}
                </div>
              </div>
            </div>
            <div class="col-md-3 col-6 mt-3">
              <div class="detail-box">
                <div class="title-box d-flex justify-content-center align-items-center yellow-bg-color">
                  کالاهای رد موقت
                </div>
                <div class="content-box d-flex justify-content-center align-items-center">
                  {{ statistics.stateStatusSelectTR }}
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
          :sorting-positions="['top','bottom']"
          :per-pages-positions="['bottom']"
          :show-params-bar="false"
          :show-sorting="false"
          :append-params="appendParams"
          :default-custom-actions="['view', 'update', 'delete']"
          search
          :per-pages="[{text:'نمایش تا 10 نتیجه',value:10},{text:'نمایش تا 30 نتیجه',value:30},{text:'نمایش تا 90 نتیجه',value:90},{text:'نمایش تا 270 نتیجه',value:270}]"
          table-class="table-responsive table-sm table-hover"
          :filters="filters"
          :sort-order="[{sortField: 'title', direction: 'asc', field: '__slot:title'}]"
          detail-row-component="seller-sb-product-detail-row"
          :sorting-options="options"
      >
        <template slot="top"
                  slot-scope="{onSearch,resetFilter,onFilter,doSort,sortingOrder,sortingReformatVSelectData}">
          <div class="search-box">
            <div class="row">
              <div class="mt-3 col-xx-8 col-xl-6 col-md-12 col-tm-12">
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
                  <div
                      class="advanced-search-text-box d-flex justify-content-center align-items-center">
                    پاکسازی فیلترها
                  </div>
                  <div
                      class="advanced-search-icon-box  d-flex justify-content-center align-items-center">
                    <span class="it it-trash-icon red-color"></span>
                  </div>
                </div>
              </div>
              <div class="mt-3 col-xx-2 col-xl-3 col-md-4 col-tm-12">
                <div @click="showAlert = ! showAlert"
                     class="advanced-search-box  d-flex justify-content-between align-items-center overflow-hidden"
                     v-wave>
                  <div
                      class="advanced-search-text-box d-flex justify-content-center align-items-center">
                    راهنما
                  </div>
                  <div
                      class="advanced-search-icon-box  d-flex justify-content-center align-items-center">
                    <span class="it it-info-icon blue-color"></span>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="row mt-2">
            <template v-for="filter in filters">
              <div class="col-sm-12 col-lg-3 mt-2 mb-1">
                <my-select
                    :vSelectData="reformatVSelectData(filter.label,filter.options)"
                    @change="v => onFilter(v,{name:filter.name})"
                    :value="appendParams[filter.name]"
                />
              </div>
            </template>
            <div class="col-sm-12 col-lg-3 mt-2 mb-1">
              <my-select
                  :vSelectData="reformatVSelectData('دسته بندی',categories)"
                  @change="v => onFilter(v,{name:'sb_category_id'})"
                  :value="appendParams['sb_category_id']"
              />
            </div>
            <div class="col-sm-12 col-lg-3 mt-2 mb-1">
              <my-select
                  :vSelectData="sortingReformatVSelectData('ترتیب بندی',options,false,false)"
                  @change="doSort"
                  :value="sortingOrder[0].sortField + '|' + sortingOrder[0].direction"
              />
            </div>
          </div>
        </template>
        <template slot="title" slot-scope="props">
          <div class="d-flex justify-content-between">
            <div class="d-flex flex-column">
              <div class="product-name mt-0 mb-0">
                <ul>
                  <li class="d-flex align-items-center">
                    <a :href="props.rowData.permalink" target="_blank">
                      <template v-if="props.rowData.thumbnail_filename">
                        <img width="49" height="45"
                             :src="$store.state.siteUrl + 'uploadfiles/temp/sb-products/' + props.rowData.user_id + '/' + props.rowData.thumbnail_filename"
                             class="border"
                             loading="lazy">
                      </template>
                      <template v-else>
                        <img width="49" height="45"
                             :src="$store.state.siteUrl + 'dist/images/no-image-i.jpg'"
                             class="icon-image border"/>
                      </template>
                    </a>
                  </li>
                  <li class="d-flex flex-column num-en justify-content-center"
                      :class="[desktop ? 'ml-3' : 'ml-1 mr-1']">
                    <span class="text-box">  {{ props.rowData.title }}</span>
                  </li>
                </ul>
              </div>
            </div>
          </div>
        </template>
        <template slot="external-link" slot-scope="props">
          <div class="d-flex justify-content-center align-items-center pr-2 pl-3">
            <div class="d-xl-flex flex-column links-box justify-content-around">
              <!--d-none-->
              <a rel="nofollow noopener noreferrer" target="_blank" v-if="props.rowData.permalink"
                 :href="props.rowData.permalink"
                 title="لینک فروشگاه شما">
                <i class="it it-store"></i>
              </a>
              <template v-if="props.rowData.product">
                <a title="لینک آی تی بازار" :href="props.rowData.product.link"
                   target="_blank">
                  <i class="it it-review"></i>
                </a>
              </template>
            </div>
          </div>
        </template>
        <template slot="price" slot-scope="props">
            {{ props.rowData.regular_price > 0 ? props.rowData.regular_price.toLocaleString() : 'ناموجود' }}
            <!--{{props.rowData.product && props.rowData.product.prices.length > 0 ? props.rowData.product.prices[0].amount.toLocaleString() : "ناموجود" }}-->
<!--          {{ props.rowData.sale_price.toLocaleString() }}-->
<!--          <span v-if="props.rowData.regular_price" class="text-danger line-through">-->
<!--                                        {{ props.rowData.regular_price.toLocaleString() }}-->
<!--                                    </span>-->
        </template>
        <template slot="select" slot-scope="props">
          <label class="custom-switch" :id="'select-' + props.rowData.id"
                 :title="canSelectLabel(props.rowData)">
            <template v-if="props.rowData.status === 'a' || props.rowData.status === 'pr' && props.rowData.select === 's'">
              <div class="d-block m-auto">
                <!--
                : props.rowData.mySelect
                "typeof props.rowData.mySelect == 'undefined' ? props.rowData.status === 'a' &&
                -->
                <my-single-scroll-check
                    @change="v => onSelect(v,props.rowData)"
                    :value="props.rowData.select === 's'"
                    v-model="props.rowData.mySelect"
                >
                </my-single-scroll-check>
              </div>
            </template>
            <template v-else>
              غیر فعال
            </template>
          </label>
        </template>
        <template slot="status" slot-scope="props">
          <template v-if="props.rowData.select === 's' && props.rowData.state === 'j'">
            <div
                class="pr-1 pl-1 text-white rounded m-auto"
                style="width: max-content"
                :class="[states[props.rowData.state]['color']]"
            >
              <i :class="['fa', states[props.rowData.state]['icon']]"></i>
            </div>
          </template>
          <template v-else-if="['pr', 'tr'].indexOf(props.rowData.status) !== -1">
            <div class="pr-1 pl-1 text-white rounded m-auto" style="width: max-content"
                 :class="[statuses[props.rowData.status]['color']]"
                 :title="rejectCauses(props.rowData)">
              <i :class="['fa', statuses[props.rowData.status]['icon']]"></i>
              <!--                        {{ statuses[props.rowData.status]['title'] }}-->
            </div>
          </template>
          <template v-else-if="props.rowData.status === 'a'">
                    <span title="قابل انتخاب" class="green-color">
                        <i class="fa fa-lg fa-check-circle"></i>
                    </span>
          </template>
        </template>
        <template slot="custom-actions" slot-scope="props">
          <div class="cursor-pointer d-flex justify-content-center align-items-center">
            <template v-if="props.rowData.status === 'a'  || props.rowData.status === 'pr' && props.rowData.select === 's'">
              <div class="d-block m-auto">
                <!--
                typeof props.rowData.mySelect == 'undefined' ? props.rowData.status === 'a' &&
                : props.rowData.mySelect
                -->
                <my-single-scroll-check
                    @change="v => onSelect(v,props.rowData)"
                    :value="props.rowData.select === 's'"
                    v-model="props.rowData.mySelect"
                >
                </my-single-scroll-check>
              </div>
            </template>
            <template v-else>
              <template v-if="props.rowData.select === 's' && props.rowData.state === 'j'">
                <span class="max-content" :class="['fa', states[props.rowData.state]['icon']]"></span>
              </template>
              <template v-else-if="['pr', 'tr'].indexOf(props.rowData.status) !== -1">
                                <span class="max-content" :title="rejectCauses(props.rowData)"
                                      :class="['fa', statuses[props.rowData.status]['icon'],statuses[props.rowData.status]['color']]"></span>
                <!--                        {{ statuses[props.rowData.status]['title'] }}-->
              </template>
              <template v-else-if="props.status === 'a'">
                                <span title="قابل انتخاب"
                                      class="max-content fa fa-lg fa-check-circle green-color max-content"></span>
              </template>
            </template>
            <arrow-button
                :current-data-id="props.rowData.id"
                @clicked="onRowData(props.rowData)"></arrow-button>
          </div>
        </template>
      </my-list>
      <my-modal
          :modal-key="'more-infos-modal'"
          :open="showAlert"
          :show-type="'slideDown'"
          @close="showAlert = false"
      >
        <div class="col-xx-9 bg-white col-sm-12 m-auto rounded" id="alert">
          <pop-up-header-box @close="showAlert = false" title="اطلاعات تکمیلی"/>
          <div>
            <ul class="p-0">
              <li class="d-flex pt-3 pb-3 border-bottom">
                <!--
                <div class="pr-1 pl-1 rounded d-flex align-items-center justify-content-center"
                     style="width: 70px;font-size: 20px;" :class="'blue-color'">
                    <i :class="['it', 'it-info-icon']"></i>
                </div>
                -->
                <div style="width: calc(100% - 70px)">
                  <!--<span class="blue-color" style="font-weight: bold">نکته:</span>-->
                  فقط کالاهایی را انتخاب کنید که می خواهید ربات آی تی بازار قیمت آن را نمایش دهد.
                  (حداکثر
                  {{ statistics.max }} کالا)
                </div>
              </li>
              <li class="d-flex pt-3 pb-3 border-bottom">
                <div
                    class="pr-1 pl-1 text-white rounded d-flex align-items-center justify-content-center"
                    style="width: 70px;font-size: 20px;" :class="'text-danger'">
                  <i :class="['fa', 'fa-close']"></i>
                </div>
                <div style="width: calc(100% - 70px)">
                  <span style="color: #c8041c/*changed-dc3545*/ !important;font-weight: bold">رد دائم:</span>
                  کالاهایی که وضعیت آنها با برچسب رد دائم مشخص شده است به دلایلی توسط کارشناس رد شده و
                  قابل
                  قیمت گذاری
                  در سایت آی تی بازار نیست.
                  برای دانستن علت رد شدن ماوس را روی برچسب رد دائم نگهدارید.
                </div>
              </li>
              <li class="d-flex pt-3 pb-3 border-bottom">
                <div class="pr-1 pl-1 rounded d-flex align-items-center justify-content-center"
                     style="width: 70px;font-size: 20px;color: rgb(241, 137, 0) !important">
                  <i :class="['fa', 'fa text-size-17 yellow-color fa-warning']"></i>
                </div>
                <div style="width: calc(100% - 70px)">
                  <span style="color: #f18900 !important;font-weight: bold">رد موقت:</span>
                  کالاهایی که وضعیت آنها با برچسب رد موقت مشخص شده است به دلایلی توسط کارشناس رد شده و
                  در
                  صورت
                  رفع شدن
                  علت، قابل قیمت گذاری در سایت آی تی بازار خواهد شد.
                  برای دانستن علت رد شدن ماوس را روی برچسب رد موقت نگهدارید.
                </div>
                <!--                         <span class="badge badge-warning"><i class="fa fa-close"></i>-->
                <!--                         رد موقت-->
                <!--                         </span>-->
                <!--                            کالاهایی که وضعیت آنها با برچسب رد موقت مشخص شده است به دلایلی توسط کارشناس رد شده و در صورت-->
                <!--                            رفع شدن-->
                <!--                            علت، قابل قیمت گذاری در سایت آی تی بازار خواهد شد.-->
                <!--                            برای دانستن علت رد شدن ماوس را روی برچسب رد موقت نگهدارید.-->
              </li>
              <li class="d-flex pt-3 pb-3 border-bottom">
                <div class="pr-1 pl-1 rounded d-flex align-items-center justify-content-center"
                     style="width: 70px;color: #00b930 !important">
                  <i :class="['fa', 'fa-lg fa-check-circle']"></i>
                </div>
                <div style="width: calc(100% - 70px)">
                  <span style="color: #00b930 !important;font-weight: bold">قابل انتخاب:</span>
                  کالاهایی که وضعیت آنها با برچسب قابل انتخاب مشخص شده است در وضعیت آزاد برای انتخاب
                  کردن قرار دارند.
                </div>
                <!--                         <span class="badge badge-warning"><i class="fa fa-close"></i>-->
                <!--                         رد موقت-->
                <!--                         </span>-->
                <!--                            کالاهایی که وضعیت آنها با برچسب رد موقت مشخص شده است به دلایلی توسط کارشناس رد شده و در صورت-->
                <!--                            رفع شدن-->
                <!--                            علت، قابل قیمت گذاری در سایت آی تی بازار خواهد شد.-->
                <!--                            برای دانستن علت رد شدن ماوس را روی برچسب رد موقت نگهدارید.-->
              </li>
              <li class="d-flex pt-3 pb-2">
                <div class="pr-1 pl-1 rounded d-flex align-items-center justify-content-center"
                     style="width: 70px">
                  <my-single-scroll-check value="true"></my-single-scroll-check>
                </div>
                <div style="width: calc(100% - 70px)">
                  کالاهای که انتخاب کرده اید، توسط ربات در بازه های زمانی منظم کراول شده و قیمت آن در
                  سایت
                  آی
                  تی بازار
                  نمایش داده می شود.
                </div>
              </li>
            </ul>
          </div>
        </div>
      </my-modal>
    </div>
  </div>
</template>

<script>
import panelHeader from "../components/panelHeader";
import Vue from 'vue';
import sellerSbProductDetailRow from '../components/sellerSbProductDetailRow';

Vue.component('seller-sb-product-detail-row', sellerSbProductDetailRow);
import myList from "../components/myList";
import RadialProgressBar from 'vue-radial-progress'
import mySelect from "../../../../components/common/mySelect";
// import store from "../../../../../store";
import mySingleScrollCheck from "../../../../components/common/mySingleScrollCheck";
import myModal from "../components/myModal";
import popUpHeaderBox from "../components/popUpHeaderBox";
import arrowButton from "../components/arrowButton";
//-----------------------here----------------------->
export default {
  components: {
    panelHeader,
    myList,
    RadialProgressBar,
    mySelect,
    mySingleScrollCheck,
    myModal,
    popUpHeaderBox,
    arrowButton
  },
  data() {
    return {
      desktop: '',
      categories: [],
      showAlert: false,
      apiToken: localStorage.getItem('token'),
      dirty: null,
      show: false,
      //showSwitch: false,
      select: false,
      options: [
        //////title
        {
          value: 'title|desc',
          text: 'عنوان کالای فروشگاه <span class="it it-back arrow-top"></span',
          sortingOrder: {"sortField": "title", "direction": "desc", "field": "__slot:title"}
        },
        {
          value: 'title|asc',
          text: 'عنوان کالای فروشگاه  <span class="it it-back arrow-bottom"></span',
          sortingOrder: {"sortField": "title", "direction": "asc", "field": "__slot:title"}
        },
        //////sale_price
        {
          value: 'sale_price|desc',
          text: 'قیمت  <span class="it it-back arrow-top"></span',
          sortingOrder: {"sortField": "sale_price", "direction": "desc", "field": "__slot:sale_price"}
        },
        {
          value: 'sale_price|asc',
          text: 'قیمت  <span class="it it-back arrow-bottom"></span',
          sortingOrder: {"sortField": "sale_price", "direction": "asc", "field": "__slot:sale_price"}
        },
        //////product_id
        /*
        {
            value: 'product_id|desc',
            text: 'کالای آی تی بازار  <span class="it it-back arrow-top"></span',
            sortingOrder: {"sortField": "product_id", "direction": "desc", "field": "__slot:product_id"}
        },
        {
            value: 'product_id|asc',
            text: 'کالای آی تی بازار  <span class="it it-back arrow-bottom"></span',
            sortingOrder: {"sortField": "product_id", "direction": "asc", "field": "__slot:product_id"}
        },
        */
        //////select
        {
          value: 'select|desc',
          text: 'انتخاب  <span class="it it-back arrow-top"></span',
          sortingOrder: {"sortField": "select", "direction": "desc", "field": "select"}
        },
        {
          value: 'select|asc',
          text: 'انتخاب  <span class="it it-back arrow-bottom"></span',
          sortingOrder: {"sortField": "select", "direction": "asc", "field": "select"}
        },
        //////status
        /*
        {
            value: 'status|desc',
            text: 'وضعیت  <span class="it it-back arrow-top"></span',
            sortingOrder: {"sortField": "status", "direction": "desc", "field": "status"}
        },
        {
            value: 'status|asc',
            text: 'وضعیت  <span class="it it-back arrow-bottom"></span',
            sortingOrder: {"sortField": "status", "direction": "asc", "field": "status"}
        },
        */
        //////id
        /*
        {
            value: 'id|desc',
            text: 'شناسه  <span class="it it-back arrow-top"></span',
            sortingOrder: {"sortField": "id", "direction": "desc", "field": "id"}
        },
        {
            value: 'id|asc',
            text: 'شناسه  <span class="it it-back arrow-bottom"></span',
            sortingOrder: {"sortField": "id", "direction": "asc", "field": "id"}
        },
        */
      ],
      statistics: {
        product_changes_count: null,
        max_product_changes_count: null,
        all: null,
        max: null,
        selected: null,
      },
      states: {
        'j': {title: 'منتظر بررسی', color: 'badge-warning', icon: 'fa-clock-o yellow-color'},
      },
      statuses: {
        'pr': {title: 'رد دائم', color: 'text-danger', icon: 'fa-lg fa-close'},
        'tr': {title: 'رد موقت', color: 'text-warning', icon: 'text-size-17 yellow-color fa-warning'},
      },
      appendParams: {select: '', status: 'a', per_page: 10,},
      filters: [
        {
          name: 'status',
          label: 'فیلتر وضعیت',
          options: [
            {name: 'کالاهای قابل انتخاب', value: 'a'},
            {name: 'کالاهای رد دائم', value: 'pr'},
            {name: 'کالاهای رد موقت', value: 'tr'},
          ]
        },
        {
          name: 'select',
          label: 'فیلتر انتخاب',
          options: [
            {name: 'کالاهای انتخاب شده', value: 's'},
            {name: 'کالاهای انتخاب نشده', value: 'u'},
          ],
        },
      ],
    }
  },
  methods: {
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
    manageSelections(obj) {
      obj.mySelect = obj.status === 'a' && obj.select === 's';
      return '';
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
        await axios.get('get-sb-categories').then(response => {
          this.categories = response.data;
        }).catch((e) => {
          this.$root.checkAuthorized(e);
        });
        this.$root.$data.generalLoadingMode = false;
      } catch (e) {
      }
    },
    /**********here**********/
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
    doFilterCategory(e) {
      this.appendParams.sb_category_id = e.target.value;
      this.table.refresh();
    },
    canSelectLabel(data) {
      if (data.status === 'tr') {
        return 'این کالا توسط کارشناس پذیرفته نشده و در صورت برطرف شدن علت، قابل انتخاب خواهد بود.';
      } else if (data.status === 'pr') {
        return 'این کالا توسط کارشناس پذیرفته نشده و غیر قابل انتخاب است!';
      } else {
        return '';
      }
    },
    rejectCauses(data) {
      let result = [];

      data.sb_reject_causes.forEach(function (el) {
        result.push(el.text);
      });

      return result.join("\n");
    },
    checkSelect(data) {
      return data.status === 'a' && data.select === 's';
    },
    onSelect(v, obj) {
      let self = this;
      let val = v ? 's' : 'u';
      axios['post']('sb-products/' + obj.id + '/select', {select: val})
          .then(() => {
            this.$refs.myList.$refs.vuetable.reload();
            self.fetchStatistics();
          })
          .catch((error) => {
            if (error.response.data.type) {
              let key = this.$store.state.siteUrl + 'api/seller-dashboard/get-seller-related-prices-products';
              let st = localStorage.getItem(key)
              if (st) {
                st = JSON.parse(localStorage.getItem(key));
                st.appendParams.manual_prices = 'manual'
                localStorage.setItem(key, JSON.stringify(st));
              } else {
                let state = {
                  appendParams: {
                    'manual_prices': 'manual'
                  },
                  currentPage: 1,
                  sortOrder: [{sortField: 'clicks', direction: 'desc', field: 'clicks'}]
                };
                localStorage.setItem(key, JSON.stringify(state));
              }
              let msg = error.response.data.message
              this.$root.toastr.options
              this.$root.toastr.options = {
                onclick: () => {
                  this.$router.push('/seller/prices-list')
                }, "positionClass": "toast-top-center"
              }
              this.$root.fireError(msg);
              // self.$root.fireError(msg);
            } else {
              this.$root.checkAuthorized(error);
              self.$root.fireError(error);
            }

          });
    },
    redirectPage() {
      this.$root.push('/seller/prices-list')
    },
    bulkSelect() {
      let self = this;

      let ids = self.table.selectedTo;

      self.$root.loading = true;
      axios['post']('api/seller-dashboard/sb-products/bulk-select', {ids: ids})
          .then(function (response) {
            self.$root.loading = false;
            self.table.selectedTo = [];

            self.list.refresh();
            self.fetchStatistics();

            window.setTimeout(function () {
              self.$root.toastr.success(response.data.message);
            }, 500);
          }).catch((e) => {
        this.$root.checkAuthorized(e);
      });
    },
    bulkUnselect() {
      let self = this;

      let ids = self.table.selectedTo;

      self.$root.loading = true;
      axios['post']('api/seller-dashboard/sb-products/bulk-unselect', {ids: ids})
          .then(function (response) {
            self.$root.loading = false;
            self.table.selectedTo = [];

            self.list.refresh();
            self.fetchStatistics();

            window.setTimeout(function () {
              self.$root.toastr.success(response.data.message);
            }, 500);
          }).catch((e) => {
        this.$root.checkAuthorized(e);
      });
    },
    fetchStatistics() {
      let self = this;
      axios['get']('sb-products/statistics')
          .then(function (response) {
            self.statistics = response.data.statistics;
          }).catch((e) => {
        this.$root.checkAuthorized(e);
      })
    },
    onLoaded() {
      /*let self = this;
      self.table.hideField(6);

      window.setTimeout(function () {
          self.table.showField(6);
      },);*/
    }
  },
  name: "bot",
  computed: {
    fields: function () {
      if (this.desktop) {
        return [
          {
            name: '__sequence',
            title: 'ردیف',
            titleClass: 'text-center title-box border-0 checkbox-box  p-2  position-relative',
            dataClass: 'text-center border-top border-bottom-0 align-middle pt-2 pb-2',
            width: '1%',
          },
          {
            name: '__slot:title',
            title: 'عنوان کالا در فروشگاه شما',
            sortField: 'title',
            titleClass: 'text-center title-box border-0 text-nowrap p-3  position-relative',
            dataClass: 'text-left border-top border-bottom-0 align-middle pt-2 pb-2',
            width: '50%',
          },
          {
            name: '__slot:external-link',
            title: '',
            sortField: 'title',
            titleClass: 'text-center title-box border-0 text-nowrap p-3  position-relative',
            dataClass: 'text-left border-top border-bottom-0 align-middle pt-2 pb-2',
          },
          {
            name: '__slot:price',
            title: 'قیمت',
            sortField: 'sale_price',
            titleClass: 'text-center title-box border-0 text-nowrap p-3  position-relative',
            dataClass: 'text-center border-top border-bottom-0 align-middle pt-2 pb-2',
          },
          /*
          {
              name: '__slot:product',
              title: 'کالای آی تی بازار', //here
              sortField: 'product_id',
              titleClass: 'text-center title-box border-0 text-nowrap p-3  position-relative',
              dataClass: 'text-left border-top border-bottom-0 align-middle pt-2 pb-2',
          },
          */
          {
            name: '__slot:select',
            title: 'انتخاب',
            sortField: 'select',
            titleClass: 'text-center title-box border-0 text-nowrap p-3  position-relative',
            dataClass: 'text-center border-top border-bottom-0 align-middle pt-2 pb-2',
          },
          {
            name: '__slot:status',
            title: 'وضعیت',
            // sortField: 'status',
            titleClass: 'text-center title-box border-0 text-nowrap p-3  position-relative',
            dataClass: 'text-center border-top border-bottom-0 align-middle pt-2 pb-2',
            width: '85px',
          },
        ]
      } else {
        return [
          {
            name: '__slot:title',
            title: 'عنوان کالا در فروشگاه شما',
            sortField: 'title',
            titleClass: 'text-center title-box border-0 text-nowrap p-3  position-relative opacity-0',
            dataClass: 'text-left border-top border-bottom-0 align-middle pt-2 pb-2',
          },
          // {
          //     name: '__slot:external-link',
          //     title: '',
          //     sortField: 'title',
          //     titleClass: 'text-center title-box border-0 text-nowrap p-3  position-relative opacity-0',
          //     dataClass: 'text-left border-top border-bottom-0 align-middle pt-2 pb-2',
          // },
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

    apiUrl() {
      return this.$store.state.siteUrl + 'api/seller-dashboard/sb-products';
    },
    table() {
      return this.$children[0] ? this.$children[0].$refs.vuetable : null;
    },
    list() {
      return this.$children[0] ? this.$children[0] : null;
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
    this.show = true;
    this.fetchStatistics();
    this.getPageInfos();
    this.desktop = this.$root.$data.desktop;
  },
  props: {
    currentRouteData: {
      type: Object,
      default() {
        return null;
      },
    },
  }
}
</script>

<style lang="scss" scoped>
.text-size-17 {
  font-size: 17px;
}

/*********************here***********************/
#alert {
  height: max-content;

  ul {
    list-style-type: none;
  }
}

.sb-statistics-box {
  height: 96px;

  .s-b {
    border-radius: 5px;
    border: 2px solid #f1f1f1;

    .s-b-num {
      font-size: 15px;
      font-weight: normal;
      font-style: normal;
      line-height: 2.5;
      letter-spacing: -0.48px;
      color: black;
      margin-top: -8px;
    }
  }
}

.details-container {
  ul {
    list-style-type: none;
    padding: 0;
  }
}

.custom-switch {
  position: relative;
  display: inline-block;
  width: 50px;
  height: 24px;
  margin: 0;
  padding: 0;
}

.custom-switch input {
  opacity: 0;
  width: 0;
  height: 0;
}

.custom-switch .slider {
  position: absolute;
  cursor: pointer;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background-color: #ccc;
  -webkit-transition: .4s;
  transition: .4s;
}

.custom-switch .slider:before {
  position: absolute;
  content: "";
  height: 18px;
  width: 18px;
  left: 3px;
  bottom: 3px;
  background-color: white;
  -webkit-transition: .4s;
  transition: .4s;
}

.custom-switch input:checked + .slider {
  background-color: #2196F3;
}

.custom-switch input:focus + .slider {
  box-shadow: 0 0 1px #2196F3;
}

.custom-switch input:checked + .slider:before {
  -webkit-transform: translateX(26px);
  -ms-transform: translateX(26px);
  transform: translateX(26px);
}

/*********************here***********************/
.more-info-bottom {
  top: 55px;
  left: -10px;

  &::before {
    content: "";
    font-weight: bold;
    position: absolute;
    top: -9px;
    z-index: 100;
    left: 15px;
    border-left: 10px solid;
    border-right: 10px solid #fff;
    border-top: 9px solid #0282b2;
    transform: rotate(180deg);
  }
}

.more-info-top {
  bottom: 55px;
  left: -10px;

  &::before {
    content: "";
    font-weight: bold;
    position: absolute;
    bottom: -9px;
    z-index: 100;
    left: 15px;
    border-left: 10px solid transparent;
    border-right: 10px solid transparent;
    border-top: 9px solid #0282b2;
  }
}

.more-info {
  transition: all 0.5s ease;
  opacity: 0;
  width: 250px;
  box-shadow: 3px 4px 10px 1px rgba(0, 0, 0, 0.25);
  background-color: #0282b2;
  color: white;
  padding: 15px 10px;
  border-radius: 5px;
}

.more-info-container {
  transition: all 0.5s ease;
  overflow: hidden;
  cursor: pointer;
  width: 35px;

  &:hover {
    overflow: unset;

    .more-info {
      opacity: 1;
    }
  }
}

.it-info-outline-icon {
  font-size: 30px;
  color: #0282b2;
}

.form-control {
  height: 45px;
}

.list-group {
  list-style-type: none;
}
</style>
