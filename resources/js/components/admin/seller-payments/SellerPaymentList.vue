<template>
  <div>
    <my-list
        :init-data="initData"
        id="seller-payment-list"
        ref="SellerPayment"
        model="SellerPayment"
        :api-url="apiUrl"
        :fields="fields"
        :user="user"
        :append-params="appendParams"
        :default-custom-actions="['view', 'delete']"
        table-class="table-responsive table-sm table-hover"
        :filters="filters"
        detail-row-component="seller-payment-detail-row"
        @onSelectData="onSelectData"
        :show-params-bar="false"
        :per-pages="[{text:'نمایش تا 10 نتیجه',value:10},{text:'نمایش تا 30 نتیجه',value:30},{text:'نمایش تا 90 نتیجه',value:90},{text:'نمایش تا 270 نتیجه',value:270}]"
        :sorting-options="options"
    >

      <template slot="top" slot-scope="{onSearch,resetFilter,onFilter}">
        <div class="row">
          <div class="col-sm-4 mt-2 mb-2">
            <div class="d-flex justify-content-between align-items-center w-100">
              <input v-on:keyup.enter="onSearch" v-model="appendParams.q" type="text" style="min-height: 45px"
                     class="form-control w-100"
                     placeholder="جستجو">
              <button @click="onSearch" class="btn btn-primary m-0 mr-2">
                <span class="fa fa-search"></span>
              </button>
            </div>
          </div>
          <div class="col-sm-4 mt-2 mb-1">
            <my-select
                :disabled-title="'سلکت غیر فعال است!'"
                :vSelectData="reformatVSelectData('فیلتر نوع دیده شدن',selectFilters.seen)"
                @change="v => onFilter(v,{name:'seen'})"
            />
          </div>
          <div class="col-sm-4 mt-2 mb-2 d-flex align-items-center">
            <button @click="onSubmitSeen" class="btn btn-info">تغییر وضعیت خواندن</button>
          </div>
        </div>
      </template>

      <template slot="user" slot-scope="props">
        {{ props.rowData.user ? props.rowData.user.name : '' }}
      </template>

      <template slot="amount" slot-scope="props">
        {{ props.rowData.amount.toLocaleString('fa-IR') }}

      </template>

      <template slot="type" slot-scope="props">
        {{ types.find(t => t.value === props.rowData.type).text }}

      </template>

      <template slot="pay_date" slot-scope="props">

        {{ getDate(props.rowData.pay_date) }}
      </template>

      <template slot="status" slot-scope="props">
        <template v-if="can('status', 'SellerService')">
          <div class="d-flex justify-content-center">
            <button v-for="(stat, key) in statuses" :title="stat.title"
                    :class="'custom-actions d-inline-block m-1 btn btn-sm ' + (props.rowData.status === key ? stat.selectedColor : stat.color)"
                    @click.prevent="publishItem(props.rowData, props.rowIndex, key)">
              <i :class="'fa ' + stat.icon"></i>
            </button>
          </div>

        </template>
        <span v-else :class="'custom-actions btn btn-sm disabled ' + statuses[props.rowData.status]['color']">
          <i :class="'fa ' + statuses[props.rowData.status]['icon']"></i>
        </span>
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
    <div id="seller-payment-modal" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
      <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">{{ selectedPayment.id ? 'ویرایش پرداخت' : 'پرداخت جدید' }}</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body ">
            <div class="row m-0">
              <div class="col-lg-4 col-md-4 col-tm-12">
                <div class="form-group ">
                  <label for="کد">پرداخت</label>
                  <input class="form-control bg-light-gray" v-model="selectedPayment.code" placeholder="پرداخت">
                </div>
              </div>
              <div class="col-lg-4 col-md-4 col-tm-12">
                <div class="form-group pr-0">
                  <label for="title">عنوان</label>
                  <input class="form-control bg-light-gray" v-model="selectedPayment.title" placeholder="عنوان">
                </div>
              </div>
              <div v-if="can('status', 'SellerService')" class="col-lg-4 col-md-4 col-tm-12">
                <div class="form-group">
                  <label for="status">وضعیت</label>
                  <v-select v-model="selectedPayment.status" :options="selectionStatuses" class="form-select bg-white"
                            :searchable="false" value="value" label="text" dir="rtl">
                  </v-select>
                </div>
              </div>
              <div class="col-lg-6 col-md-6 col-tm-12">
                <div class="form-group pr-0">
                  <label for="amount">مقدار</label>
                  <input class="form-control bg-light-gray" v-model="selectedPayment.amount" placeholder="مقدار">
                </div>
              </div>
              <div class="col-lg-6 col-md-6 col-tm-12">
                <div class="form-group">
                  <label for="status">نوع (% - $)</label>
                  <v-select v-model="selectedPayment.type" :options="types" class="form-select bg-white"
                            :searchable="false" value="value" label="text" dir="rtl">
                  </v-select>
                </div>
              </div>
              <div class="col-lg-6 col-md-6 col-tm-12">
                <div class="form-group pr-0">
                  <label for="start_date_time">تاریخ واریز</label>
                  <date-picker v-model="selectedPayment.pay_date" display-format="jYYYY/jM/jD HH:mm" label="تاریخ واریز"
                               format="jYYYY/jM/jD HH:mm" type="datetime" clearable :jumpMinute="5" round-minute/>
                </div>
              </div>
            </div>
            <div class="modal-footer">
              <button class="btn btn-primary" @click="sendDiscount()">ذخیره</button>
              <button class="btn btn-danger" @click="closeModal()">انصراف</button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import Vue from 'vue';
import SelectPaymentDetailRow from "@/js/components/admin/seller-payments/SellerPaymentDetailRow.vue";

Vue.component('discount-code-detail-row', SelectPaymentDetailRow);
import vSelect from 'vue-select'
import 'vue-select/dist/vue-select.css';
import myList from "../../../components/common/myList";
import mySelect from "../../../components/common/mySelect";
export default {
  components: {vSelect,myList,mySelect},
  name: "admin-seller-payment-list",
  data: () => ({
    selectFilters: {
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
    mounted: false,
    selectedPayment: {},
    loadingAjax: false,
    types: [
      {value: 'a', text: 'ریالی'},
      {value: 'p', text: 'درصدی'},
    ],
    selectionStatuses: [
      {value: 'p', text: 'در حال بررسی'},
      {value: 'a', text: 'تایید شده'},
      {value: 'r', text: 'رد شده'},
    ],
    statuses: {
      'a': {selectedColor: 'btn-success', title: 'تایید شده', color: 'btn-outline-success', icon: 'fa-check-circle'},
      'p': {selectedColor: 'btn-warning', title: 'در حال بررسی', color: 'btn-outline-warning', icon: 'fa-clock-o'},
      'r': {selectedColor: 'btn-danger', title: 'رد شده', color: 'btn-outline-danger', icon: 'fa-times-circle'}
    },
    fields: [
      {
        name: '__checkbox',
        titleClass: 'text-center',
        dataClass: 'text-center',
      },
      {
        name: '__sequence',
        title: 'ردیف',
        titleClass: 'text-center',
        dataClass: 'text-center num-fa',
        width: '1%',
      },
      {
        name: '__slot:user',
        title: 'کاربر',
        titleClass: 'text-center nowrap',
        dataClass: 'text-center',
      },
      {
        name: '__slot:amount',
        title: 'مقدار',
        sortField: 'amount',
        titleClass: 'text-center nowrap',
        dataClass: 'text-center',
      },
      {
        name: 'reference_number',
        title: 'کد مرجع بانک',
        sortField: 'invoice_id',
        titleClass: 'text-center nowrap',
        dataClass: 'text-center',
      },
      {
        name: 'invoice_id',
        title: 'شناسه سفارش',
        sortField: 'invoice_id',
        titleClass: 'text-center nowrap',
        dataClass: 'text-center',
      },
      {
        name: 'terminal',
        title: 'ترمینال',
        sortField: 'terminal',
        titleClass: 'text-center nowrap',
        dataClass: 'text-center',
      },
      {
        name: 'pay_number',
        title: 'شماره کارت',
        sortField: 'start_date_time',
        titleClass: 'text-center nowrap',
        dataClass: 'text-center',
      },
      {
        name: '__slot:pay_date',
        title: 'تاریخ واریز',
        sortField: 'start_date_time',
        titleClass: 'text-center nowrap',
        dataClass: 'text-center',
      },
      {
        name: '__slot:seen',
        title: 'وضعیت دیدن',
        titleClass: 'text-center nowrap',
        dataClass: 'text-center',
        width: '1%',
      },
      {
        name: 'id',
        title: 'شناسه',
        sortField: 'id',
        titleClass: 'text-center nowrap',
        dataClass: 'text-center',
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
    appendParams: {per_page: 10, q: '', status: ''},
    paginationData: null,
    selectedCount: 0,
    filters: [],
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
    onSelectData() {
      this.selectedCount = this.$refs.SellerPayment.selectedCount
    },
    reformatVSelectData(placeholder, data, type, clearable) {
      const vSelectData = {
        placeholder: '',
        clearable: clearable,
        multiple: type,
        searchable: false,
        showWithPlaceholder: true,
        components: {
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
    sendDiscount() {
      let self = this;
      let url = self.$root.siteUrl + 'admin/seller-payments';
      let data = {
        ...self.selectedPayment,
        status: self.selectedPayment.status.value
      }
      if (self.selectedPayment.id) {
        url += '/' + self.selectedPayment.id
        data._method = 'put'
      }
      axios['post'](url, data).then(res => {
        self.success = true;
        let msg = 'پرداخت مورد نظر با موفقیت ایجاد شد.';
        if (this.faqId) {
          msg = 'پرداخت مورد نظر با موفقیت ویرایش شد.';
        }
        self.$swal(msg, '', 'success');
        this.$refs.SelectPayment.$refs.vuetable.refresh()
        $('#seller-payment-modal').modal('hide');
      }).catch(function (error) {
        let msg = '';
        let errors = [];
        if (error.response && error.response.data && error.response.data.errors) {
          for (let attr in error.response.data.errors) {
            errors.push(error.response.data.errors[attr]);
          }
          msg = errors.join('<br />');
        }

        self.$swal('', msg, 'error');
      })
    },
    resetModalData(data) {
      this.selectedPayment = {
        ...data,
        status: this.selectionStatuses.find(s => s.value === data.status),
        type: this.types.find(s => s.value === data.type)
      }
    },
    editItem(data, index) {
      this.resetModalData(data);
      this.showModal();
    },
    closeModal() {
      $('#seller-payment-modal').modal('hide');
    },
    showModal(type) {
      if (type === 'new') {
        this.resetModalData({})
        $('#seller-payment-modal').modal();
      } else {
        $('#seller-payment-modal').modal();
      }
    },
    publishItem: function (data, index, key) {
      let self = this;
      let params = {
        'status': key
      }
      axios['post'](self.$root.siteUrl + 'admin/seller-payments/' + data.id + '/publish', params).then(res => {
        if (index) {
          self.$root.toastr.success('بروزرسانی با موفقیت انجام شد.');
        }
        this.$refs.SellerPayment.$refs.vuetable.refresh()
      }).catch(function (error) {
        let msg = '';
        let errors = [];
        if (error.response && error.response.data && error.response.data.errors) {
          for (let attr in error.response.data.errors) {
            errors.push(error.response.data.errors[attr]);
          }
          msg = errors.join('<br />');
        }
        self.$swal('', msg, 'error');
      })
    },
    onAxiosSeen(ids, seen) {
      axios.post('admin/update-payment-seen', {
        seen: seen,
        invoice_ids: ids
      }, {
        headers: {Authorization: `Bearer ${this.apiToken}`}
      }).then(() => {
        this.$refs.SellerPayment.refresh()
      })
    },
    onSubmitSeen(id, seen) {
      if (typeof id === "number") {
        this.onAxiosSeen([id], seen)
      } else {
        let invoice_ids = this.$refs.SellerPayment.$refs.vuetable.selectedTo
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
      return this.$root.siteUrl + 'admin/seller-payments';
    }
  },
}
</script>

<style scoped>
.badge {
  font-size: .8rem;
  font-weight: unset;
}
</style>
