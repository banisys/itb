<template>
    <carousel dir="ltr"
              :per-page="perPage"
              :per-page-custom="perPageCustom"
              :paginationEnabled="false"
              navigationEnabled
              :navigationClickTargetSize="0"
              :autoplay="autoplay"
              :autoplay-timeout="autoplayTimeout"
              :loop="loop"
    >
        <slide v-for="(slide, index) in images" :key="index" dir="rtl">
            <div class="my-carousel-slide-outer">
                <template v-if="slide.link">

                    <a :href="slide.link" @click="itemClick(slide)" :target="slide.link_target" :rel="rel(slide)">
                        <template v-if="lazyLoad">
                            <img class="thumb lazyload" :src="$root.siteUrl + 'images/' + 'images-bg.png'"
                                 :data-src="slide.url"
                                 :alt="slide.alt" :title="slide.title" :width="thumbWidth" :height="thumbHeight"
                                 data-toggle="tooltip" />

                            <noscript><img :src="slide.url" :alt="slide.alt" :title="slide.title" :width="thumbWidth"
                                           :height="thumbHeight" data-toggle="tooltip"
                                           class="thumb" /></noscript>
                        </template>
                        <template v-else>
                            <template v-if="type === 'slideshow'">
                                <div>
                                    <img class="thumb" :src="slide.url['original']"
                                         :alt="slide.alt" :title="slide.title" :width="thumbWidth" :height="thumbHeight" data-toggle="tooltip"
                                         :srcset="[slide.url['icon'] + ' 544w', slide.url['tiny'] + ' 736w', slide.url['small'] + ' 712w', slide.url['medium'] + ' 868w', slide.url['original'] + ' 935w']"
                                         sizes="(max-width: 700px) 100vw, 935px"
                                    />
                                </div>
                            </template>
                            <template v-else>
                                <img class="thumb" :src="slide.url" data-toggle="tooltip"
                                     :alt="slide.alt" :title="slide.title" :width="thumbWidth" :height="thumbHeight" />
                            </template>

                        </template>
                    </a>

                    <div v-if="withCaption" class="caption">
                        <a :href="slide.link" @click="itemClick(slide)" :target="slide.link_target" :rel="rel(slide)">
                            {{ slide.caption }}
                        </a>
                    </div>
                    <div v-if="withContent" class="content">{{ slide.content }}</div>
                    <div v-if="withPrices" class="prices">
                        <template v-if="slide.price === undefined">
                            <div class="max">
                                <i class="fa fa-caret-up text-danger"></i>
                                <template v-if="slide.max_price">
                                    <span class="val">{{ slide.max_price.toLocaleString() }}</span>
                                    <span class="cur">تومان</span>
                                </template>
                                <template v-else>
                                    <span class="val">ناموجود</span>
                                    <span class="cur"></span>
                                </template>
                            </div>
                            <div class="min">
                                <i class="fa fa-caret-down text-success"></i>
                                <template v-if="slide.min_price">
                                    <span class="val">{{ slide.min_price.toLocaleString() }}</span>
                                    <span class="cur">تومان</span>
                                </template>
                                <template v-else>
                                    <span class="val">ناموجود</span>
                                    <span class="cur"></span>
                                </template>
                            </div>
                        </template>
                        <template v-else>
                            <div>
                                <template v-if="slide.price">
                                    <span class="val">{{ slide.price.toLocaleString() }}</span>
                                    <span class="cur">تومان</span>
                                </template>
                                <template v-else>
                                    <span class="val">ناموجود</span>
                                    <span class="cur"></span>
                                </template>
                            </div>
                        </template>
                    </div>

                </template>

                <a v-else @click.prevent="itemClick(slide)" href="#">
                    <template v-if="lazyLoad">
                        <img class="thumb lazyload" :src="$root.siteUrl + 'images/' + 'images-bg.png'" :data-src="slide.url"
                             :alt="slide.alt" :title="slide.title" :width="thumbWidth" :height="thumbHeight" data-toggle="tooltip" />
                        <noscript><img :src="slide.url" :alt="slide.alt" :title="slide.title" :width="thumbWidth" :height="thumbHeight"
                                       class="thumb" data-toggle="tooltip" /></noscript>
                    </template>
                    <template v-else>
                        <template v-if="type === 'slideshow'">
                            <div>
                                <img class="thumb" :src="slide.url['original']"
                                     :alt="slide.alt" :title="slide.title" :width="thumbWidth" :height="thumbHeight" data-toggle="tooltip"
                                     :srcset="[slide.url['icon'] + ' 544w', slide.url['tiny'] + ' 736w', slide.url['small'] + ' 712w', slide.url['medium'] + ' 868w', slide.url['original'] + ' 935w']"
                                     sizes="(max-width: 700px) 100vw, 935px"
                                />
                            </div>
                        </template>
                        <template v-else>
                            <img class="thumb" :src="slide.url"
                                 :alt="slide.alt" :title="slide.title" :width="thumbWidth" :height="thumbHeight" data-toggle="tooltip" />
                        </template>
                    </template>

                    <div v-if="withCaption" class="caption">{{ slide.caption }}</div>
                    <div v-if="withContent" class="content">{{ slide.content }}</div>

                    <div v-if="withPrices" class="prices">
                        <div class="max">
                            <i class="fa fa-caret-up text-danger"></i>
                            <span class="val">{{ slide.max_price.toLocaleString() }}</span>
                            <span class="cur">تومان</span>
                        </div>
                        <div class="min">
                            <i class="fa fa-caret-down text-success"></i>
                            <span class="val">{{ slide.min_price.toLocaleString() }}</span>
                            <span class="cur">تومان</span>
                        </div>
                    </div>
                </a>
            </div>
        </slide>
    </carousel>
</template>

<script>

    import {Carousel, Slide} from 'vue-carousel';

    export default {
        components: {
            Carousel,
            Slide
        },
        data: function () {
            let self = this;

            return {};
        },
        props: {
            'images': {
                type: Array,
                default() {
                    return [];
                }
            },
            'thumb-width': {
                type: Number,
                default() {
                    return 164;
                }
            },
            'thumb-height': {
                type: Number,
                default() {
                    return 150;
                }
            },
            'with-caption': {
                type: Boolean,
                default() {
                    return false;
                }
            },
            'with-content': {
                type: Boolean,
                default() {
                    return false;
                }
            },
            'with-prices': {
                type: Boolean,
                default() {
                    return false;
                }
            },
            'with-link': {
                type: Boolean,
                default() {
                    return true;
                }
            },
            'per-page-custom': {
                type: Array,
                default() {
                    return [[280, 1], [480, 2], [768, 4], [2000, 6]];
                }
            },
            'per-page': {
                type: Number,
                default() {
                    return 2;
                }
            },
            'autoplay': {
                type: Boolean,
                default() {
                    return false;
                }
            },
            'autoplay-timeout': {
                type: Number,
                default() {
                    return 3000;
                }
            },
            'loop': {
                type: Boolean,
                default() {
                    return false;
                }
            },
            lazyLoad: {
                type: Boolean,
                default() {
                    return true;
                }
            },
            'type': {
                type: String,
                default () {
                    return '';
                }
            }
        },
        computed: {},
        methods: {
            rel (slide) {
                //
                if (slide.rel) {
                    return slide.rel;
                } else if (slide.robots === 'noindex, follow') {
                    return 'nofollow';
                }
            },
            itemClick: function (slide) {
                //console.log('ok');
                this.$emit('item-click', slide);
                if (slide.analytics) {
                    //this.$root.gtag('event', 'Click', {'event_category': 'Slider', 'event_label': slide.analytics});
                }
            },
        },
        mounted: function () {
            // window.CARO1 = this;
            if ( this.$root.initTooltips) {
                this.$root.initTooltips();
            }

            //console.log(this.images);

            //$('[data-toggle="tooltip"]').tooltip();
            //if (this.autoplay)
            //window['C_' + new Date().getTime()] = this;
            //window.OOO = this;

            //$('#slideshow .module-body div').css('height', 'initial');

            //if (this.type === 'slideshow') {
            //console.log(this.images);
            //}


        }
    }
</script>
