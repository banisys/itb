<template>
  <div class="buying-service">
    <panel-header :icon="currentRouteData ? currentRouteData.icon : ''" :title="'سبد خرید'">
      <template slot="side">
        <a href="basket" class="btn btn-outline-danger position-relative" @click="">
          <span class="badge badge-danger badge-pill badge-sm badge-right-corner">{{
              this.$store.state.seller_orders.length
            }}</span>
          <span class="mr-1">
            <i class="it it-bag"></i>
          </span>
          <span>سبد خرید</span>
        </a>
      </template>
    </panel-header>
    <div class="pt-3 main-order-div" v-if="this.$store.state.seller_orders.length">
      <div class="p-2" v-for="order in this.$store.state.seller_orders">
        <div class="custom-flex justify-content-between mb-2">
          <div class="custom-flex mb-2">
            <div class="mb-1 text-nowrap">
              <h6 class="red-color d-inline-block font-weight-bold pt-2 pb-2 mb-0 text-left">
                {{ order.title }}
              </h6>
              <span v-if="order.service" class="text-gray pt-1 pb-1"> ({{ order.service.title }}) </span>
            </div>
            <div class="d-flex ml-1">
              <span v-if="order.days_count" class="order-days font-weight-bold">
                {{ order.days_count + ' روز' }} {{ (order.gift ? ' + ' + order.gift + ' روز هدیه' : '') }}
              </span>
              <span v-if="order.prices_count" class="order-days ml-1 font-weight-bold">
                {{ order.prices_count + ' عدد ' }}
              </span>
            </div>
          </div>
          <div class="d-flex">
            <h6 class="font-weight-bold p-2 mb-0 mr-2">
              {{ order.price.toLocaleString() }}
              <span class="text-gray text-sm">تومان</span>
            </h6>
            <button class="btn btn-secondary order-row-button" @click="deleteOrder(order.id)">
              <i class="fa fa-trash"></i>
            </button>
          </div>

        </div>
        <div role="separator" class="divider"></div>
      </div>
      <div class="d-flex justify-content-between mb-2 mt-2 pl-3 pr-1">
        <span>کد تخفیف</span>
        <div class="input-group bg-custom-input max-content">
          <input type="text" class="form-control border-0 num-fa form-input bg-custom-input" autocomplete="off"
                 dir="ltr" placeholder="کد تخفیف را وارد نمائید" v-model="discountCode">
          <button class="btn btn-danger custom-discount-button" @click="checkDiscountCode">ثبت</button>
        </div>

      </div>
      <div role="separator" class="divider"></div>
      <div class="d-flex justify-content-between mb-2 mt-2 pl-3 pr-1">
        <span>مالیات و عوارض ارزش افزوده</span>
        <span>
          <span class="text-md font-weight-bold">
            {{ (this.amount * 0.1).toLocaleString() }}
          </span>
          <span class="text-sm">
            تومان
          </span>
        </span>
      </div>
      <div role="separator" class="divider"></div>
      <div class="d-flex justify-content-between mb-2 mt-2 pl-3 pr-1">
        <span>مبلغ قابل پرداخت</span>
        <span>
          <span class="text-lg font-weight-bold">
            {{ this.finalAmount.toLocaleString() }}
          </span>
          <span class="text-sm">
            تومان
          </span>
        </span>
      </div>

      <div class="d-flex mb-2 mt-4 justify-content-center">
        <button class="btn btn-primary pr-5 pl-5" v-wave @click="onConfirm('select-store-type')">
          ادامه
        </button>
        <div class="btn btn-dark pr-5 pl-5" v-wave @click="cancelOrder">
          انصراف
        </div>

      </div>
    </div>
    <div v-else>
      <div class="alert alert-primary mt-4 text-center" role="alert">
        سبد خرید خالی است!
      </div>
    </div>

    <b-modal
        class="b-modal"
        ref="bModal"
        ok-disabled
        id="b-modal"
        size="md"
        centered
        hide-footer
    >
      <template #modal-title>
        {{ storeTypeModalTitle }}
      </template>
      <template v-if="storeTypeModalContent === 'select-store-type'">
        <div class="d-flex row justify-content-between m-0 p-3">
          <div v-for="(personality) in personalities"
               :class="['store-type-box', selectPersonality === personality.value ? 'active' : '']"
               @click="selectPersonality = personality.value"
          >
            <span class="text-lg p-2 d-block">
              <i :class="['it', personality.icon]"></i>
            </span>
            <span>
              {{ personality.label }}
            </span>
          </div>

        </div>
        <div class="d-flex mb-2 mt-4 justify-content-center">
          <button class="btn btn-primary pr-5 pl-5 rounded-lg" v-wave @click="onConfirm('set-store-type')">
            انتخاب
          </button>
        </div>
      </template>
      <template v-if="storeTypeModalContent === 'insert-store-detail'">
        <div class="store-form-main">
          <div v-for="(field) in selectPersonalityFields"
               class="d-flex row m-0 mb-2"
          >
            <span class="text-md p-2 w-25">
              <span>{{ field.label }}</span>
              <span class="text-danger">*</span>
            </span>
            <div class="w-75">
              <input
                  v-if="field.type === 'input'"
                  type="text"
                  class="form-control border-0 num-fa form-input bg-grey"
                  autocomplete="off"
                  dir="ltr"
                  :placeholder="field.placeholder"
                  v-model="personalityForm[field.value]"
              >
              <textarea
                  v-else-if="field.type === 'textarea'"
                  rows="3"
                  class="form-control bg-grey border-0"
                  style="resize: none"
                  :placeholder="field.placeholder"
                  v-model="personalityForm[field.value]"
              />
              <span v-if="errors[field.value]" class="text-danger">{{ errors[field.value][0] }}</span>
            </div>

          </div>
        </div>
        <div class="d-flex mb-2 mt-4 justify-content-center">
          <button class="btn btn-primary pr-5 pl-5 rounded-lg" v-wave @click="onConfirm('confirm-store-type')">
            انتخاب
          </button>
          <button class="btn btn-secondary pr-5 pl-5 rounded-lg" v-wave @click="onConfirm('select-store-type')">
            بازگشت
          </button>
        </div>
      </template>
    </b-modal>
    <!-------------------------------------->
    <custom-modal id="buy-service" show-type="normal" modalKey="buy-service" size="modal-md"
                  position="modal-dialog-centered">
      <template slot="header">
        <button type="button" class="close this-close" @click="closeModal">
          <span aria-hidden="true"><i class="it it-cancel font-sm"></i></span>
        </button>
        <h5 class="modal-title this-modal-title">
          {{ modalTitle }}
        </h5>
        <button v-if="this.modalContent === 'other-pay'" type="button" class="close this-close" @click="backModal">
          <span aria-hidden="true"><i class="it it-back font-sm icon-back"></i></span>
        </button>
      </template>
      <template v-if="modalContent === 'select-payment'">
        <div v-for="pay in payments" :class="['payment-box', selectPayment === pay.key ? 'active' : '']"
             @click="selectPayment = pay.key;">
          <div :class="['d-block', pay.items && pay.items.length ? 'mb-2' : '']">
            <span class="text-lg p-2">
              <i :class="['it', pay.icon]"></i>
            </span>
            <span class=" m-auto font-weight-bold ">{{ pay.title }}</span>
          </div>
          <div v-if="pay.items && pay.items.length">
            <div role="separator" class="divider"></div>
            <div class="d-block text-center p-2">
              <span v-for="bank in pay.items" :class="['bank-icon', selectBank === bank.key ? 'active' : '']">
                <img :src="$store.state.siteUrl + 'dist/images/' + bank.icon" :title="bank.title" width="56" height="56"
                     :alt="bank.title" @click="selectBank = bank.key"/>
              </span>
            </div>
          </div>
        </div>
        <div class="d-flex mb-2 mt-4 justify-content-center">
          <button class="btn btn-primary pr-5 pl-5 rounded-lg" v-wave @click="onConfirm(selectPayment)">
            انتخاب
          </button>
        </div>
      </template>
      <template v-else-if="modalContent === 'other-pay' && banks_accounts.length">
        <div v-for="(account, key) in banks_accounts" class="modal-pay-box">
          <div class="min-width-100 text-center mb-2">
            <span class="w-100 text-red font-weight-bold">{{ account.title }}</span>
          </div>
          <div role="separator" class="divider"></div>
          <div class="d-flex justify-content-between p-2">
            <div class="m-auto text-center">
              <span class="w-100 d-block">{{ account.number }}</span>
              <span class="w-100 d-block ">
                {{ account.name ? 'به نام ' + account.name : '' }}
                {{ account.bank ? '- بانک ' + account.bank : '' }}
              </span>
            </div>
            <div class="text-blue cursor-pointer" @click="onCopy(account.number, account.title)">
              <span class="copy-icon-style"><i class="it it-bag m-auto"></i></span>
              <span class="d-block copy-text text-center">کپی</span>
            </div>
          </div>


        </div>
        <div class="d-flex mb-2 mt-4 justify-content-center">
          <button class="btn btn-primary pr-5 pl-5 w-50" v-wave @click="closeModal">
            متوجه شدم
          </button>
        </div>
      </template>

    </custom-modal>
    <b-modal
        class="confirm-b-modal"
        ref="cBModal"
        ok-disabled
        id="b-modal"
        size="md"
        centered
        hide-footer
    >
      <template #modal-title>
        تایید اطلاعات
      </template>
      <template>
        <div class="text-danger pt-3 pb-3 pr-2 pb-2 mb-2 bg-white">
          <span
              class="d-block text-center">لطفا جهت صدور فاکتور از صحت اطلاعات وارد شده خود اطمینان حاصل فرمایید.</span>
        </div>
        <div class="pt-3 pb-3 pr-2 pb-2 mb-2 bg-white">
          <span v-html="" class="d-block text-center">
            در صورت اطمینان از اطلاعات وارد شده کلید
            <b>تایید</b>
            و در صورتی که نیاز به اصلاح اطلاعات دارید کلید
            <b>تغییر</b>
            را بزنید.
          </span>
        </div>
        <div class="d-flex mb-2 mt-4 justify-content-center">
          <button class="btn btn-primary pr-5 pl-5 rounded-lg" v-wave @click="onConfirm('save-store-type')">
            تایید
          </button>
          <button class="btn btn-secondary pr-5 pl-5 rounded-lg" v-wave @click="closeModal('confirm-store-type')">
            تغییر
          </button>
        </div>
      </template>
      <template #modal-footer>
        <div class="d-flex mb-2 mt-4 justify-content-center">
          <button class="btn btn-primary pr-5 pl-5 rounded-lg" v-wave @click="onConfirm('save-store-type')">
            تایید
          </button>
          <button class="btn btn-secondary pr-5 pl-5 rounded-lg" v-wave @click="closeModal('confirm-store-type')">
            تغییر
          </button>
        </div>
      </template>
    </b-modal>
  </div>
</template>

<script>
import panelHeader from "../components/panelHeader";
import axios from "axios";
import CustomModal from "@/js/components/SaeedModal.vue";
//it-money-icon
//it-card-icon
import {BModal} from "bootstrap-vue";

export default {
  name: "buying-service",
  data() {
    return {
      message: '',
      messageType: '',
      sellerPersonalityId: '',
      storeType: 'real',
      isPriceInputActive: false,
      storeTypeModalTitle: 'select-store-type',
      storeTypeModalContent: 'select-store-type',
      errors: {},
      modalTitle: '',
      modalContent: 'select-service',
      amount: 0,
      finalAmount: 0,
      discountAmount: 0,
      discountCode: '',
      discountCodeId: '',
      discountPercent: 0,
      selectPersonality: 'real',
      selectPayment: '',
      selectBank: '',
      personalityForm: {
        code_melli: '',
        postal_code: '',
        address: '',
        mobile: '',
        phone: ''
      },
      personalities: [
        {label: 'حقیقی', value: 'real', icon: 'it-account'},
        {label: 'حقوقی', value: 'legal', icon: 'it-legal'},
      ],
      payments: [
        {
          title: 'پرداخت آنلاین',
          key: 'direct-pay',
          icon: 'it-card-icon',
          items: [
            {key: 'pasargad', title: 'پاسارگاد', icon: 'pasargad_bank_icon.png'}
          ]
        },
        {
          title: 'پرداخت با روش های دیگر',
          key: 'other-pay',
          icon: 'it-card-icon'
        }
      ],
      banks_accounts: []
    }
  },
  components: {
    BModal,
    CustomModal,
    panelHeader
  },
  computed: {
    selectPersonalityFields: {
      get: function () {
        if (this.selectPersonality === 'legal') {
          return [
            {label: 'شناسه ملی', value: 'code_melli', type: 'input', placeholder: '1234567890'},
            {label: 'کد پستی', value: 'postal_code', type: 'input', placeholder: '123567891'},
            {label: 'تلفن ثابت', value: 'call_number', type: 'input', placeholder: '021123456'},
            {label: 'آدرس', value: 'address', type: 'textarea', placeholder: 'تهران، یوسف آباد خیابان بیستون'},
          ]
        } else {
          return [
            {label: 'کد ملی', value: 'code_melli', type: 'input', placeholder: '1234567890'},
            {label: 'کد پستی', value: 'postal_code', type: 'input', placeholder: '123567891'},
            {label: 'تلفن همراه', value: 'call_number', type: 'input', placeholder: '0912123456'},
            {label: 'آدرس', value: 'address', type: 'textarea', placeholder: 'تهران، یوسف آباد خیابان بیستون'},
          ]
        }
      },
      set: function (modifiedValue) {

      }
    },
    priceValue: {
      get: function () {
        if (this.isPriceInputActive) {
          return this.amount.toFixed(0).replace(/(\d)(?=(\d{3})+(?:\.\d+)?$)/g, "$1,")
        } else {
          return this.amount.toFixed(0).replace(/(\d)(?=(\d{3})+(?:\.\d+)?$)/g, "$1,") + " تومان "
        }
      },
      set: function (modifiedValue) {
        let newValue = parseFloat(modifiedValue.replace(/[^\d\.]/g, ""))
        if (isNaN(newValue)) {
          newValue = 0
        }
        this.amount = newValue;
      }
    },
  },
  methods: {
    onCopy(text, message) {
      const clipboardData = navigator.clipboard;
      clipboardData.writeText(text);
      this.$root.toastr.success(`شماره ${message} در کلیپبورد ذخیره شد`)
    },
    backModal() {
      this.modalContent = 'select-payment'
      this.modalTitle = 'روش پرداخت'
    },
    closeModal(type = 'buy-service') {
      if (type === 'buy-service') {
        $('#buy-service').modal('hide');
        this.discountAmount = 0;
        this.discountPercent = 0;
        this.discountCode = '';
      } else if (type === 'store-type') {
        $('#store-type').modal('hide');
      } else if (type === 'confirm-store-type') {
        $('#confirm-store-type').modal('hide');
      }

    },
    cancelOrder() {
      let self = this
      self.$store.state.seller_orders = []
      localStorage.setItem('seller_orders', JSON.stringify(self.$store.state.seller_orders))
    },
    deleteOrder(itemId) {
      let self = this
      this.$swal({
        title: 'حذف شود؟ آیا مطمئن هستید؟',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'بله، حذف کن!',
        cancelButtonText: 'انصراف',
      }).then(async function (result) {
        if (result.value) {
          self.$store.state.seller_orders = self.$store.state.seller_orders.filter(o => o.id !== itemId)
          localStorage.setItem('seller_orders', JSON.stringify(self.$store.state.seller_orders))
        }
      });

    },
    async onConfirm(type) {
      this.errors = {};
      if (type === 'direct-pay') {
        axios.post('set-seller-invoice', {
          seller_personality_id: this.sellerPersonalityId,
          items: this.$store.state.seller_orders,
          final_amount: this.finalAmount,
          amount: this.amount,
          tax_amount: this.amount * 0.1,
          discount_amount: this.discountAmount,
          discount_code_id: this.discountCodeId,
          status: 'p',
          bank: this.selectBank
        })
            .then(res => {
              this.$store.state.seller_orders = []
              // localStorage.setItem('seller_orders', JSON.stringify([]))
              location.href = res.data.url
            })
            .catch(err => {
              this.$root.toastr.error(err.response.data.message)
            })
      } else if (type === 'select-store-type') {
        this.errors = {}
        this.personalityForm = {}
        this.storeTypeModalTitle = 'شخصیت شما'
        this.storeTypeModalContent = 'select-store-type'
        this.$refs.bModal.show()
        // $('#store-type').modal('show');
      } else if (type === 'set-store-type') {
        if (this.selectPersonality === 'real') {
          this.storeTypeModalTitle = 'لطفا اطلاعات زیر را جهت صدور فاکتور تکمیل نمایید'

        } else {
          this.storeTypeModalTitle = 'لطفا اطلاعات زیر را جهت صدور فاکتور تکمیل نمایید '
        }
        this.storeTypeModalContent = 'insert-store-detail'

      } else if (type === 'confirm-store-type') {
        this.$refs.cBModal.show()
        // $('#confirm-store-type').modal('show');
      } else if (type === 'save-store-type') {
        this.$refs.cBModal.hide()
        // $('#confirm-store-type').modal('hide');
        axios.post('save-store-personality', {
          ...this.personalityForm,
          type: this.selectPersonality,
        }).then(res => {
          $('#store-type').modal('hide');
          this.sellerPersonalityId = res.data.seller_personality_id
          // $('#store-type').modal('hide');
          this.$refs.bModal.hide()
          this.modalContent = 'select-payment'
          $('#buy-service').modal('show');
        }).catch(err => {
          if (err.response.data.errors) {
            this.errors = err.response.data.errors
          } else {
            this.$root.toastr.error(err.response.data.message)
          }
        })
      } else {
        this.modalContent = type
        if (type === 'select-payment') {
          this.modalTitle = 'روش پرداخت'
        } else if (type === 'other-pay') {
          this.modalTitle = 'پرداخت با روش های دیگر'
        } else {
          this.modalTitle = ''
        }

        $('#buy-service').modal('show');
      }

    },
    async checkDiscountCode() {
      axios.post('check-discount-code', {code: this.discountCode})
          .then(res => {
            this.discountCodeId = res.data.id
            if (res.data.type === 'percent') {
              this.discountPercent = res.data.amount
              this.discountAmount = (res.data.amount / 100) * this.finalAmount
            } else {
              this.discountPercent = 0
              this.discountAmount = res.data.amount
            }
            this.finalAmount = this.setFinalAmount()
            this.$root.toastr.success('تخفیف مورد نظر اعمال شد')
          })
          .catch(err => {
            this.$root.toastr.error(err.response.data.message)
          })
    },
    setFinalAmount() {
      const a = this.amount + (this.amount * 0.1)
      return a - (this.discountPercent ? (a * this.discountPercent / 100) : this.discountAmount)
    },
    async getPageData() {
      try {
        this.$root.$data.generalLoadingMode = true;
        let response = await axios.get('get-bank-accounts');

        this.banks_accounts = response.data.banks_accounts;
        this.$store.state.seller_orders.map(o => {
          this.amount += o.price
        })
        this.finalAmount = this.setFinalAmount()
        this.$root.$data.generalLoadingMode = false;
      } catch (e) {
        this.$root.checkAuthorized(e);
      }

    }
  },
  mounted() {
    this.getPageData()
    this.selectPayment = 'direct-pay'
    this.selectBank = 'pasargad'
  },
  props: {
    currentRouteData: {
      type: Object,
      default() {
        return null;
      },
    },
  },
}
</script>

<style lang="scss" scoped>
.custom-flex {
  display: flex;
  flex-direction: row;
}

@media screen and (max-width: 500px) {
  .custom-flex {
    flex-direction: column;
  }
}

.copy-icon-style {
  font-size: 1.5rem;
  font-weight: bold;
}

.copy-text {
  font-size: 0.5rem;
  margin-top: -8px;
}

.modal-pay-box {
  background: #ffffff;
  margin-bottom: 0.5rem;
  border-radius: 8px;
  padding: 0.75rem;
}

.icon-back {
  transform: none;
}

.bank-icon.active {
  border: 0.125rem solid #989898;
}

.bank-icon {
  margin: 0.25rem 1rem;
  display: inline-block;
  width: 75px;
  height: 75px;
  border-radius: 10px;
  background: #ffffff;
  overflow: hidden;
  padding: 0.5rem;
  border: 1px solid #F5F5F5;
}

.store-form-main {
  border-radius: 10px;
  background: #FFFFFF;
  padding: 1rem 0.5rem;
  display: flex;
  flex-direction: column;
}

.store-type-box {
  background: #FFFFFF;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  padding: 1rem;
  width: 40%;
  height: 40%;
  border-radius: 8px;
  cursor: pointer;
}

.store-type-box span i {
  font-size: 28px;
}

.store-type-box.active {
  border: 0.125rem solid #989898;
}

.payment-box.active {
  border: 0.125rem solid #989898;
}

.payment-box {
  padding: 0.5rem;
  background: #ffffff;
  margin-bottom: 0.5rem;
  border-radius: 8px;
  cursor: pointer;
}

.custom-discount-button {
  border-radius: 8px 0 0 8px;
}

.bg-custom-input {
  background: #f8f8f8;
}

.order-row-button {
  border-radius: 50%;
  height: 32px;
  padding: 0.25rem 0.6rem;
}

.main-order-div {
  height: 700px;
  overflow-y: auto;
}

.main-order-div::-webkit-scrollbar {
  padding: 0.5rem;
  width: 5px;
  background-color: #F5F5F5;
}


.main-order-div::-webkit-scrollbar-track {
  box-shadow: inset 0 0 3px #8A8A8A;
  border-radius: 10px;
}

.main-order-div::-webkit-scrollbar-thumb {
  background-color: #8A8A8A;
  outline: 1px solid slategrey;
  border-radius: 10px;
}

.order-days {
  border: 1px solid #E8E8E8;
  border-radius: 10px;
  padding: 0.5rem;
  font-size: 0.7rem;
}

.display-flex {
  display: flex;
}

.order-row {
  display: flex;
  margin-bottom: 0.25rem;
  justify-content: space-between;
}

.title-class {
  text-align: center;
  margin: auto;
  padding: 0.5rem;
  width: 320px;
  display: block;
  background: #373737;
  color: white;
  border-radius: 8px;
}

.badge-right-corner {
  position: absolute;
  right: -10px;
  top: -8px;
}

.custom-font-sm {
  font-size: 0.8rem;
  line-height: 35px;
}

.font-lg {
  font-size: 1.2rem;
}


.discount-button {
  cursor: pointer;
  font-weight: bold;
  padding: 0.5rem 1rem;
}

.discount-button:hover {
  background: #f8f8f8;
}

.bg-custom-input {
  background: #fbfbfb;
}

.vertical-divider {
  height: 25px;
  width: 1px;
  margin: 0.5rem;
  background: #f2f2f2;
}

.copy-icon {
  color: #4A90EC;
}

.text-red {
  color: #DC5F6E;
}

.text-blue {
  color: #1A73E8;
}

.font-sm {
  font-size: 15px;
  font-weight: normal;
  color: #000000;
}

.this-modal-title {
  margin: auto;
}

.this-close {
  margin: 0 0.5rem;
  padding: 0;
}

.it-cancel:before {
  color: #000000;
}

.modal-header {
  text-align: right;
}

.margin-left-auto {
  margin-left: auto;
}

.text-gray {
  color: #979797;
}

.const-height {
  height: 160px;
}

.header-text-size {
  font-size: 1rem;
  font-weight: bold;
}

.divider {
  width: 100%;
  height: 1px;
  margin: 0;
  border: solid 1px #f5f5f5;

}

.bg-grey {
  background-color: #f8f8f8;
}


.red-color {
  color: #ce1d24;
  text-align: center;
}

@media(max-width: 567px) {
}

@media(max-width: 991px) {
  .price-input-box {
    padding: 21px 0 0 0 !important
  }
}
</style>
<style>
.modal-backdrop {
  opacity: 0.5;
}
</style>
