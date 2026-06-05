<template>
	<div class="modal fade"
         id="walletPaymentModal"
         tabindex="-1"
         role="dialog"
         aria-labelledby="walletPaymentModalLabel"
         aria-hidden="true">
        <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="col-12 modal-title text-center text-primary-2 p-0" id="walletPaymentModalLabel">
                        شارژ کیف پول
                        <button type="button" class="close btn-nude float-left" data-dismiss="modal" aria-label="Close">
                            <i aria-hidden="true" class="it it-close"></i>
                        </button>
                    </h5>
                </div>

                <div class="modal-body text-center">

                    <div class="row">
                        <div class="col-6 mb-3">
                            <button class="btn btn-light num-fa" @click="separatePrice(chargePrices[0])">
                                {{ chargePrices[0].toLocaleString() }} تومان
                            </button>
                        </div>
                        <div class="col-6 mb-3">
                            <button class="btn btn-light num-fa" @click="separatePrice(chargePrices[1])">
                                {{ chargePrices[1].toLocaleString() }} تومان
                            </button>
                        </div>
                        <div class="col-6 mb-4">
                            <button class="btn btn-light num-fa" @click="separatePrice(chargePrices[2])">
                                {{ chargePrices[2].toLocaleString() }} تومان
                            </button>
                        </div>
                        <div class="col-6 mb-4">
                            <button class="btn btn-light num-fa" @click="separatePrice(chargePrices[3])">
                                {{ chargePrices[3].toLocaleString() }} تومان
                            </button>
                        </div>
                    </div>

					<div class="input-group" dir="ltr">
						<div class="input-group-prepend">
							<span class="input-group-text">تومان</span>
						</div>
						<input @input="separatePrice"
						   @paste="separatePrice"
						   ref="charge_amount"
						   class="form-control text-center num-fa"
						   type="text"
						   max="10000000"
						   maxlength="8"
						   aria-describedby="price"
						   placeholder="مبلغ دلخواه خود را به تومان وارد نمائید">
					</div>
                    <button class="btn btn-primary-2 btn-sm"
							@click.prevent="chargeWallet"
							:disabled="chargeFormProcessing">پرداخت
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
	export default {
		props: [
			'charge-prices',
			'charge-wallets-url'
		],
		name: "WalletPaymentModal",
		data() {
			return {
				chargeFormProcessing: false,
				charge_amount: 0,
			}
		},
		methods: {
			separatePrice(e) {
				let price = e.target ? e.target.value.replace(/,/g, '') : e;
				if (price !== '') {
					price = parseInt(price);
					this.$refs.charge_amount.value = price.toLocaleString();
					this.charge_amount = price;
				}
			},
			chargeWallet() {
				let self = this;
				self.chargeFormProcessing = true;
				axios.post(this.chargeWalletsUrl, {charge_amount: this.charge_amount})
					.then(function (response) {
						self.$root.toastr.success(response.data.message);
						location.href = response.data.goto ?? location.href;
					})
					.catch(function (error) {
						self.$root.fireError(error);
					})
					.then(function () {
						self.chargeFormProcessing = false;
					});
			},
		}
	}
</script>