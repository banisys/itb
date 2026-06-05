<template>
  <div>
    <my-list
        :init-data="initData"
        id="discount-code-list"
        ref="DiscountCode"
        model="DiscountCode"
        :api-url="apiUrl"
        :fields="fields"
        :user="user"
        :append-params="appendParams"
        :default-custom-actions="['view', 'delete']"
        search
        :per-pages="[10, 20, 50]"
        table-class="table-responsive table-sm table-hover"
        :filters="filters"
        detail-row-component="discount-code-detail-row"
    >
      <template slot="user" slot-scope="props">
          {{ props.rowData.user ? props.rowData.user.name : ''}}
      </template>
      <template slot="amount" slot-scope="props">
        {{ props.rowData.amount.toLocaleString('fa-IR') }}

      </template>
      <template slot="type" slot-scope="props">
        {{ types.find(t => t.value === props.rowData.type).text }}

      </template>
      <template slot="start_date_time" slot-scope="props">

        {{ getDate(props.rowData.start_date_time) }}
      </template>
      <template slot="end_date_time" slot-scope="props">
        {{ getDate(props.rowData.end_date_time) }}

      </template>
      <template slot="status" slot-scope="props">
        <template  v-if="can('status','SellerService')">
          <div class="d-flex justify-content-center">
            <button v-for="(stat,key) in statuses"
                    :title="stat.title"
                    :class="'custom-actions d-inline-block m-1 btn btn-sm ' + (props.rowData.status === key ? stat.selectedColor : stat.color)"
                    @click.prevent="publishItem(props.rowData, props.rowIndex,key)">
              <i :class="'fa ' + stat.icon"></i>
            </button>
          </div>

        </template>
        <span v-else :class="'custom-actions btn btn-sm disabled ' + statuses[props.rowData.status]['color']">
              <i :class="'fa ' + statuses[props.rowData.status]['icon']"></i>
        </span>
      </template>
      <template slot="edit" slot-scope="props">
        <button v-if="can('update','DiscountCode')"
                title="ویرایش کد تخفیف"
                class="custom-actions btn btn-sm btn-primary"
                @click.prevent="editItem(props.rowData, props.rowIndex)">
          <i class="it it-edit-icon"></i>
        </button>
      </template>
      <template slot="top">
        <a v-if="can('create','DiscountCode')" class="btn btn-primary" @click="showModal('new')">ایجاد کد تخفیف</a>
      </template>
    </my-list>
    <div id="discount-code-modal" class="modal fade" tabindex="-1" role="dialog"
         aria-hidden="true">
      <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">{{selectedDiscount.id ? 'ویرایش کد تخفیف' : 'کد تخفیف جدید'}}</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body ">
            <div class="row m-0">
              <div class="col-lg-4 col-md-4 col-tm-12">
                <div class="form-group ">
                  <label for="کد">کد تخفیف</label>
                  <input
                      class="form-control bg-light-gray"
                      v-model="selectedDiscount.code"
                      placeholder="کد تخفیف"
                  >
                </div>
              </div>
              <div class="col-lg-4 col-md-4 col-tm-12">
                <div class="form-group pr-0">
                  <label for="title">عنوان</label>
                  <input
                      class="form-control bg-light-gray"
                      v-model="selectedDiscount.title"
                      placeholder="عنوان"
                  >
                </div>
              </div>
              <div v-if="can('status','SellerService')" class="col-lg-4 col-md-4 col-tm-12">
                <div class="form-group">
                  <label for="status">وضعیت</label>
                  <v-select
                      v-model="selectedDiscount.status"
                      :options="selectionStatuses"
                      class="form-select bg-white"
                      :searchable="false"
                      value="value"
                      label="text"
                      dir="rtl"
                  >
                  </v-select>
                </div>
              </div>
              <div class="col-lg-6 col-md-6 col-tm-12">
                <div class="form-group pr-0">
                  <label for="amount">مقدار</label>
                  <input
                      class="form-control bg-light-gray"
                      v-model="selectedDiscount.amount"
                      placeholder="مقدار"
                  >
                </div>
              </div>
              <div class="col-lg-6 col-md-6 col-tm-12">
                  <div class="form-group">
                    <label for="status">نوع (% - $)</label>
                    <v-select
                        v-model="selectedDiscount.type"
                        :options="types"
                        class="form-select bg-white"
                        :searchable="false"
                        value="value"
                        label="text"
                        dir="rtl"
                    >
                    </v-select>
                  </div>
              </div>
              <div class="col-lg-6 col-md-6 col-tm-12">
                <div class="form-group pr-0">
                  <label for="start_date_time">تاریخ شروع</label>
                  <date-picker
                      v-model="selectedDiscount.start_date_time"
                      display-format="jYYYY/jM/jD HH:mm"
                      label="از تاریخ"
                      format="jYYYY/jM/jD HH:mm"
                      type="datetime"
                      clearable
                      :jumpMinute="5"
                      round-minute
                  />
                </div>
              </div>
              <div class="col-lg-6 col-md-6 col-tm-12">
                <div class="form-group pr-0">
                  <label for="end_date_time">تاریخ پایان</label>
                  <date-picker
                      v-model="selectedDiscount.end_date_time"
                      display-format="jYYYY/jM/jD HH:mm"
                      label="تا تاریخ"
                      format="jYYYY/jM/jD HH:mm"
                      type="datetime"
                      clearable
                      :jumpMinute="5"
                      round-minute
                  />
                </div>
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
</template>

<script>
import Vue from 'vue';
import DiscountCodeDetailRow from "@/js/components/admin/discount-codes/DiscountCodeDetailRow.vue";
Vue.component('discount-code-detail-row', DiscountCodeDetailRow);
import vSelect from 'vue-select'
import 'vue-select/dist/vue-select.css';
export default {
  components: {vSelect},
  name: "DiscountCode",
  data: function() {
    return {
      mounted: false,
      selectedDiscount: {},
      loadingAjax: false,
      types: [
        {value: 'a',text: 'ریالی'},
        {value: 'p',text: 'درصدی'},
      ],
      selectionStatuses: [
        {value: 'p',text: 'در حال بررسی'},
        {value: 'a',text: 'تایید شده'},
        {value: 'r',text: 'رد شده'},
      ],
      statuses: {
        'a': {selectedColor: 'btn-success', title: 'تایید شده', color: 'btn-outline-success', icon: 'fa-check-circle'},
        'p': {selectedColor: 'btn-warning', title: 'در حال بررسی', color: 'btn-outline-warning', icon: 'fa-clock-o'},
        'r': {selectedColor: 'btn-danger', title: 'رد شده', color: 'btn-outline-danger', icon: 'fa-times-circle'}
      },
      fields: [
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
          titleClass: 'text-left nowrap',
          dataClass: 'text-left',
        },
        {
          name: 'code',
          title: 'کد تخفیف',
          titleClass: 'text-left nowrap',
          dataClass: 'text-left',
        },
        {
          name: '__slot:amount',
          title: 'مقدار',
          sortField: 'amount',
          titleClass: 'text-left nowrap',
          dataClass: 'text-left',
        },
        {
          name: '__slot:type',
          title: 'نوع کد (ریال یا درصد)',
          sortField: 'type',
          titleClass: 'text-center nowrap',
          dataClass: 'text-center',
        },
        {
          name: 'uses_count',
          title: 'تعداد مصرف',
          titleClass: 'text-center nowrap',
          dataClass: 'text-center',
        },
        {
          name: '__slot:start_date_time',
          title: 'تاریخ شروع',
          sortField: 'start_date_time',
          titleClass: 'text-center nowrap',
          dataClass: 'text-left',
        },
        {
          name: '__slot:end_date_time',
          title: 'تاریخ پایان',
          sortField: 'end_date_time',
          titleClass: 'text-center nowrap',
          dataClass: 'text-right',
        },
        {
          name: '__slot:status',
          title: 'وضعیت',
          sortField: 'order_status',
          titleClass: 'text-center nowrap',
          dataClass: 'text-center',
        },
        {
          name: '__slot:edit',
          title: 'ویرایش',
          titleClass: 'text-left',
          dataClass: 'text-center nowrap',
          width: '1%',
        },

        {
          name: 'id',
          title: 'شناسه',
          sortField: 'id',
          titleClass: 'text-center',
          dataClass: 'text-center num-fa',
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
      appendParams: {per_page: 10, q: '',status : ''},
      paginationData: null,
      selectedCount: 0,
      filters: [

      ],
    };
  },
  props: {
    'init-data': {
      type: Object,
    },
    'user': {
      type: Object,
      required: true
    }
  },
  methods : {
    getDate(date){
      return (new Date(date)).toLocaleDateString('fa-IR',{
        year: 'numeric',
        month: '2-digit',
        day:'numeric',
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
    sendDiscount(){
      let self = this;
      let url = self.$root.siteUrl + 'admin/discount-codes';
      let data = {
        ...self.selectedDiscount,
        status: self.selectedDiscount.status.value,
        type: self.selectedDiscount.type.value
      }
      if(self.selectedDiscount.id){
        url += '/' + self.selectedDiscount.id
        data._method = 'put'
      }
      axios['post'](url, data).then(res => {
        self.success = true;
        let msg = 'سرویس مورد نظر با موفقیت ایجاد شد.';
        if(this.faqId){
          msg = 'سرویس مورد نظر با موفقیت ویرایش شد.';
        }
        self.$swal(msg, '', 'success');
        this.$refs.DiscountCode.$refs.vuetable.refresh()
        $('#discount-code-modal').modal('hide');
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
      this.selectedDiscount = {
        ...data,
        status: this.selectionStatuses.find(s => s.value === data.status),
        type: this.types.find(s => s.value === data.type)
      }
    },
    editItem (data, index) {
      this.resetModalData(data);
      this.showModal();
    },
    closeModal(){
      $('#discount-code-modal').modal('hide');
    },
    showModal(type) {
      if (type === 'new'){
        this.resetModalData({})
        $('#discount-code-modal').modal();
      }else {
        $('#discount-code-modal').modal();
      }
    },
    publishItem: function (data, index,key) {
      let self = this;
      let params = {
        'status': key
      }
      axios['post'](self.$root.siteUrl + 'admin/discount-codes/' + data.id + '/publish', params).then(res => {
        if (index){
          self.$root.toastr.success('بروزرسانی با موفقیت انجام شد.');
        }
        this.$refs.DiscountCode.$refs.vuetable.refresh()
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
  },
  computed: {
    apiUrl: function () {
      return this.$root.siteUrl + 'admin/discount-codes';
    }
  },
}
</script>

<style scoped>

</style>
