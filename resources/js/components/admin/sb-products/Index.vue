<template>
  <div class="row sb-products">

    <div class="col-xl-2 col-lg-2 col-md-3 col-sm-12 col-12 admin-sidebar border-right">
      <div class="list-group list-group-flush">
        <a href="#" @click.prevent="viewSbBots()" class="list-group-item list-group-item-action">
          همه ربات های سایت خوان
          <span v-if="parseInt(data.allStores) > -1" class="badge badge-dark badge-sm ml-1">
                        {{ data.allStores }}</span>
        </a>

        <span v-if="data.store" class="list-group-item list-group-item-action font-weight-bold">
                    {{ data.store.seller.store_name }}
                </span>
        <div>
          <a href="#" @click.prevent="viewSbProducts()"
             :class="['list-group-item list-group-item-action', (!appendParams.state_status_select ? 'active' : '')]">
            همه کالاها
            <span v-if="parseInt(data.all) >= 0" class="badge badge-dark badge-sm ml-1">
                            {{ data.all }}</span>
          </a>

          <!--
          <a href="#" @click.prevent="viewSbProducts('p')"
             :class="['list-group-item list-group-item-action', (appendParams.state_status_select === 'p' ? 'active' : '')]">
              منتظر امکان سنجی
              <span v-if="parseInt(data.stateStatusSelectP) >= 0"
                    class="badge badge-secondary badge-sm ml-1"> {{ data.stateStatusSelectP }}</span>
          </a>
          -->

          <a href="#" @click.prevent="viewSbProducts('pr')"
             :class="['list-group-item list-group-item-action', (appendParams.state_status_select === 'pr' ? 'active' : '')]">
            <span class="text-danger">رد دائم</span>
            <span v-if="parseInt(data.stateStatusSelectPR) >= 0"
                  class="badge badge-dark badge-sm ml-1"> {{ data.stateStatusSelectPR }}</span>
          </a>

          <a href="#" @click.prevent="viewSbProducts('tr')"
             :class="['list-group-item list-group-item-action', (appendParams.state_status_select === 'tr' ? 'active' : '')]">
            <span class="text-warning">رد موقت</span>
            <span v-if="parseInt(data.stateStatusSelectTR) >= 0"
                  class="badge badge-dark badge-sm ml-1"> {{ data.stateStatusSelectTR }}</span>
          </a>

          <a href="#" @click.prevent="viewSbProducts('a')"
             :class="['list-group-item list-group-item-action', (appendParams.state_status_select === 'a' ? 'active' : '')]">
            <span class="text-success">پذیرفته شده</span>
            <span v-if="parseInt(data.stateStatusSelectA) >= 0"
                  class="badge badge-dark badge-sm ml-1"> {{ data.stateStatusSelectA }}</span>
          </a>

          <a href="#" @click.prevent="viewSbProducts('ps')"
             :class="['list-group-item list-group-item-action', (appendParams.state_status_select === 'ps' ? 'active' : '')]">
            قابل انتخاب توسط فروشنده
            <span v-if="parseInt(data.stateStatusSelectPS) >= 0"
                  class="badge badge-dark badge-sm ml-1"> {{ data.stateStatusSelectPS }}</span>
          </a>
          <a href="#" @click.prevent="viewSbProducts('s')"
             :class="['list-group-item list-group-item-action', (appendParams.state_status_select === 's' ? 'active' : '')]">
            انتخاب شده توسط فروشنده
            <span v-if="parseInt(data.stateStatusSelectS) >= 0"
                  class="badge badge-dark badge-sm ml-1"> {{ data.stateStatusSelectS }}</span>
          </a>

          <a href="#" @click.prevent="viewSbProducts('u')"
             :class="['list-group-item list-group-item-action', (appendParams.state_status_select === 'u' ? 'active' : '')]">
            عدم انتخاب توسط فروشنده
            <span v-if="parseInt(data.stateStatusSelectU) >= 0"
                  class="badge badge-dark badge-sm ml-1"> {{ data.stateStatusSelectU }}</span>
          </a>

          <!--
          <a href="#" @click.prevent="viewSbProducts('s')"
             :class="['list-group-item list-group-item-action', (appendParams.state_status_select === 's' ? 'active' : '')]">
              منتظر ساخت و اتصال
              <span v-if="parseInt(data.stateStatusSelectS) >= 0"
                    class="badge badge-primary badge-sm ml-1"> {{ data.stateStatusSelectS }}</span>
          </a>
             -->

          <a href="#" @click.prevent="viewSbProducts('f')"
             :class="['list-group-item list-group-item-action', (appendParams.state_status_select === 'f' ? 'active' : '')]">
            آماده شده
            <span v-if="parseInt(data.stateStatusSelectF) >= 0"
                  class="badge badge-dark badge-sm ml-1"> {{ data.stateStatusSelectF }}</span>
          </a>

        </div>
      </div>
    </div>
    <div class="col-xl-10 col-lg-10 col-md-9 col-sm-12 col-12 admin-content">
      <h1>کالاهای فروشگاه ها</h1>
      <div class="card">
        <div class="card-header">
          <button :class="['btn', appendParams.state_status_select === 'p' ? 'btn-primary' : 'btn-light']"
                  @click.prevent="viewSbProducts('p')">
            منتظر امکان سنجی
            <span v-if="parseInt(data.stateStatusSelectP) >= 0"
                  class="badge badge-danger badge-sm ml-1"> {{ data.stateStatusSelectP }}</span>
          </button>
          <button :class="['btn', appendParams.state_status_select === 'j' ? 'btn-primary' : 'btn-light']"
                  @click.prevent="viewSbProducts('j')">
            منتظر ساخت و اتصال
            <span v-if="parseInt(data.stateStatusSelectJ) >= 0"
                  class="badge badge-danger badge-sm ml-1"> {{ data.stateStatusSelectJ }}</span>
          </button>
        </div>
        <div class="card-body">
          <div>
            <div v-if="$root.loading" class="loading-ajax">در حال بارگذاری...</div>

            <template
                v-if="show && $refs.SbProduct.$refs.vuetable && $root.can('bulk', 'SbProduct', user) && $root.can('status', 'SbProduct', user) && appendParams.store_id">
              <template v-if="appendParams.state_status_select === 'p' && $refs.SbProduct.$refs.vuetable.tablePagination">
                <button class="btn btn-success float-right" @click.prevent="bulkSelectedApprove"
                        :disabled="$root.loading || !$refs.SbProduct.$refs.vuetable.selectedTo.length">
                  <i class="fa fa-check-circle"></i>
                  پذیرفتن انتخاب شده ها
                  ({{ $refs.SbProduct.$refs.vuetable.selectedTo.length }})
                </button>
                <!--
                <button v-else class="btn btn-success float-right mr-1"
                        @click.prevent="bulkFilteredApprove"
                        :disabled="$root.loading || !table.tablePagination.total">
                    <i class="fa fa-check-circle"></i>
                    پذیرفتن همه
                    ({{ table.tablePagination.total }})
                </button>-->
                <div class="mr-1 float-right">
                  <select class="form-control bg-danger text-white"
                          @change.prevent="bulkSelectedPermanentReject"
                          :disabled="$root.loading || !$refs.SbProduct.$refs.vuetable.selectedTo.length">
                    <option value="">
                      رد دائم انتخاب شده ها ({{ $refs.SbProduct.$refs.vuetable.selectedTo.length }})
                    </option>
                    <option v-for="prCause in prCauses" :value="prCause">{{ prCause }}</option>
                  </select>
                </div>
                <div class="mr-1 float-right">
                  <select class="form-control bg-warning text-white"
                          @change.prevent="bulkSelectedTemporaryReject"
                          :disabled="$root.loading || !$refs.SbProduct.$refs.vuetable.selectedTo.length">
                    <option value="">
                      رد موقت انتخاب شده ها ({{ $refs.SbProduct.$refs.vuetable.selectedTo.length }})
                    </option>
                    <option v-for="trCause in trCauses" :value="trCause">{{ trCause }}</option>
                  </select>
                </div>
                <!--
                <div v-else
                     class="mr-1 float-right">
                    <select class="form-control bg-danger text-white"
                            @change.prevent="bulkFilteredPermanentReject"
                            :disabled="$root.loading || !table.tablePagination.total">
                        <option value="">رد دائم همه
                            <template v-if="table.tablePagination">
                                ({{ table.tablePagination.total }})
                            </template>
                        </option>
                        <option v-for="prCause in prCauses" :value="prCause">{{ prCause }}</option>
                    </select>
                </div>
                -->
              </template>
              <template v-else-if="['a', 'tr', 'pr'].indexOf(appendParams.state_status_select) !== -1">
                <button class="mr-1 btn btn-secondary float-right" @click.prevent="bulkSelectedPending"
                        :disabled="$root.loading || !$refs.SbProduct.$refs.vuetable.selectedTo.length">
                  <i class="fa fa-clock-o"></i>
                  تغییر وضعیت به امکان سنجی
                  ({{ $refs.SbProduct.$refs.vuetable.selectedTo.length }})
                </button>
              </template>
              <template v-if="['p', 'pr', 'tr', 'a'].indexOf(appendParams.state_status_select) !== -1">
                <div class="clearfix"></div>
                <hr/>
              </template>
            </template>


            <my-list
                ref="SbProduct"
                model="SbProduct"
                :api-url="apiUrl"
                :fields="fields"
                :user="user"
                :append-params="appendParams"
                :default-custom-actions="[]"
                search
                table-class="table-responsive table-sm admin-products table-sb-products"
                :filters="filters"
                show-top-pagination
                @row-clicked="onRowClicked"
                @onLoaded="onLoaded"
                :row-class="onRowClass"
                :per-pages="[10, 20, 50, 100]"
                :detail-row-component="detailRow">
              <template slot="crawl_last_date" slot-scope="props">
                <span>{{ props.rowData.crawl_last_date }}</span>
              </template>
              <template slot="image" slot-scope="props">
                <template v-if="props.rowData.thumbnail_filename">
                  <img width="49" height="45"
                       :src="$root.siteUrl + 'uploadfiles/temp/sb-products/' + props.rowData.user_id + '/' + props.rowData.thumbnail_filename"
                       class="icon-image border"
                       loading="lazy">
                </template>
                <template v-else>
                  <img width="49" height="45" :src="$root.siteUrl + 'dist/images/no-image-i.jpg'"
                       class="icon-image border"/>
                </template>
              </template>

              <template slot="title" slot-scope="props">
                {{ props.rowData.title }}
                <a :href="props.rowData.permalink" target="_blank" rel="nofollow noopener noreferrer">
                  <i class="fa fa-external-link ml-1"></i>
                </a>
              </template>

              <template slot="price" slot-scope="props">
                {{ props.rowData.sale_price.toLocaleString() }}
                <span
                    v-if="props.rowData.regular_price && props.rowData.regular_price !== props.rowData.sale_price"
                    class="text-danger line-through">
                      {{ props.rowData.regular_price.toLocaleString() }}
                </span>
              </template>

              <template slot="store_name" slot-scope="props">
                {{ props.rowData.user.seller.store_name }}
              </template>

              <template slot="categories" slot-scope="props">
                <span v-for="sbCategory in props.rowData.sb_categories" class="badge badge-outline-dark badge-sm1 ml-1">
                    {{ sbCategory.name }}

                  <!--<template
                      v-if="props.rowData.status === 'p' && $root.can('bulk', 'SbProduct', user) && $root.can('status', 'SbProduct', user)">
                      <button class="btn btn-sm btn-danger ml-1" title="رد تمام کالاهای این کتگوری"
                              @click.prevent="permanentRejectCategory(sbCategory)">
                          <i class="fa fa-times-circle"></i>
                      </button>
                  </template>-->
                </span>
              </template>

              <template slot="status" slot-scope="props">
                              <span :class="[statuses[props.rowData.status]['color']]"
                                    :title="props.rowData.status == 'pr' ? rejectCauses(props.rowData.sb_reject_causes.filter(p => p.type === 'p')) : (
                                        props.rowData.status == 't' ?
                                        rejectCauses(props.rowData.sb_reject_causes.filter(p => p.type === 't')) :
                                        statuses[props.rowData.status]['title'])
                                    ">
                                  <i :class="['fa', 'fa-lg', statuses[props.rowData.status]['icon']]"></i>
                              </span>
              </template>

              <template slot="product" slot-scope="props">
                <template v-if="props.rowData.product">
                  {{ props.rowData.product.name }}
                  <a :href="props.rowData.product.link" target="_blank"><i
                      class="fa fa-external-link ml-1"></i></a>
                </template>
              </template>

              <template slot="custom-actions" slot-scope="props">

                <template v-if="$root.can('status', 'SbProduct', user)">
                  <template
                      v-if="appendParams.state_status_select === 'p' && props.rowData.status === 'p'">
                    <button class="btn btn-sm btn-danger" title="رد دائم"
                            @click.prevent="permanentReject(props.rowData)">
                      <i class="fa fa-times-circle"></i>
                    </button>
                    <button class="btn btn-sm btn-success" title="پذیرفتن"
                            @click.prevent="approve(props.rowData)">
                      <i class="fa fa-check-circle"></i>
                    </button>
                    <button class="btn btn-sm btn-warning" title="رد موقت"
                            @click.prevent="temporaryReject(props.rowData)">
                      <i class="fa fa-times-circle"></i>
                    </button>
                  </template>
                  <template
                      v-else-if="appendParams.state_status_select === 'j' && props.rowData.status === 'a'">
                    <button class="btn btn-sm btn-warning" title="رد موقت"
                            @click.prevent="temporaryReject(props.rowData)">
                      <i class="fa fa-times-circle"></i>
                    </button>
                  </template>
                </template>


                <button
                    v-if="$root.can('update', 'SbProduct', user) && !props.rowData.product && appendParams.state_status_select === 'j'"
                    @click.prevent="$refs.productCreator.createAndJoin(props.rowData, props.rowIndex)"
                    class="btn btn-sm btn-primary" title="ساخت و اتصال">
                  <i class="fa fa-chain"></i>
                </button>

                <a v-if="$root.can('update', 'SbProduct', user) && props.rowData.product && props.rowData.product.creator_sys === 'SB' && appendParams.state_status_select === 'f' && props.rowData.product.user_id === props.rowData.user_id"
                   :href="$root.siteUrl + 'admin/products/' + props.rowData.product_id + '/edit'"
                   target="_blank"
                   class="btn btn-sm btn-primary" title="ویرایش">
                  <i class="fa fa-pencil"></i>
                </a>


                <button
                    v-if="$root.can('state', 'SbProduct', user) && props.rowData.product && props.rowData.product.creator_sys !== 'SB'"
                    @click.prevent="unJoinProduct(props.rowData, props.rowIndex)"
                    class="btn btn-sm btn-danger" title="بررسی مجدد جهت ساخت و اتصال">
                  <i class="fa fa-chain-broken"></i>
                </button>

                <template
                    v-if="$root.can('status', 'SbProduct', user) && ['tr', 'pr', 'a'].indexOf(props.rowData.status) !== -1 && ['pr', 'tr', 'a'].indexOf(appendParams.state_status_select) !== -1">
                  <button class="btn btn-sm btn-secondary" title="تغییر وضعیت به امکان سنجی"
                          @click.prevent="pending(props.rowData)">
                    <i class="fa fa-clock-o"></i>
                  </button>
                </template>

                <button v-if="$root.can('view', 'SbProduct', user)"
                        @click.prevent="viewItem(props.rowData, props.rowIndex)"
                        class="btn btn-sm btn-dark" title="جزئیات">
                  <i class="fa fa-eye"></i>
                </button>

                <template
                    v-if="$root.can('delete', 'SbProduct', user) && appendParams.state_status_select === 'p' && props.rowData.status === 'p'">
                  <button title="حذف"
                          class="btn btn-sm btn-danger"
                          @click.prevent="deleteItem(props.rowData, props.rowIndex)">
                    <i class="fa fa-trash"></i>
                  </button>
                </template>

              </template>

              <template slot="filters">
                <modal-select-seller
                    placeholder=""
                    button-caption="فیلتر فروشگاه"
                    :user="user"
                    :enable="!appendParams.user_id"
                    :selected="null"
                    @change="doFilterUser"
                ></modal-select-seller>

                <div v-if="appendParams.store_id" class="input-group">
                  <select title="کتگوری فروشگاه" class="form-control" @change="doFilterCategory">
                    <option value="">کتگوری فروشگاه</option>
                    <option v-for="availableCategory in availableCategories()" class="text-truncate"
                            :value="availableCategory.value">
                      {{ availableCategory.text }}
                    </option>
                  </select>
                </div>
              </template>

            </my-list>
          </div>
        </div>
      </div>
    </div>

    <!-- modal-create-join -->
    <product-creator
        @reload="$refs.SbProduct.$refs.vuetable.reload()"
        :user="user"
        :all-brands="allBrands"
        :all-subcategories="allSubcategories"
        :all-categories="allCategories"
        ref="productCreator"
    />
    <div class="modal fade" id="SbProductModalCreateJoin" tabindex="-1" role="dialog"
         aria-labelledby="SbProductModalCreateJoinLabel"
         aria-hidden="true">
      <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 v-if="selected" class="modal-title" id="SbProductModalCreateJoinLabel">
              {{ selected.title }}
            </h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <div v-if="selected" class="mb-3">
                            <span v-for="text in selected.title.split(' ')" class="btn btn-sm btn-secondary mr-1"
                                  @click.prevent="setQ(text)">
                                {{ text }}
                            </span>
            </div>
            <my-list
                ref="Product"
                model="Product"
                :api-url="$root.siteUrl + 'admin/products'"
                :fields="productFields"
                :append-params="productAppendParams"
                :default-custom-actions="[]"
                table-class="table-responsive table-hover table-sm admin-products"
                :filters="productFilters"
                :load-on-start="false"
                :use-state="false"
                search
                no-data-template="کالا را جستجو کنید!"
            >
              <template slot="image" slot-scope="props">
                <img v-if="props.rowData.image" width="49" height="45"
                     :src="props.rowData.image.url['icon']" class="icon-image" loading="lazy">
              </template>

              <template slot="name" slot-scope="props">
                {{ props.rowData.name }}
                <a v-if="props.rowData.status === 'p' && props.rowData.link"
                   :href="props.rowData.link" target="_blank"><i class="fa fa-external-link"></i></a>
                <a v-else :href="$root.siteUrl + 'admin/products/' + props.rowData.id + '/edit'"
                   target="_blank">
                  <i class="fa fa-pencil"></i>
                </a>
              </template>

              <template slot="status" slot-scope="props">
                                <span :class="productStatuses[props.rowData.status]['color']">
                                    <i :class="productStatuses[props.rowData.status]['icon']"></i>
                                    {{ productStatuses[props.rowData.status]['title'] }}
                                </span>
              </template>

              <template slot="custom-actions" slot-scope="props">
                <button class="btn btn-sm btn-primary" title="به این کالا متصل شود"
                        :disabled="props.rowData.status !== 'p'"
                        @click.prevent="joinProduct(selected.id, props.rowData.id)">
                  <i class="fa fa-chain"></i>
                </button>
              </template>

            </my-list>
          </div>
          <div class="modal-footer">
            <button class="btn btn-danger" dir="rtl" data-dismiss="modal">
              <i class="fa fa-close"></i>
              انصراف
            </button>
            <a v-if="selected" class="btn btn-primary" dir="rtl" target="_blank"
               :href="$root.siteUrl + 'admin/sb-products/' + selected.id + '/edit'">
              <i class="fa fa-plus"></i>
              ایجاد کالا
            </a>
          </div>
        </div>
      </div>
    </div>
    <!-- guaranty checker in modal window -->
  </div>
</template>
<script>
import Vue from 'vue';

import SbProductDetailRow from './DetailRow';
import SbProductEditRow from './EditRow';
import ModalSelectSeller from "./../sellers/ModalSelectSeller";
import ProductCreator from "./product-creator/Index";

Vue.component('sb-product-detail-row', SbProductDetailRow);
Vue.component('sb-product-edit-row', SbProductEditRow);

export default {
  components: {ModalSelectSeller, ProductCreator},
  name: 'admin-sb-product-list',
  data: function () {
    let self = this;

    return {
      selected: null,
      productJoin: {
        sbProduct: null,
        product: null,
      },
      detailRow: 'sb-product-detail-row',
      data: {
        allStores: '',
        store: '',
        all: '',
        statusP: '',
        statusPR: '',
        statusTR: '',
        statusA: '',
        stateS: '',
        stateJ: '',
        stateF: '',
      },
      show: false,
      statuses: {
        'p': {color: 'text-dark', title: 'منتظر امکان سنجی', icon: 'fa fa-clock-o'},
        'a': {color: 'text-success', title: 'پذیرفته شده', icon: 'fa-check-circle'},
        'tr': {color: 'text-warning', title: 'رد موقت', icon: 'fa-times-circle'},
        'pr': {color: 'text-danger', title: 'رد دائم', icon: 'fa-times-circle'},
      },
      prCauses: {
        0: 'نامرتبط',
      },
      trCauses: {
        0: 'فاقد تصویر',
        1: 'غیر قانونی',
        2: 'بدون مجوز',
        3: 'گارانتی فاقد اعتبار',
        4: 'نقص اطلاعات',
        5: 'قیمت غیر واقعی',
        6: 'تکراری',
        7: 'عدم دریافت پاسخ مناسب از سرور و بازنشدن لینک',
        8: 'عدم تطابق عکس با کالا',
        9: 'عکس دارای واترمارک',
        10: 'فاقد پارت نامبر',
        11: 'عدم تطابق لینک با کالا',
        12: 'خطای 404',
        13: 'کالای استوک',
        14: 'کالای های کپی',
        15: 'عدم امکان ساخت کالا به صورت پک'
      },
      productStatuses: {
        'a': {title: 'آرشیو', icon: 'fa fa-inbox', color: 'badge badge-sm badge-secondary'},
        'u': {title: 'عدم انتشار', icon: 'fa fa-times-circle', color: 'badge badge-sm badge-danger'},
        'p': {title: 'منتشر شده', icon: 'fa fa-check-circle', color: 'badge badge-sm badge-success'},
      },

      /*

      states: {
          'c': {color: 'text-dark', title: 'کراول', icon: 'fa-play'},
          'r': {color: 'text-dark', title: 'امکان سنجی', icon: 'fa-pencil-square-o'},
          's': {color: 'text-dark', title: 'انتخاب', icon: 'fa-check-square-o'},
      },
      cmses: {
          'wordpress': {color: 'btn-dark', icon: 'fa fa-wordpress fa-lg', title: 'وردپرس'},
          'other': {color: 'btn-secondary', icon: 'fa fa-question fa-lg', title: 'سایر'},
          'opencart': {color: 'btn-dark', icon: 'fa fa-opencart fa-lg', title: 'اوپن کارت'},
          'prestashop': {color: 'btn-dark', icon: 'fa fa-linux fa-lg', title: 'پرستا شاپ'},
      },*/
      fields: [
        {
          name: '__sequence',
          title: 'ردیف',
          titleClass: 'text-center',
          dataClass: 'text-center',
          width: '1%',
        },
        {
          name: '__checkbox',
          titleClass: 'text-center',
          dataClass: 'text-center',
          width: '1%',
        },
        {
          name: '__slot:image',
          title: '',
          dataClass: 'text-center',
          width: '1%',
        },
        {
          name: '__slot:title',
          title: 'عنوان کالای فروشگاه',
          sortField: 'title',
          titleClass: 'text-left',
          dataClass: 'text-left',
        },
        {
          name: '__slot:price',
          title: 'قیمت',
          sortField: 'sale_price',
          titleClass: 'text-center nowrap',
          dataClass: 'text-center en',
        },
        {
          name: '__slot:store_name',
          title: 'فروشگاه',
          sortField: 'user_id',
          titleClass: 'text-center',
          dataClass: 'text-center',
        },
        {
          name: '__slot:categories',
          title: 'کتگوری',
          titleClass: 'text-left',
          dataClass: 'text-left',
        },

        {
          name: '__slot:status',
          title: 'وضعیت',
          sortField: 'status',
          titleClass: 'text-center',
          dataClass: 'text-center',
          width: '1%',
        },
        {
          name: '__slot:crawl_last_date',
          title: 'تاریخ آخرین کراول',
          sortField: 'crawl_last_date',
          titleClass: 'text-center',
          dataClass: 'text-center num-fa',
        },
        {
          name: '__slot:product',
          title: 'عنوان کالای آی تی بازار',
          sortField: 'product_id',
          titleClass: 'text-center nowrap',
          dataClass: 'text-center',
        },


        /*
        {
            name: '__slot:website',
            title: 'وب سایت',
            titleClass: 'text-center',
            dataClass: 'text-center en',
        },
        {
            name: '__slot:cms',
            title: 'CMS',
            titleClass: 'text-center',
            dataClass: 'text-center',
            width: '1%',
        },
        {
            name: '__slot:products_count',
            title: 'تعداد درخواست کالا',
            titleClass: 'text-center',
            dataClass: 'text-center',
        },
        {
            name: '__slot:status',
            title: 'وضعیت',
            sortField: 'status',
            titleClass: 'text-center',
            dataClass: 'text-center',
            width: '1%',
        },
        {
            name: '__slot:state',
            title: 'مرحله',
            sortField: 'state',
            titleClass: 'text-center',
            dataClass: 'text-center',
            width: '1%',
        },
        {
            name: '__slot:crawl_last_date',
            title: 'تاریخ آخرین کراول',
            sortField: 'crawl_last_date',
            titleClass: 'text-center',
            dataClass: 'text-center en',
        },
        */
        {
          name: '__slot:custom-actions',
          title: 'عملیات',
          titleClass: 'text-center',
          dataClass: 'text-right nowrap',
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
      appendParams: {store_id: '', sb_category_id: '', state_status_select: ''},
      filters: [
        {
          name: 'state_status_select',
          label: 'فیلتر وضعیت',
          hide: true,
          options: function () {
            return [
              {text: 'منتظر امکان سنجی', value: 'p'},
              {text: 'رد دائم', value: 'pr'},
              {text: 'رد موقت', value: 'tr'},
              {text: 'پذیرفته شده', value: 'a'},
              {text: 'قابل انتخاب توسط فروشنده', value: 'ps'},
              {text: 'منتظر ساخت و اتصال', value: 'j'},
              {text: 'انتخاب شده توسط فروشنده', value: 's'},
              {text: 'آماده شده', value: 'f'},
              {text: 'عدم انتخاب توسط فروشنده', value: 'u'},
            ];
          }
        },
      ],
      productFields: [
        {
          name: '__sequence',
          title: 'ردیف',
          titleClass: 'text-center nowrap',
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
          titleClass: 'text-left nowrap',
          dataClass: 'text-left',
        },
        {
          name: 'title',
          title: 'نام انگلیسی',
          titleClass: 'text-center nowrap',
          dataClass: 'text-center',
        },
        {
          name: '__slot:status',
          title: 'وضعیت',
          titleClass: 'text-center nowrap',
          dataClass: 'text-center',
        },
        {
          name: '__slot:custom-actions',
          title: 'عملیات',
          titleClass: 'text-left nowrap',
          dataClass: 'text-center nowrap',
          width: '1%',
        },
        {
          name: 'id',
          title: 'شناسه',
          titleClass: 'text-center',
          dataClass: 'text-center',
          width: '80px',
        },
      ],
      productAppendParams: {q: '', parent_category_id: '', category_id: '', brand_id: ''},
      productFilters: [
        {
          name: 'parent_category_id',
          label: 'همه دسته ها',
          options() {
            return self.allCategories;
          },
          relations: [
            {
              name: 'category_id',
              label: 'همه زیردسته ها',
              options() {
                return self.allSubcategories.filter(function (el) {
                  if (el.parent_id === self.productAppendParams['parent_category_id']) return el;
                });
              }
            },
            {
              name: 'brand_id',
              label: 'همه برندها',
              options() {
                let category_id = self.productAppendParams['category_id'];
                if (!category_id)
                  category_id = self.productAppendParams['parent_category_id'];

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
    user: {
      type: Object,
      required: true
    },
    allSbCategories: {
      type: Array,
      required: true
    },
    allGuaranties: {
      type: Array,
      required: true
    },
    allBrands: {
      type: Array,
      default() {
        return [];
      }
    },
    allCategories: {
      type: Array,
      default() {
        return [];
      }
    },
    allSubcategories: {
      type: Array,
      default() {
        return [];
      }
    },
  },
  computed: {
    apiUrl() {
      return this.$root.siteUrl + 'admin/sb-products';
    },
    // table() {
    //   return this.$refs.SbProduct.$refs.vuetable//this.$children[0] ? this.$children[0].$refs.vuetable : null;
    // },
    list() {
      return this.$refs.SbProduct//this.$children[0] ? this.$children[0] : null;
    },
    // productTable() {
    //   return this.$refs.Product.$refs.vuetable//this.$children[1] ? this.$children[1].$refs.vuetable : null;
    // },
  },
  methods: {
    setQ(text) {
      this.productAppendParams.q += ' ' + text;
      this.productAppendParams.q = this.productAppendParams.q.trim();
    },
    joinProduct(sb_product_id, product_id) {
      this.$swal({
        title: 'متصل شود؟ آیا مطمئن هستید؟',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'بله، متصل کن!',
        cancelButtonText: 'انصراف',
      }).then((result) => {
        if (result.value) {
          this.$root.loading = true;
          axios['post'](this.$root.siteUrl + 'admin/sb-products/' + sb_product_id + '/join', {
            product_id: product_id,
            /*guaranty_id: self.guaranty.id,
            guaranty_duration: self.guaranty.duration,
            sb_name: self.guaranty.sb_name,
            sb_id: self.guaranty.sb_id,*/
          })
              .then((response) => {
                this.$root.loading = false;
                $('#SbProductModalCreateJoin').modal('hide');
                this.$refs.SbProduct.$refs.vuetable.reload();
                //console.log(response);
              })
              .catch((error) => {
                this.$root.fireError(error);
              });
        }
      });
    },
    viewSbBots() {
      window.location = this.$root.siteUrl + 'admin/sb-bots';
    },
    viewSbProducts(val) {
      if (!val) {
        val = '';
      }

      this.appendParams.state_status_select = val;

      this.$refs.SbProduct.$refs.vuetable.setData({});
      this.$refs.SbProduct.$refs.vuetable.selectedTo = [];
      this.$refs.SbProduct.$refs.vuetable.refresh();
    },
    statistics() {
      let self = this;

      self.$root.loading = true;
      axios['get'](self.apiUrl + '/statistics?store_id=' + self.appendParams.store_id)
          .then(function (response) {
            self.$root.loading = false;
            self.data = response.data.data;
          })
          .catch(function (error) {
            self.$root.fireError(error);
          });
    },
    doFilterUser(val) {
      this.appendParams.store_id = val;
      this.$refs.SbProduct.$refs.vuetable.refresh();
    },
    doFilterCategory(e) {
      this.appendParams.sb_category_id = e.target.value;
      this.$refs.SbProduct.$refs.vuetable.refresh();
    },
    availableCategories() {
      let self = this;
      return self.allSbCategories.filter(function (el) {
        if (el.user_id === self.appendParams['store_id']) return el;
      });
    },
    approve(data) {
      let self = this;

      self.$root.loading = true;
      axios['post'](self.apiUrl + '/' + data.id + '/approve')
          .then(function (response) {
            self.$root.loading = false;
            self.list.refresh();

            window.setTimeout(function () {
              self.$root.toastr.success(response.data.message);
            }, 500);
          })
          .catch(function (error) {
            self.list.refresh();
            self.$root.fireError(error);
          });
    },
    pending(data) {
      let self = this;

      self.$root.loading = true;
      axios['post'](self.apiUrl + '/pending', {id: data.id})
          .then(function (response) {
            self.$root.loading = false;
            self.list.refresh();

            window.setTimeout(function () {
              self.$root.toastr.success(response.data.message);
            }, 500);
          })
          .catch(function (error) {
            self.list.refresh();
            self.$root.fireError(error);
          });
    },
    permanentReject(data) {
      let self = this;

      self.$swal({
        title: 'دلیل رد این کالا را تعیین کنید',
        input: 'select',
        inputOptions: self.prCauses,
        icon: 'error',
        showCancelButton: true,
        confirmButtonText: 'تایید',
        cancelButtonText: 'انصراف',
        footer: '<hr><input type="text" disabled value="' + data.title + '" class="form-control">',
      }).then(function (result) {
        if (result.value) {
          let text = self.prCauses[result.value];
          self.$root.loading = true;

          axios['post'](self.apiUrl + '/' + data.id + '/permanent-reject', {text: text})
              .then(function (response) {
                self.$root.loading = false;
                self.list.refresh();

                window.setTimeout(function () {
                  self.$root.toastr.success(response.data.message);
                }, 500);
              })
              .catch(function (error) {
                self.list.refresh();
                self.$root.fireError(error);
              });
        }
      });
    },
    temporaryReject(data) {
      let self = this;

      self.$swal({
        title: 'دلیل رد موقت این کالا را تعیین کنید',
        input: 'select',
        inputOptions: self.trCauses,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'تایید',
        cancelButtonText: 'انصراف',
        footer: '<hr><input type="text" disabled value="' + data.title + '" class="form-control">',
      }).then(function (result) {
        if (result.value) {
          let text = self.trCauses[result.value];
          self.$root.loading = true;

          axios['post'](self.apiUrl + '/' + data.id + '/temporary-reject', {text: text})
              .then(function (response) {
                self.$root.loading = false;
                self.list.refresh();

                window.setTimeout(function () {
                  self.$root.toastr.success(response.data.message);
                }, 500);
              })
              .catch(function (error) {
                self.list.refresh();
                self.$root.fireError(error);
              });
        }
      });
    },
    permanentRejectCategory(sbCategory) {
      let self = this;

      self.$swal({
        title: 'دلیل رد را تعیین کنید.<br> (تمام کالاهای این کتگوری رد خواهد شد.)',
        input: 'select',
        inputOptions: self.prCauses,
        icon: 'error',
        showCancelButton: true,
        confirmButtonText: 'تایید',
        cancelButtonText: 'انصراف',
        footer: '<hr><input type="text" disabled value="' + sbCategory.name + '" class="form-control">',
      }).then(function (result) {
        if (result.value) {
          let text = self.prCauses[result.value];
          self.$root.loading = true;

          axios['post'](self.apiUrl + '/permanent-reject-category', {
            sb_category_id: sbCategory.id,
            text: text
          })
              .then(function (response) {
                self.$root.loading = false;
                self.list.refresh();

                window.setTimeout(function () {
                  self.$root.toastr.success(response.data.message);
                }, 500);
              })
              .catch(function (error) {
                self.list.refresh();
                self.$root.fireError(error);
              });
        }
      });
    },
    bulkSelectedPending() {
      let self = this;
      let ids = self.$refs.SbProduct.$refs.vuetable.selectedTo;

      self.$swal({
        title: 'کالاهای انتخابی دوباره در وضعیت امکان سنجی قرار خواهند گرفت.',
        icon: 'info',
        showCancelButton: true,
        confirmButtonText: 'تایید',
        cancelButtonText: 'انصراف',
        footer: '<hr><input type="text" disabled value="تعداد: ' + ids.length + '" class="form-control">',
      }).then(function (result) {
        if (result.value === true) {
          self.$root.loading = true;

          axios['post'](self.apiUrl + '/bulk-selected-pending', {ids: ids})
              .then(function (response) {
                self.$root.loading = false;
                self.$refs.SbProduct.$refs.vuetable.selectedTo = [];
                self.list.refresh();

                window.setTimeout(function () {
                  self.$root.toastr.success(response.data.message);
                }, 500);
              })
              .catch(function (error) {
                self.list.refresh();
                self.$root.fireError(error);
              });
        }
      });
    },
    bulkFilteredApprove() {
      let self = this;

      let data = self.$root.copy(self.appendParams);

      self.$swal({
        title: 'همه کالاهای فیلتر شده به پنل فروشگاه منتقل خواهد شد. مطمئن هستید؟',
        icon: 'info',
        showCancelButton: true,
        confirmButtonText: 'تایید',
        cancelButtonText: 'انصراف',
        footer: '<hr><input type="text" disabled value="تعداد: ' + self.$refs.SbProduct.$refs.vuetable.tablePagination.total +
            '" class="form-control">',
      }).then(function (result) {
        if (result.value === true) {
          self.$root.loading = true;

          axios['post'](self.apiUrl + '/bulk-filtered-approve', data)
              .then(function (response) {
                self.$root.loading = false;
                self.list.refresh();

                window.setTimeout(function () {
                  self.$root.toastr.success(response.data.message);
                }, 500);
              })
              .catch(function (error) {
                self.list.refresh();
                self.$root.fireError(error);
              });
        }
      });
    },
    bulkFilteredPermanentReject(e) {
      let self = this;

      let data = self.$root.copy(self.appendParams);
      data.text = e.target.value;

      self.$swal({
        title: 'همه کالاهای فیلتر شده بطور دائمی رد خواهد شد. آیا مطمئن هستید؟',
        icon: 'error',
        showCancelButton: true,
        confirmButtonText: 'تایید',
        cancelButtonText: 'انصراف',
        footer: '<hr><input type="text" disabled value="تعداد: ' + self.$refs.SbProduct.$refs.vuetable.tablePagination.total +
            ' به دلیل: ' + e.target.value + '" class="form-control">',
      }).then(function (result) {
        if (result.value === true) {
          self.$root.loading = true;

          axios['post'](self.apiUrl + '/bulk-filtered-permanent-reject', data)
              .then(function (response) {
                self.$root.loading = false;
                self.$refs.SbProduct.$refs.vuetable.selectedTo = [];
                self.list.refresh();

                window.setTimeout(function () {
                  self.$root.toastr.success(response.data.message);
                }, 500);
              })
              .catch(function (error) {
                self.list.refresh();
                self.$root.fireError(error);
              });
        }

        e.target.value = '';
      });
    },
    bulkSelectedApprove() {
      let self = this;
      let ids = self.$refs.SbProduct.$refs.vuetable.selectedTo;

      self.$swal({
        title: 'کالاهای انتخابی به پنل فروشگاه منتقل خواهد شد. مطمئن هستید؟',
        icon: 'info',
        showCancelButton: true,
        confirmButtonText: 'تایید',
        cancelButtonText: 'انصراف',
        footer: '<hr><input type="text" disabled value="تعداد: ' + ids.length + '" class="form-control">',
      }).then(function (result) {
        if (result.value === true) {
          self.$root.loading = true;

          axios['post'](self.apiUrl + '/bulk-selected-approve', {ids: ids})
              .then(function (response) {
                self.$root.loading = false;
                self.$refs.SbProduct.$refs.vuetable.selectedTo = [];
                self.list.refresh();

                window.setTimeout(function () {
                  self.$root.toastr.success(response.data.message);
                }, 500);
              })
              .catch(function (error) {
                self.list.refresh();
                self.$root.fireError(error);
              });
        }
      });
    },
    bulkSelectedTemporaryReject(e) {
      let self = this;
      let ids = self.$refs.SbProduct.$refs.vuetable.selectedTo;
      self.$swal({
        title: 'کالاهای انتخابی بطور موقت رد خواهد شد. آیا مطمئن هستید؟',
        icon: 'info',
        showCancelButton: true,
        confirmButtonText: 'تایید',
        cancelButtonText: 'انصراف',
        footer: '<hr><input type="text" disabled value="تعداد: ' + ids.length + ' به دلیل: ' + e.target.value +
            '" class="form-control">',
      }).then(function (result) {
        if (result.value === true) {
          self.$root.loading = true;

          axios['post'](self.apiUrl + '/bulk-selected-temporary-reject', {ids: ids, text: e.target.value})
              .then(function (response) {
                self.$root.loading = false;
                self.$refs.SbProduct.$refs.vuetable.selectedTo = [];
                self.list.refresh();

                window.setTimeout(function () {
                  self.$root.toastr.success(response.data.message);
                }, 500);
              })
              .catch(function (error) {
                self.list.refresh();
                self.$root.fireError(error);
              });
        }
        e.target.value = '';
      });
    },
    bulkSelectedPermanentReject(e) {
      let self = this;
      let ids = self.$refs.SbProduct.$refs.vuetable.selectedTo;

      self.$swal({
        title: 'کالاهای انتخابی بطور دائمی رد خواهد شد. آیا مطمئن هستید؟',
        icon: 'info',
        showCancelButton: true,
        confirmButtonText: 'تایید',
        cancelButtonText: 'انصراف',
        footer: '<hr><input type="text" disabled value="تعداد: ' + ids.length + ' به دلیل: ' + e.target.value +
            '" class="form-control">',
      }).then(function (result) {
        if (result.value === true) {
          self.$root.loading = true;

          axios['post'](self.apiUrl + '/bulk-selected-permanent-reject', {ids: ids, text: e.target.value})
              .then(function (response) {
                self.$root.loading = false;
                self.$refs.SbProduct.$refs.vuetable.selectedTo = [];
                self.list.refresh();

                window.setTimeout(function () {
                  self.$root.toastr.success(response.data.message);
                }, 500);
              })
              .catch(function (error) {
                self.list.refresh();
                self.$root.fireError(error);
              });
        }

        e.target.value = '';
      });
    },
    onRowClicked(data, index) {
      /*data.clicked = !data.clicked;
      this.show = false;
      this.show = true;*/
    },
    onRowClass(data, index) {
      return data.create_join_check ? 'cjc' : '';
    },
    onLoaded() {
      this.$refs.SbProduct.$refs.vuetable.selectedTo = [];
      this.statistics();
    },
    createAndJoin(data, index) {
      let self = this;

      this.selected = data;

      $('#SbProductModalCreateJoin').modal();
      //let q = data.title.split(' ');
      //this.productAppendParams.q = q[0] ? q[0] : '';
      this.productAppendParams.q = '';
      this.$refs.Product.$refs.vuetable.refresh();

      // Set create_join_check to true
      axios['post'](self.$root.siteUrl + 'admin/sb-products/' + data.id + '/create-join-check').then(function (response) {
        self.list.refresh();
      });
    },
    rejectCauses(data) {
      let result = [];

      data.forEach(function (el) {
        result.push(el.text);
      });

      return result.join("\n");
    },
    unJoinProduct(data, index) {
      let self = this;

      self.$swal({
        title: 'اتصال قطع و مجددا در لیست ساخت و اتصال قرار خواهد گرفت. ادامه می دهید؟',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'بله، انجام بده!',
        cancelButtonText: 'انصراف',
      }).then(function (result) {
        if (result.value) {
          self.$root.loading = true;
          axios['post'](self.$root.siteUrl + 'admin/sb-products/' + data.id + '/un-join')
              .then(function (response) {
                self.$root.loading = false;
                self.list.refresh();
              })
              .catch(function (error) {
                self.$root.fireError(error);
              });
        }
      });
    },
    viewItem(data, index) {
      this.detailRow = 'sb-product-detail-row';
      this.$refs.SbProduct.$refs.vuetable.toggleDetailRow(data.id);
    },
    deleteItem(data, index) {
      let self = this;

      self.$swal({
        title: 'حذف شود؟ آیا مطمئن هستید؟',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'بله، حذف کن!',
        cancelButtonText: 'انصراف',
      }).then(function (result) {
        if (result.value) {
          self.$root.loading = true;
          axios['delete'](self.apiUrl + '/' + data.id)
              .then(function (response) {
                self.$root.loading = false;
                self.list.refresh();
                self.$root.toastr.success('با موفقیت حذف شد.');
              })
              .catch(function (error) {
                self.$root.fireError(error);
              });
        }
      });
    },
  },
  mounted() {
    this.show = true;
    //window.SBP = this;
  }
}
</script>
<style scoped>

</style>
