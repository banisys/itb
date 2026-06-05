<template>
	<div class="container">
		<div id="ads-filter1" class="row">

			<button class="btn btn-danger btn-sm d-lg-none" @click="filterShown = true" v-show="filterShown === false">
				<i class="it it-electronic"></i>
				فیلتر
			</button>

			<div class="col-12">
				<!-- TODO: Make a component for it-->
				<div class="row bg-white p-3" v-show="filterShown">
					<div class="w-100">
						<button class="btn btn-link btn-sm float-right p-0 text-danger" @click="resetFilter">بازنشانی همه</button>
						<button class="close float-left" @click="filterShown = false">&times;</button>
					</div>

					<hr class="w-100">

					<div class="col-12">
						<div class="form-group mb-0">
							<label class="label-bottom mr-4">وضعیت محصول</label>
							<div class="custom-control custom-radio custom-control-inline px-3 ml-1">
								<input type="radio"
									   id="product_condition-n1"
									   name="product_condition1"
									   class="custom-control-input"
									   value="n"
									   v-model="filters.pc">
								<label class="custom-control-label" for="product_condition-n1">نو</label>
							</div>
							<div class="custom-control custom-radio custom-control-inline px-3 ml-1">
								<input type="radio"
									   id="product_condition-u1"
									   name="product_condition1"
									   class="custom-control-input"
									   value="u"
									   v-model="filters.pc">
								<label class="custom-control-label" for="product_condition-u1">کارکرده</label>
							</div>
						</div>
					</div>

					<hr class="w-100">

					<div class="col-12" v-if="brands.length">
						<label>برند</label>
						<my-multi-select
							v-if="brandsShown"
							:disabled="0"
							:max="5"
							item-label="name"
							id="brands"
							:selected="[]"
							:options="brands"
							placeholder="حداکثر میتوانید 5 برند انتخاب نمائید."
							max-elements="حداکثر میتوانید 5 برند انتخاب نمائید."
							no-options="برند وارد شده یافت نشد."
							no-result="برند وارد شده یافت نشد."
							:placeholder-toggleable="true"
							@optionSelected="addBrand"
							@optionRemoved="removeBrand">
						</my-multi-select>
					</div>

					<hr class="w-100" v-if="brands.length">

					<div class="col-12 mb-3">
						<label>محل</label>
						<my-multi-select
							v-if="citiesShown"
							:disabled="0"
							:max="5"
							item-label="name"
							id="cities"
							:selected="[]"
							:options="cities"
							placeholder="حداکثر میتوانید 5 محل انتخاب نمائید."
							max-elements="حداکثر میتوانید 5 محل انتخاب نمائید."
							no-options="محل وارد شده یافت نشد."
							no-result="محل وارد شده یافت نشد."
							:placeholder-toggleable="true"
							@optionSelected="addCity"
							@optionRemoved="removeCity">
						</my-multi-select>
					</div>

					<hr class="w-100">

					<div class="col-12 mb-3">

						<label for="price-from1" class="form-label">قیمت از</label>
						<input type="range"
							   class="form-range custom-range"
							   :min="0"
							   :max="maxPrice"
							   :step="Math.round(maxPrice / minPrice)"
							   id="price-from1"
							   v-model="priceFrom">
						<input class="form-control num-fa" type="number" v-model="priceFrom">
						<span class="range-indicator num-fa">{{ parseInt(priceFrom).toLocaleString() }} تومان</span>

						<!-- <div id="form-wrapper">
							<div>
								<div id="debt-amount-slider" dir="ltr">

									<input type="radio" name="debt-amount" id="price-range-1" value="1">
									<label for="price-range-1" data-debt-amount="< 1000"></label>

									<input type="radio" name="debt-amount" id="price-range-2" value="2">
									<label for="price-range-2" data-debt-amount="100,000"></label>

									<input type="radio" name="debt-amount" id="price-range-3" value="3">
									<label for="price-range-3" data-debt-amount="300,000"></label>

									<input type="radio" name="debt-amount" id="price-range-4" value="4">
									<label for="price-range-4" data-debt-amount="700,000"></label>

									<input type="radio" name="debt-amount" id="price-range-5" value="5">
									<label for="price-range-5" data-debt-amount="> 1,000,000"></label>

									<div id="debt-amount-pos"></div>

								</div>
							</div>
						</div>-->

					</div>

					<div class="col-12">
						<label for="price-to1" class="form-label">قیمت تا</label>
						<input type="range"
							   class="form-range custom-range"
							   :min="0"
							   :max="maxPrice"
							   :step="Math.round(maxPrice / minPrice)"
							   id="price-to1"
							   v-model="priceTo">
						<input class="form-control num-fa" type="number" v-model="priceTo">
						<span class="range-indicator num-fa">{{ parseInt(priceTo).toLocaleString() }} تومان</span>
					</div>

					<hr class="w-100">

					<div class="col-12">
						<div class="custom-control custom-checkbox px-3 ml-1">
							<input type="checkbox" class="custom-control-input" id="only-sellers1" v-model="filters.os">
							<label class="custom-control-label" for="only-sellers1">فقط آگهی های فروشگاه ها</label>
						</div>
					</div>

					<hr class="w-100">

					<div class="col-12">
						<div class="custom-control custom-checkbox px-3 ml-1">
							<input type="checkbox" class="custom-control-input" id="has-image1" v-model="filters.hi">
							<label class="custom-control-label" for="has-image1">دارای تصویر</label>
						</div>
					</div>

					<hr class="w-100">

					<div class="col-12">
						<div class="custom-control custom-checkbox px-3 ml-1">
							<input type="checkbox" class="custom-control-input" id="only-liftups1" v-model="filters.l">
							<label class="custom-control-label" for="only-liftups1">آسانسور شده</label>
						</div>
					</div>

					<hr class="w-100">

					<div class="col-12">
						<div class="custom-control custom-checkbox px-3 ml-1">
							<input type="checkbox" class="custom-control-input" id="only-originals1" v-model="filters.ge">
							<label class="custom-control-label" for="only-originals1">اصل</label>
						</div>
					</div>

					<hr class="w-100">

					<div class="col-12">
						<div class="custom-control custom-checkbox px-3 ml-1">
							<input type="checkbox" class="custom-control-input" id="only-guarantied1" v-model="filters.gu">
							<label class="custom-control-label" for="only-guarantied1">دارای گارانتی</label>
						</div>
					</div>

					<hr class="w-100">

					<div class="col-12">
						<div class="custom-control custom-checkbox px-3 ml-1">
							<input type="checkbox" class="custom-control-input" id="except-deals1" v-model="exceptDeals">
							<label class="custom-control-label" for="except-deals1">حذف توافقی ها</label>
						</div>
					</div>

					<hr class="w-100">

					<div class="col-12 mb-3 ml-2 pl-4">
						<button class="btn btn-link btn-sm float-right p-0 text-danger"
								@click="filters.at = null"
								v-if="filters.at != null">بازنشانی</button>
						<div class="form-group">
							<div class="custom-control custom-radio custom-control-inline p-0 mr-4">
								<input type="radio"
									   id="sell1"
									   name="sell_buy_exchange1"
									   class="custom-control-input"
									   value="s"
									   v-model="filters.at">
								<label class="custom-control-label ml-1" for="sell1">فروش</label>
							</div>
							<div class="custom-control custom-radio custom-control-inline p-0 mr-4">
								<input type="radio"
									   id="buy1"
									   name="sell_buy_exchange1"
									   class="custom-control-input"
									   value="b"
									   v-model="filters.at">
								<label class="custom-control-label" for="buy1">خرید</label>
							</div>
							<div class="custom-control custom-radio custom-control-inline p-0 mr-4">
								<input type="radio"
									   id="exchange1"
									   name="sell_buy_exchange1"
									   class="custom-control-input"
									   value="e"
									   v-model="filters.at">
								<label class="custom-control-label" for="exchange1">معاوضه</label>
							</div>
						</div>
					</div>

					<hr class="w-100">

					<div class="col-12 mb-3">
						<label>فروشگاه</label>
						<my-multi-select
							:disabled="0"
							:max="5"
							item-label="store_name"
							id="sellers"
							:selected="[]"
							:options="sellers"
							placeholder="حداکثر میتوانید 5 فروشگاه انتخاب نمائید."
							max-elements="حداکثر میتوانید 5 فروشگاه انتخاب نمائید."
							no-options="فروشگاه وارد شده یافت نشد."
							no-result="فروشگاه وارد شده یافت نشد."
							:placeholder-toggleable="true"
							@optionSelected="addSeller"
							@optionRemoved="removeSeller">
						</my-multi-select>
					</div>

				</div>

				<div class="row">
					<div class="filter-actions btn-group w-100" dir="ltr" v-show="filterShown">
						<button class="btn btn-secondary" @click="filterShown = false">انصراف</button>
						<button class="btn btn-danger" @click="filterAds">اعمال فیلتر</button>
					</div>
				</div>

				<ads-bottom-buttons v-if="['tm', 'im'].includes($root.device())"
									:create-ad-url="createAdUrl"
									:except="['contact']"></ads-bottom-buttons>
			</div>
		</div>

		<a class="btn btn-danger mb-3 d-none d-lg-inline-block font-weight-bold" :href="createAdUrl">ایجاد آگهی جدید</a>

		<div id="breadcrumb" class="mb-4" v-if="breadCrumbs.length">
			<nav>
				<ol class="breadcrumb shadow-sm bg-white">
					<li class="breadcrumb-item">
						<a :href="allAdsRoute">
							<i class="it it-home" title="خانه"></i>
						</a>
					</li>
					<li class="breadcrumb-item" v-for="breadCrumb in breadCrumbs.slice(0, breadCrumbs.length - 1)">
						<a :href="`${breadCrumb.slug}`">
							{{ breadCrumb.name }}
						</a>
					</li>
					<li class="breadcrumb-item">
						{{ breadCrumbs[breadCrumbs.length - 1].name }}
					</li>
				</ol>
			</nav>
        </div>

		<div id="all-ads" class="row" v-show="filterShown === false">

			<div id="ads-filter" class="d-none d-lg-block col-lg-4">
				<!-- TODO: Make a component for it-->
				<div class="row">
					<div class="col-12">

						<div class="bg-white p-3 shadow-sm">
							<div class="w-100">
								<button class="btn btn-link btn-sm float-right p-0 text-danger" @click="resetFilter(true)">بازنشانی همه</button>
							</div>

							<div class="clearfix"></div>
							<hr class="w-100">

							<div class="col-12">
								<div class="form-group mb-0">
									<label class="label-bottom mr-4">وضعیت محصول</label>
									<div class="custom-control custom-radio custom-control-inline px-3 ml-1">
										<input type="radio"
											   id="product_condition-n"
											   name="product_condition"
											   class="custom-control-input"
											   value="n"
											   v-model="filters.pc"
											   @change="filterAds">
										<label class="custom-control-label" for="product_condition-n">نو</label>
									</div>
									<div class="custom-control custom-radio custom-control-inline px-3 ml-1">
										<input type="radio"
											   id="product_condition-u"
											   name="product_condition"
											   class="custom-control-input"
											   value="u"
											   v-model="filters.pc"
											   @change="filterAds">
										<label class="custom-control-label" for="product_condition-u">کارکرده</label>
									</div>
								</div>
							</div>

							<hr class="w-100">

							<div class="col-12" v-if="brands.length">
								<label>برند</label>
								<my-multi-select
									v-if="brandsShown"
									:disabled="0"
									:max="5"
									item-label="name"
									id="brands"
									:selected="[]"
									:options="brands"
									placeholder="حداکثر میتوانید 5 برند انتخاب نمائید."
									max-elements="حداکثر میتوانید 5 برند انتخاب نمائید."
									no-options="برند وارد شده یافت نشد."
									no-result="برند وارد شده یافت نشد."
									:placeholder-toggleable="true"
									@optionSelected="addBrand($event, true)"
									@optionRemoved="removeBrand($event, true)">
								</my-multi-select>
							</div>

							<hr class="w-100" v-if="brands.length">

							<div class="col-12 mb-3">
								<label>محل</label>
								<my-multi-select
									v-if="citiesShown"
									:disabled="0"
									:max="5"
									item-label="name"
									id="cities"
									:selected="[]"
									:options="cities"
									placeholder="حداکثر میتوانید 5 محل انتخاب نمائید."
									max-elements="حداکثر میتوانید 5 محل انتخاب نمائید."
									no-options="محل وارد شده یافت نشد."
									no-result="محل وارد شده یافت نشد."
									:placeholder-toggleable="true"
									@optionSelected="addCity($event, true)"
									@optionRemoved="removeCity($event, true)">
								</my-multi-select>
							</div>

							<hr class="w-100">

							<div class="col-12 mb-3">

								<label for="price-from" class="form-label">قیمت از</label>
								<input type="range"
									   class="form-range custom-range"
									   :min="0"
									   :max="maxPrice"
									   :step="Math.round(maxPrice / minPrice)"
									   id="price-from"
									   v-model="priceFrom"
									   @change="filterAds">
								<input class="form-control num-fa" type="number" v-model="priceFrom">
								<span class="range-indicator num-fa">{{ parseInt(priceFrom).toLocaleString() }} تومان</span>

								<!-- <div id="form-wrapper">
									<div>
										<div id="debt-amount-slider" dir="ltr">

											<input type="radio" name="debt-amount" id="price-range-1" value="1">
											<label for="price-range-1" data-debt-amount="< 1000"></label>

											<input type="radio" name="debt-amount" id="price-range-2" value="2">
											<label for="price-range-2" data-debt-amount="100,000"></label>

											<input type="radio" name="debt-amount" id="price-range-3" value="3">
											<label for="price-range-3" data-debt-amount="300,000"></label>

											<input type="radio" name="debt-amount" id="price-range-4" value="4">
											<label for="price-range-4" data-debt-amount="700,000"></label>

											<input type="radio" name="debt-amount" id="price-range-5" value="5">
											<label for="price-range-5" data-debt-amount="> 1,000,000"></label>

											<div id="debt-amount-pos"></div>

										</div>
									</div>
								</div>-->

							</div>

							<div class="col-12">
								<label for="price-to" class="form-label">قیمت تا</label>
								<input type="range"
									   class="form-range custom-range"
									   :min="0"
									   :max="maxPrice"
									   :step="Math.round(maxPrice / minPrice)"
									   id="price-to"
									   v-model="priceTo"
									   @change="filterAds">
								<input class="form-control num-fa" type="number" v-model="priceTo">
								<span class="range-indicator num-fa">{{ parseInt(priceTo).toLocaleString() }} تومان</span>
							</div>

							<hr class="w-100">

							<div class="col-12">
								<div class="custom-control custom-checkbox px-3 ml-1">
									<input type="checkbox"
										   class="custom-control-input"
										   id="only-sellers"
										   v-model="filters.os"
										   @change="filterAds">
									<label class="custom-control-label" for="only-sellers">فقط آگهی های فروشگاه ها</label>
								</div>
							</div>

							<hr class="w-100">

							<div class="col-12">
								<div class="custom-control custom-checkbox px-3 ml-1">
									<input type="checkbox"
										   class="custom-control-input"
										   id="has-image"
										   v-model="filters.hi"
										   @change="filterAds">
									<label class="custom-control-label" for="has-image">دارای تصویر</label>
								</div>
							</div>

							<hr class="w-100">

							<div class="col-12">
								<div class="custom-control custom-checkbox px-3 ml-1">
									<input type="checkbox"
										   class="custom-control-input"
										   id="only-liftups"
										   v-model="filters.l"
										   @change="filterAds">
									<label class="custom-control-label" for="only-liftups">آسانسور شده</label>
								</div>
							</div>

							<hr class="w-100">

							<div class="col-12">
								<div class="custom-control custom-checkbox px-3 ml-1">
									<input type="checkbox"
										   class="custom-control-input"
										   id="only-originals"
										   v-model="filters.ge"
										   @change="filterAds">
									<label class="custom-control-label" for="only-originals">اصل</label>
								</div>
							</div>

							<hr class="w-100">

							<div class="col-12">
								<div class="custom-control custom-checkbox px-3 ml-1">
									<input type="checkbox"
										   class="custom-control-input"
										   id="only-guarantied"
										   v-model="filters.gu"
										   @change="filterAds">
									<label class="custom-control-label" for="only-guarantied">دارای گارانتی</label>
								</div>
							</div>

							<hr class="w-100">

							<div class="col-12">
								<div class="custom-control custom-checkbox px-3 ml-1">
									<input type="checkbox"
										   class="custom-control-input"
										   id="except-deals"
										   v-model="exceptDeals"
										   @change="filterAds">
									<label class="custom-control-label" for="except-deals">حذف توافقی ها</label>
								</div>
							</div>

							<hr class="w-100">

							<div class="col-12 ml-2 pl-4">
								<button class="btn btn-link btn-sm float-right p-0 text-danger"
										@click="resetAdtype"
										v-if="filters.at != null">بازنشانی</button>
								<div class="form-group">
									<div class="custom-control custom-radio custom-control-inline p-0 mr-4">
										<input type="radio"
											   id="sell"
											   name="sell_buy_exchange"
											   class="custom-control-input"
											   value="s"
											   v-model="filters.at"
											   @change="filterAds">
										<label class="custom-control-label ml-1" for="sell">فروش</label>
									</div>
									<div class="custom-control custom-radio custom-control-inline p-0 mr-4">
										<input type="radio"
											   id="buy"
											   name="sell_buy_exchange"
											   class="custom-control-input"
											   value="b"
											   v-model="filters.at"
											   @change="filterAds">
										<label class="custom-control-label" for="buy">خرید</label>
									</div>
									<div class="custom-control custom-radio custom-control-inline p-0 mr-4">
										<input type="radio"
											   id="exchange"
											   name="sell_buy_exchange"
											   class="custom-control-input"
											   value="e"
											   v-model="filters.at"
											   @change="filterAds">
										<label class="custom-control-label" for="exchange">معاوضه</label>
									</div>
								</div>
							</div>

							<hr class="w-100">

							<div class="col-12 mb-3">
								<label>فروشگاه</label>
								<my-multi-select
									:disabled="0"
									:max="5"
									item-label="store_name"
									id="sellers"
									:selected="[]"
									:options="sellers"
									placeholder="حداکثر میتوانید 5 فروشگاه انتخاب نمائید."
									max-elements="حداکثر میتوانید 5 فروشگاه انتخاب نمائید."
									no-options="فروشگاه وارد شده یافت نشد."
									no-result="فروشگاه وارد شده یافت نشد."
									:placeholder-toggleable="true"
									@optionSelected="addSeller($event, true)"
									@optionRemoved="removeSeller($event, true)">
								</my-multi-select>
							</div>

						</div>
					</div>
				</div>
			</div>
			<div class="col-12 col-lg-8">

				<template v-if="hereAds.length || hereSpecialAds.length || hereOtherAds.length">
					<template v-if="hereAds.length || hereSpecialAds.length">
						<h1 class="filter-result" v-if="showResultTitle()">
							نتیجه جستجو<div v-if="getResultTitle() != ''" v-html="getResultTitle()"></div>
						</h1>
						<div class="row">
							<template v-if="hereSpecialAds.length">
								<div class="col-12 col-md-6" v-for="ad in hereSpecialAds">
								<a :href="`${$root.siteUrl}ads/${ad.slug}/${ad.id}`" class="each-ad shadow-sm">
									<div class="row">
										<div class="ad-image col-5">
											<picture v-if="Object.keys(ad.image).length">
												<source type="image/webp"
														:srcset="`${ad.image.webp.small}, ${ad.image.webp.small2x} 2x`"
														:alt="ad.title"
														:title="ad.title"
														style="width: 100%; height: 100%;">
												<source type="image/jpeg"
														:srcset="`${ad.image.jpg.small}, ${ad.image.jpg.small2x} 2x`"
														:alt="ad.title"
														:title="ad.title"
														style="width: 100%; height: 100%;">
												<img :src="ad.image.jpg.small"
													 :alt="ad.title"
													 :title="ad.title"
													 style="width: 100%; height: 100%;"
													 loading="lazy"
													 width="206"
													 height="206">
											</picture>
											<img v-else
												 src="@/images/placeholder2.png"
												 :title="ad.title"
												 :alt="ad.title"
												 style="width: 100%; height: 100%;"
												 loading="lazy">
										</div>

										<div class="ad-content col-7">
											<div class="title-and-specialty">
												<h2 class="h6">{{ ad.title }}</h2>
												<div class="ad-specialty-iconed">
													<div>
														<i class="it it-star-circle"></i>
													</div>
													<div :class="ad.liftup ? '' : 'd-none'">
														<i class="it it-liftup"></i>
													</div>
												</div>
											</div>

											<div class="ad-content-bottom">
												<p class="ad-price mb-1 num-fa">
													{{ ad.price }}
													<small v-if="ad.price_type === 'p'">تومان</small>
												</p>
												<small class="num-fa">{{ ad.location }}</small>
											</div>
										</div>
									</div>
								</a>
							</div>
							</template>
							<template v-if="hereAds.length">
								<div class="col-12 col-md-6" v-for="ad in hereAds">
								<a :href="`${$root.siteUrl}ads/${ad.slug}/${ad.id}`" class="each-ad shadow-sm">
									<div class="row">
										<div class="ad-image col-5">
											<picture v-if="Object.keys(ad.image).length">
												<source type="image/webp"
														:srcset="`${ad.image.webp.small}, ${ad.image.webp.small2x} 2x`"
														:alt="ad.title"
														:title="ad.title"
														style="width: 100%; height: 100%;">
												<source type="image/jpeg"
														:srcset="`${ad.image.jpg.small}, ${ad.image.jpg.small2x} 2x`"
														:alt="ad.title"
														:title="ad.title"
														style="width: 100%; height: 100%;">
												<img :src="ad.image.jpg.small"
													 :alt="ad.title"
													 :title="ad.title"
													 style="width: 100%; height: 100%;"
													 loading="lazy"
													 width="206"
													 height="206">
											</picture>
											<img v-else
												 src="@/images/placeholder2.png"
												 :title="ad.title"
												 :alt="ad.title"
												 style="width: 100%; height: 100%;"
												 loading="lazy">
										</div>

										<div class="ad-content col-7">
											<div class="title-and-specialty">
												<h2 class="h6">{{ ad.title }}</h2>
												<div class="ad-specialty-iconed">
													<div class="d-none">
														<i class="it it-star-circle"></i>
													</div>
													<div v-if="ad.liftup">
														<i class="it it-liftup"></i>
													</div>
												</div>
											</div>

											<div class="ad-content-bottom">
												<p class="ad-price mb-1 num-fa">
													{{ ad.price }}
													<small v-if="ad.price_type === 'p'">تومان</small>
												</p>
												<small class="num-fa">{{ ad.location }}</small>
											</div>
										</div>
									</div>
								</a>
							</div>
							</template>
						</div>
					</template>

					<p class="alert alert-warning"
					   v-if="hereSpecialAds.length == 0 && hereAds.length == 0">هیچ آگهی یافت نشد!</p>

					<template v-if="hereOtherAds.length">
						<h2 class="filter-result-others">آگهی های دیگر</h2>
						<div class="row">
							<div class="col-12 col-md-6" v-for="ad in hereOtherAds">
								<a :href="`${$root.siteUrl}ads/${ad.slug}/${ad.id}`" class="each-ad shadow-sm">
									<div class="row">
										<div class="ad-image col-5">
											<picture v-if="Object.keys(ad.image).length">
												<source type="image/webp"
														:srcset="`${ad.image.webp.small}, ${ad.image.webp.small2x} 2x`"
														:alt="ad.title"
														:title="ad.title"
														style="width: 100%; height: 100%;">
												<source type="image/jpeg"
														:srcset="`${ad.image.jpg.small}, ${ad.image.jpg.small2x} 2x`"
														:alt="ad.title"
														:title="ad.title"
														style="width: 100%; height: 100%;">
												<img :src="ad.image.jpg.small"
													 :alt="ad.title"
													 :title="ad.title"
													 style="width: 100%; height: 100%;"
													 loading="lazy"
													 width="206"
													 height="206">
											</picture>
											<img v-else
												 src="@/images/placeholder2.png"
												 :title="ad.title"
												 :alt="ad.title"
												 style="width: 100%; height: 100%;"
												 loading="lazy">
										</div>

										<div class="ad-content col-7">
											<div class="title-and-specialty">
												<h2 class="h6">{{ ad.title }}</h2>
												<div class="ad-specialty-iconed">
													<div>
														<i class="it it-star-circle"></i>
													</div>
													<div :class="ad.liftup ? '' : 'd-none'">
														<i class="it it-liftup"></i>
													</div>
												</div>
											</div>

											<div class="ad-content-bottom">
												<p class="ad-price mb-1 num-fa">
													{{ ad.price }}
													<small v-if="ad.price_type === 'p'">تومان</small>
												</p>
												<small class="num-fa">{{ ad.location }}</small>
											</div>
										</div>
									</div>
								</a>
							</div>
						</div>
					</template>

				</template>

				<div class="vue-pagination" v-html="herePagination"></div>
				<div class="itb-loader mt-5" :style="loadingMore ? '' : 'visibility: hidden'">
					<div></div>
				</div>
			</div>

		</div>
	</div>
</template>

<script>
	import AdsBottomButtons from '../../AdsBottomButtons';
	import MyMultiSelect from "../../myMultiSelect";

	export default {
		props: [
			'create-ad-url', 'brands', 'states', 'category',
			'min-price', 'max-price', 'ads', 'special-ads', 'other-ads',
			'pagination', 'bread-crumbs', 'all-ads-route', 'sellers-url'
		],
		components: {AdsBottomButtons, MyMultiSelect},
		data() {
			return {
				priceFrom: 0, priceTo: 0, cities: [], filterShown: false, exceptDeals: null,
				citiesShown: true, brandsShown: true, hereAds: [], hereSpecialAds: [],
				hereOtherAds: [], herePagination: '', loadingMore: false,
				requestTo: this.$root.siteUrl + 'ads', sellers: [],

				ajax: {
					next_page: 2,
					last_page: -1,
				},

				// Filters Starts
				filters: {
					pc: null, br: [], ci: [], os: 0,
					hi: 0, l: 0, ept: null, at: null,
					ge: false, gu: false, uids: [],
				}
				// Filters Ends
			}
		},
		methods: {
			addBrand(brand, filterToo = false) {
				if(this.filters.br.indexOf(brand.id) === -1) {
					this.filters.br.push(brand.id);
					if(filterToo) {
						this.filterAds();
					}
				}
			},
			removeBrand(brand, filterToo = false) {
				this.filters.br.splice(this.filters.br.indexOf(brand.id), 1);
				if(filterToo) {
					this.filterAds();
				}
			},
			addCity(city, filterToo = false) {
				if(this.filters.ci.indexOf(city.id) === -1) {
					this.filters.ci.push(city.id);
					if(filterToo) {
						this.filterAds();
					}
				}
			},
			removeCity(city, filterToo = false) {
				this.filters.ci.splice(this.filters.ci.indexOf(city.id), 1);
				if(filterToo) {
					this.filterAds();
				}
			},
			addSeller(seller, filterToo = false) {
				if(this.filters.uids.indexOf(seller.id) === -1) {
					this.filters.uids.push(seller.id);
					if(filterToo) {
						this.filterAds();
					}
				}
			},
			removeSeller(seller, filterToo = false) {
				this.filters.uids.splice(this.filters.uids.indexOf(seller.id), 1);
				if(filterToo) {
					this.filterAds();
				}
			},
			filterAds(push = true) {
				this.filterShown = false;
				let requestTo = this.$root.siteUrl + 'ads';
				if(this.category) {
					requestTo += '/' + this.category;
				}

				this.filters.pri = this.priceFrom > 0 || this.priceTo > 0 ? this.priceFrom + '|' + this.priceTo : null;
				this.filters.ept = this.exceptDeals == 1 ? 'd' : null;

				let queryString = '';
				for(let [key, filter] of Object.entries(this.filters)) {
					if(Array.isArray(filter)) {
						if(filter.length > 0) {
							queryString += `${key}=${filter.join('|')}&`;
						}
					} else if(filter != null && filter != '0') {
						queryString += `${key}=${filter}&`;
					}
				}

				if(queryString != '') {
					queryString = queryString.slice(0, -1);
					requestTo += '?' + queryString;
				}

				if(push) {
					history.pushState({prevUrl: requestTo}, null, requestTo);
					this.requestTo = requestTo;
				} else {
					requestTo = this.requestTo = window.history.state.prevUrl;
				}

				let self = this;
				axios.get(requestTo, {})
					.then(function (response) {
						self.hereSpecialAds = response.data.specialAds;
						self.hereAds = response.data.ads;
						self.hereOtherAds = response.data.otherAds;
						self.herePagination = response.data.pagination;
					})
					.catch(function (error) {
						self.$root.fireError(error);
					});
			},
			resetFilter(filterToo = false) {
				let self = this;

				this.priceFrom = 0;
				this.priceTo = 0;
				this.exceptDeals = null;

				this.filters = {
					pc: null, br: [], ci: [], os: 0,
					hi: 0, l: 0, ept: null, at: null,
					ge: false, gu: false, uids: [],
				};

				this.brandsShown = this.citiesShown = false;
				setTimeout(function () {
					self.brandsShown = self.citiesShown = true;
				}, 100);

				if(filterToo) {
					this.filterAds();
				}
			},
			resetAdtype() {
				this.filters.at = null;
				this.filterAds();
			},
			inViewport(el) {
				if(typeof jQuery === "function" && el instanceof jQuery) el = el[0];
				let rect = el.getBoundingClientRect();
				return (
					rect.top >= 0 &&
					rect.left >= 0 &&
					rect.bottom <= (window.innerHeight || document.documentElement.clientHeight) &&
					rect.right <= (window.innerWidth || document.documentElement.clientWidth)
				);
			},
			addParam(uri, key, value) {
				let pattern = new RegExp("([?&])" + key + "=.*?(&|$)", "i");
				let separator = uri.indexOf('?') !== -1 ? "&" : "?";
				if(uri.match(pattern)) {
					return uri.replace(pattern, '$1' + key + "=" + value + '$2');
				}

				return uri + separator + key + "=" + value;
			},
			gotoPage(requestTo) {
				let self = this;

				let page = requestTo.match(/page=\d/);
				page = page[0].replace(/\D/g, '');

				requestTo = this.addParam(this.requestTo, 'page', page);

				if(self.loadingMore === false) {
					self.loadingMore = true;
					axios.get(requestTo, {})
						.then(function (response) {
							self.hereAds = response.data.ads;
							self.hereSpecialAds = response.data.specialAds;
							self.hereOtherAds = response.data.otherAds;

							self.loadingMore = false;
						})
						.catch(function (error) {
							self.$root.fireError(error);
						});
				}
			},
			getResultTitle() {
				let urlParams = new URLSearchParams(window.location.search);
				let ti = urlParams.get('ti');
				if(ti != '' && ti != null) {
					return ' برای <strong>' + ti + '</strong>';
				}

				return '';
			},
			showResultTitle() {
				return window.location.search;
			},
			fillFilterData() {
				let urlParams = new URLSearchParams(window.location.search);
				for(let [key, value] of urlParams.entries()) {
					this.filters[key] = value;
				}
			}
		},
		mounted() {
			$('.pre-mounted').removeClass('pre-mounted');

			this.fillFilterData();

			let self = this;
			window.onpopstate = function(event) {
				if(event.isTrusted) {
					self.filterAds(false);
				}
			}

			$(document).on('click', '.vue-pagination .page-link', function(e) {
				e.preventDefault();

				let selectedIndex = $(this).parent().index();
				let liCount = $('.vue-pagination .pagination .page-item').length;

				if(liCount > 3) {
					if(selectedIndex == 0) {
						let activeLi = $('.vue-pagination .pagination .page-item.active');
						if($(activeLi).index() > 1) {
							$('.vue-pagination .pagination .page-item.active')
								.removeClass('active')
								.removeAttr('aria-current');

							$(activeLi).prev().addClass('active').attr('aria-current', 'page');

							let pageLink = $(activeLi).prev().find('.page-link').attr('href');
							if(pageLink === undefined) {
								pageLink = $(activeLi).prev().prev().find('.page-link').attr('href');
								if(pageLink === undefined) {
									pageLink = $(activeLi).find('.page-link').attr('href');
								}
								pageLink = pageLink.replace(/page=\d/, 'page=' + $.trim($(activeLi).prev().find('page-link').text()));
							}

							self.gotoPage(pageLink);
						}
					} else if(selectedIndex == liCount -1) {
						let activeLi = $('.vue-pagination .pagination .page-item.active');
						if($(activeLi).index() < liCount - 2) {
							$('.vue-pagination .pagination .page-item.active')
								.removeClass('active')
								.removeAttr('aria-current');

							$(activeLi).next().addClass('active').attr('aria-current', 'page');

							let pageLink = $(activeLi).next().find('.page-link').attr('href');
							if(pageLink === undefined) {
								pageLink = $(activeLi).find('.page-link').attr('href');
								if(pageLink === undefined) {
									pageLink = $(activeLi).next().next().find('.page-link').attr('href');
								}
								pageLink = pageLink.replace(/page=\d/, 'page=' + $.trim($(activeLi).next().find('page-link').text()));
							}

							self.gotoPage(pageLink);
						}
					} else {
						if(selectedIndex > 1) {
							$('.vue-pagination .pagination .page-item:first-of-type')
								.removeClass('disabled')
								.removeAttr('aria-disabled');
						} else {
							$('.vue-pagination .pagination .page-item:first-of-type')
								.addClass('disabled')
								.attr('aria-disabled', 'true');
						}

						if(selectedIndex == liCount - 1) {
							$('.vue-pagination .pagination .page-item:last-of-type')
								.addClass('disabled')
								.attr('aria-disabled', 'true');
						} else {
							$('.vue-pagination .pagination .page-item:last-of-type')
								.removeClass('disabled')
								.removeAttr('aria-disabled');
						}

						$('.vue-pagination .pagination .page-item.active')
							.removeClass('active')
							.removeAttr('aria-current');

						$(this)
							.parent()
							.addClass('active')
							.attr('aria-current', 'page');

						let pageLink = $(this).attr('href');
						if(pageLink === undefined) {
							pageLink = $(this).parent().next().find('.page-link').attr('href');
							pageLink = pageLink.replace(/page=\d/, 'page=' + $.trim($(this).text()));
						}

						self.gotoPage(pageLink);
					}

					if($('.vue-pagination .pagination .page-item.active').index() == 1) {
						$('.vue-pagination .pagination .page-item:first-of-type')
							.addClass('disabled')
							.attr('aria-disabled', 'true');
					} else {
						$('.vue-pagination .pagination .page-item:first-of-type')
							.removeClass('disabled')
							.removeAttr('aria-disabled');
						if($('.vue-pagination .pagination .page-item.active').index() == liCount - 2) {
							$('.vue-pagination .pagination .page-item:last-of-type')
								.addClass('disabled')
								.attr('aria-disabled', 'true');
						} else {
							$('.vue-pagination .pagination .page-item:last-of-type')
								.removeClass('disabled')
								.removeAttr('aria-disabled');
						}
					}
				}
			});

			$(document).on('focus', '#sellers', function() {
				if(self.sellers.length == 0) {
					axios.get(self.sellersUrl, {})
						.then(function (response) {
							self.sellers = response.data;
						})
						.catch(function (error) {
							self.$root.fireError(error);
						});
				}
			})

			this.hereAds = this.ads;
			this.hereSpecialAds = this.specialAds;

			this.hereOtherAds = this.otherAds;
			this.herePagination = this.pagination;

			for(let [key, state] of Object.entries(this.states)) {
				for(let [key2, city] of Object.entries(state.cities)) {
					this.cities.push(city);
				}
			}
		},
	}
</script>
