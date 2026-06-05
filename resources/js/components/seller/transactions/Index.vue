<template>
    <my-list model="Transaction"
            :api-url="apiUrl"
            :fields="fields"
            :append-params="appendParams"
            :per-pages="[10, 20, 50]"
            table-class="table-responsive table-sm table-hover"
            detail-row-component="seller-transaction-detail-row">

      <template slot="verified" slot-scope="props">
          <span :class="verified[props.rowData.verified]['color']"
                :title="verified[props.rowData.verified]['title']">
              <i :class="['fa', 'fa-lg', [verified[props.rowData.verified]['icon']]]"></i>
          </span>
      </template>

    </my-list>
</template>

<script>
    export default {
        data: function () {
            return {
                verified: {
                    0: {color: 'text-danger', icon: 'fa-times-circle', title: 'ایجاد شده'},
                    1: {color: 'text-success', icon: 'fa-check-circle', title: 'پرداخت شده'},
                },
                fields: [{
                    name: '__sequence',
                    title: 'ردیف',
                    titleClass: 'text-center',
                    dataClass: 'text-center',
                    width: '1%',
                }, {
                    name: 'ad_title',
                    title: 'عنوان آگهی',
                    titleClass: 'text-center text-nowrap',
                    dataClass: 'text-center num-fa',
                }, {
                    name: 'cost',
                    title: 'مبلغ کل (تومان)',
                    titleClass: 'text-center',
                    dataClass: 'text-center num-fa',
                    callback (cost) {
                        return cost.toLocaleString();
                    }
                }, {
                    name: 'cost_paid',
                    title: 'مبلغ پرداخت شده (تومان)',
                    titleClass: 'text-center',
                    dataClass: 'text-center num-fa',
                    callback (cost_paid) {
                        return cost_paid.toLocaleString();
                    }
                }, {
                    name: '__slot:verified',
                    title: 'وضعیت تراکنش',
                    titleClass: 'text-center',
                    dataClass: 'text-center',
                }, {
                    name: 'description',
                    title: 'ملاحظات',
                    titleClass: 'text-center',
                    dataClass: 'text-center text-nowrap num-fa',
                }, {
                    name: 'paid_at',
                    title: 'تاریخ',
                    titleClass: 'text-center',
                    dataClass: 'text-center ltr text-nowrap num-fa',
                }, {
                    name: 'transaction_reference_id',
                    title: 'شناسه ارجاع تراکنش',
                    titleClass: 'text-center',
                    dataClass: 'text-center num-fa',
                }, {
                    name: 'reference_number',
                    title: 'شماره ارجاع',
                    titleClass: 'text-center',
                    dataClass: 'text-center num-fa',
                }, {
                    name: 'trace_number',
                    title: 'شماره پیگیری',
                    titleClass: 'text-center',
                    dataClass: 'text-center num-fa',
                }],
                appendParams: {verified: ''},
            };
        },
        computed: {
            apiUrl: function () {
                return this.$root.siteUrl + 'seller/transactions/ads';
            },
        },
		methods: {
        	toggleChargeButtons() {
        		$('#wallet-charge-button, #panel-charge-button').toggle();
			},
		},
		mounted() {
        	this.$root.requesterComponent = this;
		}
    }
</script>
