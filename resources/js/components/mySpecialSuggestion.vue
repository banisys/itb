<template>
    <carousel dir="ltr"
              :per-page-custom="[[280, 1], [480, 1], [768, 1], [2000, 1]]"
              :paginationEnabled="true"
              :navigationClickTargetSize="0"
              :autoplay="true"
              :autoplay-timeout="6000"
              :loop="true"
    >
        <slide v-for="(slide, index) in items" :key="index" dir="rtl" class="text-center" :id="'sp-' + index" :title="slide.title ? slide.title : ''">
            <div class="special-container">
                <div class="row">
                    <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12 col-12">
                        <div class="specialsuggestion-links">
                            <p><a :href="slide.button1_link"
                                  class="btn btn-success text-truncate"
                                  rel="nofollow noopener"
                                  target="_blank" :title="slide.button1" data-toggle="tooltip"
                                >{{ slide.button1 }}</a></p>
                            <p><a :href="slide.button2_link"
                                  class="btn btn-warning text-truncate"
                                  rel="nofollow noopener"
                                  target="_blank" :title="slide.button2" data-toggle="tooltip"
                                >{{ slide.button2 }}</a></p>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12 col-12">
                        <div class="specialsuggestion-timer">
                            <div class="specialsuggestion-timer-title">
                                <span v-if="!isTimeFinished(slide)">زمان باقیمانده تا اتمام فروش ویژه</span>
                                <span v-else>اتمام فروش ویژه</span>
                            </div>
                            <div dir="ltr" style="min-height:63px;">
                                <!--<countdown :end="slide.end_at_en"></countdown>-->
                                <vue-countdown-timer
                                        day-txt="روز"
                                        hour-txt="ساعت"
                                        minutes-txt="دقیقه"
                                        seconds-txt="ثانیه"
                                        end-text=""
                                        :start-time="'2018-10-10 00:00:00'"
                                        :end-time="slide.end_at_en">
                                    <template slot="countdown" slot-scope="scope">
                                        <ul class="vuejs-countdown">
                                            <li>
                                                <p class="digit">{{scope.props.days}}</p>
                                                <p class="text">{{scope.props.dayTxt}}</p>
                                            </li>
                                            <li>
                                                <p class="digit">{{scope.props.hours}}</p>
                                                <p class="text">{{scope.props.hourTxt}}</p>
                                            </li>
                                            <li>
                                                <p class="digit">{{scope.props.minutes}}</p>
                                                <p class="text">{{scope.props.minutesTxt}}</p>
                                            </li>
                                            <li>
                                                <p class="digit">{{scope.props.seconds}}</p>
                                                <p class="text">{{scope.props.secondsTxt}}</p>
                                            </li>
                                        </ul>
                                    </template>
                                </vue-countdown-timer>
                            </div>
                            <div class="specialsuggestion-prices">
                                <div class="original">
                                    <span class="label">قیمت اصلی</span>
                                    <i class="fa fa-caret-up text-danger"></i>
                                    <span class="val">{{ slide.price.toLocaleString() }}</span> <span class="cur">تومان</span>
                                </div>
                                <div class="with-discount">
                                    <span class="label">قیمت با تخفیف</span>
                                    <i class="fa fa-caret-down text-success"></i>
                                    <span class="val">{{ slide.price_with_discount.toLocaleString() }}</span> <span class="cur">تومان</span>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="col-xl-4 col-lg-12 col-md-12 col-sm-12 col-12">
                        <div class="specialsuggestion-image">
                        <a :href="slide.image.link" :rel="slide.image.rel" :target="slide.image.link_target">
                            <img class="thumb lazyload" :data-src="slide.image.url['o']" :alt="slide.image.alt"
                                 :title="slide.image.title" data-toggle="tooltip"
                                 width="500"
                                 height="171"
                                />
                            <noscript><img :src="slide.image.url['o']" :alt="slide.image.alt"
                                           :title="slide.image.title" width="500" height="171" data-toggle="tooltip" /></noscript>
                        </a>
                        </div>
                    </div>
                </div>
            </div>
        </slide>
    </carousel>
</template>

<script>
    import Vue from 'vue';
    import {Carousel, Slide} from 'vue-carousel';
    import Countdown from 'vuejs-countdown';

    import VueCountdownTimer from 'vuejs-countdown-timer';
    Vue.use(VueCountdownTimer);
////
    export default {
        components: {
            Carousel,
            Slide,
            Countdown,
            //VueCountdownTimer
        },
        data: function () {
            let self = this;

            return {
                interval: null,
                show: false,
            };
        },
        props: {
            'items': {
                type: Array,
                default () {
                    return [];
                }
            },
        },
        computed: {},
        methods: {
            isTimeFinished (slide) {
                let n = new Date();
                let d = new Date(slide.end_at_en);

                return n.getTime() > d.getTime();
            },
            correctButtonsPositions() {


            },
            onLoaded () {

            },
            correct () {
                let self = this;
                //console.log('.');

                if (window.matchMedia('(min-width: 1200px)').matches) {
                    //console.log('1');
                    if (jQuery('#sp-' + 0 + ' img').outerHeight() > 0) {
                        if (this.items.length > 0) {
                            $('.special-container').css('visibility', 'initial');



                            // Correct buttons margins
                            let hw, hi, b1, hb1, b2, hb2, mb1, mb2;

                            hw = jQuery('#sp-' + 0).outerHeight();
                            hi = jQuery('#sp-' + 0 + ' img').outerHeight();
                            b1 = jQuery('#sp-' + 0 + ' .btn.btn-success');
                            hb1 = b1.outerHeight();
                            b2 = jQuery('#sp-' + 0 + ' .btn.btn-warning');
                            hb2 = b2.outerHeight();

                            mb1 = (hw - hi) / 2;
                            mb2 = hi - (hb1 + hb2);

                            for (let i = 0; i < this.items.length; i++) {
                                jQuery('#sp-' + i + ' .specialsuggestion-links').css('margin-top', 0);
                                b1 = jQuery('#sp-' + i + ' .btn.btn-success');
                                b2 = jQuery('#sp-' + i + ' .btn.btn-warning');
                                b1.css('margin-top', mb1 + 'px');
                                b2.css('margin-top', mb2 + 'px');
                            }

                            // Correct texts
                            /*let trans = {
                                'days': 'روز',
                                'day': 'روز',
                                'hours': 'ساعت',
                                'hour': 'ساعت',
                                'min': 'دقیقه',
                                'sec': 'ثانیه'
                            };

                            $('.vuejs-countdown .text').each(function (index, el) {
                                $(el).text(trans[$(el).text().toLowerCase()]);
                            });*/

                            //console.log($('.special-container').length);

                            window.setTimeout(function () {
                                //console.log('4');
                                window.clearInterval(self.interval);
                            }, 1000);
                        }
                    }


                }
                else {
                    //console.log('2');
                    // for mobile


                    $('.special-container').css('visibility', 'initial');
                    jQuery('.specialsuggestion-links').css('margin-top', 0);
                    jQuery('.specialsuggestion-links .btn').css('margin-top', '10px').css('margin-bottom', '10px');

                    window.setTimeout(function () {
                        //console.log('3');
                        window.clearInterval(self.interval);
                    }, 1000);
                }
            }
        },
        mounted: function () {
            let self = this;

            window.SS = this;

            self.interval = window.setInterval(function () {
                self.correct();
            }, 100);

            //
            this.$root.initTooltips();
        }
    }
</script>
