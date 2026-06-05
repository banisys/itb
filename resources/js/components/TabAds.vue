<template>
    <div class="mt-4 mt-sm-2">
        <h2 class="box-title text-danger h3">
            <i class="it it-horn"></i>
            {{ title }}
        </h2>
        <div class="mb-5">
            <div class="ads-wrap-wrapper">
                <div class="row ads-wrap" :class="moreAdsShown ? 'has-border-bottom' : ''">
                    <div v-for="(ad, key) in ads" class="col text-center each-ad"
						 :class="ifHide(key) ? 'dnone' : ''"
						 :style="ifHide(key) ? 'display: none' : ''">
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
                        <a :href="$root.siteUrl + 'ads/' + ad.slug + '/' + ad.id">
                            <img class="thumb lazyload"
                                 loading="lazy"
                                 src="/images/no-logo.png"
                                 :data-src="ad.image != null ? ad.image.webp.small : ''"
                                 :alt="ad.title"
                                 :title="ad.title"
                                 width="170"
                                 height="170"
                                 data-toggle="tooltip" />
                            <noscript inline-template>
                                <img class="thumb"
                                    :src="ad.image != null ? ad.image.jpg.small : '/images/no-logo.png'"
                                    :alt="ad.title"
                                    :title="ad.title"
                                    width="170"
                                    height="170"
                                    data-toggle="tooltip"
									loading="lazy" />
                            </noscript>

                            <h3 class="h6">{{ ad.title }}</h3>
                            <h4 class="h6 text-black font-weight-bold num-fa">
								{{ ad.price + (ad.price_type == 'p' ? ' تومان' : '') }}
							</h4>
                            <p class="small text-secondary">
                                <i class="it it-location"></i>
                                <span>{{ ad.city_name == ad.district_name ? ad.city_name : ad.city_name + '، ' + ad.district_name }}</span>
                            </p>
                        </a>
                    </div>
                </div>
<!--                <div id="more-ads" style="display: none" class="row ads-wrap">
                    <div v-for="ad in ads" class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-2 text-center each-ad">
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
                        <a :href="$root.siteUrl + 'ads/' + ad.slug + '/' + ad.id">
                            <img class="thumb lazyload"
                                 loading="lazy"
                                 src="/images/no-logo.png"
                                 :data-src="ad.image != null ? ad.image.webp.small : ''"
                                 :alt="ad.title"
                                 :title="ad.title"
                                 width="170"
                                 height="170"
                                 data-toggle="tooltip" />
                            <noscript inline-template>
                                <img class="thumb"
                                    :src="ad.image != null ? ad.image.jpg.small : '/images/no-logo.png'"
                                    :alt="ad.title"
                                    :title="ad.title"
                                    width="170"
                                    height="170"
                                    data-toggle="tooltip" />
                            </noscript>

                            <h3 class="h6">{{ ad.title }}</h3>
                            <h4 class="h6 text-black font-weight-bold num-fa">
								{{ ad.price + (ad.price_type == 'p' ? ' تومان' : '') }}
							</h4>
                            <p class="small text-secondary">
                                <i class="it it-location"></i>
                                <span>{{ ad.city_name == ad.district_name ? ad.city_name : ad.city_name + '، ' + ad.district_name }}</span>
                            </p>
                        </a>
                    </div>
                </div>-->
            </div>
            <div class="other-related-ads" style="display: none">
                <a class="text-danger float-right" :href="relatedAdsLink">
					{{ linkTitle ? ' نمایش آگهی های ' + linkTitle : 'نمایش آگهی ها' }}
                    <i class="fa fa-chevron-left text-sm"></i>
                </a>
				 <span class="text-danger num-fa invisible">{{ relatedAdsCount }} آگهی</span>
            </div>
            <div class="text-center">
                <span class="btn btn-more bg-white text-primary mt-0" @click.prevent="toggleAds">
                    <template v-if="moreAdsShown">
                        نمایش کمتر
                        <i class="it it-arrow-up"></i>
                    </template>
                    <template v-else>
                        نمایش بیشتر
                        <i class="it it-arrow-down"></i>
                    </template>
                </span>
            </div>
        </div>
    </div>
</template>

<script>
    export default {
        name: "tab-ads",
        data: function () {
            return {
                moreAdsShown: false,
            };
        },
        props: [
            'ads',
            'related-ads-link',
            'related-ads-count',
			'link-title',
			'title',
        ],
        methods: {
        	ifHide(key) {
        		let device = this.$root.device();
        		if(['xx', 'el', 'xl'].includes(device)) {
        			if(key > 0 && key % 6 == 0) {
        				return true;
					}
				} else if(device == 'lg') {
        			if(key > 0 && key % 4 == 0) {
        				return true;
					}
				} else if(device == 'md') {
        			if(key > 0 && key % 3 == 0) {
        				return true;
					}
				} else if(device == 'sm') {
        			if(key > 0 && key % 2 == 0) {
        				return true;
					}
				} else if(['tm', 'im'].includes(device)) {
        			if(key > 0 && key % 1 == 0) {
        				return true;
					}
				}

        		return false;
			},
            toggleAds() {
                this.moreAdsShown = !this.moreAdsShown;
                $('#more-ads, .other-related-ads, .ads-wrap .each-ad.dnone').toggle();
            }
        },
    }
</script>

<style scoped>
    #related-ads .box-title .it-horn {
        font-size: 26px;
        vertical-align: sub;
    }
    #related-ads .ads-wrap {
        padding-right: 15px;
        padding-left: 15px;
    }
    #related-ads .ads-wrap .ad-specialty {
        height: 32px;
        display: flex;
        margin-top: 12px;
        margin-right: -6px;
    }
    #related-ads .ads-wrap .ad-specialty > div {
		margin-left: 10px;
		background-color: #eee;
		border-radius: 25px;
		width: 80px;
		height: 22px;
		line-height: 1.7;
		color: #555;
		font-weight: bold;
		cursor: pointer;
    }
	#related-ads .ads-wrap .ad-specialty > div:first-of-type {
		width: 57px;
	}
    #related-ads .ads-wrap .ad-specialty > div > span {
        vertical-align: top;
		font-size: 12px;
    }
    #related-ads .ads-wrap .ad-specialty > div > i {
		color: #e3342f;
		font-size: 22px;
		margin-right: -10px;
    }
    #related-ads .ads-wrap-wrapper {
        box-shadow: 0 0.5rem 1rem #ffcaca26;
        background-color: #fff;
        border-top-right-radius: 0.25rem;
        border-top-left-radius: 0.25rem;
    }
    #related-ads .has-border-bottom > .each-ad {
        border-bottom: 1px solid #e2bdbd;
    }
    #related-ads .each-ad {
        border-left: 1px solid #e2bdbd;
        padding-bottom: 25px;
    }
	#related-ads .each-ad a {
        outline: none;
    }
    @media(max-width: 767px) {
        #related-ads .each-ad {
            border-bottom: 1px solid #e2bdbd;
        }
    }
    @media(max-width: 575px) {
        #related-ads .each-ad {
            border-left: none;
        }
    }
    #related-ads .each-ad > a > img {
        width: 170px;
        margin-bottom: 10px;
    }
    #related-ads .each-ad > a > h3 {
        margin-top: 11px;
    }
    #related-ads .btn-more {
        box-shadow: 0 0.5rem 1rem #ff969626;
    }
	#related-ads .btn-more::after,
	#related-ads .btn-more::before {
		top: -1px !important;
		left: -21px !important;
	}
    #related-ads .other-related-ads {
        border-bottom-right-radius: 0.25rem;
        border-bottom-left-radius: 0.25rem;
        box-shadow: 0 0.5rem 1rem #ffcaca26;
        background-color: #fff;
        padding: 5px 15px;
        margin-top: 5px;
    }
</style>
