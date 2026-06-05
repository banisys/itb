<template>
  <div>
    <div v-if="loadingAjax" class="loading-ajax">در حال بارگذاری...</div>

    <div class="modal fade" id="bot_modal" tabindex="-1" role="dialog" aria-hidden="true">
      <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content overflow-auto">
          <div class="modal-header">
            <span v-if="modalMode === 'form'">{{ selectedProduct?.title }}</span>
            <span v-else>اختصاص سازنده به موارد انتخابی</span>
          </div>
          <div class="modal-body mx-auto w-100">

            <template v-if="modalMode === 'form'">
              <div class="row">
                <div class="col-3">
                  <div class="form-group">
                    <label>وضعیت</label>
                    <select v-model="formData.status" class="form-control">
                      <option value="undecided">تعیین نشده</option>
                      <option value="approved">تایید شده</option>
                      <option value="reject">رد شده</option>
                    </select>
                  </div>
                </div>

                <div class="col-3">
                  <div class="form-group">
                    <label>سازنده</label>
                    <select v-model="formData.creator_id" class="form-control">
                      <option :value="null">هیچکدام</option>
                      <option v-for="creator in creators" :value="creator.id">
                        {{ creator.name }}
                      </option>
                    </select>
                  </div>
                </div>

              </div>
            </template>

            <template v-if="modalMode === 'assignCreator'">
              <div class="row">
                <div class="col-3">
                  <div class="form-group">
                    <label>سازنده</label>
                    <select v-model="formData.creator_id" class="form-control">
                      <option value="choose" disabled hidden>انتخاب کنید</option>
                      <option :value="null">هیچکدام</option>
                      <option v-for="creator in creators" :value="creator.id">
                        {{ creator.name }}
                      </option>
                    </select>
                  </div>
                </div>
              </div>
            </template>

          </div>
          <div class="modal-footer">
            <div>
              <button type="button" class="btn btn-secondary ml-2" data-dismiss="modal">انصراف</button>
              <button type="submit" class="btn btn-success" v-if="modalMode === 'form'" @click="onSubmit">ثبت</button>
              <button type="submit" class="btn btn-success" v-else @click="onSubmitAssignCreator">ثبت</button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <my-list :api-url="`/api/v1/crawler/products?bot_id=${bot_id}`" :fields="fields"
      table-class="table-responsive table-hover table-sm" detail-row-component="bot-detail-row" :api-token="apiToken"
      :default-custom-actions="['']" :user="user" model="CrawlerBot" ref="myList">

      <template slot="top">
        <button class="btn btn-primary mr-3" @click="onAssignCreator()">اختصاص سازنده به موارد انتخابی</button>

      </template>

      <template slot="image" slot-scope="props">
        <img :src="`${props.rowData.image}`" width="50px">
      </template>


      <template slot="title" slot-scope="props">
        <a :href="`${props.rowData.link}`" target="_blank">
          {{ props.rowData.title }}
        </a>
      </template>


      <template slot="category" slot-scope="props">
        {{ props.rowData.category?.title }}
      </template>

      <template slot="crawl_last_date" slot-scope="props">
        <span>{{ props.rowData.created_at }}</span>
      </template>

      <template slot="creator" slot-scope="props">
        <span>{{ props.rowData.creator?.name }}</span>
      </template>


      <template slot="seller_requested_at" slot-scope="props">
        <span>{{ props.rowData.seller_requested_at }}</span>
      </template>

      <template slot="stage" slot-scope="props">
        <span :class="'custom-actions btn btn-sm disabled' + stages[props.rowData.stage]['color']"
          :title="stages[props.rowData.stage]['title']" @click="redirectProduct(props.rowData)">
          <i :class="'fa ' + stages[props.rowData.stage]['icon']"></i>
        </span>
      </template>

      <template slot="status" slot-scope="props">
        <span :class="'custom-actions btn btn-sm disabled ' + status[props.rowData.status]['color']"
          :title="status[props.rowData.status]['title']">
          <i :class="'fa ' + status[props.rowData.status]['icon']"></i>
        </span>
      </template>

      <template slot="custom-actions" class="custom-actions" slot-scope="props">
        <a class="btn btn-sm btn-success" title="ویرایش" @click="onEdit(props.rowData)">
          <i class="fa fa-pencil"></i>
        </a>
      </template>


    </my-list>
  </div>
</template>

<script>
import Vue from 'vue'
import BotDetailRow from './DetailRow'
import ModalSelectSeller from "./../../sellers/ModalSelectSeller"

Vue.component('bot-detail-row', BotDetailRow)

export default {
  components: {
    ModalSelectSeller
  },
  data: () => ({
    loadingAjax: false,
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
        title: 'تصویر',
        titleClass: 'text-left',
        dataClass: 'text-left',
        width: '10%',
      },
      {
        name: '__slot:title',
        title: 'عنوان',
        titleClass: 'text-left',
        dataClass: 'text-left',
        width: '10%',
      },
      {
        name: '__slot:category',
        title: 'دسته',
        titleClass: 'text-left',
        dataClass: 'text-left',
        width: '10%',
      },
      {
        name: '__slot:crawl_last_date',
        title: 'تاریخ کراول',
        titleClass: 'text-center',
        dataClass: 'text-center num-fa',
      },
      {
        name: '__slot:seller_requested_at',
        title: 'تاریخ درخواست',
        titleClass: 'text-center',
        dataClass: 'text-center num-fa',
      },
      {
        name: '__slot:creator',
        title: 'سازنده',
        titleClass: 'text-center',
        dataClass: 'text-center num-fa',
      },
      {
        name: '__slot:stage',
        title: 'مرحله',
        titleClass: 'text-left',
        dataClass: 'text-center',
        width: '1%',
      },
      {
        name: '__slot:status',
        title: 'وضعیت',
        titleClass: 'text-left',
        dataClass: 'text-center',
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
    stages: {
      'pending': { color: ' btn-info', icon: 'fa-cubes', title: 'در حال انتظار' },
      'in_progress': { color: ' btn-warning', icon: 'fa-clock-o', title: 'در حال انجام' },
      'linked': { color: ' btn-primary', icon: 'fa-chain', title: 'متصل شده' },
      'created': { color: ' btn-success', icon: 'fa-check-circle', title: 'ساخته شده' },
    },
    status: {
      'undecided': { color: ' btn-warning', icon: 'fa-clock-o', title: 'تعیین نشده' },
      'approved': { color: ' btn-success', icon: 'fa-check-circle', title: 'تایید شده' },
      'reject': { color: ' btn-danger', icon: 'fa-check-circle', title: 'رد شده' },
    },
    formData: {
      creator_id: null,
      status: ''
    },
    selectedProduct: null,
    modalMode: 'form'
  }),
  props: ['user', 'bot_id', 'creators'],
  methods: {
    can(action, model) {
      return this.$children[0].can(action, model);
    },
    getCookies() {
      var pairs = document.cookie.split(";");
      var cookies = {};
      for (var i = 0; i < pairs.length; i++) {
        var pair = pairs[i].split("=");
        cookies[(pair[0] + '').trim()] = unescape(pair.slice(1).join('='));
      }
      return cookies;
    },
    onEdit(rowData) {
      this.modalMode = 'form'

      this.handleOpen('#bot_modal')
      this.selectedProduct = rowData
      this.formData.creator_id = rowData.creator_id
      this.formData.status = rowData.status
    },
    onSubmit() {

      axios.put(`api/v1/crawler/products/${this.selectedProduct.id}`, this.formData, {
        headers: { Authorization: `Bearer ${this.apiToken}` }
      }).then(() => {
        this.$refs.myList.refresh()

        $(`#bot_modal`).modal('hide')
      })

    },
    onSubmitAssignCreator() {

      let productIds = this.$refs.myList.$refs.vuetable.selectedTo

      axios.post(`api/v1/crawler/products/creator`, {
        'product_ids': productIds,
        'creator_id': this.formData.creator_id
      }, {
        headers: { Authorization: `Bearer ${this.apiToken}` }
      }).then(() => {
        this.$refs.myList.refresh()

        $(`#bot_modal`).modal('hide')
      })

    },
    handleOpen(id) {
      $(id).modal('show');
    },
    onSellerSelect(user_id, seller) {
      this.formData.seller_id = seller.id
    },
    redirectProduct(rowData) {
      rowData.product ? window.open(`/p_${rowData.product.id}.aspx`, '_blank') : ''
    },
    onAssignCreator() {

      this.modalMode = 'assignCreator'

      this.handleOpen('#bot_modal')
    },
  },
  computed: {
    apiToken() {
      let myCookies = this.getCookies()
      return myCookies.token
    }
  },
  mounted() {
    console.log(this.creators);
  }
}
</script>
