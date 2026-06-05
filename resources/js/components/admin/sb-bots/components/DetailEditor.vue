<template>
  <div>
    <div v-if="$root.loading" class="loading-ajax">در حال بارگذاری...</div>

    <b-modal
        class="b-modal"
        ref="logBModal"
        ok-disabled
        id="log-b-modal"
        size="md"
    >
      <template #modal-title>
        لاگ ربات
      </template>
      <textarea class="form-control" placeholder="در اینجا بنویسید..." v-model="sbBotLog.text"></textarea>
      <template #modal-footer>
        <div class="w-100">
          <button v-if="showCreate" class="btn btn-primary btn-sm mt-2 float-right" @click="storeLog">ثبت کن
          </button>
          <button v-else class="btn btn-primary btn-sm mt-2 float-right" @click="updateLog">ویرایش کن</button>
        </div>
      </template>
    </b-modal>

    <b-modal
        no-enforce-focus
        class="b-modal"
        ref="bModal"
        ok-disabled
        id="b-modal"
        size="xl"
    >
      <template #modal-title>
        ساخت ربات جدید
      </template>
      <b-tabs>
        <b-tab title="تنظیمات اولیه ربات" active>
          <div>
            <template v-if="show">
              <div v-if="sbBot.id" class="table-secondary p-3 mb-3 rounded">
                <!-- sb-products statistics -->
                <div class="form-row">
                  <!-- store_name & website -->
                  <div class="form-group col-md-12 col-sm-12 col-tm-12 col-12">
                    <label><strong>فروشگاه</strong></label>
                    <div class="input-group">
                      <input class="form-control" disabled :value="sbBot.user.seller.store_name">
                      <div class="input-group-append">
                        <a v-if="sbBot.user.seller.website" :href="sbBot.user.seller.website"
                           rel="nofollow noopener noreferrer"
                           target="_blank"
                           class="btn btn-primary">
                          <i class="fa fa-external-link"></i>
                        </a>
                        <button v-else disabled class="btn btn-primary" title="وب سایت ندارد">
                          <i class="fa fa-external-link"></i>
                        </button>
                      </div>
                    </div>
                  </div>

                  <div class="form-group col-12">
                    <label><strong>وضعیت کالاهای فروشگاه</strong></label>
                    <table class="table table-bordered" style="width: 100%">
                      <tr>
                        <th class="text-center">کل کالاها</th>
                        <th class="text-center">تعداد کالاها</th>
                        <th class="text-center">امکان سنجی</th>
                        <th class="text-center">رد دائم</th>
                        <th class="text-center">رد موقت</th>
                        <th class="text-center">پذیرفته شده</th>
                        <th class="text-center" title="منتظر انتخاب توسط فروشنده">منتظر انتخاب</th>
                        <th class="text-center" title="منتظر ساخت یا اتصال">منتظر ساخت</th>
                        <th class="text-center">آماده شده</th>
                        <th class="text-center" title="عدم انتخاب توسط فروشنده">عدم انتخاب</th>
                      </tr>
                      <tr>
                        <td class="text-center">
                                            <span class="badge badge-dark badge-sm">
                                                {{ statisticsData.total }}
                                            </span>
                        </td>
                        <td class="text-center">
                                            <span class="badge badge-primary badge-sm">
                                                {{ statisticsData.all }}
                                            </span>
                        </td>
                        <td class="text-center">
                                            <span class="badge badge-secondary badge-sm">
                                                {{ statisticsData.stateStatusSelectP }}
                                            </span>
                        </td>
                        <td class="text-center">
                                            <span class="badge badge-danger badge-sm">
                                                {{ statisticsData.stateStatusSelectPR }}
                                            </span>
                        </td>
                        <td class="text-center">
                                            <span class="badge badge-warning badge-sm">
                                                {{ statisticsData.stateStatusSelectTR }}
                                            </span>
                        </td>
                        <td class="text-center">
                                            <span class="badge badge-success badge-sm">
                                                {{ statisticsData.stateStatusSelectA }}
                                            </span>
                        </td>
                        <td class="text-center">
                                            <span class="badge badge-primary badge-sm">
                                                {{ statisticsData.stateStatusSelectPS }}
                                            </span>
                        </td>
                        <td class="text-center">
                                            <span class="badge badge-primary badge-sm">
                                            {{ statisticsData.stateStatusSelectJ }}
                                            </span>
                        </td>
                        <td class="text-center">
                                            <span class="badge badge-primary badge-sm">
                                                {{ statisticsData.stateStatusSelectF }}
                                            </span>
                        </td>
                        <td class="text-center">
                                            <span class="badge badge-primary badge-sm">
                                                {{ statisticsData.stateStatusSelectU }}
                                            </span>
                        </td>
                      </tr>
                    </table>
                  </div>

                  <div class="form-group col-12">
                    <label><strong>وضعیت کراولر</strong></label>
                    <table class="table table-bordered" style="width: 100%">
                      <tr>
                        <th class="text-center">وضعیت کراولر</th>
                        <th class="text-center">ورژن پلاگین</th>
                        <th class="text-center">آخرین کراول</th>
                        <th class="text-center">کد خطا</th>
                        <th class="text-center">پیغام خطا</th>
                      </tr>
                      <tr>
                        <td class="text-center">
                          <i :class="[states[sbBot.state]['icon'], 'mr-1']"></i>
                          {{ states[sbBot.state]['title'] }}
                        </td>
                        <td class="text-center">{{ sbBot.plugin_version }}</td>
                        <td class="text-center">{{ sbBot.crawl_last_date_fa }}</td>
                        <td class="text-center">{{ sbBot.crawl_last_status }}</td>
                        <td class="text-center">{{ sbBot.crawl_last_message }}</td>
                      </tr>
                    </table>
                  </div>
                </div>
                <!-- sb-products statistics -->
              </div>
              <div class="row">
                <!-- user_id -->
                <template v-if="!sbBot.id">
                  <div class="form-group col-xx-4 col-el-4 col-xl-4 col-lg-6 col-md-12 col-sm-12 col-tm-12 col-12">
                    <label><strong>فروشگاه <span class="text-danger">*</span></strong></label>
                    <modal-select-seller :b-modal="true" :user="user" :selected="sbBot.seller"
                                         @change="onSellerSelect"
                                         :css-class="(errors['user_id'] ? 'is-invalid' : '')">
                    </modal-select-seller>
                    <span v-if="errors['user_id']" class="text-danger">{{ errors['user_id'][0] }}</span>
                  </div>
                </template>
                <!-- website -->
                <div class="form-group col-xx-4 col-el-4 col-xl-4 col-lg-6 col-md-12 col-sm-12 col-tm-12 col-12">
                  <label for="website">
                    <strong>وب سایت
                      &nbsp;
                      <a target="_blank" :href="sbBot.user.seller.website">
                        <span class="it it-external-link-outline-icon"></span>
                      </a>
                      &nbsp;
                      <span class="text-danger">*</span></strong>
                  </label>
                  <input type="url" id="website"
                         :class="['form-control en', (errors['user.seller.website'] ? 'is-invalid' : '')]"
                         placeholder="https://" v-model="sbBot.user.seller.website" :disabled="!sbBot.user_id">
                  <span v-if="errors['user.seller.website']" class="text-danger">{{
                      errors['user.seller.website'][0]
                    }}</span>
                </div>
                <!-- cms -->
                <div class="form-group col-xx-4 col-el-4 col-xl-4 col-lg-6 col-md-12 col-sm-12 col-tm-12 col-12">
                  <label for="cms"><strong>CMS <span class="text-danger">*</span></strong></label>
                  <select id="cms" :class="['form-control', (errors['user.bot.cms'] ? 'is-invalid' : '')]"
                          v-model="sbBot.user.bot.cms" :disabled="!sbBot.user_id">
                    <option value="">از لیست انتخاب کنید</option>
                    <option value="wordpress">
                      وردپرس
                    </option>
                    <option value="other">
                      سایر
                    </option>
                  </select>
                  <span v-if="errors['user.bot.cms']" class="text-danger">{{ errors['user.bot.cms'][0] }}</span>
                </div>
                <!-- crawler_type -->
                <div class="form-group col-xx-4 col-el-4 col-xl-4 col-lg-6 col-md-12 col-sm-12 col-tm-12 col-12">
                  <label for="crawler_type"><strong>crawler-type<span class="text-danger">*</span></strong></label>
                  <select id="crawler_type"
                          :class="['form-control', (errors['sbBot.crawler_type'] ? 'is-invalid' : '')]"
                          v-model="sbBot.crawler_type">
                    <option value="">از لیست انتخاب کنید</option>
                    <option value="0">
                      وردپرس
                    </option>
                    <option value="1">
                      پایتون
                    </option>
                  </select>
                  <span v-if="errors['sbBot.crawler_type']" class="text-danger">{{
                      errors['sbBot.crawler_type'][0]
                    }}</span>
                </div>
                <!-- currency -->
                <div class="form-group col-xx-4 col-el-4 col-xl-4 col-lg-6 col-md-12 col-sm-12 col-tm-12 col-12">
                  <label for="currency"><strong>واحد پول <span class="text-danger"> *</span></strong></label>
                  <select id="currency" :class="['form-control', (errors['user.bot.currency'] ? 'is-invalid' : '')]"
                          v-model="sbBot.user.bot.currency" :disabled="!sbBot.user_id">
                    <option value="">از لیست انتخاب کنید</option>
                    <option value="r">ریال</option>
                    <option value="t">تومان</option>
                  </select>
                  <span v-if="errors['user.bot.currency']" class="text-danger">{{
                      errors['user.bot.currency'][0]
                    }}</span>
                </div>
                <!-- period -->
                <div class="form-group col-xx-4 col-el-4 col-xl-4 col-lg-6 col-md-12 col-sm-12 col-tm-12 col-12">
                  <label for="period"><strong>بازه زمانی ربات قیمت خوان (دقیقه)<span
                      class="text-danger"> *</span></strong></label>
                  <input type="number" :class="['form-control', (errors['user.bot.period'] ? 'is-invalid' : '')]"
                         id="period" min="360" v-model="sbBot.user.bot.period" :disabled="!sbBot.user_id">
                  <span v-if="errors['user.bot.period']" class="text-danger">{{ errors['user.bot.period'][0] }}</span>
                </div>
                <!-- max_product_changes_count -->
                <div class="form-group col-xx-4 col-el-4 col-xl-4 col-lg-6 col-md-12 col-sm-12 col-tm-12 col-12">
                  <label for="max_product_changes_count"><strong>حداکثر تعداد درخواست ساخت کالا<span
                      class="text-danger"> *</span></strong></label>
                  <div class="input-group search-box">
                    <input type="number" id="max_product_changes_count"
                           :class="['form-control', (errors['max_product_changes_count'] ? 'is-invalid' : '')]"
                           v-model="sbBot.max_product_changes_count">

                    <div class="input-group-append">
                                    <span class="input-group-text" title="تعداد درخواست ها تاکنون">
                                        {{ sbBot.product_changes_count }}
                                    </span>
                    </div>
                  </div>
                  <span v-if="errors['max_product_changes_count']"
                        class="text-danger">{{ errors['max_product_changes_count'][0] }}</span>
                </div>
                <!-- status -->
                <div class="form-group col-xx-4 col-el-4 col-xl-4 col-lg-6 col-md-12 col-sm-12 col-tm-12 col-12">
                  <label><strong>وضعیت ربات سایت خوان</strong></label>
                  <div class="itb-radio-1">
                    <div>
                      <input id="status-e" type="radio" name="status" value="e" v-model="sbBot.status"
                             :disabled="!$root.can('status', 'SbBot', user)">
                      <label for="status-e">فعال</label>
                    </div>
                    <div>
                      <input id="status-d" type="radio" name="status" value="d" v-model="sbBot.status"
                             :disabled="!$root.can('status', 'SbBot', user)">
                      <label for="status-d" class="radio-red">غیرفعال</label>
                    </div>
                  </div>
                </div>
                <!-- enamad_date -->
                <div class="form-group col-xx-4 col-el-4 col-xl-4 col-lg-6 col-md-12 col-sm-12 col-tm-12 col-12">
                  <label><strong>تاریخ انقضای اینماد</strong></label>
                  <date-picker type="date" v-model="sbBot.user.seller.enamad.expdate"
                               :disabled="!sbBot.user_id"></date-picker>
                </div>
                <!-- enamad -->
                <div class="form-group col-xx-4 col-el-4 col-xl-4 col-lg-6 col-md-12 col-sm-12 col-tm-12 col-12">
                  <label><strong>وضعیت اینماد</strong></label>
                  <div class="itb-radio-1">
                    <div class="mb-2">
                      <input id="enamad_status-h" type="radio" name="enamad" value="h" :disabled="!sbBot.user_id"
                             v-model="sbBot.user.seller.enamad.status">
                      <label for="enamad_status-h">دارد</label>
                    </div>
                    <div class="mb-2">
                      <input id="enamad_status-d" type="radio" name="enamad" value="d" :disabled="!sbBot.user_id"
                             v-model="sbBot.user.seller.enamad.status">
                      <label for="enamad_status-d" class="radio-red">ندارد</label>
                    </div>
                    <div class="mb-2">
                      <input id="enamad_status-e" type="radio" name="enamad" value="e" :disabled="!sbBot.user_id"
                             v-model="sbBot.user.seller.enamad.status">
                      <label for="enamad_status-e" class="radio-red">منقضی</label>
                    </div>
                    <div class="mb-2">
                      <input id="enamad_status-n" type="radio" name="enamad" value="n" :disabled="!sbBot.user_id"
                             v-model="sbBot.user.seller.enamad.status">
                      <label for="enamad_status-n" class="radio-red">بررسی نشده</label>
                    </div>
                  </div>
                </div>
              </div>
            </template>
          </div>
        </b-tab>
        <b-tab title="تنظیمات ربات پایتون">
          <python-editor
              ref="pythonEditor"
              :sbBot="sbBot"
              :website="sbBot.user.seller.website"
              :errors="errorBag"
              :value="sbBot ? sbBot.params : {}"
              @change="(v)=>{formData = v}"
          />
        </b-tab>
        <b-tab title="لاگهای ربات">
          <my-list model="SbBotLog"
                   table-class="table-responsive table-sm table-hover"
                   :api-url="apiUrl"
                   :fields="fields"
                   :user="user">

            <template slot="top">
              <button v-if="$root.can('create-log', 'SbBot', user)"
                      class="btn btn-primary"
                      @click="$refs.logBModal.show()">لاگ جدید
              </button>
            </template>
            <div slot="custom-actions" class="custom-actions" slot-scope="props">
              <button v-if="$root.can('create-log', 'SbBot', user)"
                      class="btn btn-sm btn-primary"
                      data-toggle="modal"
                      data-target="#log-modal"
                      @click="getSbBotLog(props.rowData.id)">
                <i class="fa fa-pencil"></i>
              </button>
            </div>
          </my-list>
        </b-tab>
      </b-tabs>
      <template #modal-footer>
        <div class="w-100">
          <button class="btn btn-primary ml-1" @click.prevent="save" :disabled="$root.loading">
            <i class="fa fa-save"></i> ذخیره
          </button>
          <button v-if="sbBot.id" @click.prevent="$root.viewStoreInCrm(sbBot.user.seller.id)"
                  class="btn btn-dark ml-1">
            <i class="fa fa fa-leaf"></i>
            مشاهده در CRM
          </button>
          <button type="button" class="btn btn-secondary ml-2" data-dismiss="modal">انصراف</button>
        </div>
      </template>
    </b-modal>
  </div>
</template>
<script>

import moment from 'moment-jalaali';
import ModalSelectSeller from "@/js/components/admin/sellers/ModalSelectSeller";
import {BModal, BTab, BTabs} from "bootstrap-vue";
import PythonEditor from "@/js/components/admin/sb-bots/components/python-editor/Index.vue";
import errorBag from "@/js/errorbag";
import _ from "lodash";

const getDefaultData = () => {
  return {
    crawler_type: 1,
    params: null,
    id: '',
    user_id: '',
    user: {
      seller: {
        website: '',
        enamad: {
          status: 'd',
          expdate: '',
        },
      },
      bot: {
        cms: '',
        currency: '',
        period: 360,
      }
    },
    state: '',
    max_product_changes_count: 800,
    status: 'd',
  }
}

export default {
  components: {
    PythonEditor,
    ModalSelectSeller,
    datePicker: () => import('vue-persian-datetime-picker'),
    BModal,
    BTab,
    BTabs
  },
  name: 'admin-sb-bot-edit',
  data() {
    let self = this;
    return {
      formData: null,
      errors: [],
      show: false,
      showCreate: true,
      errorBag: new errorBag(),
      states: {
        'c': {title: 'کراول', icon: 'fa fa-lg fa-play'},
        'r': {title: 'امکان سنجی', icon: 'fa fa-lg fa-pencil-square-o'},
        's': {title: 'انتخاب', icon: 'fa fa-lg fa-check-square-o'},
      },
      sbBot: getDefaultData(),
      statisticsData: {
        total: '',
        all: '',
        stateStatusSelectA: '',
        stateStatusSelectF: '',
        stateStatusSelectP: '',
        stateStatusSelectPR: '',
        stateStatusSelectPS: '',
        stateStatusSelectS: '',
        stateStatusSelectTR: '',
        stateStatusSelectU: '',
        stateStatusSelectJ: '',
      },
      sbBotLog: {
        id: 0,
        text: ''
      },
      fields: [{
        name: 'admin.name',
        title: 'نام ادمین',
        titleClass: 'text-center w-25',
        dataClass: 'text-center align-middle',
      }, {
        name: 'text',
        title: 'متن',
        titleClass: 'text-center w-75',
        dataClass: 'text-center align-middle',
      }, {
        name: 'created_at',
        title: 'تاریخ',
        titleClass: 'text-center w-25',
        dataClass: 'text-center align-middle',
        callback(created_at) {
          return self.formatDate(created_at);
        }
      }, {
        name: '__slot:custom-actions',
        title: 'ویرایش',
        titleClass: 'text-left',
        dataClass: 'text-center nowrap',
        width: '1%',
      }],
    };
  },
  props: {
    sbBotId: {
      type: String,
      default() {
        return '';
      }
    },
    user: {
      type: Object,
      required: true,
    },
  },
  watch: {
    sbBot() {
      // this.statistics();
    }
  },
  methods: {
    onCreate() {
      this.$refs.bModal.show()
      setTimeout(() => {
        this.$refs.pythonEditor.resetFormData()
      }, 500)
      this.sbBot = getDefaultData();
    },
    onEdit(data) {
      this.formData = null;
      Object.assign(this.sbBot, data);
      if (!this.sbBot.user.seller.enamad) {
        this.sbBot.user.seller.enamad =
            {
              status: 'd',
              expdate: ''
            }
      }
      this.statistics();
      this.$refs.bModal.show();
    },
    getSbBotLog(id) {
      let self = this;

      self.showCreate = false;

      axios.get(self.apiUrl + '/' + id)
          .then(function (response) {
            self.sbBotLog = {
              id: response.data.id,
              text: response.data.text,
            };
          })
          .catch(function (error) {
            self.$root.fireError(error);
          });
    },
    storeLog() {
      let self = this;

      let data = {
        sb_bot_id: self.sbBot.id,
        text: self.sbBotLog.text,
      };

      axios.post(self.apiUrl, data)
          .then(function (response) {
            self.$root.toastr.success(response.data.message);
            $('#log-modal').modal('hide');
            location.reload();
          })
          .catch(function (error) {
            self.$root.fireError(error);
          });
    },
    updateLog() {
      let self = this;

      axios.put(self.apiUrl + '/' + self.sbBotLog.id, {text: self.sbBotLog.text})
          .then(function (response) {
            self.$root.toastr.success(response.data.message);
            $('#log-modal').modal('hide');
            location.reload();
          })
          .catch(function (error) {
            self.$root.fireError(error);
          });
    },
    formatDate(date) {
      return moment(date).format('jYYYY-jMM-jDD');
    },
    fetch(after) {

      let self = this;

      self.$root.loading = true;
      axios['get'](self.$root.siteUrl + 'admin/sb-bots/' + self.sbBotId + '/edit')
          .then(function (response) {
            self.$root.loading = false;

            self.sbBot = response.data.sbBot;
            if (!self.sbBot.user.seller.enamad) {
              self.sbBot.user.seller.enamad = {
                status: 'd',
                expdate: '',
              };
            }

            self.show = true;

            if (typeof (after) === 'function') {
              after();
            }
          })
          .catch(function (error) {
            self.$root.fireError(error);
          });
    },
    save() {
      this.$root.loading = true;
      let sbBot = _.cloneDeep(this.sbBot);
      let method = sbBot.id ? 'put' : 'post';
      sbBot.params = this.formData;
      let url = `${this.$root.siteUrl}admin/sb-bots${sbBot.id ? `/${sbBot.id}` : ''}`;
      axios[method](url, sbBot).then((response) => {
        // this.onEdit(response.data.sbBot)
        this.$root.toastr.success(`با موفقیت ذخیره شد!`);
        this.$emit('done')
      }).catch((error) => {
        this.errorBag = error;
        if (error.response.status === 422) {
          this.errors = error.response.data.errors;
          this.clearErrors();
        }
        this.$root.fireError(error);
      }).finally(() => {
        this.$root.loading = false;
      });
    },
    clearErrors() {
      let self = this;

      window.setTimeout(function () {
        self.errors = [];
      }, 3000);
    },
    statistics() {
      let self = this;

      axios['get'](self.$root.siteUrl + 'admin/sb-products/statistics?store_id=' + self.sbBot.user_id)
          .then(function (response) {
            self.statisticsData = response.data.data;
          });
    },
    onSellerSelect(user_id) {
      let self = this;

      self.sbBot.user_id = user_id;
      axios['get'](self.$root.siteUrl + 'admin/sb-bots/create?store_id=' + user_id)
          .then(function (response) {
            if (response.data.user) {
              if (!response.data.user.seller.enamad) {
                response.data.user.seller.enamad = {
                  status: 'd',
                  expdate: '',
                };
              }

              self.sbBot.user.seller = response.data.user.seller;

              if (response.data.user.bot) {
                self.sbBot.user.bot = response.data.user.bot;
              }
            }
          })
          .catch(function (error) {
            self.$root.fireError(error);
          });
    },
  },
  mounted() {
    //window.SBB = this;
    //console.log('ok');
    if (this.sbBotId) {
      this.fetch();
    } else {
      this.show = true;
    }
  },
  computed: {
    apiUrl() {
      return this.$root.siteUrl + 'admin/sb-bot-logs';
    },
  },
}
</script>

<style scoped>
.sb-bots .itb-radio-1 div {
  min-width: calc(100% / 4);
}

.sb-bots .itb-radio-1 div label {
  height: 37px;
}
</style>
<style>
.py-editor .card-header {
  border-bottom: unset;
}

.modal-backdrop {
  opacity: 0.5;
}
</style>