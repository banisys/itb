<template>
  <div>
    <my-list id="seller-service-list" ref="SellerService" model="SellerService" :api-url="apiUrl" :fields="fields"
      :user="user" :append-params="appendParams" :default-custom-actions="[]" search
      table-class="table-responsive table-sm table-hover" :filters="filters"
      detail-row-component="seller-service-detail-row" :show-params-bar="false"
      :per-pages="[{ text: 'نمایش تا 10 نتیجه', value: 10 }, { text: 'نمایش تا 30 نتیجه', value: 30 }, { text: 'نمایش تا 90 نتیجه', value: 90 }, { text: 'نمایش تا 270 نتیجه', value: 270 }]"
      :sorting-options="options">

      <template slot="top" slot-scope="{onSearch,resetFilter,onFilter}">
        <div class="row">
          <div class="col-sm-6 mt-2 mb-2">
            <div class="d-flex justify-content-between align-items-center w-100">
              <input v-on:keyup.enter="onSearch" v-model="appendParams.q" type="text" style="min-height: 45px"
                class="form-control w-100" placeholder="جستجو">
              <button @click="onSearch" class="btn btn-primary m-0 mr-2">
                <span class="fa fa-search"></span>
              </button>
            </div>
          </div>
          <div class="col-sm-6 mt-2 mb-2 d-flex justify-content-between align-items-center ">
            <a v-if="can('create', 'SellerService')" class="btn btn-primary" @click="showServiceModal('new')">ایجاد سرویس
              مشتری جدید</a>
          </div>
        </div>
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

      <template slot="edit" slot-scope="props">
        <button v-if="can('update', 'SellerService')" title="ویرایش سرویس" class="custom-actions btn btn-sm btn-primary"
          @click.prevent="editItem(props.rowData, props.rowIndex)">
          <i class="it it-edit-icon"></i>
        </button>
        
        <button class="btn btn-sm btn-danger" title="حذف" @click="onDelete(props.rowData.id)">
          <i class="fa fa-trash"></i>
        </button>

      </template>

    </my-list>
    <b-modal class="b-modal" ref="bModal" ok-disabled id="b-modal" size="xl"
      ignore-enforce-focus-selector=".color-picker-container">
      <template #modal-title>
        {{ selectedService.id ? 'ویرایش سرویس' : 'سرویس جدید' }}
      </template>
      <div class="w-100">
        <div class="row p-2">
          <div class="row w-100 m-auto">
            <div class="col-lg-3 col-md-4 col-tm-12">
              <div class="form-group pr-0">
                <label for="title">عنوان</label>
                <input class="form-control" v-model="selectedService.title" placeholder="عنوان سرویس">
              </div>
            </div>
            <div class="col-lg-3 col-md-4 col-tm-12">
              <div class="form-group pr-0">
                <label for="title">ترتیب نمایش</label>
                <input class="form-control" type="number" v-model="selectedService.ordering" placeholder="ترتیب نمایش">
              </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-12 col-tm-12">
              <div class="form-group pr-1">
                <label for="type">نوع سرویس</label>
                <v-select @option:selected="(v) => { selectedService.type = v.value }" :options="types"
                  class="form-select bg-white" :searchable="false" :value="selectedService.type" label="text" dir="rtl">
                </v-select>
              </div>
            </div>
            <div v-if="can('status', 'SellerService')" class="col-lg-3 col-md-4 col-tm-12">
              <div class="form-group">
                <label for="status">وضعیت</label>
                <v-select v-model="selectedService.status" :options="selectionStatuses" class="form-select bg-white"
                  :searchable="false" value="value" label="text" dir="rtl">
                </v-select>
              </div>
            </div>
          </div>
          <div class="col-lg-4 col-md-4 col-sm-12 col-tm-12 text-right" dir="ltr">
            <my-color-picker v-model="selectedService.card_background" :color="selectedService.card_background"
              picker="chrome" label="card background" />
          </div>
          <div class="col-lg-4 col-md-4 col-sm-12 col-tm-12 text-right" dir="ltr">
            <my-color-picker v-model="selectedService.card_border_color" :color="selectedService.card_border_color"
              picker="chrome" label="card border color" />
          </div>
          <div class="col-lg-4 col-md-4 col-sm-12 col-tm-12 text-right" dir="ltr">
            <my-color-picker v-model="selectedService.card_button_color" :color="selectedService.card_button_color"
              picker="chrome" label="card button color" />
          </div>
        </div>
        <div class="col-12 p-2 mt-2 p-2">
          <div class="form-group">
            <div class="mb-2 d-flex justify-content-between">
              <label for="status">سرویس ها</label>
              <button class="btn btn-info rounded" @click="addServiceItem"><i class="fa fa-plus-circle" /> افزودن سرویس
                جدید
              </button>
            </div>

            <div v-if="selectedService.items.length" class="border rounded mt-3 border p-2 item-height">
              <div v-for="(item, index) in selectedService.items"
                class="row w-100 border rounded pt-0 pb-2 m-0 mb-2 bg-light-gray">
                <div class="w-100 text-right" @click="onClearItem(index)">
                  <button class="btn btn-sm btn-danger">
                    <span class="it it-close"></span>
                  </button>
                </div>


                <label class="w-100 pl-2 text-center text-danger">سرویس ({{ ++index }})</label>
                <div class="col-lg-6 col-md-6 col-sm-12 col-tm-12">
                  <div class="form-group pr-0">
                    <label for="title">عنوان</label>
                    <input class="form-control bg-gray" v-model="item.title" placeholder="عنوان">
                  </div>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-12 col-tm-12">
                  <div class="row">
                    <div class="col-lg-6 col-md-6 col-sm-12 col-tm-12">
                      <label for="status">ترتیب نمایش</label>
                      <input type="number" class="form-control bg-gray" v-model="item.ordering"
                        placeholder="ترتیب نمایش">
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-12 col-tm-12">
                      <div class="form-group pr-1">
                        <label for="status">وضعیت</label>
                        <div class="d-flex">
                          <button v-for="(stat, key) in statuses" :title="stat.title"
                            :class="'custom-actions d-inline-block m-1 btn btn-sm ' + (item.status === key ? stat.selectedColor : stat.color)"
                            @click.prevent="changeStatus(index, key)">
                            <i :class="'fa ' + stat.icon"></i>
                          </button>
                        </div>
                      </div>
                    </div>

                  </div>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-12 col-tm-12">
                  <div class="form-group pr-1">
                    <label for="price">مبلغ (تومان)</label>
                    <input type="number" class="form-control bg-gray" v-model="item.price" placeholder="مبلغ">
                  </div>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-12 col-tm-12">
                  <div class="form-group pr-1">
                    <label for="days_count">تعداد روز</label>
                    <input type="number" class="form-control bg-gray" v-model="item.days_count" placeholder="تعداد روز">
                  </div>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-12 col-tm-12">
                  <div class="form-group pr-1">
                    <label for="prices_count">تعداد کالا، بنر، آی تی تخفیف یا اسلایدر</label>
                    <input type="number" class="form-control bg-gray" v-model="item.prices_count"
                      placeholder="تعداد سرویس">
                  </div>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-12 col-tm-12">
                  <div class="form-group pr-1">
                    <label for="price">هدیه (روز)</label>
                    <input type="number" class="form-control bg-gray" v-model="item.gift" placeholder="هدیه">
                  </div>
                </div>
                <div class="pl-1 row m-auto w-100">
                  <div class="col-lg-4 col-md-4 col-sm-12 col-tm-12 text-right" dir="ltr">
                    <my-color-picker v-model="item.card_background" :color="item.card_background" picker="chrome"
                      label="card background" />
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-12 col-tm-12 text-right" dir="ltr">
                    <my-color-picker v-model="item.card_border_color" :color="item.card_border_color" picker="chrome"
                      label="card border color" />
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-12 col-tm-12 text-right" dir="ltr">
                    <my-color-picker v-model="item.card_button_color" :color="item.card_button_color" picker="chrome"
                      label="card button color" />
                  </div>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-12 col-tm-12">
                  <div class="custom-control custom-checkbox px-3 mt-4">
                    <input type="checkbox" class="custom-control-input" id="show_amount" v-model="item.show_amount">
                    <label class="custom-control-label" for="show_amount">مبلغ استاتیک</label>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-12 p-2 mt-2 p-2">
          <div class="form-group">
            <div class="mb-2 d-flex justify-content-between">
              <label for="description">توضیحات</label>
              <button class="btn btn-info rounded" @click="addOption"><i class="fa fa-plus-circle" /> افزودن توضیحات
              </button>
            </div>
            <div v-if="selectedService.options.length" class="row border rounded border p-2 option-height">
              <div v-for="(option, optionKey) in selectedService.options"
                class="row w-100 border bg-light-green rounded pt-2 pb-2 m-0 mb-2">
                <div class="w-100 text-right" @click="onClearOption(optionKey)">
                  <button class="btn btn-sm btn-danger">
                    <span class="it it-close"></span>
                  </button>
                </div>
                <label class="w-100 pl-2 text-center text-danger">توضیحات ({{optionKey + 1 }})</label>
                <div class="col-lg-4 col-md-4 col-sm-12 col-tm-12">
                  <div class="form-group pr-0">
                    <label for="title">عنوان</label>
                    <input class="form-control bg-gray" v-model="option.title" placeholder="عنوان">
                  </div>
                </div>
                <div class="col-lg-4 col-md-4 col-sm-12 col-tm-12">
                  <div class="form-group pr-1">
                    <label for="title">آیکون</label>
                    <input class="form-control bg-gray" v-model="option.icon" placeholder="آیکون">
                  </div>
                </div>
                <div class="col-lg-4 col-md-4 col-sm-12 col-tm-12">
                  <div class="form-group pr-0">
                    <label for="title">توضیحات</label>
                    <textarea style="resize: none;height: 80px" class="form-control bg-gray"
                      v-model="option.description" placeholder="توضیحات" />
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <template #modal-footer>
        <div class="w-100">
          <button class="btn btn-primary" @click="sendService()">ذخیره</button>
          <button class="btn btn-danger" @click="closeModal()">انصراف</button>
        </div>
      </template>
    </b-modal>
  </div>
</template>

<script>
import Vue from 'vue';
import SellerServiceDetailRow from "@/js/components/admin/seller-services/SellerServiceDetailRow.vue";
import vSelect from 'vue-select'
import myColorPicker from '@/js/components/MyColorPicker.vue'
import 'vue-select/dist/vue-select.css';

Vue.component('seller-service-detail-row', SellerServiceDetailRow);
import { BModal } from "bootstrap-vue";
import myList from "../../../components/common/myList";

export default {
  components: { vSelect, myColorPicker, BModal, myList },
  name: "AdminSellerServiceList",
  data: () => ({
    types: [
      { value: 'panel', text: 'پنل' },
      { value: 'banner', text: 'بنر' },
      { value: 'ittakhfif', text: 'آی تی تخفیف' },
      { value: 'slider', text: 'اسلایدر' },
    ],
    options: [
      {
        value: 'id|desc',
        text: ' شناسه ' + '<span class="fa fa-arrow-down"></span>',
        sortingOrder: { "sortField": "id", "direction": "desc", "field": "id" }
      },
      {
        value: 'id|asc',
        text: ' شناسه ' + '<span class="fa fa-arrow-up"></span>',
        sortingOrder: { "sortField": "id", "direction": "asc", "field": "id" }
      },
    ],
    mounted: false,
    selectedService: { items: [], options: [] },
    init: false,
    loadingAjax: false,
    selectionStatuses: [
      { value: 'p', text: 'در حال بررسی' },
      { value: 'a', text: 'تایید شده' },
      { value: 'r', text: 'رد شده' },
    ],
    statuses: {
      'a': { selectedColor: 'btn-success', title: 'تایید شده', color: 'btn-outline-success', icon: 'fa-check-circle' },
      'p': { selectedColor: 'btn-warning', title: 'در حال بررسی', color: 'btn-outline-warning', icon: 'fa-clock-o' },
      'r': { selectedColor: 'btn-danger', title: 'رد شده', color: 'btn-outline-danger', icon: 'fa-times-circle' }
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
        name: 'title',
        title: 'عنوان',
        sortField: 'title',
        titleClass: 'text-left nowrap',
        dataClass: 'text-left',
      },
      {
        name: 'items_count',
        title: 'تعداد آیتم',
        sortField: 'items_count',
        titleClass: 'text-left nowrap',
        dataClass: 'text-left',
      },
      {
        name: 'ordering',
        title: 'ترتیب',
        sortField: 'title',
        titleClass: 'text-left nowrap',
        dataClass: 'text-left',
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
    appendParams: { per_page: 10, q: '', status: '' },
    paginationData: null,
    filters: [],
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
    onClearOption(optionKey) {
      this.selectedService.options.splice(optionKey, 1)
    },
    onClearItem(index) {
      this.selectedService.items.splice(index - 1, 1)
      this.selectedService.items = [...this.selectedService.items]
    },
    toggleNull() {
      if (this.isNull) {
        this.myField = null;
      } else {
        this.myField = '';
      }
    },
    can: function (action, model) {
      if (this.$children[0]) {
        return this.$children[0].can(action, model);
      }

      return false;
    },
    changeShowAmount(key) {
      this.selectedService.items[key - 1].show_amount = !this.selectedService.items[key - 1].show_amount
    },
    changeStatus(key, status) {
      this.selectedService.items[key - 1].status = status
    },
    addServiceItem() {
      if (this.selectedService.items) {
        this.selectedService.items.unshift({ title: '', icon: '', description: '', show_amount: true })
      } else {
        this.selectedService.items = [{ title: '', icon: '', description: '' }]
      }

    },
    addOption() {
      this.selectedService.options.unshift({ title: '', icon: '', description: '' })
    },
    publishItem: function (data, index, key) {
      let self = this;
      let params = {
        'status': key
      }
      axios['post'](self.$root.siteUrl + 'admin/seller-services/' + data.id + '/publish', params).then(res => {
        self.$root.toastr.success('بروزرسانی با موفقیت انجام شد.');
        this.$refs.SellerService.$refs.vuetable.refresh()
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
      // return this.$children[0].publishItem(data, index);
    },
    sendService() {
      let self = this;
      let url = self.$root.siteUrl + 'admin/seller-services';
      let data = { ...self.selectedService, status: self.selectedService.status.value }
      if (self.selectedService.id) {
        url += '/' + self.selectedService.id
        data._method = 'put'
      }
      axios['post'](url, data).then(res => {
        self.success = true;
        let msg = 'سرویس مورد نظر با موفقیت ایجاد شد.';
        if (this.faqId) {
          msg = 'سرویس مورد نظر با موفقیت ویرایش شد.';
        }
        self.$swal(msg, '', 'success');
        this.$refs.SellerService.$refs.vuetable.refresh()
        this.$refs.bModal.hide();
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
      this.selectedService = { ...data, status: this.selectionStatuses.find(s => s.value === data.status) }
    },
    editItem(data, index) {
      this.resetModalData(data);
      this.showServiceModal();
    },
    closeModal() {
      $('#service-modal').modal('hide');
    },
    showServiceModal(type) {
      if (type === 'new') {
        this.resetModalData({ items: [], options: [] })
        this.$refs.bModal.show();
        // $('#service-modal').modal();
      } else {
        this.$refs.bModal.show();
        // $('#service-modal').modal();
      }
    },
    onDelete(serviceId) {
      let self = this

      this.$swal({
        title: 'حذف شود؟ آیا مطمئن هستید؟',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'بله، حذف کن!',
        cancelButtonText: 'انصراف',
      }).then(result => {
        if (result.value) {
          self.loadingAjax = true
          axios.delete(`admin/seller-services/${serviceId}`).then(() => {
            self.$refs.SellerService.refresh()
            self.loadingAjax = false
            self.$root.toastr.success('با موفقیت حذف شد.')
          })
        }
      })
    }
  },
  computed: {
    apiUrl: function () {
      return this.$root.siteUrl + 'admin/seller-services';
    }
  },
  mounted() {

  }
}
</script>

<style scoped>
.form-control {
  min-height: 45px;
}

.bg-light-gray {
  background: #eeeeee;
}

.bg-light-green {
  background: #e5f6e1;
}

.option-height {
  height: 200px;
  overflow: auto;
}
</style>
<style>
.modal-backdrop {
  opacity: 0.5;
}
</style>