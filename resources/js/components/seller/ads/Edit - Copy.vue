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
							<select v-model="form.category_id"
									class="form-control"
									name="category_id"
									autocomplete="off"
									@change="getCategoryBrands">
								<option value="">دسته بندی را انتخاب نمائید</option>
								<optgroup v-for="category in categories" :key="category.id" :label="category.name">
									<option v-for="subCategory in category.children"
										:key="subCategory.id"
										:value="subCategory.id">
										{{subCategory.name}}
									</option>
								</optgroup>
							</select>

							<br>

							<select v-model="form.brand_id"
									class="form-control"
									name="brand_id"
									@change="getCategoryProducts"
									v-if="brands.length">
								<option value="">برند را انتخاب نمائید</option>
								<option
									v-for="brand in brands"
									:value="brand.id">{{ brand.name }}</option>
							</select>

							<select v-model="form.product_id" class="form-control" name="product_id" v-if="products.length">
								<option value="">محصول مورد نظر را انتخاب نمائید</option>
								<option
									v-for="product in products"
									:value="product.id">{{ product.name }}</option>
							</select>
						</div>
					</div>
					<div class="col-md-6">
						<div class="form-group">
							<label for="city">
								<i class="fa fa-map-marker vertical-align-middle"></i> شهر
							</label>
							<select v-model="form.city_id"
									class="form-control"
									name="city_id"
									autocomplete="off"
									@change="setCity">
								<option value="">شهر را انتخاب نمائید</option>
								<optgroup v-for="state in states" :key="state.id" :label="state.name">
									<option
										v-for="city in state.cities"
										:key="city.id"
										:value="city.id">
										{{city.name}}
									</option>
								</optgroup>
							</select>
							<select v-model="form.district_id"
									class="form-control"
									name="district_id"
									id="districts"
									v-show="districts.length > 1">
								<option value="">محله را انتخاب نمائید</option>
								<option v-for="district in districts"
										:key="district.id"
										:value="district.id"
										:selected="district.id == form.district_id">
										{{district.name}}
								</option>
							</select>
						</div>
					</div>

					<template v-for="cfield in cfields">
						<div class="col-md-3">
							<template v-if="cfield.type == 'text'">
								<input class="form-control"
										type="text"
										:key="cfield.id"
										:placeholder="cfield.label"
                                        :value="form.cfields[cfield.id]"
										@change="fillCfield($event, cfield.id)"
										@input="fillCfield($event, cfield.id)">
							</template>
						</div>
					</template>
				</div>

				<div class="form-group">
					<label for="description">
						<i class="fa fa-align-justify vertical-align-middle"></i> توضیحات
					</label>
					<textarea v-model="form.description"
						id="description"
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
									<input id="genuineness-o"
											type="radio"
											name="genuineness"
											value="o"
											v-model="form.genuineness">
									<label for="genuineness-o">اصل</label>
								</div>
								<div>
									<input id="genuineness-f"
											type="radio"
											name="genuineness"
											value="f"
											v-model="form.genuineness">
									<label for="genuineness-f">غیر اصل</label>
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
									<input id="guaranty-0"
											type="radio"
											name="guaranty"
                                            value="0"
											v-model="form.guaranty">
									<label for="guaranty-0">ندارد</label>
								</div>
								<div>
									<input id="guaranty-1"
											type="radio"
											name="guaranty"
                                            value="1"
											v-model="form.guaranty">
									<label for="guaranty-1">دارد</label>
								</div>
							</div>
						</div>
						<div class="form-group" v-if="form.guaranty == 1">
							<select class="form-control" v-model="form.guaranty_id">
								<option value="">گارانتی را انتخاب نمائید</option>
								<option v-for="guaranty in guaranties" :value="guaranty.id">{{ guaranty.name }}</option>
							</select>
							<input class="form-control"
									v-model="form.guaranty_duration"
									type="text"
									placeholder="مدت گارانتی (ماه)">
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
									<input id="product_condition-u"
											type="radio"
											name="product_condition"
											value="u"
											v-model="form.product_condition">
									<label for="product_condition-u">کارکرده</label>
								</div>
								<div>
									<input id="product_condition-n"
											type="radio"
											name="product_condition"
											value="n"
											v-model="form.product_condition">
									<label for="product_condition-n">نو</label>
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
									<input id="ad_type-s"
											type="radio"
											name="ad_type"
											value="s"
											v-model="form.ad_type">
									<label for="ad_type-s">فروش</label>
								</div>
								<div>
									<input id="ad_type-b"
											type="radio"
											name="ad_type"
											value="b"
											v-model="form.ad_type">
									<label for="ad_type-b">خرید</label>
								</div>
							</div>
							<div class="custom-control custom-checkbox" v-if="form.ad_type == 's'">
								<input type="checkbox" class="custom-control-input" id="exchange" v-model="form.exchange">
								<label class="custom-control-label" for="exchange">معاوضه میکنم</label>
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
							<input v-model="form.sell_reason"
								id="sell_reason"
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
									:disabled="form.price_type == 'd'"
									placeholder="1,000,000"
									@change="form.price = $event.target.value.replace(/,/g, '')"></my-money-input>
								<div class="input-group-append w-50">
									<div class="itb-checkbox">
										<div>
											<input @change="form.price_type = $event.target.checked ? 'd' : 'p'"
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
							<input v-model="form.link"
								id="link"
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
									:value="form.can_answer_from"
									placeholder="- - : - -" />
								<date-picker type="time"
									v-model="form.can_answer_from"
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
									:value="form.can_answer_to"
									placeholder="- - : - -" />
								<date-picker type="time"
									v-model="form.can_answer_to"
									:disabled="form.can_answer_from == ''"
									:min="form.can_answer_from"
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
									:value="form.publish_date"
									placeholder="- - / - - / - -" />
								<date-picker type="date"
									v-model="form.publish_date"
									element="publish-date"
									:min="today" />
								<div class="input-group-append">
									<span>تا</span>
								</div>
								<input id="expiration-date"
									class="form-control"
									type="text"
									name="ad_expiration_date"
									:value="form.ad_expiration_date"
									placeholder="- - / - - / - -" />
								<date-picker type="date"
									v-model="form.ad_expiration_date"
									:disabled="form.publish_date == ''"
									:min="form.publish_date"
									element="expiration-date" />
							</div>
						</div>
					</div>
				</div>

				<div class="form-group">
					<label for="tag">
						<i class="fa fa-hashtag vertical-align-middle"></i> برچسب
					</label>
					<input class="form-control mb-3"
						type="text"
						placeholder="برچسبها باعث بیشتر دیده شدن آگهی شما می شوند"
						@input="filterTags"
						@change="filterTags">
					<div id="selected-tags" v-if="selectedTags.length">
						<h6>تگهای استفاده شده برای این آگهی</h6>
						<ul>
							<li v-for="tag in selectedTags" :key="tag.id" @click="removeTag(tag)">{{ tag.name }}</li>
						</ul>
						<div class="clearfix"></div>
						<hr>
					</div>
					<div id="found-tags" v-if="foundTags.length">
						<h6>نتایج جستجوی تگ</h6>
						<div class="clearfix"></div>
						<ul>
							<li v-for="tag in foundTags" :key="tag.id" @click="addTag(tag)">{{ tag.name }}</li>
						</ul>
					</div>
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
						<div class="each-ad-image select-image" @click="removeImage(adImage)">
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
										<input id="liftup" type="checkbox" v-model="form.liftup">
										<label for="liftup">آسانسور</label>
									</div>
									<div class="itb-checkbox-appended">
										<label class="fa fa-pie-chart"></label>
									</div>
								</div>
							</div>
							<div class="col-md-6">
								<div class="itb-checkbox">
									<div>
										<input id="special" type="checkbox" v-model="form.special">
										<label for="special">ویژه</label>
									</div>
									<div class="itb-checkbox-appended">
										<label class="fa fa-star"></label>
									</div>
                                    <div class="ad-price num-fa">15,000 تومان</div>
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
    import moment from 'moment-jalaali';

	export default {
		props: [
		    'ad',
			'upload-image-url',
			'delete-image-url',
			'submit-ad-url',
			'for-edit',
			'current-ad-images',
			'categories',
			'states',
			'all-tags',
			'guaranties',
			// userId, TODO: Remove it to <admin-ad-create>
		],
		components: {MyMoneyInput, DatePicker, VueCropper},
		data() {
			return {
				that: this,
				form: {
					title: '', price: '', price_type: 'p', can_answer_from: '', can_answer_to: '',
					publish_date: '', ad_expiration_date: '', category_id: '', brand_id: '', product_id: '',
					cfields: [], city_id: '', district_id: '', guaranty: 0, guaranty_id: '', guaranty_duration: '',
					genuineness: 'o', ad_type: 's', product_condition: 'u', exchange: 0, liftup: 0,
					special: 0, sell_reason: '', description: '', link: '', tags: [],
				},

				// Categories Start
				cfields: [],
				products: [],
				selectedProduct: '',
				brands: [],
				selectedSubCategoryId: '',
				// Categories End

				// Districts Start
				districts: [],
				// Districts End

				// Images Start
				adImageSelected: false,
				adImageLoader: false,
				adImages: [],
				today: '',
				// Images End

				// Tags Start
				foundTags: [],
				selectedTags: [],
				// Tags End
			}
		},
		methods: {
			// Cfield Start
			fillCfield(e, cfieldId) {
				let copy = Object.assign({}, this.form.cfields);
				if(e.target != undefined) {
				    copy[cfieldId] = e.target.value;
                } else {
				    e.forEach(function(cfield) {
				        copy[cfield.id] = cfield.pivot.value;
                    });
                }
				this.form.cfields = copy;
			},
			// Cfield End
			// Tags Start
			filterTags(e) {
				let searchedTag = e.target != undefined ? e.target.value : e;
				let filteredTags = [];

				if(searchedTag.trim() !== '') {
					filteredTags = this.allTags.filter((tag) => new RegExp('^' + searchedTag, 'i').test(tag.name));
				}

				this.foundTags = filteredTags;
			},
			addTag(tag) {
				if(this.form.tags.indexOf(tag.id) === -1) {
					this.form.tags.push(tag.id);
					this.selectedTags.push(tag);
				}
			},
			removeTag(tag) {
				this.form.tags.splice(this.form.tags.indexOf(tag.id), 1);
				this.selectedTags.splice(this.selectedTags.indexOf(tag), 1);
			},
			// Tags End
			// Categories Start
			getCategoryBrands(e) {
				let subCategoryId = e.target != undefined ? e.target.value : e;
				if(subCategoryId != '') {
					let thisD = this;
					thisD.selectedSubCategoryId = subCategoryId;

					axios.get('/brands?category_id=' + subCategoryId, {})
						.then(function (response) {
							thisD.brands = response.data;
						})
						.catch(function (error) {
							thisD.alertErrors(error);
						});

					thisD.categories.forEach(function(category) {
						category.children.forEach(function(subCategory) {
							if(subCategory.id == subCategoryId) {
								thisD.cfields = subCategory.cfields;
							}
						});
					});
				}
			},
			getCategoryProducts(e) {
				let thisD = this;
				let brandId = e.target != undefined ? e.target.value : e;
				axios.get('/products?brand_id=' + brandId + '&category_id=' + thisD.selectedSubCategoryId, {})
					.then(function (response) {
						thisD.products = response.data;
					})
					.catch(function (error) {
						thisD.alertErrors(error);
					});
			},
			setCity(e) {
				let cityId = e.target != undefined ? e.target.value : e;
				if(cityId != null) {
					let thisD = this;
					this.states.forEach(function(state) {
						state.cities.forEach(function(city) {
							if(city.id == cityId) {
								thisD.districts = city.districts;
								thisD.form.district_id = city.districts.length == 1 ? city.districts[0].id : '';
							}
						});
					});
				}
			},
			// Categories End
			// Images Start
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
			removeImage(adImage) {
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
								thisPreview.$root.fireError(error);
							});
					}
				});
			},
			// Images End
			submit() {
				let self = this;
				let formData = this.form;
				let obj = Object.assign({}, formData);
				if(obj.ad_type == 's' && obj.exchange == 1) {
					obj.ad_type = 'e';
				}
				if(obj.publish_date != '') {
					obj.publish_date = moment(obj.publish_date, 'jYYYY-jMM-jDD').format('YYYY-MM-DD HH:mm:ss');
				}
				if(obj.ad_expiration_date) {
					obj.ad_expiration_date = moment(obj.ad_expiration_date, 'jYYYY-jMM-jDD').format('YYYY-MM-DD HH:mm:ss');
				}
				formData = obj;

				axios.post(this.submitAdUrl, formData)
					.then(function(response) {
						self.$root.toastr.success(response.data.message);
						location.href = response.data.goto ?? location.href;
					})
					.catch(function(error) {
						self.$root.fireError(error);
					});
			},
		},
		watch: {
			form: {
				handler(data) {
					if(data.guaranty == 0) {
						data.guaranty_id = data.guaranty_duration = '';
					}
				},
				deep: true
			}
		},
		mounted() {
			let self = this;
			$('#uploadModal').on('hidden.bs.modal', this.hideImage).on('hide.bs.modal', function () {
                if (self.cropping) return false;
            });
			this.adImages = this.currentAdImages;
            this.today = moment().format('jYYYY/jMM/jDD');

            // For Edit Page
            this.form.title = this.ad.title;
            this.form.category_id = this.ad.category_id;
            this.getCategoryBrands(this.form.category_id);
            this.form.brand_id = this.ad.brand_id;
            this.getCategoryProducts(this.form.brand_id);
            this.form.product_id = this.ad.product_id;
            this.form.city_id = this.ad.district.city.id;
            this.setCity(this.form.city_id);
            this.form.district_id = this.ad.district.id;
            this.fillCfield(this.ad.cfields);
            this.form.description = this.ad.description;
            this.form.genuineness = this.ad.genuineness;
            this.form.guaranty = this.ad.guaranty_id == null ? 0 : 1;
            this.form.guaranty_id = this.ad.guaranty_id;
            this.form.guaranty_duration = this.ad.duration;
            this.form.product_condition = this.ad.product_condition;
            this.form.ad_type = this.ad.ad_type == 'b' ? 'b' : 's'; // condition set for 'e' mode
            this.form.exchange = this.ad.ad_type == 'e' ? 1 : 0;
            this.form.sell_reason = this.ad.sell_reason;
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
	#selected-tags {
		margin-top: 10px;
	}
	#found-tags > ul,
	#selected-tags > ul {
		padding: 0;
		margin: 0;
		list-style-type: none;
	}
	#found-tags > ul > li,
	#selected-tags > ul > li {
		background-color: #aaa;
		color: #fff;
		padding: 0 5px;
		border-radius: 5px;
		cursor: pointer;
		transition: background-color 0.35s;
		float: right;
		margin-left: 5px;
	}
	#selected-tags > ul > li,
	#found-tags > ul li:hover {
		background-color: #333;
	}
	#selected-tags > ul > li:hover {
		background-color: #777;
	}
    .ad-price {
        display: block;
        text-align: center;
        color: #e3342f;
        font-size: 15px;
        font-weight: bold;
        margin-top: 5px;
    }
</style>
