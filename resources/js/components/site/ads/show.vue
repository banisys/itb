<template>
	<div>
		<!-- Modal to show the ad images -->
		<div class="modal fade"
			 id="ad-images-modal-box"
			 tabindex="-1"
			 role="dialog"
			 aria-labelledby="ad-images-modal-box-label"
			 aria-hidden="true">
			<div class="modal-dialog" role="document">
				<div class="modal-content" style="height: auto; width: 100%;">
					<div class="modal-header">
						<button type="button" class="close p-0" data-dismiss="modal" aria-label="Close">
							<span aria-hidden="true">&times;</span>
						</button>
					</div>
					<div class="modal-body" style="direction: ltr; padding: 0;" dir="ltr">
						<div>
							<template v-if="showModalCarousel">
								<carousel loop
										  navigation-enabled
										  class="ad-images-modal"
										  :pagination-enabled="false"
										  :per-page-custom="[[1500, 1], [1300, 1], [1200, 1], [992, 1], [768, 1], [576, 1], [360, 1], [200, 1]]">
									<slide v-for="(slide, index) in ad.images" :key="index" dir="rtl">
										<picture>
											<source type="image/webp"
													:srcset="slide.webp.xlarge"
													:alt="ad.title"
													:title="ad.title" style="width: 100%; height: 100%;">
											<source type="image/jpeg"
													:srcset="slide.jpg.xlarge"
													:alt="slide.alt"
													:title="slide.title" style="width: 100%; height: 100%;">
											<img :src="slide.jpg.xlarge"
												 :alt="ad.title"
												 :title="ad.title"
												 style="width: 100%; height: 100%;"
												 loading="lazy">
										</picture>
									</slide>
								</carousel>
							</template>
						</div>
					</div>
				</div>
			</div>
		</div>

		<!-- Modal for reporting -->
		<div class="modal fade"
			 id="report-modal"
			 tabindex="-1"
			 role="dialog"
			 aria-labelledby="report-modal-label"
			 aria-hidden="true">
			<div class="modal-dialog" role="document">
				<div class="modal-content">
					<div class="modal-header p-2">
						<h2 class="h5">گزارش</h2>
					</div>
					<div class="modal-body">
						<h3 class="h6">با سپاس از گزارش شما، هرگونه مشکلی در ارتباط با آگهی دارید، بفرمایید:</h3>
						<br>
						<ul class="list-unstyled">
							<li class="mb-1">
								<label class="m-0">
									<input class="vertical-align-middle" type="radio" v-model="reportForm.title" value="محتوای اهانت آمیز، خشونت، جنسی، نژادپرستانه و...">
									محتوای اهانت آمیز، خشونت، جنسی، نژادپرستانه و...
								</label>
							</li>
							<li class="mb-1">
								<label class="m-0">
									<input class="vertical-align-middle" type="radio" v-model="reportForm.title" value="محتوای مغایر با قوانین کشور">
									محتوای مغایر با قوانین کشور
								</label>
							</li>
							<li class="mb-1">
								<label class="m-0">
									<input class="vertical-align-middle" type="radio" v-model="reportForm.title" value="تصویر مغایر با قوانین کشور">
									تصویر مغایر با قوانین کشور
								</label>
							</li>
							<li class="mb-1">
								<label class="m-0">
									<input class="vertical-align-middle" type="radio" v-model="reportForm.title" value="پیدا نشدن صفحه لینک">
									پیدا نشدن صفحه لینک
								</label>
							</li>
							<li class="mb-1">
								<label class="m-0">
									<input class="vertical-align-middle" type="radio" v-model="reportForm.title" value="اطلاعات تماس اشتباه">
									اطلاعات تماس اشتباه
								</label>
							</li>
							<li class="mb-1">
								<label class="m-0">
									<input class="vertical-align-middle" type="radio" v-model="reportForm.title" value="گروه بندی اشتباه">
									گروه بندی اشتباه
								</label>
							</li>
							<li class="mb-1">
								<label class="m-0">
									<input class="vertical-align-middle" type="radio" v-model="reportForm.title" value="محتوای نامرتبط">
									محتوای نامرتبط
								</label>
							</li>
							<li class="mb-1">
								<label class="m-0">
									<input class="vertical-align-middle" type="radio" v-model="reportForm.title" value="تصویر نامرتبط">
									تصویر نامرتبط
								</label>
							</li>
							<li class="mb-1">
								<label class="m-0">
									<input class="vertical-align-middle" type="radio" v-model="reportForm.title" value="لینک نا مرتبط">
									لینک نا مرتبط
								</label>
							</li>
							<li class="mb-1">
								<label class="m-0">
									<input class="vertical-align-middle" type="radio" v-model="reportForm.title" value="آگهی غیر واقعی">
									آگهی مجعول
								</label>
							</li>
							<li class="mb-1">
								<label class="m-0">
									<input class="vertical-align-middle" type="radio" v-model="reportForm.title" value="خطا در لینک">
									خطا در لینک
								</label>
							</li>
							<li class="mb-1">
								<label class="m-0">
									<input class="vertical-align-middle" type="radio" v-model="reportForm.title" value="لینک مخرب">
									لینک مخرب
								</label>
							</li>
							<li class="mb-1">
								<label class="m-0">
									<input class="vertical-align-middle" type="radio" v-model="reportForm.title" value="فروخته شده">
									فروخته شده
								</label>
							</li>
							<li class="mb-1">
								<label class="m-0">
									<input class="vertical-align-middle" type="radio" v-model="reportForm.title" value="قیمت اشتباه">
									قیمت اشتباه
								</label>
							</li>
							<li class="mb-1">
								<label class="m-0">
									<input class="vertical-align-middle" type="radio" v-model="reportForm.title" value="کلاهبرداری">
									کلاهبرداری
								</label>
							</li>
							<li class="mb-1">
								<label class="m-0">
									<input class="vertical-align-middle" type="radio" v-model="reportForm.title" value="دیگر">
									دیگر
								</label>
							</li>
						</ul>

						<div class="form-group">
							<label for="name">
								<i class="it it-user vertical-align-middle"></i>
								نام
							</label>
							<input id="name" class="form-control" type="text" v-model="reportForm.name">
						</div>

						<div class="form-group">
							<label for="email">
								<i class="it it-email vertical-align-middle"></i>
								ایمیل
							</label>
							<input id="email" class="form-control" type="text" v-model="reportForm.email">
						</div>

						<div class="form-group">
							<label for="phone">
								<i class="it it-phone-3 vertical-align-middle"></i>
								شماره تماس
							</label>
							<input id="phone" class="form-control" type="text" v-model="reportForm.phone">
						</div>

						<div class="form-group">
							<label for="message">
								<i class="it it-description-2 vertical-align-middle"></i>
								پیام شما
							</label>
							<textarea class="form-control" v-model="reportForm.message" id="message"></textarea>
						</div>

					</div>
					<div class="modal-footer">
						<button :disabled="reporting"
								class="btn btn-primary report-it"
								:class="reporting ? 'disabled' : ''"
								@click="reportIt">
							<span v-if="reporting" class="spinner-border spinner-border-sm vertical-align-middle" role="status" aria-hidden="true"></span>
							<span v-else>ارسال کن</span>
						</button>
						<button class="btn btn-secondary" data-dismiss="modal">ببند</button>
					</div>
				</div>
			</div>
		</div>



		<div class="container">
			<div class="row">
				<div class="col-12">
					<a class="btn btn-danger mb-3 d-none d-lg-inline-block font-weight-bold" :href="createAdUrl">ایجاد آگهی جدید</a>
				</div>

				<div id="breadcrumb" class="mb-4 col-12" v-if="ad.breadCrumbs.length">
					<nav>
						<ol class="breadcrumb shadow-sm bg-white">
							<li class="breadcrumb-item">
								<a :href="allAdsRoute">
									<i class="it it-home" title="خانه"></i>
								</a>
							</li>
							<li class="breadcrumb-item" v-for="breadCrumb in ad.breadCrumbs.slice(0, ad.breadCrumbs.length - 1)">
								<a :href="`${breadCrumb.slug}`">
									{{ breadCrumb.name }}
								</a>
							</li>
							<li class="breadcrumb-item">
								{{ ad.breadCrumbs[ad.breadCrumbs.length - 1].name }}
							</li>
						</ol>
					</nav>
				</div>
			</div>
		</div>

		<div id="single-ad" v-if="['tm', 'im'].includes($root.device())">

			<div class="bg-white ad-content mb-2 shadow-sm">
				<div class="ad-specialty">
					<div :class="ad.special ? '' : 'd-none'">
						<i class="it it-star-circle"></i>
						<span>ویژه</span>
					</div>
					<div :class="ad.liftup ? '' : 'd-none'">
						<i class="it it-liftup"></i>
						<span>آسانسور</span>
					</div>
				</div>

				<div v-if="ad.images.length"
					 class="text-center img-wrap"
					 data-toggle="modal"
					 data-target="#ad-images-modal-box">
					<picture class="rounded">
						<source class="rounded"
								type="image/webp"
								:srcset="ad.images[0].webp.xlarge"
								:alt="ad.title"
								:title="ad.title">
						<source class="rounded"
								type="image/jpeg"
								:srcset="ad.images[0].jpg.xlarge"
								:alt="ad.title"
								:title="ad.title">
						<img class="rounded"
							 :src="ad.images[0].jpg.xlarge"
							 :alt="ad.title"
							 :title="ad.title"
							 loading="lazy">
					</picture>
				</div>
				<h2>
					{{ ad.title }}
					<span v-if="ad.ad_type == 'b'">خرید</span>
				</h2>
				<small>{{ ad.location }}</small>

				<div class="ad-store my-3" v-if="ad.store_name != null">
					<div>
						<i class="it it-store-2 vertical-align-middle"></i>
						<span>{{ ad.store_name }}</span>
					</div>
					<div v-if="ad.verified_store != null">
						<span :title="ad.verified_store" class="seller-badge">
							<i class="it it-fingerprint"></i>
							<i class="it it-check"></i>
						</span>
						<span>{{ ad.verified_store }}</span>
					</div>
				</div>

				<div class="ad-price text-primary">
					<template v-if="ad.price_type == 'p'">
						<p class="num-fa d-inline-block font-weight-bolder mb-0">{{ ad.price }}</p>
						<small class="d-inline-block">تومان</small>
					</template>
					<template v-else>
						<p class="deal font-weight-bolder mb-0">{{ ad.price }}</p>
					</template>
				</div>

				<hr>

				<div class="ad-details">
					<div class="row mb-3">
						<div class="col-5">وضعیت</div>
						<div class="col-7">{{ ad.status }}</div>
					</div>
					<div class="row mb-3">
						<div class="col-5">برند</div>
						<div class="col-7">
							{{ ad.brand_fa }}
							<span class="vertical-align-sub">{{ ad.brand_en }}</span>
						</div>
					</div>

					<div class="row mb-3" v-for="cfield in ad.cfields">
						<div class="col-5">{{ cfield.key }}</div>
						<div class="col-7">{{ cfield.value }}</div>
					</div>

					<div class="tagged-details">
						<div>
							<i v-if="ad.guaranty == 1" class="it it-check"></i>
							<i v-else class="it it-cancel"></i>گارانتی
						</div>
						<div>
							<i v-if="ad.genuineness == 'o'" class="it it-check"></i>
							<i v-else class="it it-cancel"></i>اصل
						</div>
					</div>

					<hr>

					<h2>توضیحات</h2>
					<p class="text-justify">{{ ad.description }}</p>
					<template v-if="ad.sell_reason != null">
						<h2>دلیل فروش</h2>
						<p class="text-justify">{{ ad.sell_reason }}</p>
					</template>

					<h6 class="text-center my-4 ad-publisher-website" v-if="ad.link != null">
						<a class="text-primary" :href="ad.link" target="_blank">
							سایت
							{{ ad.ad_type == 'b' ? 'خریدار' : 'فروشنده' }}
						</a>
					</h6>

					<hr class="mb-1">

					<div class="answer-time">
						<i class="it it-time-2"></i>
						زمان پاسخگویی کاربر
						(<span class="num-fa">{{ ad.can_answer_from }} تا {{ ad.can_answer_to }}</span>)
					</div>

					<button class="btn-nude float-right p-0 ad-report" data-toggle="modal" data-target="#report-modal">
						<i class="it it-alert text-danger vertical-align-sub"></i>
						گزارش
					</button>

					<div class="clearfix"></div>

					<hr class="my-1">

					<div class="ad-tags" v-if="ad.tags.length">
						<a v-for="tag in ad.tags" :href="`${ad.breadCrumbs[ad.breadCrumbs.length - 2].slug}?ta=${tag.id}`">{{ tag.name }}</a>
					</div>
				</div>
			</div>

			<div class="bg-white py-2 px-3 mb-3 shadow-sm" v-if="ad.otherAdsSameSeller.ads != undefined">
				<h2 class="text-primary h5 ad-others-head">{{ ad.otherAdsSameSeller.title }}</h2>

				<div class="ad-others">
					<div class="row d-block overflow-auto text-nowrap px-2">
						<a class="each-ad d-inline-block col-5 col-md-3 col-lg-2 px-2"
						   v-for="otherAd in ad.otherAdsSameSeller.ads"
						   :href="`${apiUrl}${otherAd.slug}/${otherAd.id}`">

							<div class="ad-specialty">
								<div :class="otherAd.special ? '' : 'd-none'">
									<i class="it it-star-circle"></i>
									<span>ویژه</span>
								</div>
								<div :class="otherAd.liftup ? '' : 'd-none'">
									<i class="it it-liftup"></i>
									<span>آسانسور</span>
								</div>
							</div>

							<div class="each-ad-image mb-2">

								<img v-if="otherAd.image == null"
									 class="rounded w-100"
									 src="/images/placeholder2.png"
									 alt="بدون تصویر"
									 title="بدون تصویر"
									 loading="lazy">

								<picture v-else class="rounded w-100">
									<source class="rounded w-100"
											type="image/webp"
											:srcset="otherAd.image.webp.xlarge"
											:alt="otherAd.title"
											:title="otherAd.title">
									<source class="rounded w-100"
											type="image/jpeg"
											:srcset="otherAd.image.jpg.xlarge"
											:alt="otherAd.title"
											:title="otherAd.title">
									<img class="rounded w-100"
										 :src="otherAd.image.jpg.xlarge"
										 :alt="otherAd.title"
										 :title="otherAd.title"
										 loading="lazy">
								</picture>

							</div>
							<h3>{{ otherAd.title }}</h3>
							<div class="ad-price">
								<span class="num-fa font-weight-bold">{{ otherAd.price }}</span>
								<template v-if="otherAd.price_type == 'p'">
									<small class="currency">تومان</small>
								</template>
							</div>
							<div class="ad-location">
								<small>
									{{ `${otherAd.created_at}، ${otherAd.location}` }}
								</small>
							</div>
						</a>
					</div>
				</div>
			</div>

			<div class="bg-white py-2 px-3 mb-4 shadow-sm" v-if="ad.relatedAds.ads.length">
				<h2 class="text-primary h5 ad-relateds-head">{{ ad.relatedAds.title }}</h2>

				<div class="ad-relateds">
					<div class="row d-block overflow-auto text-nowrap px-2">

						<a class="each-ad d-inline-block col-5 col-md-3 col-lg-2 px-2"
						   v-for="relatedAd in ad.relatedAds.ads"
						   :href="`${apiUrl}${relatedAd.slug}/${relatedAd.id}`">

							<div class="ad-specialty">
								<div :class="relatedAd.special ? '' : 'd-none'">
									<i class="it it-star-circle"></i>
									<span>ویژه</span>
								</div>
								<div :class="relatedAd.liftup ? '' : 'd-none'">
									<i class="it it-liftup"></i>
									<span>آسانسور</span>
								</div>
							</div>

							<div class="each-ad-image mb-2">

								<img v-if="relatedAd.image == null"
									 class="rounded w-100"
									 src="/images/placeholder2.png"
									 alt="بدون تصویر"
									 title="بدون تصویر"
									 loading="lazy">

								<picture v-else class="rounded w-100">
									<source class="rounded w-100"
											type="image/webp"
											:srcset="relatedAd.image.webp.xlarge"
											:alt="relatedAd.title"
											:title="relatedAd.title">
									<source class="rounded w-100"
											type="image/jpeg"
											:srcset="relatedAd.image.jpg.xlarge"
											:alt="relatedAd.title"
											:title="relatedAd.title">
									<img class="rounded w-100"
										 :src="relatedAd.image.jpg.xlarge"
										 :alt="relatedAd.title"
										 :title="relatedAd.title"
										 loading="lazy">
								</picture>

							</div>
							<h3>{{ relatedAd.title }}</h3>
							<div class="ad-price">
								<span class="num-fa font-weight-bold">{{ relatedAd.price }}</span>
								<template v-if="relatedAd.price_type == 'p'">
									<small class="currency">تومان</small>
								</template>
							</div>
							<div class="ad-location">
								<small>
									{{ `${relatedAd.created_at}، ${relatedAd.state_name}` }}
								</small>
							</div>
						</a>

					</div>
				</div>
			</div>

			<ads-bottom-buttons :can-answer="ad.can_answer"
								:can-answer-from="ad.can_answer_from"
								:can-answer-to="ad.can_answer_to"
								:seller-profile="ad.seller_profile"
								:is-seller="ad.is_seller"
								:ad-id="ad.id"
								:create-ad-url="createAdUrl"></ads-bottom-buttons>
		</div>

		<div class="container px-0 mb-5" v-else>
			<div id="single-ad" class="row mx-0">
				<div class="col-md-7">
					<div class="bg-white ad-content mb-2 shadow-sm">
						<div class="ad-specialty">
							<div :class="ad.special ? '' : 'd-none'">
								<i class="it it-star-circle"></i>
								<span>ویژه</span>
							</div>
							<div :class="ad.liftup ? '' : 'd-none'">
								<i class="it it-liftup"></i>
								<span>آسانسور</span>
							</div>
						</div>

						<h2>
							{{ ad.title }}
							<span v-if="ad.ad_type == 'b'">خرید</span>
						</h2>
						<small>{{ ad.location }}</small>

						<div class="ad-store my-3" v-if="ad.store_name != null">
							<div>
								<i class="it it-store-2 vertical-align-middle"></i>
								<span>{{ ad.store_name }}</span>
							</div>
							<div v-if="ad.verified_store != null">
								<span :title="ad.verified_store" class="seller-badge">
									<i class="it it-fingerprint"></i>
									<i class="it it-check"></i>
								</span>
								<span>{{ ad.verified_store }}</span>
							</div>
						</div>

						<div class="ad-price text-primary">
							<template v-if="ad.price_type == 'p'">
								<p class="num-fa d-inline-block font-weight-bolder mb-0">{{ ad.price }}</p>
								<small class="d-inline-block">تومان</small>
							</template>
							<template v-else>
								<p class="deal font-weight-bolder mb-0">{{ ad.price }}</p>
							</template>
						</div>

						<hr>

						<div class="ad-details">
							<div class="row mb-3">
								<div class="col-5">وضعیت</div>
								<div class="col-7">{{ ad.status }}</div>
							</div>
							<div class="row mb-3">
								<div class="col-5">برند</div>
								<div class="col-7">
									{{ ad.brand_fa }}
									<span class="vertical-align-sub">{{ ad.brand_en }}</span>
								</div>
							</div>

							<div class="row mb-3" v-for="cfield in ad.cfields">
								<div class="col-5">{{ cfield.key }}</div>
								<div class="col-7">{{ cfield.value }}</div>
							</div>

							<div class="tagged-details">
								<div>
									<i v-if="ad.guaranty == 1" class="it it-check"></i>
									<i v-else class="it it-cancel"></i>گارانتی
								</div>
								<div>
									<i v-if="ad.genuineness == 'o'" class="it it-check"></i>
									<i v-else class="it it-cancel"></i>اصل
								</div>
							</div>

							<hr>

							<h2>توضیحات</h2>
							<p class="text-justify">{{ ad.description }}</p>
							<template v-if="ad.sell_reason != null">
								<h2>دلیل فروش</h2>
								<p class="text-justify">{{ ad.sell_reason }}</p>
							</template>

							<h6 class="text-center my-4 ad-publisher-website" v-if="ad.link != null">
								<a class="text-primary" :href="ad.link" target="_blank">
									سایت
									{{ ad.ad_type == 'b' ? 'خریدار' : 'فروشنده' }}
								</a>
							</h6>

							<hr class="mb-1">

							<div class="answer-time">
								<i class="it it-time-2"></i>
								زمان پاسخگویی کاربر
								(<span class="num-fa">{{ ad.can_answer_from }} تا {{ ad.can_answer_to }}</span>)
							</div>

							<button class="btn-nude float-right p-0 ad-report" data-toggle="modal" data-target="#report-modal">
								<i class="it it-alert text-danger vertical-align-sub"></i>
								گزارش
							</button>

							<div class="clearfix"></div>

							<hr class="my-1">

							<div class="ad-tags" v-if="ad.tags.length">
								<a v-for="tag in ad.tags" :href="`${ad.breadCrumbs[ad.breadCrumbs.length - 2].slug}?ta=${tag.id}`">{{ tag.name }}</a>
							</div>
						</div>
					</div>

					<div class="bg-white py-2 px-3 mb-3 shadow-sm" v-if="ad.otherAdsSameSeller.ads != undefined">
						<h2 class="text-primary h5 ad-others-head">{{ ad.otherAdsSameSeller.title }}</h2>

						<div class="ad-others">
							<div class="row d-block overflow-auto text-nowrap px-2">
								<a class="each-ad d-inline-block col-5 col-md-4 col-xl-3 px-2"
								   v-for="otherAd in ad.otherAdsSameSeller.ads"
								   :href="`${apiUrl}${otherAd.slug}/${otherAd.id}`">

									<div class="ad-specialty">
										<div :class="otherAd.special ? '' : 'd-none'">
											<i class="it it-star-circle"></i>
											<span>ویژه</span>
										</div>
										<div :class="otherAd.liftup ? '' : 'd-none'">
											<i class="it it-liftup"></i>
											<span>آسانسور</span>
										</div>
									</div>

									<div class="each-ad-image mb-2">

										<img v-if="otherAd.image == null"
											 class="rounded w-100"
											 src="/images/placeholder2.png"
											 alt="بدون تصویر"
											 title="بدون تصویر"
											 loading="lazy">

										<picture v-else class="rounded w-100">
											<source class="rounded w-100"
													type="image/webp"
													:srcset="otherAd.image.webp.xlarge"
													:alt="otherAd.title"
													:title="otherAd.title">
											<source class="rounded w-100"
													type="image/jpeg"
													:srcset="otherAd.image.jpg.xlarge"
													:alt="otherAd.title"
													:title="otherAd.title">
											<img class="rounded w-100"
												 :src="otherAd.image.jpg.xlarge"
												 :alt="otherAd.title"
												 :title="otherAd.title"
												 loading="lazy">
										</picture>

									</div>
									<h3>{{ otherAd.title }}</h3>
									<div class="ad-price">
										<span class="num-fa font-weight-bold">{{ otherAd.price }}</span>
										<template v-if="otherAd.price_type == 'p'">
											<small class="currency">تومان</small>
										</template>
									</div>
									<div class="ad-location">
										<small>
											{{ `${otherAd.created_at}، ${otherAd.location}` }}
										</small>
									</div>
								</a>
							</div>
						</div>
					</div>

					<div class="bg-white py-2 px-3 mb-4 shadow-sm" v-if="ad.relatedAds.ads.length">
						<h2 class="text-primary h5 ad-relateds-head">{{ ad.relatedAds.title }}</h2>

						<div class="ad-relateds">
							<div class="row d-block overflow-auto text-nowrap px-2">

								<a class="each-ad d-inline-block col-5 col-md-4 col-xl-3 px-2"
								   v-for="relatedAd in ad.relatedAds.ads"
								   :href="`${apiUrl}${relatedAd.slug}/${relatedAd.id}`">

									<div class="ad-specialty">
										<div :class="relatedAd.special ? '' : 'd-none'">
											<i class="it it-star-circle"></i>
											<span>ویژه</span>
										</div>
										<div :class="relatedAd.liftup ? '' : 'd-none'">
											<i class="it it-liftup"></i>
											<span>آسانسور</span>
										</div>
									</div>

									<div class="each-ad-image mb-2">

										<img v-if="relatedAd.image == null"
											 class="rounded w-100"
											 src="/images/placeholder2.png"
											 alt="بدون تصویر"
											 title="بدون تصویر"
											 loading="lazy">

										<picture v-else class="rounded w-100">
											<source class="rounded w-100"
													type="image/webp"
													:srcset="relatedAd.image.webp.xlarge"
													:alt="relatedAd.title"
													:title="relatedAd.title">
											<source class="rounded w-100"
													type="image/jpeg"
													:srcset="relatedAd.image.jpg.xlarge"
													:alt="relatedAd.title"
													:title="relatedAd.title">
											<img class="rounded w-100"
												 :src="relatedAd.image.jpg.xlarge"
												 :alt="relatedAd.title"
												 :title="relatedAd.title"
												 loading="lazy">
										</picture>

									</div>
									<h3>{{ relatedAd.title }}</h3>
									<div class="ad-price">
										<span class="num-fa font-weight-bold">{{ relatedAd.price }}</span>
										<template v-if="relatedAd.price_type == 'p'">
											<small class="currency">تومان</small>
										</template>
									</div>
									<div class="ad-location">
										<small>
											{{ `${relatedAd.created_at}، ${relatedAd.state_name}` }}
										</small>
									</div>
								</a>

							</div>
						</div>
					</div>
				</div>
				<div class="col-md-5 single-ad-left-side">
					<div v-if="ad.images.length"
						 class="text-center img-wrap p-3 bg-white shadow-sm rounded single-ad-image"
						 data-toggle="modal"
						 data-target="#ad-images-modal-box">
						<picture class="rounded w-100">
							<source class="rounded w-100"
									type="image/webp"
									:srcset="ad.images[0].webp.xlarge"
									:alt="ad.title"
									:title="ad.title">
							<source class="rounded w-100"
									type="image/jpeg"
									:srcset="ad.images[0].jpg.xlarge"
									:alt="ad.title"
									:title="ad.title">
							<img class="rounded w-100"
								 :src="ad.images[0].jpg.xlarge"
								 :alt="ad.title"
								 :title="ad.title"
								 loading="lazy">
						</picture>

						<div class="ad-image-thumb">
							<picture class="each-ad-image-thumb rounded h-100" v-for="adImage in ad.images">
								<source class="rounded h-100"
										type="image/webp"
										:srcset="adImage.webp.tiny"
										:alt="ad.title"
										:title="ad.title">
								<source class="rounded h-100"
										type="image/jpeg"
										:srcset="adImage.jpg.tiny"
										:alt="ad.title"
										:title="ad.title">
								<img class="rounded h-100"
									 :src="adImage.jpg.tiny"
									 :alt="ad.title"
									 :title="ad.title"
									 loading="lazy">
							</picture>
						</div>

						<div class="clearfix"></div>

						<hr class="mb-0">
					</div>

					<div v-else class="text-center img-wrap p-3 bg-white shadow-sm rounded single-ad-image">
						<picture class="rounded w-100">
							<img class="rounded w-100"
								 src="/images/placeholder2.png"
								 :alt="ad.title"
								 :title="ad.title"
								 loading="lazy">
						</picture>
						<div class="clearfix"></div>

						<hr class="mb-0">
					</div>

					<div class="bg-white rounded shadow-sm"
						 :class="ad.images.length ? 'px-3 pb-3' : 'p-3'">
						<div v-if="ad.can_answer"
							class="input-group ad-contact-number">
							<a v-if="contactNumber == '09xxxxxxxxx'"
								class="btn btn-primary num-fa p-1"
								@click="getContactInfo">
								<span v-if="gettingContactInfo"
									class="spinner-border spinner-border-sm"
									role="status"
									aria-hidden="true"></span>
								<span v-else>شماره اش رو بده</span>
							</a>
							<a v-else
								class="btn btn-primary num-fa p-1"
								:href="`tel:${contactNumber}`">
								<span>{{ contactNumber }}</span>
								<span class="sr-only">در حال بارگذاری</span>
							</a>
							<div class="input-group-append">
								<i class="it it-phone-3"></i>
							</div>
						</div>
						<div class="text-center font-weight-lighter">
							<p class="mb-0">زمان پاسخگویی تعیین شده توسط کاربر</p>
							<p>
								از ساعت
								<strong class="font-weight-bold num-fa">{{ ad.can_answer_from }}</strong>
								تا
								<strong class="font-weight-bold num-fa">{{ ad.can_answer_to }}</strong>
								می باشد.
							</p>
						</div>
						<a v-if="ad.seller_profile != null"
						   :href="ad.seller_profile"
						   class="text-primary text-center d-block mt-3 font-weight-bold user-profile">پروفایل آگهی دهنده</a>
					</div>
				</div>
			</div>
		</div>


	</div>
</template>

<script>
	import AdsBottomButtons from '../../AdsBottomButtons';
	import {Carousel, Slide} from 'vue-carousel';

	export default {
		props: ['report-route', 'all-ads-route', 'ad', 'create-ad-url'],
		components: {AdsBottomButtons, Carousel, Slide},
		data() {
			return {
				apiUrl: `${this.$root.siteUrl}ads/`,
				showModalCarousel: false,
				reporting: false,
				reportForm: {
					title: null,
					name: null,
					email: null,
					phone: null,
					message: null,
				},
				contactNumber: '09xxxxxxxxx',
				gettingContactInfo: false,
			}
		},
		methods: {
			reportIt() {
				let self = this;
				self.reporting = true;
				axios.post(self.reportRoute, self.reportForm)
					.then(function (response) {
						self.$root.toastr.success(response.data.message);
						$('#report-modal').modal('hide');
						self.reportForm = {
							title: null,
							name: null,
							email: null,
							phone: null,
							message: null,
						};
					})
					.catch(function (error) {
						self.$root.fireError(error);
						if(error.response.data.goto_newtab) {
							let goto = error.response.data.goto_newtab;
							setTimeout(function () {
								window.open(goto,'_blank');
							}, 1700);
						}
					})
					.then(function() {
						self.reporting = false;
					});
			},
			getContactInfo() {
    			if(this.contactNumber == '09xxxxxxxxx' && this.gettingContactInfo == false) {
    				let self = this;
					this.gettingContactInfo = true;
					axios.get('/ads/contact-info/' + this.ad.id, {})
						.then(function (response) {
							self.contactNumber = response.data;
						})
						.catch(function (error) {
							self.$root.fireError(error);
							if(error.response.data.goto) {
								setTimeout(function () {
									location.href = error.response.data.goto;
								}, 2000);
							}
						})
						.then(function () {
							self.gettingContactInfo = false;
						});
				}
			}
		},
		mounted() {
			$('.pre-mounted').removeClass('pre-mounted');

			let self = this;
			setTimeout(function () {
				$('#ad-images-modal-box').on('shown.bs.modal', function (e) {
					self.showModalCarousel = true;
				});
			}, 100);
		}
	}
</script>

<style>
	.report-it {
		width: 100px;
	}
</style>
