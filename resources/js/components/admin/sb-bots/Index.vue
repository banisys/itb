<template>
  <div>
    <div v-if="$root.loading" class="loading-ajax">در حال بارگذاری...</div>
    <template v-if="show && table">
      <div class="d-flex justify-content-between">
        <div class="d-flex">
          <detail-editor
              ref="detailEditor"
              :user="user"
              @done="() => {$refs.myList.refresh}"
          />
          <a v-if="$root.can('create', 'SbBot', user)"
             class="btn btn-primary"
             @click="$refs.detailEditor.onCreate()">
            <i class="fa fa-plus"></i>
            ایجاد ربات سایت خوان جدید
          </a>
        </div>
        <div>
          <template v-if="$root.can('recrawl', 'SbBot', user)">
            <button class="btn btn-warning ml-1" @click.prevent="bulkRecrawl"
                    :disabled="!table.selectedTo.length || $root.loading">
              کراول دوباره
              ( {{ table.selectedTo.length }} )
            </button>
          </template>
          <template v-if="$root.can('status', 'SbBot', user) && $root.can('bulk', 'SbBot', user)">
            <button class="btn btn-success ml-1" @click.prevent="bulkStatus('e')"
                    :disabled="!table.selectedTo.length || $root.loading">
              فعال
              ( {{ table.selectedTo.length }} )
            </button>

            <button class="btn btn-danger ml-1" @click.prevent="bulkStatus('d')"
                    :disabled="!table.selectedTo.length || $root.loading">
              غیر فعال
              ( {{ table.selectedTo.length }} )
            </button>
          </template>
        </div>
      </div>
      <hr/>
    </template>
    <my-list
        ref="myList"
        model="SbBot"
        :api-url="apiUrl"
        :fields="fields"
        :user="user"
        :append-params="appendParams"
        :default-custom-actions="['view', 'delete']"
        search
        table-class="table-responsive table-hover table-sm table-sb-bots"
        show-top-pagination
        :row-class="rowClass"
        :show-params-bar="false"
        :sorting-options="options"
        :per-pages="[{text:'نمایش تا 10 نتیجه',value:10},{text:'نمایش تا 30 نتیجه',value:30},{text:'نمایش تا 90 نتیجه',value:90},{text:'نمایش تا 270 نتیجه',value:270}]"
        detail-row-component="sb-bot-detail-row"
    >
      <template slot="top" slot-scope="{onSearch,resetFilter,onFilter}">
        <div class="row">
          <div class="col-sm-12 mt-2 mb-2">
            <div class="d-flex justify-content-between align-items-center w-100">
              <input v-on:keyup.enter="onSearch" v-model="appendParams.q" type="text" style="min-height: 45px"
                     class="form-control w-100"
                     placeholder="جستجو">
              <button @click="onSearch" class="btn btn-primary m-0 ml-2">
                <span class="fa fa-search"></span>
              </button>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-sm-4 mt-2 mb-1">
            <my-select
                :disabled-title="'سلکت غیر فعال است!'"
                :vSelectData="reformatVSelectData('فیلتر مرحله',filters.state)"
                @change="v => onFilter(v,{name:'state'})"
            />
          </div>
          <div class="col-sm-4 mt-2 mb-1">
            <my-select
                :disabled-title="'سلکت غیر فعال است!'"
                :vSelectData="reformatVSelectData('فیلتر وضعیت',filters.status)"
                @change="v => onFilter(v,{name:'status'})"
            />
          </div>
          <div class="col-sm-4 mt-2 mb-1">
            <my-select
                :disabled-title="'سلکت غیر فعال است!'"
                :vSelectData="reformatVSelectData('فیلتر وضعیت',filters.cms)"
                @change="v => onFilter(v,{name:'cms'})"
            />
          </div>
        </div>
      </template>

      <template v-if="props.rowData.user && props.rowData.user.bot" slot="cms" slot-scope="props">
                <span :title="cmses[props.rowData.user.bot.cms]['title']">
                    <i :class="cmses[props.rowData.user.bot.cms]['icon']"></i>
                </span>
      </template>

      <template slot="store_name" slot-scope="props">
        <template v-if="typeof props.rowData.user.seller !== 'undefined' && props.rowData.user.seller">
          <a v-if="$root.can('update', 'SbBot', user)" :href="apiUrl + '/' + props.rowData.id + '/edit'">
            {{ props.rowData.user.seller.store_name }}
          </a>
          <template v-else>{{ props.rowData.user.seller.store_name }}</template>

          <span v-if="props.rowData.crawl_last_status || props.rowData.crawl_last_message"
                class="badge badge-warning rounded"
                :title="props.rowData.crawl_last_status + ' - ' + props.rowData.crawl_last_message">
                    <i class="fa fa-exclamation"></i>
                </span>

          <div class="text-secondary en">
            {{ props.rowData.user.seller.website }}
            <a :href="props.rowData.user.seller.website" target="_blank" rel="nofollow noopener" class="text-secondary">
              <i class="fa fa-external-link"></i>
            </a>
          </div>
        </template>
      </template>

      <template slot="products_count" slot-scope="props">
                <span dir="ltr">
                    {{ props.rowData.product_changes_count }} / {{ props.rowData.max_product_changes_count }}
                </span>
      </template>

      <template slot="status" slot-scope="props">
        <template v-if="!props.rowData.processing">
                    <span :class="[statuses[props.rowData.status]['color']]"
                          :title="statuses[props.rowData.status]['title']">
                        <i :class="['fa', 'fa-lg', statuses[props.rowData.status]['icon']]"></i>
                    </span>
        </template>
        <template v-else>
                    <span :class="[statuses['w']['color']]"
                          :title="statuses['w']['title']">
                        <i :class="['fa', 'fa-lg', statuses['w']['icon']]"></i>
                    </span>
        </template>
      </template>

      <template slot="crawl_last_date" slot-scope="props">
            <span
                v-if="props.rowData.crawl_last_date_fa !== '0000/00/00 00:00:00' && props.rowData.crawl_last_date_fa !== ''"
                :title="props.rowData.crawl_last_date_fa">
                {{ props.rowData.crawl_last_date_fa.substring(0, 10) }}
            </span>
        <span v-else>
                هرگز
                </span>
      </template>

      <template slot="pending_count" slot-scope="props">
        <button v-if="props.rowData.status === 'e' && !props.rowData.crawl_last_message"
                :class="['btn btn-sm', props.rowData.user.sb_products_pending_count > 0 ? 'btn-dark' : 'btn-success']"
                @click.prevent="viewSbProducts(props.rowData, 'p')">
          {{ props.rowData.user.sb_products_pending_count }}
        </button>
      </template>

      <template slot="join_count" slot-scope="props">
        <button v-if="props.rowData.status === 'e' && !props.rowData.crawl_last_message"
                :class="['btn btn-sm', props.rowData.user.sb_products_joining_count > 0 ? 'btn-dark' : 'btn-success']"
                @click.prevent="viewSbProducts(props.rowData, 'j')">
          {{ props.rowData.user.sb_products_joining_count }}
        </button>
      </template>

      <template slot="custom-actions" slot-scope="props">
        <template v-if="$root.can('_list', 'SbProduct', user)">
          <button @click.prevent="viewSbProducts(props.rowData)" class="btn btn-sm btn-primary"
                  title="مشاهده کالاهای فروشگاه">
            <i class="fa fa fa-cubes"></i>
          </button>
        </template>
        <!--<template v-if="$root.can('_list', 'SbProduct', user)"></template>-->
        <a :href="`${$root.siteUrl}admin/sb-categories/${props.rowData.id}`" class="btn btn-sm btn-primary-2"
           title="مشاهده دسته بندی های فروشگاه">
          <i class="fa fa fa-list-alt"></i>
        </a>
        <a @click="$refs.detailEditor.onEdit(props.rowData)"
           class="btn btn-sm btn-success" title="ویرایش">
          <i class="fa fa-pencil"></i>
        </a>
        <button @click.prevent="$root.viewStoreInCrm(props.rowData.user.seller.id)" class="btn btn-sm btn-dark"
                title="مشاهده در CRM">
          <i class="fa fa fa-leaf"></i>
        </button>
      </template>
    </my-list>
  </div>
</template>

<script>
import Vue from 'vue';

import SbBotDetailRow from './DetailRow';

import DetailEditor from "@/js/components/admin/sb-bots/components/DetailEditor";

Vue.component('sb-bot-detail-row', SbBotDetailRow);

import myList from "@/js/components/common/myList";
import mySelect from "@/js/components/common/mySelect";

export default {
  components: {DetailEditor, myList, mySelect},
  name: 'admin-sb-bot-list',
  data: function () {
    let self = this;
    return {
      options: [
        {
          value: 'id|desc',
          text: ' شناسه ' + '<span class="fa fa-arrow-down"></span>',
          sortingOrder: {"sortField": "id", "direction": "desc", "field": "id"}
        },
        {
          value: 'id|asc',
          text: ' شناسه ' + '<span class="fa fa-arrow-up"></span>',
          sortingOrder: {"sortField": "id", "direction": "asc", "field": "id"}
        },
      ],
      show: false,
      statuses: {
        'e': {color: 'text-success', title: 'فعال', icon: 'fa-check-circle'},
        'd': {color: 'text-danger', title: 'غیرفعال', icon: 'fa-times-circle'},
        'w': {color: 'text-black', title: 'در حال فعالیت', icon: 'fa-asterisk rotate'},
      },
      states: {
        'c': {color: 'text-dark', title: 'کراول', icon: 'fa-play'},
        'r': {color: 'text-dark', title: 'منتظر امکان سنجی', icon: 'fa-pencil-square-o'},
        's': {color: 'text-dark', title: 'منتظر انتخاب توسط فروشنده', icon: 'fa-check-square-o'},
      },
      cmses: {
        'wordpress': {color: 'btn-dark', icon: 'fa fa-wordpress fa-lg', title: 'وردپرس'},
        'other': {color: 'btn-secondary', icon: 'fa fa-question fa-lg', title: 'سایر'},
        'opencart': {color: 'btn-dark', icon: 'fa fa-opencart fa-lg', title: 'اوپن کارت'},
        'prestashop': {color: 'btn-dark', icon: 'fa fa-linux fa-lg', title: 'پرستا شاپ'},
      },
      fields: [
        {
          name: '__sequence',
          title: 'ردیف',
          titleClass: 'text-center',
          dataClass: 'text-center',
        },
        {
          name: '__checkbox',
          titleClass: 'text-center',
          dataClass: 'text-center',
        },
        {
          name: '__slot:cms',
          title: 'CMS',
          titleClass: 'text-center',
          dataClass: 'text-center',
        },
        {
          name: '__slot:store_name',
          title: 'فروشگاه',
          sortField: 'user_id',
          titleClass: 'text-center',
          dataClass: 'text-left container-disable-row',
        },
        /*{
            name: '__slot:website',
            title: 'وب سایت',
            titleClass: 'text-center',
            dataClass: 'text-center en',
        },*/

        {
          name: 'plugin_version',
          title: 'ورژن پلاگین',
          titleClass: 'text-center nowrap',
          dataClass: 'text-center nowrap',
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
        },
        /*
      {
          name: '__slot:state',
          title: 'مرحله',
          sortField: 'state',
          titleClass: 'text-center',
          dataClass: 'text-center',
          width: '1%',
      },
      */
        {
          name: '__slot:crawl_last_date',
          title: 'تاریخ آخرین کراول',
          sortField: 'crawl_last_date',
          titleClass: 'text-center',
          dataClass: 'text-center en',
        },
        {
          name: '__slot:pending_count',
          title: 'امکان سنجی',
          titleClass: 'text-center nowrap',
          dataClass: 'text-center',
        },
        {
          name: '__slot:join_count',
          title: 'منتظر ساخت',
          titleClass: 'text-center nowrap',
          dataClass: 'text-center',
        },
        {
          name: '__slot:custom-actions',
          title: 'عملیات',
          titleClass: 'text-center',
          dataClass: 'text-center nowrap container-disable-row',
        },
        {
          name: 'id',
          title: 'شناسه',
          sortField: 'id',
          titleClass: 'text-center',
          dataClass: 'text-center',
        },
      ],
      appendParams: {status: '', state: '', cms: ''},
      filters: {
        state: [
          {
            name: 'کراول توسط ربات',
            value: 'c',
          },
          {
            name: 'امکان سنجی توسط کارشناس',
            value: 'r',
          },
          {
            name: 'انتخاب توسط فروشگاه',
            value: 's',
          },
          {
            name: 'ایجاد و اتصال توسط کارشناس',
            value: 'j',
          },
        ],
        status: [
          {
            name: 'فعال',
            value: 'e',
          },
          {
            name: 'غیرفعال',
            value: 'd',
          },
          {
            name: 'در حال فعالیت',
            value: 'w',
          },
          {
            name: 'خطا',
            value: 'er',
          },
        ],
        cms: [
          {
            name: 'وردپرس',
            value: 'wordpress',
          },
          {
            name: 'سایر',
            value: 'other',
          },
        ],
      }

      // filters: [
      //   {
      //     name: 'state',
      //     label: 'مرحله',
      //     options() {
      //       return [
      //         {text: 'کراول توسط ربات', value: 'c'},
      //         {text: 'امکان سنجی توسط کارشناس', value: 'r'},
      //         {text: 'انتخاب توسط فروشگاه', value: 's'},
      //         {text: 'ایجاد و اتصال توسط کارشناس', value: 'j'},
      //       ];
      //     }
      //   },
      //   {
      //     name: 'status',
      //     label: 'وضعیت',
      //     options() {
      //       return [
      //         {text: 'فعال', value: 'e'},
      //         {text: 'غیرفعال', value: 'd'},
      //         {text: 'در حال فعالیت', value: 'w'},
      //         {text: 'خطا', value: 'er'},
      //       ];
      //     }
      //   },
      //   {
      //     name: 'cms',
      //     label: 'CMS',
      //     options() {
      //       return [
      //         {text: 'وردپرس', value: 'wordpress'},
      //         //{text: 'اوپن کارت', value: 'opencart'},
      //         //{text: 'پرستا شاپ', value: 'prestashop'},
      //         //{text: 'سایر', value: 'other'},
      //       ];
      //     }
      //   },
      // ],
    };
  },
  props: {
    user: {
      type: Object,
      required: true
    },
  },
  computed: {
    apiUrl() {
      return this.$root.siteUrl + 'admin/sb-bots';
    },
    table() {
      return this.$children[0] ? this.$children[0].$refs.vuetable : null;
    },
    list() {
      return this.$children[0];
    },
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
    rowClass(data) {
      // return data.processing ? 'table-warning' : '';
    },
    bulkRecrawl() {
      let self = this;


      let ids = self.table.selectedTo;

      self.$swal({
        title: 'کالایی حذف نخواهد شد فقط اطلاعات بروز رسانی می شود. ادامه می دهید؟',
        icon: 'info',
        showCancelButton: true,
        confirmButtonText: 'تایید',
        cancelButtonText: 'انصراف',
        footer: '<hr><input type="text" value="' + ids.length + ' آیتم انتخاب شده است!' + '" disabled class="form-control">',
      }).then(function (result) {
        if (result.value) {
          self.$root.loading = true;

          axios['post'](self.apiUrl + '/bulk-recrawl', {ids: ids})
              .then(function (response) {
                self.$root.loading = false;
                self.table.selectedTo = [];
                self.table.refresh();

                window.setTimeout(function () {
                  self.$root.toastr.success(response.data.message);
                }, 500);
              })
              .catch(function (error) {
                self.$root.fireError(error);
              });
        }
      });
    },
    bulkStatus(status) {
      let self = this;

      let ids = self.table.selectedTo;
      let title = 'فعال شود؟';
      if (status === 'd') {
        title = 'غیر فعال شود؟';
      } else {
        status = 'e';
      }

      self.$swal({
        title: title,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'تایید',
        cancelButtonText: 'انصراف',
        footer: '<hr><input type="text" value="' + ids.length + ' آیتم انتخاب شده است!' + '" disabled class="form-control">',
      }).then(function (result) {
        if (result.value) {
          self.$root.loading = true;

          let endPoint = self.apiUrl + '/bulk-' + (status === 'e' ? 'enable' : 'disable');
          axios['post'](endPoint, {ids: ids})
              .then(function (response) {
                self.$root.loading = false;
                self.table.selectedTo = [];
                self.table.refresh();

                window.setTimeout(function () {
                  self.$root.toastr.success(response.data.message);
                }, 500);
              })
              .catch(function (error) {
                self.$root.fireError(error);
              });
        }
      });
    },
    viewSbProducts(data, state) {
      let self = this;
      let key = self.$root.siteUrl + 'admin/sb-products';
      let s = window.localStorage.getItem(key);
      if (s) {
        s = JSON.parse(s);
        for (let attr in s.appendParams) {
          if (s.appendParams.hasOwnProperty(attr)) {
            s.appendParams[attr] = '';
          }
        }
        s.currentPage = 1;
        s.appendParams.store_id = data.user.id;
      } else {
        s = {
          appendParams: {store_id: data.user.id},
          currentPage: 1,
          sortOrder: {},
        }
      }
      if (state) {
        s.appendParams.state_status_select = state;
      }
      window.localStorage.setItem(key, JSON.stringify(s));
      window.location = key;
    }
  },
  mounted() {
    let self = this;
    this.show = true;
    //window.S = this;

    /*window.setInterval(function () {
        self.list.refresh(null, true);
    }, 5000);*/
  }
}
</script>
