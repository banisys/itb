<template>
  <div>
    <div v-if="loadingAjax" class="loading-ajax">در حال بارگذاری...</div>

    <b-modal class="b-modal" ref="bModal" ok-disabled id="b-modal" size="xl">
      <template #modal-title>
        <h5 class="modal-title" v-if="modalMode !== 'form'">
          {{ selectedCount ? 'تغییر وضعیت دسته های انتخاب شده' : 'تغییر وضعیت همه دسته ها' }}
        </h5>
        <h5 class="modal-title" v-else>
          {{ (modalMode === 'form' && formMode === 'create') ? 'ساختن' : 'ویرایش ' + selectedCategory.title }}
        </h5>
      </template>
      <template>

        <template v-if="modalMode === 'form'">
          <div class="row mt-4">

            <div class="col-9">
              <div class="form-group">
                <label>لینک</label>
                <input v-model="formData.link" class="form-control ltr" type="text">
              </div>
            </div>

            <div class="col-3">
              <div class="form-group">
                <label>عنوان</label>
                <input v-model="formData.title" class="form-control" type="text">
              </div>
            </div>

          </div>

          <div class="row mt-3">
            <div class="col-3">
              <div class="form-group">
                <label>مرحله</label>
                <select v-model="formData.stage" class="form-control">
                  <option value="pending">در انتظار</option>
                  <option value="in_progress">در حال انجام</option>
                  <option value="finished">تمام شده</option>
                  <option value="stopped">متوقف شده</option>
                </select>
              </div>
            </div>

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
          </div>
        </template>

        <template v-if="modalMode === 'allStatusUpdate'">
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
          </div>
        </template>

      </template>
      <template #modal-footer>
        <div class="w-100">
          <button type="button" class="btn btn-secondary ml-2" data-dismiss="modal">انصراف</button>
          <button v-if="modalMode === 'form'" @click="onSubmit" type="submit" class="btn btn-success">ثبت</button>
          <button v-else @click="onSubmitStatus" type="submit" class="btn btn-success">ثبت</button>
        </div>
      </template>
    </b-modal>

    <my-list :api-url="`/api/v1/crawler/categories?bot_id=${bot_id}`" :fields="fields"
             table-class="table-responsive table-hover table-sm" detail-row-component="bot-detail-row"
             :api-token="apiToken"
             :default-custom-actions="['']"
             :per-pages="[{ text: 'نمایش تا 10 نتیجه', value: 10 }, { text: 'نمایش تا 30 نتیجه', value: 30 }, { text: 'نمایش تا 90 نتیجه', value: 90 }, { text: 'نمایش تا 270 نتیجه', value: 270 }]"
             :user="user" model="CrawlerBot" ref="myList" :show-params-bar="false" :sorting-options="options"
             :append-params="appendParams" @onSelectData="onSelectData">
      <template slot="top" slot-scope="{onSearch,resetFilter,onFilter}">

        <div class="row my-3">
          <div class="col-12">
            <div class="col-12">
              <button class="btn btn-info mr-3" v-if="can('category-crawl', 'CrawlerCategory')"
                      @click="onCrawlCategories()">کرال دسته بندی ها
              </button>
              <button class="btn btn-success mr-3" v-if="can('create', 'CrawlerCategory')" @click="onCreate()">ساخت دسته
                بندی جدید
              </button>
              <button class="btn btn-secondary mr-3" @click="onAllStatusUpdate()"
                      v-if="can('update', 'CrawlerCategory')">
                {{ selectedCount ? 'تغییر وضعیت دسته های انتخاب شده' : 'تغییر وضعیت همه دسته ها' }}
              </button>
              <button class="btn btn-danger mr-3" @click="onAllDelete()"
                      v-if="can('delete', 'CrawlerCategory')">
                {{ selectedCount ? 'حذف دسته های انتخاب شده' : 'حذف همه دسته ها' }}
              </button>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-sm-6 mt-2 mb-2">
            <div class="d-flex justify-content-between align-items-center w-100">
              <input v-on:keyup.enter="onSearch" v-model="appendParams.q" type="text"
                     class="form-control w-100 input-search" placeholder="جستجو">
              <button @click="onSearch" class="btn btn-primary m-0 mr-2 btn-search">
                <span class="fa fa-search"></span>
              </button>
            </div>
          </div>
          <div class="col-sm-3 mt-2 mb-1">
            <my-select :disabled-title="'سلکت غیر فعال است!'"
                       :vSelectData="reformatVSelectData('فیلتر وضعیت', filters.statuses)"
                       @change="v => onFilter(v, { name: 'status' })"/>
          </div>
          <div class="col-sm-3 mt-2 mb-1">
            <my-select :disabled-title="'سلکت غیر فعال است!'"
                       :vSelectData="reformatVSelectData('فیلتر مرحله', filters.stages)"
                       @change="v => onFilter(v, { name: 'stage' })"/>
          </div>
        </div>

      </template>


      <template slot="link" slot-scope="props">
        <a target="_blank" :href="computedHref(props.rowData.link)">{{ decodeURL(props.rowData.link) }}</a>
      </template>


      <template slot="stage" slot-scope="props">
        <span :class="'custom-actions btn btn-sm disabled' + stages[props.rowData.stage]['color']"
              :title="stages[props.rowData.stage]['title']">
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
        <a class="btn btn-sm btn-success" title="ویرایش" v-if="can('update', 'CrawlerCategory')"
           @click="onEdit(props.rowData)">
          <i class="fa fa-pencil"></i>
        </a>
        <a class="btn btn-sm btn-danger" title="حذف" v-if="can('delete', 'CrawlerCategory')"
           @click="onDelete(props.rowData.id)">
          <i class="fa fa-trash"></i>
        </a>
      </template>

    </my-list>

  </div>

</template>

<script>
import Vue from 'vue'
import BotDetailRow from './components/DetailRow'
import ModalSelectSeller from "./../../sellers/ModalSelectSeller"
import myList from "../../../../components/common/myList"
import mySelect from "@/js/components/common/mySelect"
import {BModal} from 'bootstrap-vue'

Vue.component('bot-detail-row', BotDetailRow)

export default {
  components: {
    myList,
    ModalSelectSeller,
    mySelect,
    BModal,
  },
  data: () => ({
    filters: {
      statuses: [
        {
          name: 'تعیین نشده',
          value: 'undecided',
        },
        {
          name: 'تایید شده',
          value: 'approved',
        },
        {
          name: 'رد شده',
          value: 'reject',
        },
      ],
      stages: [
        {
          name: 'در انتظار',
          value: 'pending',
        },
        {
          name: 'درحال انجام',
          value: 'in_progress',
        },
        {
          name: 'تمام شده',
          value: 'finished',
        },
        {
          name: 'متوقف شده',
          value: 'stopped',
        },
      ],
    },
    loadingAjax: false,
    appendParams: {
      q: '', per_page: 10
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
        dataClass: 'text-center',
      },
      {
        name: 'title',
        title: 'عنوان',
        titleClass: 'text-center',
        dataClass: 'text-center',
      },
      {
        name: '__slot:link',
        title: 'لینک',
        titleClass: 'text-center',
        dataClass: 'text-center ltr',
      },
      {
        name: 'attempts',
        title: 'اقدام',
        titleClass: 'text-center',
        dataClass: 'text-center',
      },
      {
        name: '__slot:stage',
        title: 'مرحله',
        titleClass: 'text-center',
        dataClass: 'text-center',
      },
      {
        name: '__slot:status',
        title: 'وضعیت',
        titleClass: 'text-center',
        dataClass: 'text-center',
      },
      {
        name: '__slot:custom-actions',
        title: 'عملیات',
        titleClass: 'text-center',
        dataClass: 'text-center nowrap',
      },
      {
        name: 'id',
        title: 'شناسه',
        sortField: 'id',
        titleClass: 'text-center',
        dataClass: 'text-center',
      },
    ],
    stages: {
      'pending': {color: ' btn-info', icon: 'fa-cubes', title: 'در حال انتظار'},
      'in_progress': {color: ' btn-warning', icon: 'fa-clock-o', title: 'در حال انجام'},
      'finished': {color: ' btn-success', icon: 'fa-check-circle', title: 'تمام شده'},
      'stopped': {color: ' btn-danger', icon: 'fa-times-circle', title: 'متوقف شده'},
    },
    status: {
      'undecided': {color: ' btn-warning', icon: 'fa-clock-o', title: 'تعیین نشده'},
      'approved': {color: ' btn-success', icon: 'fa-check-circle', title: 'تایید شده'},
      'reject': {color: ' btn-danger', icon: 'fa-check-circle', title: 'رد شده'},
    },
    formData: {
      link: '',
      title: '',
      stage: 'pending',
      status: 'undecided'
    },
    formMode: 'create',
    selectedCategory: null,
    modalMode: 'form',
    selectedCount: 0
  }),
  props: ['bot', 'user', 'bot_id'],
  methods: {
    computedHref(link) {
      const website = this.bot.seller.website;
      if (website.endsWith('/') || link.startsWith('/')) {
        return website + link;
      }
      return website + '/' + link;
    },

    //bot.seller.website
    decodeURL(url) {
      try {
        return decodeURIComponent(url);
      } catch (e) {
        return url;
      }
    },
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
    can(action, model) {
      if (!this.user.role.permissions[model]) return false;
      if (!this.user.role.permissions[model][action]) return false;
      return true;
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
    onCreate() {
      this.modalMode = 'form'
      this.formMode = 'create'

      this.formData.link = ''
      this.formData.title = ''

      this.formData.stage = 'pending'
      this.formData.status = 'undecided'

      this.$refs.bModal.show()
    },
    onCrawlCategories() {
      let _this = this;
      _this.$swal.fire({
        title: "آیا لینک‌ها تمیز شوند؟",
        text: "اگر بله را انتخاب کنید، پارامتر cleanup=true ارسال می‌شود.",
        icon: "question",
        showCancelButton: true,
        showDenyButton: true,
        confirmButtonText: "بله تمیز شود",
        denyButtonText: "خیر تمیز نشود",
        cancelButtonText: "انصراف",
        confirmButtonColor: "#28a745", // سبز برای "بله"
      }).then((result) => {
        if (result.isConfirmed) {
          _this.sendCrawlRequest(true);
        } else if (result.isDenied) {
          _this.sendCrawlRequest(false);
        }
      });
    },
    sendCrawlRequest(cleanup) {
      let _this = this;
      this.loadingAjax = true;

      axios.post(
          "api/v1/crawler/categories/fetch",
          {
            bot_id: this.bot_id,
            cleanup: cleanup
          },
          {
            headers: { Authorization: `Bearer ${this.apiToken}` }
          }
      )
          .then((res) => {
            _this.loadingAjax = false;
            if (res.status === 200 && res.data.message) {
              _this.$refs.myList.refresh();
              _this.$root.$data.toastr.success(res.data.message);
            } else {
              _this.$root.$data.toastr.error("Something went wrong");
            }
          })
          .catch((error) => {
            _this.loadingAjax = false;
            if (error.response && error.response.data) {
              _this.$root.$data.toastr.error(error.response.data.message || "An error occurred");
            } else {
              _this.$root.$data.toastr.error("Network error");
            }
          });
    },
    onCrawlProducts() {
      let _this = this
      this.loadingAjax = true
      axios.post('api/v1/crawler/products/fetch', {
        bot_id: this.bot_id
      }, {
        headers: {Authorization: `Bearer ${this.apiToken}`}
      }).then(res => {
        _this.loadingAjax = false
        _this.$root.$data.toastr.success(res.data.status)
      })
    },
    onEdit(rowData) {
      this.modalMode = 'form'
      this.formMode = 'update'

      this.$refs.bModal.show()
      this.selectedCategory = rowData

      this.formData.link = rowData.link
      this.formData.title = rowData.title
      this.formData.stage = rowData.stage
      this.formData.status = rowData.status
    },
    onSubmit() {
      let url, method

      if (this.formMode === 'create') {
        method = 'post'
        url = 'api/v1/crawler/categories'
      } else {
        method = 'put'
        url = `api/v1/crawler/categories/${this.selectedCategory.id}`
      }

      axios[method](url, {
        bot_id: this.bot_id,
        ...this.formData
      }, {
        headers: {Authorization: `Bearer ${this.apiToken}`}
      }).then(() => {
        this.$refs.myList.refresh()

        this.$refs.bModal.hide()
      })
    },
    onSubmitStatus() {

      axios.post('api/v1/crawler/categories/status', {
        bot_id: this.bot_id,
        status: this.formData.status,
        category_ids: this.$refs.myList.$refs.vuetable.selectedTo
      }, {
        headers: {Authorization: `Bearer ${this.apiToken}`}
      }).then(() => {
        this.$refs.myList.refresh()

        this.$refs.bModal.hide()
      })

    },
    handleOpen(id) {
      $(id).modal('show');
    },
    onSellerSelect(user_id, seller) {
      this.formData.seller_id = seller.id
    },
    onAllDelete() {
      this.$swal({
        title: 'دسته ها حذف شود؟ آیا مطمئن هستید؟',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'بله، حذف کن!',
        cancelButtonText: 'انصراف',
      }).then(result => {
        if (result.value) {
          axios.post('api/v1/crawler/categories/delete', {
            bot_id: this.bot_id,
            category_ids: this.$refs.myList.$refs.vuetable.selectedTo
          }, {
            headers: {Authorization: `Bearer ${this.apiToken}`}
          }).then(() => {
            this.$refs.myList.refresh()
            this.$refs.bModal.hide()
          })
        }
      })
    },
    onDelete(botId) {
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
          axios.delete(`api/v1/crawler/categories/${botId}`, {
            headers: {Authorization: `Bearer ${this.apiToken}`}
          }).then(() => {
            self.$refs.myList.refresh()
            self.loadingAjax = false
            self.$root.toastr.success('با موفقیت حذف شد.')
          })
        }
      })
    },
    onAllStatusUpdate() {
      this.modalMode = 'allStatusUpdate'


      this.$refs.bModal.show()
    },
    onSelectData() {
      this.selectedCount = this.$refs.myList.selectedCount
    }
  },
  computed: {
    apiToken() {
      let myCookies = this.getCookies()
      return myCookies.token
    }
  },
  mounted() {

  }
}
</script>

<style>
.btn-search {
  border-radius: 6px 0 0 6px;
  height: 45px;
}

.input-search {
  min-height: 45px;
  border-radius: 0 5px 5px 0;
}

#b-modal___BV_modal_backdrop_ {
  opacity: .6;
}
</style>
