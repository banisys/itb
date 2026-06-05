<template>
    <div class="row-details">
        <VueSlideToggle :open="$root.$data.showVueTableRowData === rowData.id" :duration="500">
            <div class="pb-0 pt-2" v-for="order in rowData.invoice.items">
                <div :class="['order-row' , !$root.$data.desktop ? 'w-100' : '']">
                  <div :class="[!$root.$data.desktop ? '' :'d-flex justify-content-between']">
                    <h6 :class="['red-color font-weight-bold p-2 mb-0',!$root.$data.desktop ? 'd-inline-block': '']">
                      {{order.title}}
                    </h6>
                    <span class="text-gray pt-1 pb-1 mr-1"> ({{order.service.title}}) </span>
                    <span v-if="order.days_count" class="order-days mr-2 font-weight-bold">
                        {{order.days_count + ' روز'}} {{(order.gift ? ' + ' + order.gift + ' روز هدیه' : '')}}
                    </span>
                    <span class="order-days font-weight-bold">{{order.prices_count + ' عدد کالا'}}</span>
                  </div>
                  <div class="d-flex">
                    <h5 class="font-weight-bold p-2 mb-0 mr-1">
                      {{order.price.toLocaleString()}}
                      <span class="text-gray ml-2 currency-title">تومان</span>
                    </h5>
                  </div>
                </div>
              <div  role="separator" class="divider"></div>
            </div>
            <div class="pb-0 p-2">
              <div class="order-row">
                <div class="d-flex">
                  <h6 class="font-weight-bold mb-0 text-gray">
                    تخفیف
                  </h6>
                </div>
                <div class="d-flex">
                  <h5 class="font-weight-bold mb-0 mr-1">
                    {{rowData.invoice.discount_amount.toLocaleString()}}
                    <span class="text-gray ml-2 currency-title">تومان</span>
                  </h5>
                </div>
              </div>
              <div  role="separator" class="divider"></div>
            </div>
            <div class="pb-0 p-2">
              <div class="order-row">
                <div class="d-flex">
                  <h6 class="font-weight-bold p-2 mb-0 text-gray nowrap">
                    مالیات و عوارض ارزش افزوده
                  </h6>
                </div>
                <div class="d-flex">
                  <h5 class="font-weight-bold mb-0 mr-1 nowrap">
                    {{rowData.invoice.tax_amount.toLocaleString()}}
                    <span class="text-gray ml-2 currency-title">تومان</span>
                  </h5>
                </div>
              </div>
              <div  role="separator" class="divider"></div>
            </div>
            <div class="pb-0 p-2">
              <div class="order-row">
                <div class="d-flex">
                  <h5 class="font-weight-bold p-2 mb-0">
                    {{rowData.status === 'a' ? 'مبلغ پرداخت شده' : 'مبلغ قابل پرداخت'}}
                  </h5>
                </div>
                <div class="d-flex">
                  <h4 class="font-weight-bold p-2 mb-0 mr-1">
                    {{rowData.amount.toLocaleString()}}
                    <span class="text-gray ml-2 currency-title">تومان</span>
                  </h4>
                </div>
              </div>
            </div>
            <div class="d-flex mb-2 mt-4 justify-content-center">
              <button class="btn btn-primary" v-wave @click="showReceipt(rowData.id)">
                رسید پرداخت
              </button>
              <a v-if="rowData.invoice.factor_url" :href="rowData.invoice.factor_url" target="_blank" class="btn btn-outline-primary" v-wave @click="showFactor(rowData.invoice.id)">
                مشاهده فاکتور
              </a>

            </div>
        </VueSlideToggle>
        <custom-modal
            :show-cancel-button="false"
            :show-confirm-button="false"
            id="financial"
            show-type="normal"
            modalKey="buy-service"
            size="modal-md"
            position="modal-dialog-centered"
        >
          <template slot="header">
            <button type="button" class="close this-close" @click="closeModal">
              <span aria-hidden="true"><i class="it it-cancel font-sm"></i></span>
            </button>
            <h5 class="modal-title this-modal-title">
              رسید پرداخت
            </h5>
          </template>
          <div :class="['invoice-status',rowData.invoice.status === 'a' ? 'success' : 'failed']">
            <span class="">{{rowData.invoice.status === 'a' ? 'پرداخت موفق' : 'پرداخت ناموفق'}}</span>
          </div>
          <div class="mt-1 mb-1 modal-main-row" v-for="(item,index) in receiptFields">
            <div class="order-row ">
              <div class="d-flex">
                <span class="font-weight-bold p-2 mb-0 text-gray text-sm">
                  {{item.title}}
                </span>
              </div>
              <div class="d-flex">
                <span class="font-weight-bold p-2 mb-0 text-sm">
                 {{item.type === 'date' ? getDate(rowData[item.value]) : rowData[item.value]}}
                </span>
              </div>
            </div>
            <div v-if="index > receiptFields.length" role="separator" class="divider"></div>
          </div>
          <!--
                    <div class="d-flex mb-2 mt-4 justify-content-center">
            <button class="btn btn-primary" v-wave @click="shareReceipt(rowData.id)">
              اشتراک گذاری
            </button>
            <div class="btn btn-primary" v-wave @click="printReceipt(rowData.id)">
              چاپ رسید
            </div>
          </div>
          -->
        </custom-modal>
    </div>
</template>

<script>
import {VueSlideToggle} from 'vue-slide-toggle'
import CustomModal from "@/js/components/Modal.vue";

export default {
    name: "payment-detail-row",
    data: function () {
        return {
            view: null,
            myList: null,
            receiptFields: [
              {title: 'زمان',value: 'created_at',type: 'date'},
              {title: 'شماره ارجاع',value: 'reference_number'},
              {title: 'نام پذیرنده',value: 'terminal'},
              {title: 'شماره / کارت حساب / شبا',value: 'pay_number'},
              {title: 'نام پرداخت کننده',value: 'payer_name'},
              {title: 'شناسه پرداخت',value: 'id'},
            ]
        }
    },
    props: {
        'rowData': {
            type: Object,
            required: true
        },
        'rowIndex': {
            type: Number,
            required: true
        },
        options: {
            type: Object,
        }
    },
    methods: {
      getDate(date){
        return (new Date(date)).toLocaleDateString('fa-IR',{hour: "2-digit",minute: '2-digit',year: 'numeric',month: '2-digit',day: '2-digit',})
      },
      closeModal(){
        $('#financial').modal('hide');
      },
      showFactor(id) {

      },
      shareReceipt(id){

      },
      printReceipt(id){

      },
      showReceipt(id){
        $('#financial').modal('show');
      }
    },
    components: {CustomModal, VueSlideToggle},
    mounted() {
    }
}
</script>

<style lang="scss" scoped>
.modal-main-row {
  background: #ffffff;
  border-radius: 8px;
  padding: 0.25rem;
}
.invoice-status {
  width: 100%;
  border-radius: 8px;
  text-align: center;
  padding: 0.5rem;
  color: white;
}
.invoice-status.success{
  background: #14A800;
}

.invoice-status.failed{
  background: #F34C60;
}
.this-modal-title {
  margin: auto;
}
.order-row {
  display: flex;
  margin-bottom: 0.25rem;
  justify-content: space-between;
}
.order-days{
  border: 1px solid #E8E8E8;
  border-radius: 10px;
  padding: 0.5rem;
  font-size: 0.7rem;
}
.order-row-button {
  border-radius: 50%;
  height: 32px;
  padding: 0.25rem 0.6rem;
}
.text-gray {
  color: #979797;
}
.currency-title {
  font-size: 0.8rem;
}
.divider {
  width: 100%;
  height: 1px;
  margin: 0.5rem;
  border: solid 1px #f5f5f5;
}
</style>