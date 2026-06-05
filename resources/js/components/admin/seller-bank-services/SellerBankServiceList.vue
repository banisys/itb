<template>
  <div>
    <my-list
        :init-data="initData"
        id="seller-bank-service-list"
        ref="SellerBankService"
        model="SellerBankService"
        :api-url="apiUrl"
        :fields="fields"
        :user="user"
        :append-params="appendParams"
        :default-custom-actions="['view', 'delete']"
        search
        :per-pages="[10, 20, 50]"
        table-class="table-responsive table-sm table-hover"
        :filters="filters"
        detail-row-component="seller-bank-service-detail-row"
    >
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
        <button v-if="can('update','SellerBankService')"
                title="ویرایش سرویس بانک"
                class="custom-actions btn btn-sm btn-primary"
                @click.prevent="editItem(props.rowData, props.rowIndex)">
          <i class="it it-edit-icon"></i>
        </button>
      </template>
      <template slot="top">
        <a v-if="can('update','SellerBankService')" class="btn btn-primary" @click="showModal('new')">ایجاد سرویس بانک</a>
      </template>
    </my-list>
    <div id="seller-bank-service-modal" class="modal fade" tabindex="-1" role="dialog"
         aria-hidden="true">
      <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">{{selectedBank.id ? 'ویرایش سرویس بانک' : 'سرویس بانک جدید'}}</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body ">
            <div class="row m-0">
              <div class="col-lg-4 col-md-4 col-tm-12">
                <div class="form-group ">
                  <label for="name">نام</label>
                  <input
                      class="form-control bg-light-gray"
                      v-model="selectedBank.name"
                      placeholder="نام"
                  >
                </div>
              </div>
              <div class="col-lg-4 col-md-4 col-tm-12">
                <div class="form-group pr-0">
                  <label for="title">عنوان</label>
                  <input
                      class="form-control bg-light-gray"
                      v-model="selectedBank.title"
                      placeholder="عنوان"
                  >
                </div>
              </div>
              <div v-if="can('status','SellerService')" class="col-lg-4 col-md-4 col-tm-12">
                <div class="form-group">
                  <label for="status">وضعیت</label>
                  <v-select
                      v-model="selectedBank.status"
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
                  <label for="number">شماره</label>
                  <input
                      class="form-control bg-light-gray"
                      v-model="selectedBank.number"
                      placeholder="شماره"
                  >
                </div>
              </div>
              <div class="col-lg-6 col-md-6 col-tm-12">
                <div class="form-group pr-0">
                  <label for="bank">بانک</label>
                  <input
                      class="form-control bg-light-gray"
                      v-model="selectedBank.bank"
                      placeholder="بانک"
                  >
                </div>
              </div>
            </div>

          </div>
          <div class="modal-footer">
            <button class="btn btn-primary" @click="sendServiceBankService()">ذخیره</button>
            <button class="btn btn-danger" @click="closeModal()">انصراف</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import Vue from 'vue';
import SellerServiceBankDetailRow from "@/js/components/admin/seller-bank-services/SellerBankServiceDetailRow.vue";
Vue.component('seller-bank-service-detail-row', SellerServiceBankDetailRow);
import vSelect from 'vue-select'
import 'vue-select/dist/vue-select.css';
export default {
  components: {vSelect},
  name: "admin-seller-bank-service-list",
  data: function() {
    return {
      // mounted: false,
      selectedBank: {},
      loadingAjax: false,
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
          name: 'name',
          title: 'نام',
          titleClass: 'text-center nowrap',
          dataClass: 'text-center',
        },
        {
          name: 'title',
          title: 'عنوان',
          titleClass: 'text-center nowrap',
          dataClass: 'text-center',
        },
        {
          name: 'bank',
          title: 'بانک',
          titleClass: 'text-center nowrap',
          dataClass: 'text-center',
        },
        {
          name: 'number',
          title: 'شماره',
          titleClass: 'text-center nowrap',
          dataClass: 'text-center',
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
    can(action, model) {
      if (!this.user.role.permissions[model]) return false;
      if (!this.user.role.permissions[model][action]) return false;
      return true;
    },
    sendServiceBankService(){
      let self = this;
      let url = self.$root.siteUrl + 'admin/seller-bank-services';
      let data = {
        ...self.selectedBank,
        status: self.selectedBank.status.value
      }
      if(self.selectedBank.id){
        url += '/' + self.selectedBank.id
        data._method = 'put'
      }
      axios['post'](url, data).then(res => {
        self.success = true;
        let msg = 'اطلاعات حساب بانکی مورد نظر با موفقیت ایجاد شد.';
        if(this.faqId){
          msg = 'اطلاعات حساب بانکی مورد نظر با موفقیت ویرایش شد.';
        }
        self.$swal(msg, '', 'success');
        this.$refs.SellerBankService.$refs.vuetable.refresh()
        $('#seller-bank-service-modal').modal('hide');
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
      this.selectedBank = {
        ...data,
        status: this.selectionStatuses.find(s => s.value === data.status)
      }
    },
    editItem (data, index) {
      this.resetModalData(data);
      this.showModal();
    },
    closeModal(){
      $('#seller-bank-service-modal').modal('hide');
    },
    showModal(type) {
      if (type === 'new'){
        this.resetModalData({})
        $('#seller-bank-service-modal').modal();
      }else {
        $('#seller-bank-service-modal').modal();
      }
    },
    publishItem: function (data, index,key) {
      let self = this;
      let params = {
        'status': key
      }
      axios['post'](self.$root.siteUrl + 'admin/seller-bank-services/' + data.id + '/publish', params).then(res => {
        if (index){
          self.$root.toastr.success('بروزرسانی با موفقیت انجام شد.');
        }
        this.$refs.SellerBankService.$refs.vuetable.refresh()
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
      return this.$root.siteUrl + 'admin/seller-bank-services';
    }
  },
  // mounted() {
  //   console.log(this.can('create','SellerBankService'));
  // }
}
</script>

<style scoped>

</style>
