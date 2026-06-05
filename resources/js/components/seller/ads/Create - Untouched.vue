<template>

<form id="create-ad-form" class="row">
	<div class="modal"
		id="uploadModal"
		tabindex="-1"
		role="dialog"
		aria-labelledby="uploadModalLabel"
		aria-hidden="true">
		<div class="modal-dialog modal-xl" role="document">
			<div class="modal-content overflow-auto">
				<div class="modal-header">
					<h5 class="modal-title" id="uploadModalLabel">بارگذاری تصویر آگهی</h5>
				</div>
				<div class="modal-body mx-auto">
					<vue-cropper
						class="cropper"
						v-if="adImageSelected"
						ref="cropper"
						alt="تصویر آگهی"
						:autoCrop="true"
						:autoCropArea="1"
						:zoomable="false"
						:zoomOnTouch="false"
						:zoomOnWheel="false"
						:movable="false"
						@ready=""
						@cropstart="$root.cropstart(that)"
						@cropend="$root.cropend(that)">
					</vue-cropper>

					<!-- TODO: Remove it at the end <img class="mb-3" v-if="adImageSelected === false" src="/images/placeholder.png" width="200" height="200"> -->

					<div class="w-100 text-center mb-3">
						<button
							v-if="adImageSelected"
							class="btn btn-info"
							@click.prevent="$root.rotate(90, that)">
							<i class="fa fa-rotate-right"></i>
							چرخش به راست
						</button>

						<label class="btn btn-primary mb-0">
							<i class="fa fa-plus"></i>
							انتخاب تصویر
							<input class="d-none" type="file" @change="previewImage">
						</label>

						<button
							v-if="adImageSelected"
							class="btn btn-info"
							@click.prevent="$root.rotate(-90, that)">
							چرخش به چپ
							<i class="fa fa-rotate-left"></i>
						</button>
					</div>
				</div>
				<div class="modal-footer" dir="rtl">
					<button type="button" class="btn btn-primary" @click.prevent="uploadImage()">بارگذاری کن!</button>
					<button type="button" class="btn btn-secondary" data-dismiss="modal">ببند!</button>
				</div>
			</div>
		</div>
	</div>

	<div class="col-md-7">
		<div class="right-side">
			<header>
				<h2 class="h5">اطلاعات آگهی</h2>
			</header>

			<div class="ad-body">
				<div class="form-group">
					<label for="title">
						<i class="fa fa-edit vertical-align-middle"></i> عنوان
					</label>
					<input id="title"
						class="form-control"
						type="text"
						name="title"
						v-model="form.title"
						placeholder="عنوان مناسب محصول خود را وارد نمائید.">
				</div>

				<div class="row">
					<div class="col-md-6">
						<div class="form-group">
							<label for="category">
								<i class="fa fa-th-large vertical-align-middle"></i> دسته بندی
							</label>
							<input id="category"
								class="form-control"
								type="text"
								name="category"
								placeholder="دسته بندی را انتخاب نمائید.">
						</div>
					</div>
					<div class="col-md-6">
						<div class="form-group">
							<label for="city">
								<i class="fa fa-map-marker vertical-align-middle"></i> شهر
							</label>
							<input id="city"
								class="form-control"
								type="text"
								name="city"
								placeholder="شهر را وارد نمائید.">
						</div>
					</div>
				</div>

				<div class="form-group">
					<label for="description">
						<i class="fa fa-align-justify vertical-align-middle"></i> توضیحات
					</label>
					<textarea id="description"
						class="form-control"
						type="text"
						name="description"
						placeholder="توضیحات مرتبط با محصول خود را وارد نمائید."></textarea>
				</div>

				<div class="row">
					<div class="col-md-6">
						<div class="form-group">
							<label>
								<i class="fa fa-shield vertical-align-middle"></i> اصالت کالا
							</label>

							<div class="itb-radio">
								<div>
									<input id="genuineness-o" type="radio" name="genuineness" value="o" checked>
									<label for="genuineness-o">اصل</label>
								</div>
								<div>
									<input id="genuineness-f" type="radio" name="genuineness" value="f">
									<label for="genuineness-f">بدل</label>
								</div>
							</div>
						</div>
					</div>
					<div class="col-md-6">
						<div class="form-group">
							<label>
								<i class="fa fa-certificate vertical-align-middle"></i> گارانتی دارد؟
							</label>
							<div class="itb-radio">
								<div>
									<input id="guaranty-0" type="radio" name="guaranty" value="0" checked>
									<label for="guaranty-0">ندارد</label>
								</div>
								<div>
									<input id="guaranty-1" type="radio" name="guaranty" value="1">
									<label for="guaranty-1">دارد</label>
								</div>
							</div>
						</div>
					</div>
				</div>

				<div class="row">
					<div class="col-md-6">
						<div class="form-group">
							<label>
								<i class="fa fa-archive vertical-align-middle"></i> وضعیت کالا
							</label>

							<div class="itb-radio">
								<div>
									<input id="product_condition-n" type="radio" name="product_condition" value="n" checked>
									<label for="product_condition-n">نو</label>
								</div>
								<div>
									<input id="product_condition-u" type="radio" name="product_condition" value="u">
									<label for="product_condition-u">کارکرده</label>
								</div>
							</div>
						</div>
					</div>
					<div class="col-md-6">
						<div class="form-group">
							<label>
								<i class="fa fa-shopping-cart vertical-align-middle"></i> قصد خرید دارید یا فروش؟
							</label>
							<div class="itb-radio">
								<div>
									<input id="ad_type-b" type="radio" name="ad_type" value="b" checked>
									<label for="ad_type-b">خرید</label>
								</div>
								<div>
									<input id="ad_type-s" type="radio" name="ad_type" value="s">
									<label for="ad_type-s">فروش</label>
								</div>
							</div>
						</div>
					</div>
				</div>

				<div class="row">
					<div class="col-md-6">
						<div class="form-group">
							<label for="sell_reason">
								<i class="fa fa-question-circle vertical-align-middle"></i> دلیل فروش
							</label>
							<input id="sell_reason"
								class="form-control"
								type="text"
								name="sell_reason"
								placeholder="لازمش ندارم...">
						</div>
					</div>
					<div class="col-md-6">
						<div class="form-group">
							<label for="price">
								<i class="fa fa-money vertical-align-middle"></i> قیمت (تومان)
							</label>

							<div class="input-group">
								<my-money-input :value="form.price"
									id="price"
									class="form-control"
									name="price"
									:disabled="form.priceType == 'd'"
									placeholder="1,000,000"></my-money-input>
								<div class="input-group-append w-50">
									<div class="itb-checkbox">
										<div>
											<input @change="form.priceType = $event.target.checked ? 'd' : 'p'"
												id="price_type-d"
												type="checkbox"
												name="price_type">
											<label for="price_type-d">توافقی</label>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>

				<div class="row">
					<div class="col-md-6">
						<div class="form-group">
							<label for="mobile">
								<i class="fa fa-phone fa-flip-horizontal vertical-align-middle"></i> شماره همراه
							</label>
							<input id="mobile"
								class="form-control"
								type="text"
								name="mobile"
								placeholder="در صورت نیاز و غیر از شماره ای که با آن وارد شده اید."
								maxlength="11">
						</div>
					</div>
					<div class="col-md-6">
						<div class="form-group">
							<label for="link">
								<i class="fa fa-link vertical-align-middle"></i> لینک محصول
							</label>
							<input id="link"
								class="form-control ltr"
								type="text"
								name="link"
								placeholder="https://www.itbazar.com/products/آی-تی-بازار">
						</div>
					</div>
				</div>

				<div class="row">
					<div class="col-md-6">
						<div class="form-group">
							<label>
								<i class="fa fa-history vertical-align-middle"></i> زمان پاسخگویی
							</label>

							<div class="input-group time-interval">
								<div class="input-group-prepend">
									<span>از</span>
								</div>
								<input id="can-answer-from"
									class="form-control"
									type="text"
									name="can_answer_from"
									:value="form.canAnswerFrom"
									placeholder="- - : - -" />
								<date-picker type="time"
									v-model="form.canAnswerFrom"
									:jumpMinute="15"
									:roundMinute="true"
									element="can-answer-from" />
								<div class="input-group-append">
									<span>تا</span>
								</div>
								<input id="can-answer-to"
									class="form-control"
									type="text"
									name="can_answer_to"
									:value="form.canAnswerTo"
									placeholder="- - : - -" />
								<date-picker type="time"
									v-model="form.canAnswerTo"
									:disabled="form.canAnswerFrom == ''"
									:min="form.canAnswerFrom"
									:jumpMinute="15"
									:roundMinute="true"
									element="can-answer-to" />
							</div>
						</div>
					</div>
					<div class="col-md-6">
						<div class="form-group">
							<label>
								<i class="fa fa-calendar vertical-align-middle"></i> زمان انتشار آگهی
							</label>

							<div class="input-group date-interval">
								<div class="input-group-prepend">
									<span>از</span>
								</div>
								<input id="publish-date"
									class="form-control"
									type="text"
									name="publish_date"
									:value="form.publishDate"
									placeholder="- - / - - / - -" />
								<date-picker type="date"
									v-model="form.publishDate"
									element="publish-date" />
								<div class="input-group-append">
									<span>تا</span>
								</div>
								<input id="expiration-date"
									class="form-control"
									type="text"
									name="expiration_date"
									:value="form.expirationDate"
									placeholder="- - / - - / - -" />
								<date-picker type="date"
									v-model="form.expirationDate"
									:disabled="form.publishDate == ''"
									:min="form.publishDate"
									element="expiration-date" />
							</div>
						</div>
					</div>
				</div>

				<div class="form-group">
					<label for="tag">
						<i class="fa fa-hashtag vertical-align-middle"></i> برچسب
					</label>
					<input id="tag"
						class="form-control"
						type="text"
						name="tag"
						placeholder="جهت بهتر دیده شدن محصول خود، از برچسب های مناسب استفاده نمائید.">
				</div>
			</div>

		</div>
	</div>
	<div class="col-md-5">
		<div class="left-side">
			<header>
				<h2 class="h5">تصویر آگهی</h2>
			</header>

			<div class="ad-body">
				<div id="ad-images" class="row">
					<div class="col-md-4" v-for="adImage in adImages">
						<div class="each-ad-image select-image" @click="remove(adImage)">
							<div class="ad-image">
								<img :src="adImage.image">
							</div>
						</div>
					</div>
					<div class="col-md-4" v-if="adImages.length < 10">
						<label class="each-ad-image select-image">
							<div class="ad-image-text">
								<i class="fa fa-plus"></i>
								<span>افزودن تصویر</span>
								<input class="d-none" type="file" name="ad_image" @change="previewImage">
							</div>
						</label>
					</div>

					<div class="col-md-4" v-for="placeholder in 10 - adImages.length">
						<div class="each-ad-image">
							<div class="ad-image">
								<img src="@/images/placeholder2.png">
							</div>
						</div>
					</div>
				</div>

				<hr>

				<h2 class="h5">ویژگی آگهی</h2>

				<div class="row">
					<div class="col-md-12 mx-auto">
						<div class="row">
							<div class="col-md-6">
								<div class="itb-checkbox">
									<div>
										<input id="urgent" type="checkbox" name="urgent">
										<label for="urgent">فوری</label>
									</div>
									<div class="itb-checkbox-appended">
										<label class="fa fa-pie-chart"></label>
									</div>
								</div>
							</div>
							<div class="col-md-6">
								<div class="itb-checkbox">
									<div>
										<input id="special" type="checkbox" name="special">
										<label for="special">ویژه</label>
									</div>
									<div class="itb-checkbox-appended">
										<label class="fa fa-star"></label>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>

		<button class="btn btn-danger float-right mt-5 w-25" @click.prevent="submit">ارسال آگهی</button>
	</div>
</form>

</template>

<script>
	import MyMoneyInput from '../../MyMoneyInput';
	import DatePicker from 'vue-persian-datetime-picker';
	import VueCropper from 'vue-cropperjs';
	import 'cropperjs/dist/cropper.css';

	export default {
		props: [
			'uploadImageUrl',
			'delete-image-url',
			'submit-ad-url',
			'for-edit',
			'current-ad-images',
			// userId, TODO: Remove it to <admin-ad-create>
		],
		components: {MyMoneyInput, DatePicker, VueCropper},
		data() {
			return {
				that: this,
				form: {
					title: '',
					price: '',
					priceType: 'p',
					canAnswerFrom: '',
					canAnswerTo: '',
					publishDate: '',
					expirationDate: '',
				},
				adImageSelected: false,
				adImageLoader: false,
				adImages: [],
			}
		},
		methods: {
			previewImage(event) {
				let thisPreview = this;
				let image = event.target;
				if(image.files && image.files[0]) {
					$('#uploadModal').modal('show');
					thisPreview.adImageSelected = true;
					let reader = new FileReader();
					reader.onload = e => {
						thisPreview.$refs.cropper.replace(e.target.result);
					};

					reader.readAsDataURL(image.files[0]);
				}
			},
			uploadImage() {
				let thisPreview = this;
				if(thisPreview.$refs.cropper !== undefined) {
					thisPreview.adImageLoader = true;
					$('#uploadModal').modal('hide');

					let output = thisPreview.$refs.cropper.getCroppedCanvas().toDataURL();
					axios.post(this.uploadImageUrl, {image: output})
						.then(function (response) {
							let image = {
								id: response.data.imageId,
								index: response.data.imageId,
								image: output,
							};
							thisPreview.adImages.push(image);
						})
						.catch(function (error) {
							if(error.response) {
								thisPreview.$root.fireError(error);
							}
							$('#uploadModal').modal('show');
						})
						.then(function(response) {
							thisPreview.adImageLoader = false;
						});
				} else {
					alert('تصویری انتخاب نشده است!');
				}
			},
			remove(adImage) {
				let thisPreview = this;
				thisPreview.$swal({
					type: 'question',
					title: 'حذف تصویر آگهی',
					text: 'از حذف تصویر اطمینان دارید؟',
					showCancelButton: true,
					reverseButtons: true,
					cancelButtonText: 'ببند!',
					confirmButtonColor: '#3085d6',
					confirmButtonText: 'حذف کن!'
				}).then((result) => {
					if(result.value) {
						let requestTo = thisPreview.deleteImageUrl + '/' + adImage.id + '?';

						if(thisPreview.forEdit && thisPreview.hereImageIndex.includes(hereImageId)) {
							requestTo += 'delete_temp_image=true';
						} else {
							// TODO: Remove this after completion!
							/*if(hereImageId !== undefined && !thisPreview.deletedImages.includes(hereImageId)) {
								thisPreview.deletedImages.push(hereImageId);
							} else {
								return;
							}*/
						}

						axios.delete(requestTo, {})
							.then(function (response) {
								for(let aI = thisPreview.adImages.length - 1; aI >= 0; aI--) {
									if(thisPreview.adImages[aI] == adImage) {
										thisPreview.adImages.splice(aI, 1);
										// TODO: Do it for edit page.
										/*if(adImage.id !== undefined) {
											thisPreview.deletedImages.push(aI.id);
										}*/
										return;
									}
								}
							})
							.catch(function (error) {
								console.log(error);
								thisPreview.$root.fireError(error);
							});
					}
				});
			},
			submit() {
				let self = this;

				// TODO: remove these comments after finished!
				// let form = document.getElementById('create-ad-form');
				// let formData = new FormData(form);
				// formData.append('file', this.file);
				// let data = [];
				/*for(let entry of formData.entries()) {
					let name = entry[0];
					let value = entry[1];
					data.push({[name]: value});
				}*/
				// data.push(formData.entries());

				axios.post(this.submitAdUrl, this.form)
					.then(function(response) {
						console.log(response);
					})
					.catch(function(error) {
						console.log(error);
						self.$root.fireError(error);
					});
			},
		},
		mounted() {
			console.log(this.currentAdImages);
			let self = this;
			$('#uploadModal').on('hidden.bs.modal', this.hideImage).on('hide.bs.modal', function () {
                if (self.cropping) return false;
            });
			this.adImages = this.currentAdImages;
		}
	}
</script>

<style>
	.box1 {
		border: none;
		box-shadow: none;
	}
	#content {
		background: #f4f4f4;
	}
</style>
