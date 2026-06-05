<template>
  <div>
    <panel-header :icon="''" :title="'نتیجه ی پرداخت'" />
    <div class="d-flex h-75 mt-3">

      <div class="alert alert-danger col-12 text-center" role="alert" v-if="status === 'cancel'">
        پرداخت توسط شما لغو شد!
      </div>

      <div class="main-div" v-else-if="typeof invoice.payment !== 'undefined'">
        <div class="m-auto">
          <span v-if="invoice.status === 'a'" class="font-lg">
            <span class="it it-check_circle text-success"></span>
          </span>
          <span v-if="invoice.status === 'f'" class="font-lg">
            <span class="it it-cancel1 text-danger"></span>
          </span>
        </div>
        <div>
          <span
            :class="['text-md', 'font-weight-bold', 'd-block', invoice.status === 'a' ? 'text-success' : 'text-danger']">
            {{ invoice.status === 'a' ? 'پرداخت با موفقیت انجام شد' : 'پرداخت ناموفق' }}
          </span>
          <span class="font-lg"
            :class="['text-md', 'font-weight-bold', 'd-block', invoice.status === 'a' ? 'text-success' : 'text-danger']">
            {{ invoice.status === 'a' ? 'با تشکر از خرید شما' : 'دوباره تلاش کنید' }}
          </span>

        </div>
        <div v-if="invoice.status === 'a'" class="payment-box mt-3">
          <div class="d-flex justify-content-between mb-1">
            <span>شماره ارجاع: </span>
            <span>{{ invoice.payment.reference_number }}</span>
          </div>
          <div class="d-flex justify-content-between">
            <span>تاریخ تراکنش: </span>
            <span class="rtl">{{ invoice.payment.pay_date }}</span>
          </div>
        </div>
        <div v-else class="mt-3">
          <div class="d-block">
            <span>شرح خطا: {{ invoice.payment.description }}</span>
          </div>
          <div class="payment-box">
            <div class="d-flex justify-content-between">
              <span>شماره ارجاع: </span>
              <span>{{ invoice.payment.reference_number }}</span>
            </div>
          </div>
        </div>
        <div v-if="invoice.payment && invoice.status === 'a'" class="text-md font-weight-bold mt-3">
          <span>
            برای مشاهده رسید پرداخت و فاکتور به قسمت
          </span>
          <a href="/seller/financial" class="redirect-to-financial">مالی</a>
          <span>
            پنل بروید
          </span>
        </div>
      </div>
      <div class="w-100" v-else>
        <div class="alert alert-info text-center" v-if="!$root.$data.generalLoadingMode">
          اطلاعات پرداختی پیدا نشد!
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import axios from "axios";
import panelHeader from "@/js/components/spa/seller/components/panelHeader";
export default {
  components: { panelHeader },
  name: "check-invoice",
  data() {
    return {
      invoice: '',
      errorMessage: '',
      status: null
    }
  },
  methods: {
    async getPageData() {
      try {
        this.$root.$data.generalLoadingMode = true;
        let response = await axios.post('check-invoice-code', {
          code: this.$route.params.code,
          status: this.status
        });
        this.invoice = response.data.invoice

        localStorage.setItem('seller_orders', JSON.stringify([]))
      } catch (e) {
        if (e.response.data.message !== 'کد سفارش در حال بررسی است!') this.$root.toastr.error(e.response.data.message)
        this.errorMessage = e.response.data.message
        this.$root.checkAuthorized(e)
      }
      this.$root.$data.generalLoadingMode = false
    }
  },
  mounted() {
    const urlParams = new URLSearchParams(window.location.search)
    this.status = urlParams.get('status')

    this.getPageData()
  }
}
</script>

<style lang="scss" scoped>
.it-check_circle,
.it-cancel1 {
  padding: 0 0 20px 0;
  font-size: 25px;
}

.text-success {
  color: #1BAB08;
}

.text-danger {
  color: #F2465C;
}

.redirect-to-financial {
  color: #1A73E8;
}

.payment-box {
  border: 1px solid #F4F4F4;
  padding: 0.5rem;
  border-radius: 5px;
  width: 100%;
  margin: auto;
}

.main-div {
  height: 300px;
  width: 300px;
  margin: auto;
  text-align: center;
}
</style>
