<template>
  <div>
    <my-list
        :init-data="initData"
        id="invoice-list"
        ref="InvoiceList"
        model="Invoice"
        :api-url="apiUrl"
        :fields="fields"
        :user="user"
        :append-params="appendParams"
        :default-custom-actions="['view', 'delete']"
        search
        table-class="table-responsive table-sm table-hover"
        :filters="filters"
        detail-row-component="invoice-detail-row"
        @onSelectData="onSelectData"
        :api-token="apiToken"
        :show-params-bar="false"
        :per-pages="[{text:'نمایش تا 10 نتیجه',value:10},{text:'نمایش تا 30 نتیجه',value:30},{text:'نمایش تا 90 نتیجه',value:90},{text:'نمایش تا 270 نتیجه',value:270}]"
        :sorting-options="options"
    >
      <template slot="top" slot-scope="{onSearch,resetFilter,onFilter}">
        <div class="row">
          <div class="col-sm-6 mt-2 mb-2">
            <div class="d-flex justify-content-between align-items-center w-100">
              <input v-on:keyup.enter="onSearch" v-model="appendParams.q" type="text" style="min-height: 45px"
                     class="form-control w-100"
                     placeholder="جستجو">
              <button @click="onSearch" class="btn btn-primary m-0 mr-2">
                <span class="fa fa-search"></span>
              </button>
            </div>
          </div>
          <div class="col-sm-6 mt-2 mb-2 d-flex align-items-center">
            <button @click="onSubmitSeen" class="btn btn-info">تغییر وضعیت خواندن</button>
          </div>
        </div>
        <div class="row">
          <div class="col-sm-6 mt-2 mb-1">
            <my-select
                :disabled-title="'سلکت غیر فعال است!'"
                :vSelectData="reformatVSelectData('فیلتر وضعیت پرداخت',selectFilters.status)"
                @change="v => onFilter(v,{name:'status'})"
            />
          </div>
          <div class="col-sm-6 mt-2 mb-1">
                        <my-select
                            :disabled-title="'سلکت غیر فعال است!'"
                            :vSelectData="reformatVSelectData('فیلتر نوع دیده شدن',selectFilters.seen)"
                            @change="v => onFilter(v,{name:'seen'})"
                        />
          </div>
        </div>
      </template>

      <template slot="user" slot-scope="props">
        {{ props.rowData.user ? props.rowData.user.name : '' }}
      </template>

      <template slot="amount" slot-scope="props">
        {{ props.rowData.amount.toLocaleString('fa-IR') }}

      </template>

      <template slot="final_amount" slot-scope="props">
        {{ props.rowData.final_amount.toLocaleString('fa-IR') }}
      </template>
      <template slot="tax_amount" slot-scope="props">
        {{ props.rowData.tax_amount.toLocaleString('fa-IR') }}
      </template>
      <template slot="discount_amount" slot-scope="props">
        {{ props.rowData.discount_amount.toLocaleString('fa-IR') }}

      </template>
      <template slot="created_at" slot-scope="props">
        {{ props.rowData.created_at }}
      </template>
      <template slot="status" slot-scope="props">
        <span :class="'custom-actions btn btn-sm disabled ' + statuses[props.rowData.status]['color']">
          <i :class="'fa ' + statuses[props.rowData.status]['icon']"></i>
        </span>
      </template>
      <template slot="edit" slot-scope="props">
        <button v-if="can('update', 'Invoice')" title="مشاهده سفارش" class="custom-actions btn btn-sm btn-primary"
                @click.prevent="editItem(props.rowData, props.rowIndex)">
          <i class="it it-view-icon"></i>
        </button>
      </template>
      <template slot="seen" slot-scope="props">
        <button @click="onSubmitSeen(props.rowData.id,false)" class="btn btn-success btn-sm text-white"
                v-if="props.rowData.seen">
          دیده شده
        </button>
        <button @click="onSubmitSeen(props.rowData.id,true)" class="btn btn-warning btn-sm text-white" v-else>
          دیده نشده
        </button>
      </template>
    </my-list>

    <div id="invoice-modal" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
      <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">{{ `سفارش ${selectedInvoice.id}` }}</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body ">
            <div class="row m-0">
              <div class="col-lg-6 col-md-6 col-tm-12">
                <div class="form-group">
                  <label for="status">وضعیت : </label>
                  <span> {{ selectedInvoice.status?.text }} </span>
                </div>
              </div>
              <div class="col-lg-6 col-md-6 col-tm-12">
                <div class="form-group">
                  <label for="name">مبلغ فاکتور (تومان) : </label>
                  <span class="ml-2">{{
                      selectedInvoice.amount ? selectedInvoice.amount.toLocaleString('fa-IR') :
                          '0'
                    }}</span>
                </div>
              </div>
              <div class="col-lg-6 col-md-6 col-tm-12">
                <div class="form-group">
                  <label for="name">مبلغ تخفیف (تومان) : </label>
                  <span class="ml-2">{{
                      selectedInvoice.discount_amount ?
                          selectedInvoice.discount_amount.toLocaleString('fa-IR') : '0'
                    }}</span>
                </div>
              </div>
              <div class="col-lg-6 col-md-6 col-tm-12">
                <div class="form-group">
                  <label for="name">مبلغ مالیات و ارزش افزوده (تومان) : </label>
                  <span class="ml-2">{{
                      selectedInvoice.tax_amount ? selectedInvoice.tax_amount.toLocaleString('fa-IR')
                          :
                          '0'
                    }}</span>
                </div>
              </div>
              <div class="col-lg-6 col-md-6 col-tm-12">
                <div class="form-group">
                  <label for="name">مبلغ نهایی (تومان) : </label>
                  <span class="ml-2">{{
                      selectedInvoice.final_amount ?
                          selectedInvoice.final_amount.toLocaleString('fa-IR') :
                          0
                    }}</span>
                </div>
              </div>
              <div v-if="selectedInvoice.seller_personality" class="col-12 p-2 mt-2 p-2 b">
                <div
                    style="background: #eeeeee;"
                   class="row border rounded border p-2 item-height"
                >
                  <div
                      v-for="(field, fieldKey) in sellerPersonalityFields"
                      class="col-lg-6 col-md-6 col-sm-12 col-xs-12 custom-flex justify-content-between align-items-center p-1 mb-1 w-100"

                  >
                    <div
                        style="min-height: 40px;background: white"
                         :class="[
                             'border rounded', 'p-2', 'd-flex',
                             'align-items-center', 'w-100',
                               field.name === 'address'? 'flex-column' : '',
                               field.name === 'address'? 'text-left' : 'justify-content-between'
                             ]"
                    >
                      <h6 :class="[field.name === 'address'? 'mb-1' : 'mb-0',field.name === 'address'? 'w-100' : '']">{{ field.label }}:</h6>
                      <h6 class="mb-0 font-weight-bold text-secondary">
                        {{
                          field.name === 'type' ? personalityTranslate[selectedInvoice.seller_personality?.[field.name]] :
                              selectedInvoice.seller_personality?.[field.name]
                        }}
                      </h6>
                    </div>

                  </div>
                </div>
              </div>
              <div class="col-12 p-2 mt-2 p-2">
                <div class="form-group">
                  <div v-if="selectedInvoice.items && selectedInvoice.items.length"
                       class="row border rounded border p-2 item-height">
                    <div v-for="(item, itemKey) in selectedInvoice.items"
                         class="w-100 p-2 border rounded pt-2 pb-2 m-0 mb-2 bg-light-gray">
                      <div class="custom-flex justify-content-between">
                        <div class="custom-flex">
                          <div class="mb-1 text-nowrap">
                            <h6 class="red-color d-inline-block font-weight-bold pt-2 pb-2 mb-0 text-left">
                              {{ item?.title }}
                            </h6>
                            <span v-if="item.service" class="text-gray pt-1 pb-1"> ({{ item?.service?.title }}) </span>
                          </div>
                          <div class="d-flex ml-1">
                            <span v-if="item.days_count" class="order-days font-weight-bold">
                              {{ item.days_count + ' روز' }} {{ (item.gift ? ' + ' + item.gift + ' روز هدیه' : '') }}
                            </span>
                            <span v-if="item?.prices_count" class="order-days ml-1 font-weight-bold">{{ item.prices_count + ' عدد کالا' }}</span>
                          </div>
                        </div>
                        <div class="d-flex">

                          <h6 class="font-weight-bold p-2 mb-0 mr-2">
                            {{ item?.price.toLocaleString() }}
                            <span class="text-gray text-sm">تومان</span>
                          </h6>
                        </div>

                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button class="btn btn-danger" @click="closeModal()">انصراف</button>
          </div>
        </div>
      </div>
    </div>
    <div id="invoice-modal" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
      <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <span></span>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body ">

          </div>

        </div>
      </div>
    </div>
  </div>
</template>

<script>
import Vue from 'vue'
import InvoiceDetailRow from './InvoiceDetailRow.vue'
import vSelect from 'vue-select'
import 'vue-select/dist/vue-select.css'
import mySelect from "../../../components/common/mySelect";

Vue.component('invoice-detail-row', InvoiceDetailRow)
import ModalSelectSeller from "./../sellers/ModalSelectSeller"
import myList from "../../../components/common/myList";

export default {
  components: {vSelect, ModalSelectSeller, myList, mySelect},
  name: "admin-invoice-list",
  data: () => ({
    init: false,
    selectedInvoice: {},
    loadingAjax: false,
    personalityTranslate: {
      'real': 'حقیقی',
      'legal': 'حقوقی'
    },
    sellerPersonalityFields: [
      {name: 'type', label: 'شخصیت'},
      {name: 'code_melli', label: 'شناسه (کد) ملی'},
      {name: 'postal_code', label: 'کد پستی'},
      {name: 'call_number', label: 'شماره تماس'},
      {name: 'address', label: 'آدرس'},
    ],
    selectionStatuses: [
      {value: 'p', text: 'در حال پرداخت'},
      {value: 'a', text: 'پرداخت شده'},
      {value: 'r', text: 'لغو شده'},
    ],

    statuses: {
      'a': {selectedColor: 'btn-success', title: 'پرداخت شده', color: 'btn-outline-success', icon: 'fa-check-circle'},
      'p': {selectedColor: 'btn-warning', title: 'در حال پرداخت', color: 'btn-outline-warning', icon: 'fa-clock-o'},
      'r': {selectedColor: 'btn-danger', title: 'لغو شده', color: 'btn-outline-danger', icon: 'fa-times-circle'}
    },
    selectFilters: {
      status: [
        {
          name: 'پرداخت شده',
          value: 'a',
        },
        {
          name: 'در حال پرداخت',
          value: 'p',
        },
        {
          name: 'لغو شده',
          value: 'r',
        },
      ],
      seen: [
        {
          name: 'دیده شده',
          value: 1,
        },
        {
          name: 'دیده نشده',
          value: 0,
        },
      ],
    },
    // filters: {
    //
    //   stages: [
    //     {
    //       name: 'فعال',
    //       value: 'stopped',
    //     },
    //     {
    //       name: 'درحال انجام',
    //       value: 'in_progress',
    //     },
    //     {
    //       name: 'غیرفعال',
    //       value: 'finished',
    //     },
    //   ],
    // },


    fields: [
      {
        name: '__checkbox',
        titleClass: 'text-center',
        dataClass: 'text-center',
      },
      {
        name: '__sequence',
        title: 'ردیف',
        titleClass: 'text-center nowrap',
        dataClass: 'text-center nowrap',
        width: '1%',
      },
      {
        name: '__slot:user',
        title: 'کاربر',
        titleClass: 'text-center nowrap',
        dataClass: 'text-center nowrap',
      },
      {
        name: '__slot:amount',
        title: 'مبلغ (تومان)',
        titleClass: 'text-center nowrap',
        dataClass: 'text-center nowrap',
      },
      {
        name: '__slot:discount_amount',
        title: 'تخفیف (تومان)',
        titleClass: 'text-center nowrap',
        dataClass: 'text-center nowrap',
      },
      {
        name: '__slot:tax_amount',
        title: 'مالیات (تومان)',
        titleClass: 'text-center nowrap',
        dataClass: 'text-center nowra',
      },
      {
        name: '__slot:final_amount',
        title: 'مبلغ نهایی (تومان)',
        titleClass: 'text-center nowrap',
        dataClass: 'text-center nowrap',
      },
      {
        name: '__slot:created_at',
        title: 'تاریخ ثبت فاکتور',
        titleClass: 'text-center nowrap',
        dataClass: 'text-center nowrap',
      },
      {
        name: '__slot:seen',
        title: 'وضعیت دیدن',
        titleClass: 'text-center nowrap',
        dataClass: 'text-center nowrap',
        width: '1%',
      },
      {
        name: '__slot:status',
        title: 'وضعیت پرداخت',
        titleClass: 'text-center nowrap',
        dataClass: 'text-center nowrap',
      },
      {
        name: '__slot:edit',
        title: 'عملیات',
        titleClass: 'text-center nowrap',
        dataClass: 'text-center nowrap',
        width: '1%',
      },
      {
        name: 'id',
        title: 'شناسه',
        sortField: 'id',
        titleClass: 'text-center nowrap',
        dataClass: 'text-center nowrap',
        width: '80px',
      },
    ],
    css: {
      table: {
        tableClass: 'table',
        ascendingIcon: 'fa fa-sort-asc',
        descendingIcon: 'fa fa-sort-desc'
      },
      pagination: {
        wrapperClass: 'pagination',
        activeClass: 'active',
        disabledClass: 'disabled',
        pageClass: 'page',
        linkClass: 'link',
        icons: {
          first: 'fa fa-angle-double-right',
          prev: 'fa fa-angle-right',
          next: 'fa fa-angle-left',
          last: 'fa fa-angle-double-left',
        },
      },
      icons: {
        first: 'glyphicon glyphicon-step-backward',
        prev: 'glyphicon glyphicon-chevron-left',
        next: 'glyphicon glyphicon-chevron-right',
        last: 'glyphicon glyphicon-step-forward',
      },
    },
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
    appendParams: {per_page: 10, q: '', start_date_time: '', end_date_time: '', status: ''},
    paginationData: null,
    selectedCount: 0,
    filters: [
      // {
      //   name: 'status',
      //   label: 'وضعیت بررسی',
      //   options: function () {
      //     return [
      //       {text: 'در حال بررسی', value: 'p'},
      //       {text: 'تایید شده', value: 'a'},
      //     ];
      //   }
      // },
    ],
    seen: ''
  }),
  props: {
    'init-data': {
      type: Object,
    },
    'user': {
      type: Object,
      required: true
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
    deleteItem() {

    },
    addServiceItem() {

    },
    onUserSelect() {

    },
    getDate(date) {
      return (new Date(date)).toLocaleDateString('fa-IR', {
        year: 'numeric',
        month: '2-digit',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit'
      })
    },
    getVueTable() {
      if (this.$children[0] && this.$children[0].$refs) {
        return this.$children[0].$refs.vuetable;
      }

      return null;
    },
    can: function (action, model) {
      if (this.$children[0]) {
        return this.$children[0].can(action, model);
      }

      return false;
    },
    resetModalData(data) {
      this.selectedInvoice = {
        ...data,
        status: this.selectionStatuses.find(s => s.value === data.status)
      }
    },
    editItem(data, index) {
      this.resetModalData(data);
      this.showModal();
    },
    closeModal() {
      $('#invoice-modal').modal('hide');
    },
    showModal(type) {
      if (type === 'new') {
        this.resetModalData({})
      }
      $('#invoice-modal').modal();
    },
    onSelectData() {
      this.selectedCount = this.$refs.InvoiceList.selectedCount
    },
    getCookies() {
      var pairs = document.cookie.split(";")
      var cookies = {};
      for (var i = 0; i < pairs.length; i++) {
        var pair = pairs[i].split("=");
        cookies[(pair[0] + '').trim()] = unescape(pair.slice(1).join('='));
      }
      return cookies;
    },

    onAxiosSeen(ids, seen) {
      axios.post('admin/update-invoice-seen', {
        seen: seen,
        invoice_ids: ids
      }, {
        headers: {Authorization: `Bearer ${this.apiToken}`}
      }).then(() => {
        this.$refs.InvoiceList.refresh()
      })
    },

    onSubmitSeen(id, seen) {
      if (typeof id === "number") {
        this.onAxiosSeen([id], seen)
      } else {
        let invoice_ids = this.$refs.InvoiceList.$refs.vuetable.selectedTo
        let count = invoice_ids.length;
        this.$swal({
          icon: count ? 'warning' : 'info',
          title: count ? ` تغییر وضعیت خواندن در  ${count} مورد انتخاب شده ` : 'ابتدا آیتم های مدنظر را انتخاب کنید',
          type: 'warning',
          showCancelButton: count,
          confirmButtonText: count ? 'تغییر به خوانده شده' : 'متوجه شدم',
          cancelButtonText: 'تغییر به خوانده نشده',
        }).then((value) => {
          if (count && value.dismiss !== 'backdrop') {
            this.onAxiosSeen(invoice_ids, value.isConfirmed)
          }
        });
      }
    },
  },
  computed: {
    apiUrl: function () {
      return this.$root.siteUrl + 'admin/invoices';
    },
    apiToken() {
      let myCookies = this.getCookies()
      return myCookies.token
    }
  },
}
</script>

<style scoped>
.custom-flex {
  display: flex;
  flex-direction: row;
}

.order-row-button {
  border-radius: 50%;
  height: 32px;
  padding: 0.25rem 0.6rem;
}

.order-days {
  border: 1px solid #E8E8E8;
  border-radius: 10px;
  padding: 0.5rem;
  font-size: 0.7rem;
}

.badge {
  font-size: .8rem;
  font-weight: unset;
}
</style>
