<template>
    <div class="sticky-new row bg-white d-md-none" id="bottom-buttons">

		<!-- Modal for search -->
		<div class="modal fade"
			 id="ad-search-modal-box"
			 tabindex="-1"
			 role="dialog"
			 aria-labelledby="ad-search-modal-box-label"
			 aria-hidden="true">
			<div class="modal-dialog modal-dialog-centered" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<button type="button" class="close p-0" data-dismiss="modal" aria-label="Close">
							<span aria-hidden="true">&times;</span>
						</button>
						<span class="text-center mx-auto">جستجو</span>
					</div>

					<div class="modal-body px-0">
						
						<div class="search-input input-group">
							<input type="text"
								   class="form-control"
								   placeholder="عنوان آگهی را وارد نمائید..."
								   v-model="searchString"
								   @input="findAds"
								   @paste="findAds">
							<div class="input-group-append">
								<button class="btn" type="button" @click="searchAll">
									<i class="it it-search"></i>
								</button>
							</div>
						</div>
					</div>
					
					<ul class="list-unstyled search-result" v-if="searchResult.length">
						<li v-for="item in searchResult">
							<a :href="item.url">
								{{ item.title }}
								<span class="in-category">در دسته بندی {{ item.in_category }}</span>
							</a>
						</li>
					</ul>
					
					<p class="rtl" v-else>{{ notFound }}</p>
					
				</div>
			</div>
		</div>
		
		<a class="col p-2 d-inline-block text-center"
		   :class="adSearchModalBoxShown ? 'active' : ''"
		   v-if="search"
		   data-target="#ad-search-modal-box"
		   data-toggle="modal">
			<i class="it it-search d-block"></i>
			<span class="d-block">جستجو</span>
		</a>
		
		<!-- Modal for contact -->
		<div class="modal fade"
			 id="ad-contact-modal-box"
			 tabindex="-1"
			 role="dialog"
			 aria-labelledby="ad-contact-modal-box-label"
			 aria-hidden="true">
			<div class="modal-dialog itb-modal-dialog-bottom m-4" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<button type="button" class="close p-0" data-dismiss="modal" aria-label="Close">
							<span aria-hidden="true">&times;</span>
						</button>
						<span class="text-center mx-auto">تماس با آگهی دهنده</span>
					</div>

					<div class="modal-body px-3 pt-4 text-center">
						<div v-if="canAnswer"
							class="input-group ad-contact-number">
							<a class="btn btn-primary num-fa" :href="`tel:${contactNumber}`">
								<span v-if="gettingContactInfo"
									  class="spinner-border spinner-border-sm"
									  role="status"
									  aria-hidden="true"></span>
								<span v-else>{{ contactNumber }}</span>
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
								<strong class="font-weight-bold num-fa">{{ canAnswerFrom }}</strong>
								تا
								<strong class="font-weight-bold num-fa">{{ canAnswerTo }}</strong>
								می باشد.
							</p>
						</div>
						<a v-if="sellerProfile != null"
						   :href="sellerProfile"
						   class="text-primary text-center d-block mt-3 user-profile">پروفایل آگهی دهنده</a>
					</div>
					
				</div>
			</div>
		</div>
		
		<a class="col p-2 d-inline-block text-center"
		   :class="adContactModalBoxShown ? 'active' : ''"
		   v-if="contact" 
		   data-target="#ad-contact-modal-box"
		   data-toggle="modal"
		   @click="getContactInfo">
			<i class="it it-phone-3 d-block"></i>
			<span class="d-block">تماس</span>
		</a>

		<a class="col p-2 d-inline-block text-center"
		   v-if="profile"
		   :href="$root.siteUrl + (isSeller ? 'seller' : 'user')">
			<i class="it it-user-login d-block"></i>
			<span class="d-block">پیشخوان</span>
		</a>

		<a class="col p-2 d-inline-block text-center"
		   v-if="submitAd"
		   :href="createAdUrl">
			<i class="it it-horn d-block"></i>
			<span class="d-block">ثبت آگهی</span>
		</a>
	</div>
</template>

<script>
    export default {
    	props: [
    		'except', 'all-ads-route', 'seller-profile',
    		'ad-id', 'is-seller', 'create-ad-url',
    		'can-answer', 'can-answer-from', 'can-answer-to',
    	],
        name: "AdsBottomButtons",
        data() {
            return {
            	search: true,
				contact: true,
				profile: true,
				submitAd: true,
				searchString: '',
				searchResult: [],
				idle: true,
				notFound: '',
				contactNumber: null,
				gettingContactInfo: false,
				adSearchModalBoxShown: false,
				adContactModalBoxShown: false,
			};
        },
		methods: {
    		findAds() {
				let self = this;
				let title = self.searchString.replace(/(^\s+|\s+$)/g, '');
				if(title == '') {
					this.searchResult = [];
				} else {
					if(self.idle) {
						self.idle = false;
						setTimeout(function () {
							title = self.searchString.replace(/(^\s+|\s+$)/g, '');
							axios.get('/ads/search?ti=' + title, {})
								.then(function (response) {
									self.searchResult = response.data;
									if(response.data.length == 0) {
										self.notFound = 'موردی یافت نشد!';
									}
								})
								.catch(function (error) {
									self.$root.fireError(error);
								})
								.then(function () {
									self.idle = true;
								});
						}, 1000);
					}
				}
			},
			searchAll() {
    			location.href = '/ads?ti=' + this.searchString;
			},
			getContactInfo() {
    			if(this.contactNumber == null && this.gettingContactInfo == false) {
    				let self = this;
					this.gettingContactInfo = true;
					axios.get('/ads/contact-info/' + this.adId, {})
						.then(function (response) {
							self.contactNumber = response.data;
						})
						.catch(function (error) {
							self.$root.fireError(error);
						})
						.then(function () {
							self.gettingContactInfo = false;
						});
				}
			}
		},
		mounted() {
    		if(this.except !== undefined) {
    			this.search = !this.except.includes('search');
    			this.contact = !this.except.includes('contact');
    			this.profile = !this.except.includes('profile');
    			this.submitAd = !this.except.includes('submitAd');
			}
    		
    		let self = this;
    		$('#ad-search-modal-box').on('show.bs.modal', function () {
    			self.adSearchModalBoxShown = true;
    			$('#ad-contact-modal-box').modal('hide');
			}).on('hide.bs.modal', function () {
    			self.adSearchModalBoxShown = false;
			});
    		
    		$('#ad-contact-modal-box').on('show.bs.modal', function () {
    			self.adContactModalBoxShown = true;
    			$('#ad-search-modal-box').modal('hide');
			}).on('hide.bs.modal', function () {
    			self.adContactModalBoxShown = false;
			});
		}
	}
</script>