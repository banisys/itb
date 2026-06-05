<template>

	<div id="my-ads" class="container">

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
									<slide v-for="(slide, index) in hereImages" :key="index" dir="rtl">
										<picture>
											<source type="image/webp"
													:srcset="slide.webp.xlarge"
													:alt="slide.alt"
													:title="slide.title" style="width: 100%; height: 100%;">
											<source type="image/jpeg"
													:srcset="slide.jpg.xlarge"
													:alt="slide.alt"
													:title="slide.title" style="width: 100%; height: 100%;">
											<img :src="slide.jpg.xlarge" alt="تصویر آگهی"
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

		<!-- Modal to share the ad link -->
		<div class="modal fade"
			 id="share-ad-modal"
			 tabindex="-1"
			 role="dialog"
			 aria-labelledby="share-ad-modal-label"
			 aria-hidden="true">
			<div class="modal-dialog modal-sm modal-dialog-centered" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<i aria-hidden="true" class="it it-close" data-dismiss="modal" aria-label="Close"></i>
						<h5 class="text-primary" id="share-ad-modal-label">
							اشتراک گذاری آگهی
						</h5>
					</div>

					<div class="modal-body pt-1">
						<div class="input-group copy-link">
							<input type="text" class="form-control" :value="share.link" ref="shareLink">
							<div class="input-group-append">
								<button @click="copyShareLink"
										class="btn btn-outline-secondary"
										type="button">کپی
								</button>
							</div>
						</div>
						<a :href="`https://t.me/share/url?url=${share.link}&text=${share.title}&to=`"
						   target="_blank"
						   class="btn btn-primary">
							<i class="it it-telegram"></i>
							تلگرام
						</a>
						<a :href="`https://mail.google.com/mail/?view=cm&to&fs=1&su=${share.title}&tf=1&body=${share.text}&ui=2&tf=1&pli=1&bcc&cc&scc=1&ltmpl=default&ltmplcache=2&emr=1&osid=1`"
						   target="_blank"
						   class="btn btn-danger">
							<i class="fa fa-google"></i>
							جیمیل
						</a>
						<a :href="`https://web.whatsapp.com/send?text=${share.link}`"
						   target="_blank"
						   class="btn btn-success">
							<i class="fa fa-whatsapp"></i>
							واتس اپ
						</a>
					</div>
				</div>
			</div>
		</div>

		<!-- Modal to extend the ad -->
		<div class="modal fade"
			 id="extend-ad-modal"
			 tabindex="-1"
			 role="dialog"
			 aria-labelledby="extend-ad-modal-label"
			 aria-hidden="true">
			<div class="modal-dialog" role="document">
				<div class="modal-content">
					<div class="modal-header p-2">
						<h2 class="h5 m-0">
							تمدید آگهی
						</h2>
					</div>
					<div class="modal-body text-center">
						<span class="mb-2 d-block">آیا از تمدید آگهی برای یک ماه دیگر اطمینان دارید؟</span>
						<div class="my-ad-specialty pb-3 mb-3 border-bottom">
							<div :class="specialForExtension ? '' : 'deactive'"
								 @click="makeItSpecialForExtension">
								<i class="it it-star-circle"></i>
								<span>ویژه</span>
							</div>
							<div :class="liftupForExtension ? '' : 'deactive'"
								 @click="liftItUpForExtension">
								<i class="it it-liftup"></i>
								<span>آسانسور</span>
							</div>
						</div>
						<button v-if="costForExtension > 0"
								class="btn btn-danger btn-extend"
								@click="extendAd(selectedAd)">
							پرداخت (<span class="num-fa">{{ costForExtension }}</span> تومان)
						</button>
						<button v-else @click="extendAd(selectedAd)" class="btn btn-secondary btn-extend">بله</button>
						<button class="btn btn-secondary btn-extend" data-dismiss="modal" aria-label="Close">خیر</button>
					</div>
				</div>
			</div>
		</div>

		<!-- Modal for specialty in small devices -->
		<div class="modal fade"
			 id="specialty-modal"
			 tabindex="-1"
			 role="dialog"
			 aria-labelledby="specialty-modal-label"
			 aria-hidden="true">
			<div class="modal-dialog" role="document">
				<div class="modal-content">
					<div class="modal-header p-2 justify-content-center">
						<h2 class="h5 m-0 text-primary">
							روش پرداخت ویژه | آسانسور
						</h2>
					</div>
					<div class="modal-body text-center" v-if="selectedAd">

						<div class="row">
							<div class="col-md-12 mx-auto">
								<div class="row">
									<div class="col-6">
										<div id="liftup-checkbox" class="itb-checkbox">
											<div>
												<input v-if="selectedAd.liftup"
													   @click.prevent="togglePriceLiftup"
													   id="liftup"
													   type="checkbox"
													   :checked="true">
												<input v-else
													   id="liftup"
													   type="checkbox"
													   :checked="selectedAd.liftup_selected"
													   @click="togglePriceLiftup">
												<label for="liftup" class="font-weight-bold">آسانسور</label>
											</div>
											<div class="itb-checkbox-appended">
												<label class="it it-liftup"></label>
											</div>
										</div>
									</div>
									<div class="col-6">
										<div id="special-checkbox" class="itb-checkbox">
											<div>
												<input v-if="selectedAd.special"
													   @click.prevent="togglePriceSpecial"
													   id="special"
													   type="checkbox"
													   :checked="true">
												<input v-else
													   id="special"
													   type="checkbox"
													   :checked="selectedAd.special_selected"
													   @click="togglePriceSpecial">
												<label for="special" class="font-weight-bold">ویژه</label>
											</div>
											<div class="itb-checkbox-appended">
												<label class="it it-star-circle"></label>
											</div>
										</div>
									</div>
								</div>

								<template v-if="selectedAd && selectedAd.liftup_selected || selectedAd.special_selected">
									<div class="row ad-payment-type">
										<div class="col-12 p-0">
											<div class="row">
												<div class="col-5 p-0 text-right">
													<div class="custom-control custom-radio p-0">
														<input type="radio"
															   id="gateway-pay"
															   name="payment-type"
															   class="custom-control-input"
															   v-model="paymentType"
															   @click="calculatePayableAmount"
															   value="g">
														<label for="gateway-pay" class="custom-control-label">
															پرداخت آنلاین
														</label>
													</div>
												</div>
												<div class="col-7 p-0">
													<div class="custom-control custom-radio p-0">
														<input type="radio"
															   id="wallet-pay"
															   name="payment-type"
															   class="custom-control-input"
															   v-model="paymentType"
															   @click="calculatePayableAmount"
															   value="w">
														<label for="wallet-pay" class="custom-control-label wallet-pay">
															پرداخت با کیف پول
															<div class="not-enough-balance">
																<small :class="needCharge() ? 'text-danger' : 'text-success'"
																	   class="num-fa d-inline-block">
																	{{ `موجودی: ${walletCredit.toLocaleString()} تومان` }}
																</small>
															</div>
														</label>
													</div>
												</div>
											</div>

											<hr class="mb-1">

											<p class="mb-0 payable-price">
												<span>مبلغ قابل پرداخت:</span>
												<span class="num-fa text-primary">{{ (specialtyCost).toLocaleString() }}</span>
												<span class="text-primary">تومان</span>
											</p>
										</div>
									</div>

									<a :href="`${apiUrl}/direct-pay/${selectedAd.id}?special=${selectedAd.special_selected}&liftup=${selectedAd.liftup_selected}`"
									   class="btn btn-primary mt-4 specialty-pay-button">پرداخت</a>
								</template>

							</div>
						</div>

					</div>
				</div>
			</div>
		</div>

		<div class="row">
			<div class="col-md-12 p-0">
				<div class="my-ads-wrap">
					<header>
						<a class="btn btn-danger" :href="newAdRoute">ایجاد آگهی جدید</a>

						<h2 class="h5">آگهی های من</h2>

						<div class="both-sides">
							<div class="right-side d-none d-md-block">
								<h3 class="small">
									<i class="it it-filter"></i>
									فیلتر بر اساس
								</h3>

								<button @click="filterStatusConfirm('p')"
										:class="ajax.status_confirms.includes('p') ? 'active' : ''"
										class="btn btn-outline-secondary btn-sm btn-outline-dark-hover mt-1">در دست
									بررسی
								</button>
								<button @click="filterStatusConfirm('r')"
										class="btn btn-outline-secondary btn-sm btn-outline-danger-hover mt-1"
										:class="ajax.status_confirms.includes('r') ? 'active' : ''">رد شده
								</button>
								<button @click="filterStatusConfirm('c')"
										class="btn btn-outline-secondary btn-sm btn-outline-success-hover mt-1"
										:class="ajax.status_confirms.includes('c') ? 'active' : ''">تائید شده
								</button>

								<div class="clearfix d-xl-none"></div>

								<button @click="filterStatus('p')"
										:class="ajax.statuses.includes('p') ? 'active' : ''"
										class="btn btn-outline-secondary btn-sm btn-outline-info-hover mt-1">منتشر شده
								</button>
								<button @click="filterStatus('e')"
										:class="ajax.statuses.includes('e') ? 'active' : ''"
										class="btn btn-outline-secondary btn-sm btn-outline-primary-hover mt-1">منقضی شده
								</button>
								<button @click="filterStatus('r')"
										:class="ajax.statuses.includes('r') ? 'active' : ''"
										class="btn btn-outline-secondary btn-sm btn-outline-warning-hover mt-1">حذف شده
								</button>
							</div>
							<div class="left-side d-none d-md-block">
								<h3 class="small">
									<i class="it it-sort"></i>
									مرتب سازی
								</h3>
								<button @click="sort('desc')"
										:class="ajax.order_type === 'desc' ? 'active' : ''"
										class="btn btn-outline-secondary btn-sm mt-1">جدیدترین
								</button>
								<button @click="sort('asc')"
										:class="ajax.order_type === 'asc' ? 'active' : ''"
										class="btn btn-outline-secondary btn-sm mt-1">قدیمی ترین
								</button>
							</div>

							<div class="right-side mini d-block d-md-none">
								<div class="itb-list-wrap">
									<div @click="filterShown = !filterShown">
										<div>
											<i class="it it-filter"></i>
										</div>
										<div>فیلتر بر اساس</div>
									</div>
									<ul class="itb-list" v-if="filterShown">
										<li>
											<button @click="filterStatusConfirm('p')"
													:class="ajax.status_confirms.includes('p') ? 'active' : ''"
													class="btn btn-outline-secondary btn-sm btn-outline-dark-hover">در
												دست بررسی
											</button>
										</li>
										<li>
											<button @click="filterStatusConfirm('r')"
													class="btn btn-outline-secondary btn-sm btn-outline-danger-hover"
													:class="ajax.status_confirms.includes('r') ? 'active' : ''">رد شده
											</button>
										</li>
										<li>
											<button @click="filterStatusConfirm('c')"
													class="btn btn-outline-secondary btn-sm btn-outline-success-hover"
													:class="ajax.status_confirms.includes('c') ? 'active' : ''">تائید
												شده
											</button>
										</li>
										<li>
											<button @click="filterStatus('p')"
													:class="ajax.statuses.includes('p') ? 'active' : ''"
													class="btn btn-outline-secondary btn-sm btn-outline-info-hover">
												منتشر شده
											</button>
										</li>
										<li>
											<button @click="filterStatus('e')"
													:class="ajax.statuses.includes('e') ? 'active' : ''"
													class="btn btn-outline-secondary btn-sm btn-outline-primary-hover">
												منقضی شده
											</button>
										</li>
										<li>
											<button @click="filterStatus('r')"
													:class="ajax.statuses.includes('r') ? 'active' : ''"
													class="btn btn-outline-secondary btn-sm btn-outline-warning-hover">
												حذف شده
											</button>
										</li>
									</ul>
								</div>
							</div>
							<div class="left-side mini d-block d-md-none">
								<div class="itb-list-wrap">
									<div @click="sortShown = !sortShown">
										<div>
											<i class="it it-sort"></i>
										</div>
										<div>مرتب سازی</div>
									</div>
									<ul class="itb-list" v-if="sortShown">
										<li>
											<button @click="sort('desc')"
													:class="ajax.order_type == 'desc' ? 'active' : ''"
													class="btn btn-outline-secondary btn-sm">جدیدترین
											</button>
										</li>
										<li>
											<button @click="sort('asc')"
													:class="ajax.order_type == 'asc' ? 'active' : ''"
													class="btn btn-outline-secondary btn-sm">قدیمی ترین
											</button>
										</li>
									</ul>
								</div>
							</div>

							<div class="clearfix"></div>
						</div>
					</header>
					<div class="my-ads-body">
						<div class="my-ad-rows">
							<template v-if="hereAds.length">
								<template v-if="['md', 'sm', 'tm', 'im'].includes($root.device())">
									<div v-for="(ad, index) in hereAds" class="my-each-tiny-ad">

										<div class="num-fa my-ad-number">{{ index + 1 }}</div>
										<div>
											<div class="my-ad-actions">
												<button class="btn-nude it it-trash-bin"
														@click="removeAd(ad)"
														:disabled="ad.status == 'r'"
														:class="ad.status == 'r' ? 'disabled' : ''"></button>
												<a :href="ad.status == 'r' ? false : `${apiUrl}/${ad.parent_id != null ? ad.parent_id : ad.id}/edit`"
												   :disabled="ad.status == 'r'"
												   :class="ad.status == 'r' ? 'disabled' : ''"
												   class="btn-nude it it-pencil"></a>
												<button @click="shareAd(ad)"
														:disabled="ad.status == 'r'"
														:class="ad.status == 'r' ? 'disabled' : ''"
														class="btn-nude it it-share"
														data-toggle="modal"
														data-target="#share-ad-modal"></button>
												<button class="btn-nude it it-extend"
														:class="ad.can_extend === false || ad.status == 'r' ? 'disabled' : ''"
														:disabled="ad.can_extend === false || ad.status == 'r'"
														data-toggle="modal"
														data-target="#extend-ad-modal"
														@click="selectedAd = ad"></button>
											</div>

											<div class="my-ad-image-ribbon" :class="ad.images.length ? '' : 'my-ad-image-ribbon-placeholder'">
												<template v-if="ad.images.length">
													<ad-images class="d-none d-sm-block"
															   :images="ad.images"
															   :title="ad.title"
															   @imageSelected="hereImages = ad.images;"
															   width="180"
															   height="180"></ad-images>
													<ad-images class="d-block d-sm-none"
															   :images="ad.images"
															   :title="ad.title"
															   @imageSelected="hereImages = ad.images;"
															   width="130"
															   height="130"></ad-images>
												</template>
												<template v-else>
													<img class="d-none d-sm-block ad-list-placeholder"
														 width="180"
														 height="180"
														 src="@/images/placeholder2.png"
														 alt="بدون تصویر">
													<img class="d-block d-sm-none ad-list-placeholder"
														 width="130"
														 height="130"
														 src="@/images/placeholder2.png"
														 alt="بدون تصویر">
												</template>
												<div class="my-ad-statuses" :class="ad.images.length ? '' : 'ad-list-placeholder-status'">
													<div class="my-ad-status">{{ ad.status_title }}</div>
													<div v-if="ad.status_confirm == 'r'"
														 @click="showErrorMessage(ad.comment)"
														 class="my-ad-status has-message">
														{{ ad.status_confirm_title }}
													</div>
													<div v-else class="my-ad-status">
														{{ ad.status_confirm_title }}
													</div>
												</div>
											</div>

										</div>
										<div class="ml-1 ml-md-3">
											<div class="my-ad-specialty"
												:data-toggle="ad.status == 'r' ? false : 'modal'"
												data-target="#specialty-modal"
												@click="selectedAd = ad">
												<div :class="(ad.special || ad.special_selected) && ad.status != 'r' ? '' : 'deactive'">
													<i class="it it-star-circle"></i>
												</div>
												<div :class="(ad.liftup || ad.liftup_selected) && ad.status != 'r' ? '' : 'deactive'">
													<i class="it it-liftup"></i>
												</div>
											</div>

											<h3>
												<a :href="getAdUrl(ad)">{{ ad.title }}</a>
											</h3>
											<div class="my-ad-data-bottom">
												<div class="price">
													<span class="num-fa">{{ ad.price }}</span>
													<small v-if="ad.price_type === 'p'">تومان</small>
												</div>
												<p class="num-fa m-0">{{ ad.location }}</p>
											</div>
										</div>

									</div>
								</template>
								<template v-else>
									<div v-for="(ad, index) in hereAds" class="my-each-ad">

										<div class="num-fa">{{ index + 1 }}</div>

										<div>
											<ad-images v-if="ad.images.length"
													   :images="ad.images"
													   :title="ad.title"
													   @imageSelected="hereImages = ad.images;"
													   width="180"
													   height="180"></ad-images>
											<img v-else
												 width="180"
												 height="180"
												 src="@/images/placeholder2.png"
												 alt="بدون تصویر">
										</div>

										<div class="ml-3">
											<h3>
												<a :href="getAdUrl(ad)">{{ ad.title }}</a>
											</h3>
											<div class="my-ad-data-bottom">
												<div class="price">
													<span class="num-fa">{{ ad.price }}</span>
													<small v-if="ad.price_type == 'p'">تومان</small>
												</div>
												<p class="num-fa">{{ ad.location }}</p>
											</div>
										</div>

										<div>
											<div class="my-ad-actions">
												<button class="btn-nude it it-trash-bin"
														@click="removeAd(ad)"
														:disabled="ad.status == 'r'"
														:class="ad.status == 'r' ? 'disabled' : ''"></button>
												<a :href="ad.status == 'r' ? false : `${apiUrl}/${ad.parent_id != null ? ad.parent_id : ad.id}/edit`"
												   :disabled="ad.status == 'r'"
												   :class="ad.status == 'r' ? 'disabled' : ''"
												   class="btn-nude it it-pencil"></a>
												<button @click="shareAd(ad)"
														:disabled="ad.status == 'r'"
														:class="ad.status == 'r' ? 'disabled' : ''"
														class="btn-nude it it-share"
														data-toggle="modal"
														data-target="#share-ad-modal"></button>
												<button class="btn-nude it it-extend"
														:class="ad.can_extend === false || ad.status == 'r' ? 'disabled' : ''"
														:disabled="ad.can_extend === false || ad.status == 'r'"
														data-toggle="modal"
														data-target="#extend-ad-modal"
														@click="selectedAd = ad"></button>
											</div>
											<div class="my-ad-status">
												<label v-if="ad.status == 'p'"
													   class="badge badge-outline-info">{{ ad.status_title }}</label>
												<label v-else-if="ad.status == 'e'"
													   class="badge badge-outline-primary">{{ ad.status_title }}</label>
												<label v-else-if="ad.status == 'r'"
													   class="badge badge-outline-warning">{{ ad.status_title }}</label>

												<label v-if="ad.status_confirm == 'p' && ad.status != 'r'"
													   class="badge badge-outline-dark">{{
														ad.status_confirm_title
													}}</label>
												<label v-else-if="ad.status_confirm == 'c'"
													   class="badge badge-outline-success">{{
														ad.status_confirm_title
													}}</label>
												<template v-else-if="ad.status_confirm == 'r'">
													<template v-if="['md', 'sm', 'tm', 'im'].includes($root.device())">
														<label class="badge badge-outline-danger has-message"
															   @click="showErrorMessage(ad.comment)">
															{{ ad.status_confirm_title }}
														</label>
													</template>
													<template v-else>
														<label class="badge badge-outline-danger has-message">
															{{ ad.status_confirm_title }}
														</label>

														<div class="reject-message">
															<i class="it it-alert"></i>
															{{ ad.comment }}
														</div>
													</template>

												</template>
											</div>
										</div>

										<div>
											<div class="my-ad-specialty">
												<div :class="(ad.special || ad.special_selected) && ad.status != 'r' ? '' : 'deactive'"
													 @click="ad.status == 'r' ? false : makeItSpecial(ad)">
													<i class="it it-star-circle"></i>
													<span>{{ ad.special_title }}</span>
												</div>
												<div :class="(ad.liftup || ad.liftup_selected) && ad.status != 'r' ? '' : 'deactive'"
													 @click="ad.status == 'r' ? false : liftItUp(ad)">
													<i class="it it-liftup"></i>
													<span>{{ ad.liftup_title }}</span>
												</div>
											</div>

											<div :class="'pay-for-specialty-' + ad.id">
												<a :href="`${apiUrl}/direct-pay/${ad.id}?special=${ad.special_selected}&liftup=${ad.liftup_selected}`"
												   class="btn btn-danger num-fa"
												   style="display: none">پرداخت ({{ ad.cost_to_pay }} تومان)</a>
											</div>

											<div class="my-ad-date">
												<div class="my-ad-from-date">
													<small>تاریخ شروع</small>
													<small class="ltr num-fa">{{ ad.start_date }}</small>
												</div>
												<div class="my-ad-to-date">
													<small>تاریخ پایان</small>
													<small class="ltr num-fa">{{ ad.end_date }}</small>
												</div>
											</div>
										</div>

									</div>
								</template>
							</template>
							<template v-else>
								<p class="w-100 alert alert-warning text-center p-4">بدون آگهی!</p>
							</template>
						</div>
					</div>
				</div>

				<div id="show-more-ads">
					<div
						:class="hereAds.length >= 30 && ajax.last_page >= ajax.next_page && !loadingMore ? '' : 'd-none'">
						<button class="btn btn-primary" @click="showMoreAds">بقیه آگهی ها رو نمایش بده</button>
					</div>

					<div class="itb-loader" :style="loadingMore ? '' : 'visibility: hidden'">
						<div></div>
					</div>
				</div>

			</div>
		</div>

		<ads-bottom-buttons v-if="['tm', 'im'].includes($root.device())"
							:create-ad-url="createAdUrl"
							:except="['contact']"></ads-bottom-buttons>

	</div>
</template>

<script>

import AdsBottomButtons from '../../AdsBottomButtons';
import AdImages from "../../AdImages";

export default {
	props: [
		'ads', 'user-type', 'cost-special',
		'cost-liftup', 'wallet-credit', 'new-ad-route'
	],
	components: {AdImages,AdsBottomButtons},
	data() {
		return {
			apiUrl: `${this.$root.siteUrl}${this.userType}/ads`,
			hereAds: [],
			hereImages: [],
			showModalCarousel: false,
			loadingMore: false,
			sortShown: false,
			filterShown: false,
			// For Extension
			selectedAd: null,
			specialForExtension: 0,
			liftupForExtension: 0,
			costForExtension: 0,

			specialtyCost: 0,
			paymentType: 'g',

			ajax: {
				statuses: [],
				status_confirms: [],
				order_type: 'desc',
				next_page: 2,
				last_page: -1,
			},
			share: {
				link: '',
				title: '',
				text: '',
			}
		}
	},
	methods: {
		needCharge() {
			let adsCost = 0;
			if(this.selectedAd.special_selected == 1) {
				adsCost = parseInt(this.costSpecial);
			}
			let adsCostLiftup = 0;
			if(this.selectedAd.liftup_selected == 1) {
				adsCostLiftup = parseInt(this.costLiftup);
			}

			let totalCost = adsCost + adsCostLiftup;
			return this.walletCredit < totalCost;
		},
		copyShareLink() {
			// copy
			this.$refs.shareLink.select();
			document.execCommand("copy");

			// deselect
			let temp = this.$refs.shareLink.value;
			this.$refs.shareLink.value = '';
			this.$refs.shareLink.value = temp;

			// toast
			this.$root.toastr.options.positionClass = 'toast-top-center';
			this.$root.toastr.info('از نشانی آگهی کپی گرفته شد.');
		},
		shareAd(ad) {
			this.share = {
				link: `${this.$root.siteUrl}ads/${ad.slug}/${ad.parent_id != null ? ad.parent_id : ad.id}`,
				title: ad.title,
				text: ad.description ?? ad.sell_reason ?? ' - ',
			};
		},
		filterStatusConfirm(status_confirm) {
			let self = this;
			if (this.ajax.status_confirms.includes(status_confirm)) {
				let index = this.ajax.status_confirms.indexOf(status_confirm);
				this.ajax.status_confirms.splice(index, 1);
			} else {
				this.ajax.status_confirms.push(status_confirm);
			}

			let statuses = this.ajax.statuses.join('|');
			let status_confirms = this.ajax.status_confirms.join('|');
			let order_type = this.ajax.order_type;
			let requestTo = `${this.apiUrl}?status_confirm=${status_confirms}&status=${statuses}&order_type=${order_type}`;

			axios.get(requestTo, {})
				.then(function (response) {
					self.hereAds = response.data.ads;
					self.ajax.next_page = 2;
					self.ajax.last_page = response.data.last_page;
				})
				.catch(function (error) {
					self.$root.fireError(error);
				});
		},
		filterStatus(status) {
			let self = this;
			if (this.ajax.statuses.includes(status)) {
				let index = this.ajax.statuses.indexOf(status);
				this.ajax.statuses.splice(index, 1);
			} else {
				this.ajax.statuses.push(status);
			}

			let status_confirms = this.ajax.status_confirms.join('|');
			let statuses = this.ajax.statuses.join('|');
			let order_type = this.ajax.order_type;
			let requestTo = `${this.apiUrl}?status_confirm=${status_confirms}&status=${statuses}&order_type=${order_type}`;

			axios.get(requestTo, {})
				.then(function (response) {
					self.hereAds = response.data.ads;
					self.ajax.next_page = 2;
					self.ajax.last_page = response.data.last_page;
				})
				.catch(function (error) {
					self.$root.fireError(error);
				});
		},
		sort(order_type) {
			this.sortShown = false;

			let self = this;
			this.ajax.order_type = order_type;

			let status_confirms = this.ajax.status_confirms.join('|');
			let statuses = this.ajax.statuses.join('|');
			let requestTo = `${this.apiUrl}?status_confirm=${status_confirms}&status=${statuses}&order_type=${order_type}`;

			axios.get(requestTo, {})
				.then(function (response) {
					self.hereAds = response.data.ads;
					self.ajax.next_page = 2;
					self.ajax.last_page = response.data.last_page;
				})
				.catch(function (error) {
					self.$root.fireError(error);
				});
		},
		showErrorMessage(message) {
			this.$root.toastr.options = {
				preventDuplicates: true,
				positionClass: 'toast-top-center',
			};
			this.$root.toastr.error(message);
		},
		makeItSpecial(ad) {
			if (ad.special != 1) {
				if (ad.special_selected) {
					ad.special_selected = 0;
					ad.cost_to_pay -= this.costSpecial;
					if (ad.liftup_selected != 1) {
						$('.pay-for-specialty-' + ad.id + '> a').slideUp();
					}
				} else {
					ad.special_selected = 1;
					$('.pay-for-specialty-' + ad.id + '> a').slideDown();
					ad.cost_to_pay += this.costSpecial;
				}
			}
		},
		liftItUp(ad) {
			if (ad.liftup != 1) {
				if (ad.liftup_selected) {
					ad.liftup_selected = 0;
					ad.cost_to_pay -= this.costLiftup;
					if (ad.special_selected != 1) {
						$('.pay-for-specialty-' + ad.id + '> a').slideUp();
					}
				} else {
					ad.liftup_selected = 1;
					$('.pay-for-specialty-' + ad.id + '> a').slideDown();
					ad.cost_to_pay += this.costLiftup;
				}
			}
		},
		makeItSpecialForExtension() {
			if (this.specialForExtension) {
				this.specialForExtension = 0;
				this.costForExtension -= this.costSpecial;
			} else {
				this.specialForExtension = 1;
				this.costForExtension += this.costSpecial;
			}
		},
		liftItUpForExtension() {
			if (this.liftupForExtension) {
				this.liftupForExtension = 0;
				this.costForExtension -= this.costLiftup;
			} else {
				this.liftupForExtension = 1;
				this.costForExtension += this.costLiftup;
			}
		},
		removeAd(ad) {
			let self = this;

			self.$swal({
				type: "question",
				title: 'حذف آگهی',
				text: 'آیا از حذف آگهی اطمینان دارید؟',
				showCancelButton: true,
				cancelButtonText: 'خیر',
				confirmButtonColor: '#e3342f',
				confirmButtonText: 'بله',
				customClass: 'itb-swal',
			}).then((result) => {
				if (result.value) {
					let requestTo = `${self.apiUrl}/${ad.parent_id != null ? ad.parent_id : ad.id }`;
					axios.post(requestTo, {_method: 'DELETE'})
						.then(function (response) {
							self.$root.toastr.success(response.data.message);
							let status_confirms = self.ajax.status_confirms.join('|');
							let statuses = self.ajax.statuses.join('|');
							let order_type = self.ajax.order_type;
							let next_page = self.ajax.next_page;
							let requestTo = `${self.apiUrl}?status_confirm=${status_confirms}&status=${statuses}&order_type=${order_type}&page=${next_page}`;

							axios.get(requestTo, {})
								.then(function (response) {
									self.hereAds = response.data.ads;
									self.ajax.next_page = 2;
									self.ajax.last_page = response.data.last_page;
								})
								.catch(function (error) {
									self.$root.fireError(error);
								});
						})
						.catch(function (error) {
							self.$root.fireError(error);
						});
				}
			});
		},
		extendAd(ad) {
			self = this;
			let requestTo = `${self.apiUrl}/extend-ad/${ad.parent_id != null ? ad.parent_id : ad.id}`;
			axios.patch(requestTo, {liftup: this.liftupForExtension, special: this.specialForExtension})
				.then(function (response) {
					$('#extend-ad-modal').modal('hide');
					ad.can_extend = false;
					self.$root.toastr.success(response.data.message);
					if(response.data.goto) {
						location.href = response.data.goto;
					}
				})
				.catch(function (error) {
					self.$root.fireError(error);
				});
		},
		/*setSold(ad) {
		  let id = ad.id;
		  // let sold = ad.sold == 's' ? 'set-unsold' : 'set-sold';
		  let sold = 'set-sold';
		  self = this;
		  let requestTo = `${this.apiUrl}/${this.userType}/ads/${sold}/${id}`;
		  axios.patch(requestTo, {}).then(function (response) {
					ad.sold = 's';
				  })
				  .catch(function (error) {
					if(error.response) {
						  self.$root.toastr.error(error.response.statusText);
					  }
				  });
			  },*/
		inViewport(el) {
			if (typeof jQuery === "function" && el instanceof jQuery) el = el[0];
			let rect = el.getBoundingClientRect();
			return (
				rect.top >= 0 &&
				rect.left >= 0 &&
				rect.bottom <= (window.innerHeight || document.documentElement.clientHeight) &&
				rect.right <= (window.innerWidth || document.documentElement.clientWidth)
			);
		},
		showMoreAds() {
			let self = this;
			if (self.ajax.last_page === -1 || (self.ajax.last_page >= self.ajax.next_page)) {
				if (self.inViewport($('.itb-loader'))) {
					let statuses = self.ajax.statuses.join('|');
					let status_confirms = self.ajax.status_confirms.join('|');
					let order_type = self.ajax.order_type;
					let next_page = self.ajax.next_page;
					let requestTo = `${self.apiUrl}?status_confirm=${status_confirms}&status=${statuses}&order_type=${order_type}&page=${next_page}`;

					if (self.loadingMore === false) {
						self.loadingMore = true;
						axios.get(requestTo, {})
							.then(function (response) {
								self.ajax.last_page = response.data.last_page;
								self.ajax.next_page++;

								response.data.ads.forEach(function (ad) {
									self.hereAds.push(ad);
								});

								self.loadingMore = false;
							})
							.catch(function (error) {
								self.$root.fireError(error);
							});
					}
				}
			}
		},
		togglePriceLiftup() {
			if(this.selectedAd.liftup) {
				this.showErrorMessage('این آگهی از قبل آسانسور شده است!');
			} else {
				if(this.selectedAd.liftup_selected) {
					this.selectedAd.liftup_selected = 0;
				} else {
					this.selectedAd.liftup_selected = 1;
				}
			}

			this.calculatePayableAmount();
		},
		togglePriceSpecial() {
			if(this.selectedAd.special) {
				this.showErrorMessage('این آگهی از قبل ویژه شده است!');
			} else {
				if(this.selectedAd.special_selected) {
					this.selectedAd.special_selected = 0;
				} else {
					this.selectedAd.special_selected = 1;
				}

				this.calculatePayableAmount();
			}
		},
		calculatePayableAmount() {
			let self = this;
			setTimeout(function() {
				self.specialtyCost = 0;
				if(self.selectedAd.special_selected) {
					self.specialtyCost = self.costSpecial;
				}
				if(self.selectedAd.liftup_selected) {
					self.specialtyCost += self.costLiftup;
				}

				if(self.paymentType == 'w') {
					self.specialtyCost -= parseInt(self.walletCredit);
					if(self.specialtyCost < 0) {
						self.specialtyCost = 0;
					}
				}
			}, 170);
		},
		getAdUrl(ad) {
			if(['p', 'e', 'g'].includes(ad.status) && ['c'].includes(ad.status_confirm)) {
				return `${this.$root.siteUrl}ads/${ad.slug}/${ad.parent_id != null ? ad.parent_id : ad.id}`;
			}

			return false;
		},
	},
	mounted() {
		$('.pre-mounted').removeClass('pre-mounted');

		let self = this;
		window.onscroll = () => {
			if (self.hereAds.length < 30) {
				if (self.ajax.last_page === -1 || (self.ajax.last_page >= self.ajax.next_page)) {
					if (this.inViewport($('.itb-loader'))) {
						let statuses = this.ajax.statuses.join('|');
						let status_confirms = this.ajax.status_confirms.join('|');
						let order_type = this.ajax.order_type;
						let next_page = this.ajax.next_page;
						let requestTo = `${this.apiUrl}?status_confirm=${status_confirms}&status=${statuses}&order_type=${order_type}&page=${next_page}`;

						if (self.loadingMore === false) {
							self.loadingMore = true;
							axios.get(requestTo, {})
								.then(function (response) {
									self.ajax.last_page = response.data.last_page;
									self.ajax.next_page++;

									response.data.ads.forEach(function (ad) {
										self.hereAds.push(ad);
									});

									self.loadingMore = false;
								})
								.catch(function (error) {
									self.$root.fireError(error);
								});
						}
					}
				}
			}
		};
		setTimeout(function () {
			$('#ad-images-modal-box').on('shown.bs.modal', function (e) {
				self.showModalCarousel = true;
			});
		}, 100);

		$(document).mouseup(function(e) {
			let container = $('.right-side.mini, .left-side.mini');
			if(!container.is(e.target) && container.has(e.target).length == 0) {
				self.filterShown = self.sortShown = false;
			}
		});

		this.hereAds = this.ads;
	}
}
</script>

<style>
	.itb-list-wrap {
		position: absolute;
		background: #fff;
		width: 100%;
	}

	.itb-list-wrap > div {
		line-height: 2.4;
		border: 1px solid #ced4da;
		border-top-right-radius: 5px;
		border-top-left-radius: 5px;
		cursor: pointer;
	}

	.itb-list-wrap > div > div:first-of-type {
		display: inline-block;
		padding-right: 10px;
		padding-left: 10px;
		border-left: 1px solid #ced4da;
	}

	.itb-list-wrap > div > div:last-of-type {
		display: inline-block;
	}

	.itb-list {
		list-style-type: none;
		padding: 0;
		margin: 0;
		text-align: center;
		border: 1px solid #ced4da;
		border-top: 0;
		border-bottom-right-radius: 5px;
		border-bottom-left-radius: 5px;
	}

	.itb-list > li {
		cursor: pointer;
		border-bottom: 1px solid #eee;
		font-weight: 500;
		font-size: 16px;
	}

	.left-side.mini .itb-list > li {
		border-bottom: none;
	}

	.left-side.mini .itb-list > li > button {
		border-radius: 0;
	}

	.itb-list > li:hover {
		background-color: #f9f9f9;
	}

	.itb-list > li:last-of-type {
		border-bottom-right-radius: 5px;
		border-bottom-left-radius: 5px;
	}

	.itb-list > li.active {
		color: #f00;
	}

	.itb-list > li > i {
		vertical-align: middle;
		font-size: 20px;
		margin-left: 4px;
	}

	.itb-list > li > button {
		border: none;
		width: 100%;
		padding: 8px;
	}

	.itb-list-breadcrumb .each-category-bread i {
		font-size: 10px;
		color: #aaa;
		margin-right: 3px;
	}

	.itb-list .brand-name-en {
		font-size: 10px;
		color: #ccc;
		vertical-align: sub;
		margin-right: 4px;
	}
</style>
