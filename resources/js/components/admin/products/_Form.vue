<template>
	<div>
		<h1 class="page-title"><i class="fa fa-cubes"></i>
			{{ product.name_fa }}

			<span>
                <a v-if="product.link" :href="product.link" class="" target="_blank">
                    <i class="fa fa-external-link"></i>
                </a>
            </span>
		</h1>

		<div :class="['card']">
			<div class="card-header">
				<button :disabled="$root.loading" class="btn btn-success ml-1"
						  @click.prevent="update">
					<i class="fa fa-save"></i>
					<template v-if="product.id">
						بروزرسانی
					</template>
					<template v-else>
						ذخیره
					</template>
				</button>

				<button :disabled="$root.loading" class="btn btn-danger ml-1"
						@click.prevent="updateAndClose">
					<i class="fa fa-save"></i>
					<template v-if="product.id">
						بروزرسانی و بستن
					</template>
					<template v-else>
						ذخیره و بستن
					</template>
				</button>

				<button v-if="product.id && product.slug"
						class="btn btn-primary"
						:disabled="$root.loading" @click.prevent="preview">
					<i class="fa fa-eye"></i>
					پیش نمایش
				</button>

				<router-link :to="{ name: 'admin.products.index' }" class="btn btn-dark float-left">
					<i class="fa fa-list"></i>
					بازگشت به لیست محصولات
				</router-link>
			</div>
			<div class="card-body">
				<tab :tabs="tabs">
					<template slot="details">
						<div class="row">
							<div class="col-xx-9 col-xl-9 col-lg-9 col-md-12 col-sm-12 col-tm-12 col-12">
								<div class="form-row">
									<!-- name_fa -->
									<div class="form-group col-xl-5 col-lg-5 col-md-12 col-sm-12 col-12">
										<label for="name_fa">نام فارسی <span class="text-danger">*</span></label>
										<input type="text" id="name_fa" v-model="product.name_fa" class="form-control">
										<input-char-counter el="#name_fa" :count="52"></input-char-counter>
									</div>

									<!-- name_en -->
									<div class="form-group col-xl-5 col-lg-5 col-md-12 col-sm-12 col-12">
										<label for="name_en">نام انگلیسی <span class="text-danger">*</span></label>
										<input type="text" id="name_en" v-model="product.name_en" class="form-control">
										<input-char-counter el="#name_en" :count="60"></input-char-counter>
									</div>

									<!-- price -->
									<div class="form-group col-xl-2 col-lg-2 col-md-12 col-sm-12 col-12">
										<label for="price">قیمت <span class="text-danger">*</span></label>
										<input type="text" id="price" v-model="product.price" class="form-control">
									</div>

									<!-- slug -->
									<div class="form-group col-xl-5 col-lg-5 col-md-12 col-sm-12 col-12">
										<label for="slug">نام مستعار <span class="text-danger">*</span></label>
										<input type="text" id="slug" v-model="product.slug" class="form-control" dir="ltr">
									</div>

									<!-- status -->
									<div class="form-group col-xl-3 col-lg-3 col-md-12 col-sm-12 col-12">
										<label for="status">وضعیت <span class="text-danger">*</span></label>
										<select id="status" v-model="product.status" class="form-control" @change="onStatusChange">
											<option value="u">عدم انتشار</option>
											<option value="p">منتشر شده</option>
											<option value="s">زمانبندی</option>
											<option value="a">آرشیو</option>
										</select>
									</div>

									<!-- published_at -->
									<div class="form-group col-xl-4 col-lg-4 col-md-12 col-sm-12 col-12">
										<label for="published_at">تاریخ انتشار </label>
										<date-picker v-model="product.published_at" type="datetime" id="published_at"
													 name="published_at"
													 input-class="form-control en text-center"
													 @change="onPublishedAtChange"></date-picker>
									</div>

									<!-- category_id -->
									<div class="form-group col-xl-5 col-lg-5 col-md-12 col-sm-12 col-12">
										<label for="category_id">کتگوری <span class="text-danger">*</span></label>
										<select id="category_id" v-model="product.category_id" class="form-control">
											<option value="">از لیست انتخاب کنید</option>

											<optgroup v-for="category in allCategories" :label="category.name">
												<option v-for="child in category.children" :class="[child.status === 'u' ? 'u' : '']"
														:value="child.id">
													{{ child.name }}
												</option>
											</optgroup>
										</select>
									</div>

									<!-- commenting -->
									<div class="form-group col-xl-3 col-lg-3 col-md-12 col-sm-12 col-12">
										<label for="commenting">ارسال دیدگاه <span class="text-danger">*</span></label>
										<select id="commenting" v-model="product.commenting" class="form-control">
											<option value="1">باز</option>
											<option value="0">بسته</option>
										</select>
									</div>

									<!-- tags -->
									<div class="form-group col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
										<label for="commenting">تگ ها</label>
										<my-multi-select
											item-label="text"
											id="tags"
											v-model="product.tags"
											:options="allTags">
										</my-multi-select>
									</div>

									<!-- short_description -->
									<div class="form-group col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
										<hr>
										<tinymce id="short_description" v-model="product.short_description"
												 :other_options="$root.tinyMceOptions"></tinymce>
									</div>

									<!-- description -->
									<div class="form-group col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
										<tinymce id="description" v-model="product.description"
												 :other_options="$root.tinyMceOptions"></tinymce>
									</div>
								</div>
							</div>
							<div class="col-xx-3 col-xl-3 col-lg-3 col-md-12 col-sm-12 col-tm-12 col-12">
								<div v-if="product.id" class="form-row">
									<!-- main image -->
									<div class="form-group col-12 image-container">
										<label>تصویر اصلی</label>
										<div class="image-container">
											<template v-if="product.image">
												<img :src="product.image.url['im']" width="328" height="232"
													 class="btn product-image" @click.prevent="addImages('f')">
												<button class="btn btn-danger btn-sm image-button tl" title="حذف"
														@click.prevent="detachImage(product.image.id)">
													<i class="fa fa-trash"></i>
												</button>
											</template>
											<template v-else>
												<img :src="$root.baseURL + '/images/no-image.png'" width="328" height="232"
													 class="btn product-image" @click.prevent="addImages('f')">
											</template>
										</div>
									</div>

									<!-- other images -->
									<div class="form-group col-12">
										<label>سایر تصاویر</label>
										<button class="btn btn-success btn-block" @click.prevent="addImages('o')">
											<i class="fa fa-plus"></i>
											افزودن تصویر
										</button>
										<div class="row">
											<div class="col-6 mt-3 mb-3 image-container" v-for="image in product.images">
												<div class="image-container">
													<img :src="image.url['th']" class="product-image" width="230" height="163">
													<button class="btn btn-danger btn-sm image-button tl" title="حذف"
															@click.prevent="detachImage(image.id)">
														<i class="fa fa-trash"></i>
													</button>
												</div>
											</div>
										</div>
									</div>

									<!-- downloads -->
									<div class="form-group col-12">
										<hr/>
										<label>دانلود ها</label>
										<button class="btn btn-success btn-block" @click.prevent="addDownloads">
											<i class="fa fa-plus"></i>
											افزودن فایل
										</button>
										<div class="row">
											<div class="col-6 mt-3 mb-3 image-container" v-for="download in product.downloads">
												<div class="image-container">
													<img :src="$root.baseURL + '/images/zip.png'" class="product-image" width="230"
														 height="163">
													<button class="btn btn-danger btn-sm image-button tl" title="حذف"
															@click.prevent="detachDownload(download.id)">
														<i class="fa fa-trash"></i>
													</button>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</template>
					<template slot="seo">
						<div class="row">
							<div class="col-xx-8 col-xl-8 col-lg-8 col-md-12 col-sm-12 col-tm-12 col-12">
								<div class="form-row">

									<!-- page_title -->
									<div class="form-group col-xx-12 col-xl-12 col-lg-12 col-md-12 col-sm-12 col-tm-12 col-12">
										<label for="page_title">عنوان صفحه</label>
										<input type="text" id="page_title" v-model="meta.page_title" class="form-control">
										<input-char-counter el="#page_title" :count="52"></input-char-counter>
									</div>

									<!-- browser_title -->
									<div class="form-group col-xx-12 col-xl-12 col-lg-12 col-md-12 col-sm-12 col-tm-12 col-12">
										<label for="browser_title">عنوان مرورگر</label>
										<input type="text" id="browser_title" v-model="meta.browser_title" class="form-control">
										<input-char-counter el="#browser_title" :count="67"></input-char-counter>
									</div>

									<!-- meta_description -->
									<div class="form-group col-xx-12 col-xl-12 col-lg-12 col-md-12 col-sm-12 col-tm-12 col-12">
										<label for="meta_description">توضیحات متا</label>
										<textarea id="meta_description" class="form-control" v-model="meta.meta_description"></textarea>
										<input-char-counter el="#meta_description" :count="156"></input-char-counter>
									</div>
								</div>
							</div>
							<div class="col-xx-4 col-xl-4 col-lg-4 col-md-12 col-sm-12 col-tm-12 col-12">
								<div class="form-row">
									<!-- meta_keywords -->
									<div class="form-group col-xx-12 col-xl-12 col-lg-12 col-md-12 col-sm-12 col-tm-12 col-12">
										<label for="meta_keywords">عبارات کلیدی</label>
										<textarea id="meta_keywords" v-model="meta.meta_keywords" class="form-control" rows="12"></textarea>
										<input-char-counter el="#meta_keywords" :count="150" over-flow></input-char-counter>
									</div>
								</div>
							</div>
						</div>
					</template>
				</tab>
			</div>
		</div>

		<!-- mediaModal -->
		<div class="modal fade" id="mediaModal" tabindex="-1" role="dialog" aria-labelledby="mediaModalTitle"
			  aria-hidden="true">
			<div class="modal-dialog modal-dialog-scrollable modal-xl" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="mediaModalTitle">
							<i class="fa fa-picture-o"></i>
							مدیریت رسانه
						</h5>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							<span aria-hidden="true">&times;</span>
						</button>
					</div>
					<div class="modal-body">
						<admin-media-index modal @on-select="onMediaSelect"></admin-media-index>
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-primary" @click.prevent="attachImages" data-dismiss="modal">
							تایید
						</button>
						<button type="button" class="btn btn-danger" data-dismiss="modal">انصراف</button>
					</div>
				</div>
			</div>
		</div>

		<!-- downloadsModal -->
		<div class="modal fade" id="downloadsModal" tabindex="-1" role="dialog" aria-labelledby="downloadsModalTitle"
			  aria-hidden="true">
			<div class="modal-dialog modal-dialog-scrollable modal-xl" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="downloadsModalTitle">
							<i class="fa  fa-file-archive-o"></i>
							دانلود ها
						</h5>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							<span aria-hidden="true">&times;</span>
						</button>
					</div>
					<div class="modal-body">
						<admin-files-index modal @on-select="onDownloadSelect"></admin-files-index>
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-primary" @click.prevent="attachDownloads" data-dismiss="modal">
							تایید
						</button>
						<button type="button" class="btn btn-danger" data-dismiss="modal">انصراف</button>
					</div>
				</div>
			</div>
		</div>
	</div>
</template>

<script>
import Vue from 'vue';
import VueJalaliMoment from "vue-jalali-moment";

import tinymce from '../../tinymce/myTinyMceEditor.vue';

Vue.use(VueJalaliMoment);
import datePicker from 'vue-persian-datetime-picker';
import AdminProductsIndex from "./Index";
import AdminFilesIndex from "../files/Index";

export default {
	name: "admin-products-form",
	components: {
		Tab, AdminFilesIndex, AdminProductsIndex, datePicker,tinymce},
	data() {
		let self = this;

		return {
			product: {
				id: null,
				name_fa: null,
				name_en: null,
				category_id: null,
				slug: null,
				short_description: null,
				description: null,
				route: null,
				price: null,
				discount: null,
				status: 'u',
				commenting: 1,
				published_at: null,
				image: null,
				images: [],
				related: [],
				articles: [],
				tags: [],
			},
			meta: {
				page_title: null,
				browser_title: null,
				meta_keywords: null,
				meta_description: null,
			},
			allCategories: [],
			selectedMedias: [],
			selectedMediaType: 'f',
			selectedRelatedProducts: [],
			selectedRelatedArticles: [],
			selectedDownloads: [],
			tabs: [
				{name: 'details', title: 'جزئیات', selected: true},
				{name: 'seo', title: 'سئو'},
			],
			allTags: []
		};
	},
	props: {},
	watch: {
		id() {
			this.fetchData();
		}
	},
	computed: {
		id() {
			return this.$route.params.id;
		}
	},
	methods: {
		fetchData() {
			let self = this;

			if (!self.$route.params.id) {
				return;
			}

			self.$root.loading = true;
			axios.get('api/admin/products/' + self.$route.params.id + '/edit')
				.then((response) => {
					self.$root.loading = false;
					self.product = response.data.product;
					self.allCategories = response.data.allCategories;
					self.allTags = response.data.allTags;

					if (response.data.meta) {
						self.meta = response.data.meta;
					}

					self.prepareData();
				})
				.catch((error) => {
					self.$root.onError(error);
				});
		},
		prepareData() {
			let self = this;

			if (this.product) {
				let description = this.product.description;
				let short_description = this.product.short_description;
				this.product.description = '';
				this.product.short_description = '';
				window.setTimeout(function () {
					self.product.description = description;
					self.product.short_description = short_description;
				}, 0);
			}
		},
		cancel() {
			this.$router.push({name: 'admin.products.index'});
		},
		updateAndClose() {
			let self = this;

			this.update(function () {
				self.cancel();
			});
		},
		preview() {
			let self = this;

			this.update(function () {
				window.open(self.$root.baseURL + '/admin/products/' + self.product.slug + '/preview');
			});
		},
		update(func) {
			let self = this;
			let is_new = !self.product.id;

			self.$root.loading = true;

			let data = {...self.meta, ...self.product};
			//console.log(data);
			if (is_new) {
				axios.post('api/admin/products', data)
					.then((response) => {
						self.$root.loading = false;

						if (typeof(func) === 'function') {
							func();
						} else {
							window.setTimeout(function () {
								self.$router.push({name: 'admin.products.edit', params: {id: response.data.id}});
							}, 0);
						}

						self.$root.toastr.success(response.data.message);
					})
					.catch((error) => {
						self.$root.onError(error);
					});
			} else {
				axios.put('api/admin/products/' + self.product.id, data)
					.then((response) => {
						self.$root.loading = false;

						if (typeof(func) === 'function') {
							func();
						} else {
							self.fetchData();
						}

						self.$root.toastr.success(response.data.message);
					})
					.catch((error) => {
						self.$root.onError(error);
					});
			}
		},
		addImages(type) {
			this.selectedMediaType = type;
			$('#mediaModal').modal();
		},
		addRelatedProducts() {
			$('#relatedProductsModal').modal();
		},
		addRelatedArticles() {
			$('#relatedArticlesModal').modal();
		},
		addDownloads() {
			$('#downloadsModal').modal();
		},
		onMediaSelect(data) {
			this.selectedMedias = data;
		},
		onRelatedProductSelect(data) {
			this.selectedRelatedProducts = data;
		},
		onRelatedArticleSelect(data) {
			this.selectedRelatedArticles = data;
		},
		onDownloadSelect(data) {
			this.selectedDownloads = data;
		},
		attachImages() {
			let self = this;

			let ids = [];
			this.selectedMedias.forEach(function (el) {
				ids.push(el.id);
			});
			let type = this.selectedMediaType;

			self.$root.loading = true;
			axios.put('api/admin/products/' + self.product.id + '/attach-images', {ids: ids, type: type})
				.then((response) => {
					self.$root.loading = false;
					self.product.image = response.data.image;
					self.product.images = response.data.images;
				})
				.catch((error) => {
					self.$root.onError(error);
				});
		},
		attachDownloads() {
			let self = this;

			let ids = [];
			this.selectedDownloads.forEach(function (el) {
				ids.push(el.id);
			});

			self.$root.loading = true;
			axios.put('api/admin/products/' + self.product.id + '/attach-downloads', {ids: ids})
				.then((response) => {
					self.$root.loading = false;
					self.product.downloads = response.data.downloads;
				})
				.catch((error) => {
					self.$root.onError(error);
				});
		},
		detachImage(file_id) {
			let self = this;

			self.$root.loading = true;
			axios.put('api/admin/products/' + self.product.id + '/detach-images', {ids: [file_id]})
				.then((response) => {
					self.$root.loading = false;
					self.product.image = response.data.image;
					self.product.images = response.data.images;
				})
				.catch((error) => {
					self.$root.onError(error);
				});
		},
		detachDownload(file_id) {
			let self = this;

			self.$root.loading = true;
			axios.put('api/admin/products/' + self.product.id + '/detach-downloads', {ids: [file_id]})
				.then((response) => {
					self.$root.loading = false;
					self.product.downloads = response.data.downloads;
				})
				.catch((error) => {
					self.$root.onError(error);
				});
		},
		attachRelatedProducts() {
			let self = this;

			let ids = this.selectedRelatedProducts;

			self.$root.loading = true;
			axios.put('api/admin/products/' + self.product.id + '/attach-related-products', {ids: ids})
				.then((response) => {
					self.$root.loading = false;
					self.product.related = response.data.related;
				})
				.catch((error) => {
					self.$root.onError(error);
				});
		},
		detachRelatedProduct(product_id) {
			let self = this;

			self.$root.loading = true;
			axios.put('api/admin/products/' + self.product.id + '/detach-related-products', {ids: [product_id]})
				.then((response) => {
					self.$root.loading = false;
					self.product.related = response.data.related;
				})
				.catch((error) => {
					self.$root.onError(error);
				});
		},
		attachRelatedArticles() {
			let self = this;

			let ids = this.selectedRelatedArticles;

			self.$root.loading = true;
			axios.put('api/admin/products/' + self.product.id + '/attach-related-articles', {ids: ids})
				.then((response) => {
					self.$root.loading = false;
					self.product.articles = response.data.articles;
				})
				.catch((error) => {
					self.$root.onError(error);
				});
		},
		detachRelatedArticle(article_id) {
			let self = this;

			self.$root.loading = true;
			axios.put('api/admin/products/' + self.product.id + '/detach-related-articles', {ids: [article_id]})
				.then((response) => {
					self.$root.loading = false;
					self.product.articles = response.data.articles;
				})
				.catch((error) => {
					self.$root.onError(error);
				});
		},


		onPublishedAtChange() {
			//console.log('onPublishedAtChange');
			//console.log(this.item);
		},
		onStatusChange() {
			//console.log('onStatusChange');
		},
		store() {
			/*
			let self = this;



			self.$root.loading = true;
			axios.post('api/admin/tickets', self.item)
				 .then((response) => {
					  self.$root.loading = false;
					  self.$root.toastr.success(response.data.message);
													  self.$router.push({name: 'admin.products.index'});
					  window.setTimeout(function () {
							self.$router.push({name: 'admin.products.edit', params: {id: self.product.id}});
					  }, 0);
					  self.$router.push({name: 'admin.tickets.edit', params: {number: response.data.item.number}});
				 })
				 .catch((error) => {
					  self.$root.onError(error);
				 });*/
		},
	},
	created() {
		//window.P = this;
		this.fetchData();
	},
}
</script>

<style scoped>

</style>
