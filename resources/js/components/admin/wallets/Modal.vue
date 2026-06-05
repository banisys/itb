<template>
	<!-- wallet charge modal -->
	<div class="modal fade" id="walletChargeModal" tabindex="-1" role="dialog"
		 aria-labelledby="walletChargeModalLabel"
		 aria-hidden="true">
		<div class="modal-dialog modal-sm" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="walletChargeModalLabel">شارژ هدیه</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body">

					<div class="alert alert-info">
						کیف پول هدیه
						<span class="font-weight-bold">{{ count }}</span>
						کاربر شارژ خواهد شد.
					</div>

					<div class="form-group">
						<label class="w-100">
							<strong>میزان شارژ هدیه</strong>

							<div class="input-group" dir="ltr">
								<div class="input-group-prepend">
									<span class="input-group-text">تومان</span>
								</div>
								<input @input="separatePrice"
								   @paste="separatePrice"
								   ref="gift_credit"
								   class="form-control text-center num-fa"
								   type="text"
								   max="10000000"
								   maxlength="8"
								   aria-describedby="price">
							</div>

						</label>

						<strong>تاریخ انقضا</strong>
						<date-picker
							input-format="YYYY-MM-DD"
							format="YYYY-MM-DD"
							v-model="gift_credit_expire"
							input-class="text-center ltr vpd-main-input">
						</date-picker>
					</div>
				</div>
				<div class="modal-footer">
					<button class="btn btn-danger"
							@click.prevent="chargeGiftWallet"
							:disabled="chargeFormProcessing">شارژ کن</button>
				</div>
			</div>
		</div>
	</div>
	<!-- wallet charge modal -->
</template>

<script>
export default {
	name: "Modal",
	props: ['filters', 'count', 'charge-gift-wallet-route', 'user-ids'],
	data() {
		return {
			gift_credit: 0,
			gift_credit_expire: '',
			chargeFormProcessing: false,
		}
	},
	methods: {
		separatePrice(e) {
			let price = e.target ? e.target.value.replace(/,/g, '') : e;
			price = price.replace(/\D/g, '');
			if (price !== '') {
				price = parseInt(price);
				this.$refs.gift_credit.value = price.toLocaleString();
				this.gift_credit = price;
			}
		},
		chargeGiftWallet() {
			let self = this;
			self.chargeFormProcessing = true;

			let dataToSend = {
				gift_credit: this.gift_credit,
				gift_credit_expire: this.gift_credit_expire,
			}

			if(this.filters) {
				dataToSend.filters = this.filters;
			} else {
				dataToSend.userIds = this.userIds;
			}

			axios.patch(this.chargeGiftWalletRoute, dataToSend)
				.then(function (response) {
					self.$root.toastr.success(response.data.message);
					self.$emit('charged');
				})
				.catch(function (error) {
					self.$root.fireError(error);
				})
				.then(function () {
					self.chargeFormProcessing = false;
					$('#walletChargeModal').modal('hide');
				});
		},
	}
}
</script>

<style scoped>

</style>