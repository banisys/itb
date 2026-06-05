<template>
  <div>
    <button class="btn btn-success" @click="onCreate()">ssssساخت ربات جدید</button>
    <b-modal class="b-modal" ref="bModal" ok-disabled id="b-modal" size="xl">
      <template #modal-title>
        ساخت ربات جدید
      </template>
      <template>
        <div class="col-12" v-if="mode === 'create'">
          <div class="row mt-4">
            <div class="form-group">
              <label class="text-bold">فروشگاه</label>
              <modal-select-seller :b-modal="true" :user="user" @change="onSellerSelect" css-class="modal-xl">
              </modal-select-seller>
              <template v-if="errors.hasError('period')">
                <div class="invalid-feedback mb-1">
                  {{ errors.first('period') }}
                </div>
              </template>
            </div>
          </div>
        </div>
        <div class="row mt-4">
          <div class="col-12">
            <label>تنظیمات سلکتور دسته بندی</label>
            <div class="row text-right" dir="rtl">
              <div class="col-12">
                <div class="form-group">
                  <label>selector</label>
                  <input v-model="formData.params.category.selector" class="form-control ltr" type="text">
                </div>
                <driver-settings :value="formData.params.category.driver" :errors="errors"
                  @change="(v) => { Object.assign(formData.params.category.driver, v) }" />
              </div>
            </div>
          </div>
          <div class="col-12 mt-4">
            <label>تنظیمات سلکتور محصولات دسته بندی</label>
            <div class="row text-right" dir="rtl">
              <div class="col-lg-3">
                <div class="form-group">
                  <label>box</label>
                  <input v-model="formData.params.category.product.box" class="form-control ltr" type="text">
                </div>
              </div>
              <div class="col-lg-3">
                <div class="form-group">
                  <label>image</label>
                  <input v-model="formData.params.category.product.image" class="form-control ltr" type="text">
                </div>
              </div>
              <div class="col-lg-3">
                <div class="form-group">
                  <label>link</label>
                  <input v-model="formData.params.category.product.link" class="form-control ltr" type="text">
                </div>
              </div>
              <div class="col-lg-3">
                <div class="form-group">
                  <label>title</label>
                  <input v-model="formData.params.category.product.title" class="form-control ltr" type="text">
                </div>
              </div>
              <div class="col-lg-3">
                <div class="form-group">
                  <label>price</label>
                  <input v-model="formData.params.category.product.price" class="form-control ltr" type="text">
                </div>
              </div>
              <div class="col-lg-3">
                <div class="form-group">
                  <label>next-page</label>
                  <input v-model="formData.params.category.product.next_page" class="form-control ltr" type="text">
                </div>
              </div>
              <div class="col-lg-3">
                <div class="form-group">
                  <label>pagination-pattern</label>
                  <input v-model="formData.params.category.product.pagination_pattern" class="form-control ltr"
                    type="text">
                </div>
              </div>
              <div class="col-lg-3">
                <div class="form-group">
                  <label>xpath404</label>
                  <input v-model="formData.params.category.product.xpath404" class="form-control ltr" type="text">
                </div>
              </div>
              <div class="col-lg-12">
                <driver-settings :value="formData.params.category.product.driver" :errors="errors"
                  @change="(v) => { Object.assign(formData.params.category.product.driver, v) }" />
              </div>
            </div>
          </div>
          <div class="col-12 mt-4">
            <label>تنظیمات سلکتور قیمت در صفحه محصول</label>
            <div class="row">
              <div class="col-12 mt-2">
                <label dir="ltr">(element) تنظیمات</label>
                <div class="row text-right" dir="ltr">
                  <div class="col-6">
                    <div class="form-group">
                      <label>selector</label>
                      <input v-model="formData.params.price.element.selector" class="form-control ltr" type="text">
                    </div>
                  </div>
                  <div class="col-6">
                    <div class="form-group">
                      <label>xpath</label>
                      <input v-model="formData.params.price.element.xpath" class="form-control ltr" type="text">
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-12 mt-2">
                <label dir="ltr">(json_keys) تنظیمات</label>
                <div class="row text-right" dir="ltr">
                  <div class="col-6">
                    <div class="form-group">
                      <label>key</label>
                      <input v-model="formData.params.price.json_keys.key" class="form-control ltr" type="text">
                    </div>
                  </div>
                  <div class="col-6">
                    <div class="form-group">
                      <label>type</label>
                      <input v-model="formData.params.price.json_keys.type" class="form-control ltr" type="text">
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-lg-12">
                <driver-settings :value="formData.params.price.driver" :errors="errors"
                  @change="(v) => { Object.assign(formData.params.price.driver, v) }" />
              </div>
            </div>
          </div>
        </div>
        <div class="row mt-4">
          <div class="col-lg-4">
            <div class="form-group">
              <label>مرحله</label>
              <select v-model="formData.stage" class="form-control">
                <option value="stopped">متوقف شده</option>
                <option value="in_progress">در حال انجام</option>
                <option value="finished">تمام شده</option>
              </select>
            </div>
          </div>
          <div class="col-lg-4">
            <div class="form-group">
              <label>وضعیت</label>
              <select v-model="formData.status" class="form-control">
                <option value="active">فعال</option>
                <option value="inactive">غیر فعال</option>
              </select>
            </div>
          </div>
          <div class="col-lg-4">
            <div class="form-group">
              <label>واحد پول</label>
              <select v-model="formData.params.currency" class="form-control">
                <option value="toman">تومان</option>
                <option value="rial">ریال</option>
              </select>
            </div>
          </div>
        </div>
      </template>
      <template #modal-footer>
        <div class="w-100">
          <button type="button" class="btn btn-secondary ml-2" data-dismiss="modal">انصراف</button>
          <button @click="onSubmit" type="submit" class="btn btn-success">ساخت</button>
        </div>
      </template>
    </b-modal>
  </div>
</template>

<script>
import ModalSelectSeller from "@/js/components/admin/sellers/ModalSelectSeller";
import mySelect from "@/js/components/common/mySelect";
import { BModal } from 'bootstrap-vue'
import errorBag from "@/js/errorbag";
import DriverSettings from "@/js/components/admin/crawler/bots/components/DriverSettings";

const getDefaultData = () => {
  return {
    seller_id: null,
    params: {
      category: {
        selector: "",
        driver: {
          is_csr: false,
          headless: false,
          user_agent: "",
          window_width: 1920,
          window_height: 1080,
          waited_xpath: "",
          timeout: 200,
          currency: 'toman',
        },
        product: {
          box: "",
          image: "",
          link: "",
          title: "",
          price: "",
          next_page: "",
          pagination_pattern: "",
          xpath404: "",
          driver: {
            is_csr: false,
            headless: false,
            user_agent: "",
            window_width: 1920,
            window_height: 1080,
            waited_xpath: "",
            timeout: 200,
            currency: 'toman',
          },
        },
      },
      price: {
        element: {
          selector: "",
          xpath: ""
        },
        json_keys: {
          key: "",
          type: ""
        },
        driver: {
          is_csr: false,
          headless: false,
          user_agent: "",
          window_width: 1920,
          window_height: 1080,
          waited_xpath: "",
          timeout: 200,
          currency: 'toman',
        },
      },
      product: {
        "is_csr": false,
        "headless": true,
        "user_agent": "",
        "timeout": 200,
        "window_width": 1920,
        "window_height": 1080,
        "waited_xpath": "",
        "script": "",
        "selectors": {
          "title": {
            "en": "",
            "fa": ""
          },
          "images": {
            "extra": {
              "extractor": "",
              "selector": ""
            },
            "main": {
              "extractor": "",
              "selector": ""
            }
          },
          "attributes": {
            "extra": {
              "box": "",
              "group": "",
              "name": "",
              "value": ""
            },
            "main": {
              "box": "",
              "group": "",
              "name": "",
              "value": ""
            }
          },
          "description": ""
        }
      }
    },
    stage: 'stopped',
    status: 'inactive'
  };
};

export default {
  components: {
    BModal,
    mySelect,
    ModalSelectSeller,
    DriverSettings
  },
  data: () => ({
    errors: new errorBag(),
    stages: {
      'stopped': { color: 'btn-danger', icon: 'fa-times-circle', title: 'متوقف شده' },
      'in_progress': { color: 'btn-warning', icon: 'fa-clock-o', title: 'در حال انجام' },
      'finished': { color: 'btn-success', icon: 'fa-check-circle', title: 'تمام شده' },
    },
    status: {
      'inactive': { color: 'btn-danger', icon: 'fa-times-circle', title: 'غیر فعال' },
      'active': { color: 'btn-success', icon: 'fa-check-circle', title: 'فعال' },
    },
    formData: getDefaultData(),
    mode: 'create',
    selectedBotId: null
  }),
  props: ['user'],
  methods: {
    onDriverSetting(type, settings) {
      Object.assign(this.params[type], settings);
    },
    can(action, model) {
      return this.$children[0].can(action, model);
    },
    onDelete(botId) {
      this.$swal({
        title: 'حذف شود؟ آیا مطمئن هستید؟',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'بله، حذف کن!',
        cancelButtonText: 'انصراف',
      }).then(result => {
        if (result.value) {
          this.loadingAjax = true
          axios.delete(`api/v1/crawler/bots/${botId}`, {
            headers: { Authorization: `Bearer ${this.apiToken}` }
          }).then(() => {
            this.$emit('done')
          })
        }
      })
    },
    onCreate() {
      this.mode = 'create'
      this.formData = getDefaultData();
      this.$refs.bModal.show()
    },
    onEdit(rowData) {
      this.mode = 'update'
      this.selectedBotId = rowData.id
      this.formData = Object.assign({}, this.formData, rowData);
      this.$refs.bModal.show()
    },
    onSubmit() {
      axios[this.mode === 'create' ? 'post' : 'put'](this.mode === 'create' ? 'api/v1/crawler/bots' : `api/v1/crawler/bots/${this.selectedBotId}`, this.formData, {
        headers: { Authorization: `Bearer ${this.apiToken}` }
      }).then(() => {
        this.$emit('done')
        this.$refs.bModal.hide()
      })
    },
    handleOpen(id) {
      $(id).modal('show');
    },
    onSellerSelect(user_id, seller) {
      this.formData.seller_id = seller.id
    },
  },
  computed: {
    apiToken() {
      return this.$root.getCookies().token
    }
  },
  watch: {
    formData: {
      deep: true,
      handler(v) {
        console.log(v)
      }
    }
  }
}
</script>

<style lang="scss" scoped>
label {
  font-weight: bold;
}
</style>
<style>
.modal-backdrop {
  opacity: 0.5;
}
</style>