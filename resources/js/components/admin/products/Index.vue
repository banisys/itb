<template>
  <my-list
      ref="myList"
      model="Product"
      :api-url="apiUrl"
      :fields="fields"
      :user="user"
      :append-params="appendParams"
      :default-custom-actions="['view', 'update', 'delete']"
      search
      :filters="filters"
      :load-on-start="false"
      table-class="table-responsive table-hover table-sm admin-products"
      detail-row-component="product-detail-row">

    <template slot="top">
      <button class="btn btn-secondary mb-3" @click="engineToggle()" style="height: 45px">
        {{ appendParams.search_engine === 'elastic_base' ? 'سرچ پیشرفته' : 'سرچ سنتی' }}
      </button>
    </template>

    <template slot="image" slot-scope="props">
      <img v-if="props.rowData.image" :src="props.rowData.image.url['icon']" class="icon-image"/>
    </template>


    <template slot="name" slot-scope="props">
      <a v-if="can('update')" :href="apiUrl + '/' + props.rowData.id + '/edit'">
        {{ props.rowData.name }}
      </a>
      <template v-else>{{ props.rowData.name }}</template>
      <a v-if="props.rowData.link" :href="props.rowData.link" target="_blank"><i class="fa fa-external-link"></i></a>
    </template>

    <template slot="price_status" slot-scope="props">
            <span :title="price_statuses[(props.rowData.nonzero_prices_count ? '1' : '0')]['title']"
                  :class="[price_statuses[(props.rowData.nonzero_prices_count ? '1' : '0')]['color']]">
                <i :class="['fa', 'fa-lg', price_statuses[(props.rowData.nonzero_prices_count ? '1' : '0')]['icon']]"></i>
            </span>
    </template>

    <template slot="publish" slot-scope="props">
      <div :title="statuses[props.rowData.status]['title']">
        <a v-if="can('status')" href="#"
           :class="'custom-actions btn btn-sm ' + statuses[props.rowData.status]['color']"
           @click.prevent="publishItem(props.rowData, props.rowIndex)">
          <i :class="'fa ' + statuses[props.rowData.status]['icon']"></i>
        </a>
        <span v-else :class="'custom-actions btn btn-sm disabled ' + statuses[props.rowData.status]['color']">
                    <i :class="'fa ' + statuses[props.rowData.status]['icon']"></i>
                </span>
      </div>
    </template>

    <template slot="robots" slot-scope="props">
      <div v-if="robots?.[props.rowData?.robots]?.['title']" :title="robots[props.rowData.robots]['title']">
        <a v-if="props.rowData.robots === 'noindex, follow'" href="#"
           :class="'custom-actions btn btn-sm ' + robots[props.rowData.robots]['color']"
           @click.prevent="robotsIndex(props.rowData, props.rowIndex)">
          <i :class="'fa ' + robots[props.rowData.robots]['icon']"></i>
        </a>
        <span v-else :class="'custom-actions btn btn-sm disabled ' + robots[props.rowData.robots]['color']">
                    <i :class="'fa ' + robots[props.rowData.robots]['icon']"></i>
            </span>
      </div>
    </template>

    <template slot="seo" slot-scope="props">

            <span v-if="props.rowData.seo_rate < 50" :class="['text-danger']" title="بد">
                {{ props.rowData.seo_rate }}
                <i :class="['fa', 'fa-times-circle']"></i>
            </span>
      <span v-else-if="props.rowData.seo_rate < 90" :class="['text-warning']" title="متوسط">
                {{ props.rowData.seo_rate }}
                <i :class="['fa', 'fa-clock-o']"></i>
            </span>
      <span v-else :class="['text-success']" title="خوب">
                {{ props.rowData.seo_rate }}
                <i :class="['fa', 'fa-check-circle']"></i>
            </span>
    </template>

    <template slot="custom-actions" slot-scope="props">
      <button v-if="can('change-accessing', 'Product')" class="btn btn-sm btn-info" title="دسترسی"
              @click.prevent="changeAccessing(props.rowData)">
        <i class="fa fa-user"></i>
      </button>
      <button v-if="can('_list', 'Comment')" class="btn btn-sm btn-secondary" title="دیدگاه ها"
              @click.prevent="viewComments(props.rowData, props.rowIndex)">
        <i class="fa fa-commenting"></i>
      </button>
    </template>

    <template slot="filters">
      <template v-if="$root.can('_list', 'Seller', user)">
        <modal-select-seller
            :user="user"
            :selected="null"
            @change="doFilterUser"
        >
        </modal-select-seller>
      </template>

      <seller-by-id-input :seller="seller" @action="addProductsToSeller" class="ml-2"
                          button pre="افزودن به پنل" placeholder="افزودن به پنل فروشنده">
      </seller-by-id-input>

    </template>


  </my-list>
</template>

<script>
import Vue from 'vue';

import ProductDetailRow from './DetailRow';

Vue.component('product-detail-row', ProductDetailRow);

import ModalSelectSeller from "./../sellers/ModalSelectSeller";
import SellerByIdInput from "./../sellers/SellerByIdInput";

export default {
  name: "admin-product-list",
  components: {ModalSelectSeller, SellerByIdInput},
  data: function () {
    let self = this;

    return {
      seller: null,
      loadingAjax: false,
      price_statuses: {
        '0': {color: 'text-danger', icon: 'fa-times-circle', title: 'ندارد'},
        '1': {color: 'text-success', icon: 'fa-check-circle', title: 'دارد'},
      },
      statuses: {
        'p': {color: 'btn-success', icon: 'fa-check-circle', title: 'منتشر شده'},
        'u': {color: 'btn-danger', icon: 'fa-times-circle', title: 'عدم انتشار'},
      },
      robots: {
        'index, follow': {color: 'btn-success', icon: 'fa-check-circle', title: 'ایندکس شود'},
        'noindex, follow': {color: 'btn-danger', icon: 'fa-times-circle', title: 'ایندکس نشود'},
      },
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
          name: 'created_at',
          title: 'تاریخ ایجاد',
          sortField: 'created_at',
          titleClass: 'text-left nowrap',
          dataClass: 'text-center en',
        },
        {
          name: 'creator.name',
          title: 'توسط',
          sortField: 'created_by',
          titleClass: 'text-left nowrap',
          dataClass: 'text-center',
        },
        {
          name: 'clicks',
          title: 'تعداد بازدید',
          sortField: 'clicks',
          titleClass: 'text-left nowrap',
          dataClass: 'text-center',
          callback(val) {
            return val ? val.toLocaleString() : 0;
          }
        },
        {
          name: 'comments_count',
          title: 'تعداد دیدگاه',
          titleClass: 'text-left nowrap',
          dataClass: 'text-center',
          callback(val) {
            return val ? val.toLocaleString() : 0;
          }
        },
        // {
        //     name: '__slot:archive_status',
        //     title: 'آرشیو',
        //     titleClass: 'text-left nowrap',
        //     dataClass: 'text-center',
        // },
        {
          name: '__slot:price_status',
          title: 'قیمت',
          titleClass: 'text-left nowrap',
          dataClass: 'text-center',
        },
        {
          name: '__slot:publish',
          title: 'انتشار',
          titleClass: 'text-left nowrap',
          dataClass: 'text-center',
          width: '70px',
        },
        {
          name: '__slot:robots',
          title: 'ایندکس',
          titleClass: 'text-left nowrap',
          dataClass: 'text-center',
          width: '70px',
        },
        {
          name: '__slot:seo',
          title: 'نمره سئو',
          titleClass: 'text-center nowrap',
          dataClass: 'text-center nowrap',
          width: '1%',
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
      appendParams: {
        search_engine: 'sql_base',
        status: '', parent_category_id: '', category_id: '', brand_id: '',
        created_by: '', robots: '', user_id: '', has_price: '', has_archive: '', seo: ''
      },
      filters: [
        {
          name: 'parent_category_id',
          label: 'دسته',
          options: function () {
            return self.allcategories;
          },
          relations: [
            {
              name: 'category_id',
              label: 'زیردسته ها',
              options: function () {
                return self.allsubcategories.filter(function (el) {
                  if (el.parent_id === self.appendParams['parent_category_id']) return el;
                });
              }
            },
            {
              name: 'brand_id',
              label: 'برند',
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
        {
          name: 'created_by',
          label: 'ایجاد کننده',
          options: function () {
            return self.allAdmins;
          }
        },
        {
          name: 'has_archive',
          label: 'وضعیت آرشیو',
          options: function () {
            return [{text: 'دارد', value: '1'}, {text: 'ندارد', value: '0'}];
          }
        },
        {
          name: 'has_price',
          label: 'وضعیت قیمت',
          options: function () {
            return [{text: 'دارد', value: '1'}, {text: 'ندارد', value: '0'}];
          }
        },
        {
          name: 'status',
          label: 'وضعیت انتشار',
          options: function () {
            return [{text: 'منتشر شده', value: 'p'}, {text: 'منتشر نشده', value: 'u'}];
          }
        },
        {
          name: 'robots',
          label: 'وضعیت موتورهای جستجو',
          options: function () {
            return [{text: 'ایندکس شود', value: 'index, follow'}, {
              text: 'ایندکس نشود',
              value: 'noindex, follow'
            }];
          }
        },
        {
          name: 'seo',
          label: 'نمره سئو',
          options: function () {
            return [
              {text: 'خوب (بزرگتر از 90)', value: 'h'},
              {text: 'متوسط (بین 50 تا 90)', value: 'm'},
              {text: 'بد (کوچکتر از 50)', value: 'l'},
            ];
          }
        },
      ],
      operators: [],
    };
  },
  props: {
    'init-data': {
      type: Object,
    },
    'user': {
      type: Object,
      required: true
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
    'all-admins': {
      type: Array,
      default() {
        return [];
      }
    },
  },
  methods: {
    engineToggle() {
      if (this.appendParams.search_engine === 'elastic_base') {
        this.appendParams.search_engine = 'sql_base'
      } else {
        this.appendParams.search_engine = 'elastic_base'
      }
    },
    can: function (action, model) {
      return this.$children[0].can(action, model);
    },
    publishItem: function (data, index) {
      return this.$children[0].publishItem(data, index);
    },
    doFilterUser(val) {
      this.appendParams.user_id = val;
      this.$children[0].onFilter();
    },
    robotsIndex: function (data, index) {
      let self = this;

      self.loadingAjax = true;
      axios['post'](self.apiUrl + '/' + data.id + '/robots-index',)
          .then(function (response) {
            self.loadingAjax = false;

            self.$children[0].$refs.vuetable.refresh();
            self.$root.toastr.success('با موفقیت بروزرسانی شد.');
          })
          .catch(function (error) {
            self.loadingAjax = false;

            if (error.response) {
              if (error.response.data && error.response.data.message) {
                self.$root.toastr.error(error.response.data.message);
              } else {
                self.$root.toastr.error(error.response.statusText);
              }
            }
          });
    },
    viewComments: function (data, index) {
      let self = this;
      let key = 'admin/comments';
      let state = {
        'appendParams': {'product_id': data.id},
        'currentPage': 1,
        'sortOrder': [],
      };

      localStorage.setItem(self.$root.siteUrl + key, JSON.stringify(state));

      window.location = self.$root.siteUrl + key;
    },
    addProductsToSeller(e, seller) {
      if (!seller) {
        return false;
      }


      let self = this;

      let state = localStorage.getItem(self.apiUrl);
      if (state) {
        state = JSON.parse(state);
        if (state) {
          state.seller = seller;
          localStorage.setItem(self.apiUrl, JSON.stringify(state));
        }
      }


      let ids = self.$children[0].$refs.vuetable.selectedTo;

      if (ids.length === 0) {
        self.$swal('خطا!', 'ابتدا، یک یا چند کالا را انتخاب کنید.', 'error');
        return false;
      }

      self.$swal({
        title: ids.length + ' کالا به پنل ' + '"' + seller.store_name + '"' + ' افزوده خواهد شد. ادامه می دهید؟',
        icon: 'info',
        showCancelButton: true,
        confirmButtonText: 'بله، ادامه می دهم',
        cancelButtonText: 'انصراف',
      }).then(function (result) {
        if (result.value) {
          self.loadingAjax = true;

          axios['post'](self.$root.siteUrl + 'admin/sellers/' + seller.id + '/add-products', {product_ids: ids})
              .then(function (response) {
                self.loadingAjax = false;


                self.$root.toastr.success(response.data.message);
                self.$children[0].$refs.vuetable.selectedTo = [];
                self.selectedCount = 0;
              })
              .catch(function (error) {
                self.loadingAjax = false;


                if (error.response) {
                  if (error.response.data && error.response.data.message) {
                    self.$root.toastr.error(error.response.data.message);
                  } else {
                    self.$root.toastr.error(error.response.statusText);
                  }
                }
              });
        } else {
          self.$children[0].$refs.vuetable.selectedTo = [];
          self.selectedCount = 0;
        }
      }).catch(function () {
        self.$children[0].$refs.vuetable.selectedTo = [];
        self.selectedCount = 0;
      });
    },
    changeAccessing(product) {
      let self = this;

      self.$swal({
        title: 'تعیین کنید دسترسی این کالا برای چه کسی فعال شود.',
        input: 'select',
        inputOptions: self.operators,
        showCancelButton: true,
        confirmButtonText: 'تایید',
        cancelButtonText: 'انصراف',
      }).then(function (result) {
        if (result.value) {
          self.$root.loading = true;

          axios['post'](self.apiUrl + '/' + product.id + '/change-accessing', {user_id: result.value})
              .then(function (response) {
                self.$root.loading = false;
                self.list.refresh();
                self.$root.toastr.success(response.data.message);
              })
              .catch(function (error) {
                self.$root.fireError(error);
              });
        }
      });
    }
  },
  computed: {
    apiUrl: function () {
      return this.$root.siteUrl + 'admin/products';
    },
    list() {
      return this.$children[0] ? this.$children[0] : null;
    },
  },
  mounted() {
    let self = this;

    let state = localStorage.getItem(self.apiUrl);
    if (state) {
      state = JSON.parse(state);
      //console.log(state);
      if (state && state.seller) {
        self.seller = state.seller;
      }
    }

    self.operators = {0: ''};
    self.allAdmins.forEach(function (el) {
      self.operators[el.value] = el.text;
    });

    this.$refs.myList.refresh();
  }
}
</script>
