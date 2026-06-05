<template>
    <div>
        <panel-header
            :icon="currentRouteData ? currentRouteData.icon : ''"
            :title="'مالی'"
        >

        </panel-header>
        <template >
              <my-list
                  ref="myList"
                  :api-token="apiToken"
                  :api-mode="true"
                  :show-params-bar="false"
                  :show-sorting="false"
                  :sorting-positions="['top','bottom']"
                  :per-pages-positions="['bottom']"
                  :init-data="null"
                  :showHeader="false"
                  rowClass="invoice-row"
                  model="Invoice"
                  :api-url="apiUrl"
                  :fields="fields"
                  :use-state="false"
                  load-on-start
                  :customTableClass="!$root.$data.desktop ? 'payment-table' : ''"
                  tableClass="invoice-table"
                  :show-top-pagination="false"
                  :sort-order="[{sortField: 'created_at', direction: 'asc', field: '__slot:created_at'}]"
                  detail-row-component="payment-detail-row"
                  :per-pages="[{text:'نمایش تا 20 نتیجه',value:20},{text:'نمایش تا 30 نتیجه',value:30},{text:'نمایش تا 90 نتیجه',value:90},{text:'نمایش تا 270 نتیجه',value:270}]"
              >
                <template slot="pay_date" slot-scope="props">
                  <div v-if="!$root.$data.desktop" class="d-flex flex-row justify-content-between align-items-center border-bottom pb-2">
                    <span class="font-weight-bold">{{ getDate(props.rowData.pay_date)}}</span>
                    <span class="font-weight-bold">تاریخ</span>

                  </div>
                  <span v-else class="font-weight-bold">{{ getDate(props.rowData.pay_date)}}</span>
                </template>
                <template slot="pay_method" slot-scope="props">
                  <div v-if="!$root.$data.desktop" class="d-flex flex-row justify-content-between align-items-center border-bottom pb-2">

                    <span class="font-weight-bold">روش پرداخت</span>
                    <span class="font-weight-bold mb-1">{{ props.rowData ? 'درگاه بانک': 'روش دیگر'}}</span>

                  </div>
                  <span v-else  class="font-weight-bold">{{ props.rowData ? 'درگاه بانک': 'روش دیگر'}}</span>
                </template>
                <template slot="amount" slot-scope="props">
                  <div v-if="!$root.$data.desktop" class="d-flex flex-row justify-content-between align-items-center border-bottom pb-2">
                    <span class="font-weight-bold">مبلغ</span>
                    <div>
                      <span class="font-weight-bold mr-1">{{props.rowData.amount.toLocaleString()}}</span>
                      <span class="currency-class">تومان</span>
                    </div>

                  </div>
                  <template v-else>
                    <span class="font-weight-bold mr-1">{{props.rowData.amount.toLocaleString()}}</span>
                    <span class="currency-class">تومان</span>
                  </template>

                </template>
                <template slot="status" slot-scope="props">
                  <div v-if="!$root.$data.desktop" class="d-flex flex-row justify-content-between align-items-center border-bottom pb-2">

                    <span class="font-weight-bold">وضعیت</span>

                    <span :class="['status-class text-sm', props.rowData.invoice.status === 'a' ? 'success' : 'failed']">
                    {{props.rowData.invoice.status === 'a' ? 'پرداخت موفق' : 'پرداخت ناموفق'}}
                  </span>
                  </div>
                  <span v-else :class="['status-class text-sm', props.rowData.invoice.status === 'a' ? 'success' : 'failed']">
                    {{props.rowData.invoice.status === 'a' ? 'پرداخت موفق' : 'پرداخت ناموفق'}}
                  </span>
                </template>
                <template slot="custom-actions" slot-scope="props">
                  <div  class="arrow-down-btn"
                       @click="onRowData(props.rowData)"
                  >
                     <span class="show-row-view">
                        <span class="mr-1 font-weight-bold text-sm">جزئیات</span>
                        <i :class="['it',$root.$data.showVueTableRowData === props.rowData.id ? 'it-circle-up' : 'it-circle-down']"
                        ></i>
                      </span>
                  </div>

                </template>
              </my-list>
        </template>
<!--          <my-list-->
<!--              ref="myList"-->
<!--              :api-token="apiToken"-->
<!--              :api-mode="true"-->
<!--              :show-params-bar="false"-->
<!--              :show-sorting="false"-->
<!--              :sorting-positions="['top','bottom']"-->
<!--              :per-pages-positions="['bottom']"-->
<!--              :init-data="null"-->
<!--              rowClass="invoice-row"-->
<!--              model="Invoice"-->
<!--              :api-url="apiUrl"-->
<!--              :fields="fields"-->
<!--              :use-state="false"-->
<!--              load-on-start-->
<!--              tableClass="invoice-table"-->
<!--              :show-top-pagination="false"-->
<!--              :sort-order="[{sortField: 'created_at', direction: 'asc', field: '__slot:created_at'}]"-->
<!--              detail-row-component="invoices-detail-row"-->
<!--              :per-pages="[{text:'نمایش تا 20 نتیجه',value:20},{text:'نمایش تا 30 نتیجه',value:30},{text:'نمایش تا 90 نتیجه',value:90},{text:'نمایش تا 270 نتیجه',value:270}]"-->
<!--          >-->
<!--            <template slot="pay_method" slot-scope="props">-->
<!--              <span class="font-weight-bold">{{ props.rowData.payment ? 'درگاه بانک': 'روش دیگر'}}</span>-->
<!--            </template>-->
<!--            <template slot="amount" slot-scope="props">-->
<!--              <span class="font-weight-bold mr-1">{{props.rowData.amount.toFixed(0).replace(/(\d)(?=(\d{3})+(?:\.\d+)?$)/g, "$1,")}}</span>-->
<!--              <span class="currency-class">تومان</span>-->
<!--            </template>-->
<!--            <template slot="status" slot-scope="props">-->
<!--              <span :class="['status-class text-sm', props.rowData.payment && props.rowData.payment.status === 'a' ? 'success' : 'failed']">-->
<!--                {{props.rowData.payment && props.rowData.payment.status === 'a' ? 'پرداخت موفق' : 'پرداخت ناموفق'}}-->
<!--              </span>-->
<!--            </template>-->
<!--            <template slot="custom-actions" slot-scope="props">-->
<!--              <div class="arrow-down-btn"-->
<!--                   @click="onRowData(props.rowData)"-->
<!--              >-->
<!--                 <span class="show-row-view">-->
<!--                    <span class="mr-1 font-weight-bold text-sm">جزئیات</span>-->
<!--                    <i :class="['it',$root.$data.showVueTableRowData === props.rowData.id ? 'it-circle-up' : 'it-circle-down']"-->
<!--                    ></i>-->
<!--                  </span>-->
<!--              </div>-->

<!--            </template>-->
<!--          </my-list>-->
    </div>
</template>

<script>
import panelHeader from "../components/panelHeader";
import axios from "axios";
import CustomModal from "@/js/components/SaeedModal.vue";
import store from "@/js/store/store";
import Vue from "vue";
import paymentDetailRow from "@/js/components/spa/seller/components/paymentDetailRow.vue";
import myList from '../components/myList'
import arrowButton from "@/js/components/spa/seller/components/arrowButton.vue";

Vue.component('payment-detail-row', paymentDetailRow);
export default {
    name: "financial",
    data() {
        return {
            invoices: [],
            modalTitle: '',
            apiToken: localStorage.getItem('token'),
        }
    },
    components: {
      arrowButton,
      CustomModal, panelHeader,myList,
    },
    methods: {
        getDate(date){
          return (new Date(date)).toLocaleDateString('fa-IR',{hour: "2-digit",minute: '2-digit',year: 'numeric',month: '2-digit',day: '2-digit',})
        },
        onRowData(data) {
            let other = false;
            let currentRow = this.$refs.myList.$refs.vuetable.visibleDetailRows;
            if (currentRow.length) {
              if (currentRow.indexOf(data.id) < 0) {
                other = true;
              }
            }
            if (!currentRow.length || !other) {
              if (!this.$root.$data.showVueTableRowData) {
                this.$root.$data.showVueTableRowData = data.id;
                this.$refs.myList.viewItem(data.id)
              } else {
                this.$root.$data.showVueTableRowData = 0;
                setTimeout(() => {
                  this.$refs.myList.viewItem(data.id)
                }, 500)
              }
            } else {
              this.$root.$data.showVueTableRowData = data.id;
              this.$refs.myList.viewItem(data.id)
              setTimeout(() => {
                this.$refs.myList.viewItem(currentRow[0])
              }, 500)
            }
        },
    },
    mounted() {
      this.myList = this.$root.getRefsDom('myList').myList;
      this.view = this.$root.getRefsDom('view').view;
      $('.row-details').parent().css({padding: 0, borderTop: 0});
    },
  computed: {
    fields: function () {
        return [
          {
            name: '__slot:pay_date',
            title: 'تاریخ',
            sortField: 'pay_date',
            titleClass: 'text-center p-3',
            dataClass: 'text-center ltr  font-weight-bold',
          },
          {
            name: '__slot:pay_method',
            title: 'روش پرداخت',
            titleClass: 'text-center p-3',
            dataClass: 'text-center',

          },
          {
            name: '__slot:amount',
            title: 'مبلغ',
            titleClass: 'text-center p-3',
            dataClass: 'text-center',
          },
          {
            name: '__slot:status',
            title: 'وضعیت',
            titleClass: 'text-center p-3',
            dataClass: 'text-center',
          },
          {
            name: '__slot:custom-actions',
            title: 'عملیات',
            titleClass: 'text-center p-3',
            dataClass: 'text-center',
          },
        ]
    },
    apiUrl: function () {
      return store.state.siteUrl + 'api/seller-dashboard/get-seller-payments';
    },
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

.hidden-table-header{
  display: none;
}
.show-row-view {
  padding: 0.4rem 1.2rem;
  border-radius: 10px;
  background: #F1F1F1;
}
  .status-class {
    padding: 0.5rem 1rem;
    border-radius: 20px;
    font-weight: bold;
    font-size: 0.8rem;
  }
  .status-class.success {
    background: #EEFBEC;
    color: #5DA96F;
  }
  .status-class.failed {
    background: #FFE9E9;
    color: #F34C60;
  }
  .currency-class {
    color: #BBBBBB;
    font-size: 0.7rem;
    font-weight: bold;
  }
</style>
<style lang="scss">
.invoice-row {
  margin: 0.5rem 0;
  padding: 0.5rem;
  border-radius: 5px;
  border: unset;
}
.invoice-row td {
  border-top: unset;
  padding: 1rem;
}
.payment-table thead{
  display: none !important;
}
.payment-table tbody tr{
  border-radius: 20px;
  border: 1px solid lightgrey !important;
  padding: 1rem 0 !important;
  width: 100%;
}
.payment-table tbody{
  display: flex !important;
  flex-direction: column;
}
.payment-table tbody tr td{
  display: block;
  padding: 0.5rem !important;
}
</style>
