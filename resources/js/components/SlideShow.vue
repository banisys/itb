<template>
    <carousel dir="ltr"
              :per-page="1"
              paginationEnabled
              :navigationClickTargetSize="0"
              autoplay
              :autoplay-timeout="5000"
              loop
    >
        <slide v-for="(slide, index) in images" :key="index" dir="rtl" :title="slide.title">
            <a :href="slide.link" target="_blank" rel="nofollow noopener" @click="itemClick">
                <picture>
                    <source media="(min-width: 1500px)" :srcset="slide.url['xx']">
                    <source media="(min-width: 1300px) and (max-width: 1499px)" :srcset="slide.url['el']">
                    <source media="(min-width: 1200px) and (max-width: 1299px)" :srcset="slide.url['xl']">
                    <source media="(min-width: 992px) and (max-width: 1199px)" :srcset="slide.url['lg']">
                    <source media="(min-width: 768px) and (max-width: 991px)" :srcset="slide.url['md']">
                    <source media="(min-width: 576px) and (max-width: 767px)" :srcset="slide.url['sm']">
                    <source media="(min-width: 360px) and (max-width: 575px)" :srcset="slide.url['tm']">
                    <source media="(max-width: 359px)" :srcset="slide.url['im']">
                    <img :src="slide.url['o']" :width="size[0]" :height="size[1]"
                         :alt="slide.alt" :title="slide.title" />
                </picture>
            </a>
        </slide>
    </carousel>
</template>
<script>
    import {Carousel, Slide} from 'vue-carousel';

    export default {
        name: 'slide-show',
        components: {
            Carousel,
            Slide
        },
        data: function () {
            let self = this;

            return {
                sizes: {
                    xx: [956, 412],
                    el: [823, 355],
                    xl: [730, 315],
                    lg: [610, 263],
                    md: [690, 297],
                    sm: [510, 220],
                    tm: [330, 142],
                    im: [330, 142],
                },
            };
        },
        props: {
            'images': {
                type: Array,
                default() {
                    return [];
                }
            },
        },
        computed: {
            size() {
                return this.sizes[this.$root.device()];
            },
        },
        methods: {
            itemClick: function (slide) {
                this.$emit('item-click', slide);
                if (slide.analytics) {
                    //this.$root.gtag('event', 'Click', {'event_category': 'Slider', 'event_label': slide.analytics});
                }
            },
        },
        mounted: function () {
            //window.CARO1 = this;
            //console.log('p');
        }
    }
</script>
<style scope>
    @media (min-width: 1500px) {
        #slideshow {
            height: 412px;
        }
    }

    @media (min-width: 1300px) and (max-width: 1499px) {
        #slideshow {
            height: 355px;
        }
    }

    @media (min-width: 1200px) and (max-width: 1299px) {
        #slideshow {
            height: 315px;
        }
    }

    @media (min-width: 992px) and (max-width: 1199px) {
        #slideshow {
            height: 263px;
        }
    }

    @media (min-width: 768px) and (max-width: 991px) {
        #slideshow {
            height: 297px;
        }
    }

    @media (min-width: 576px) and (max-width: 767px) {
        #slideshow {
            height: 220px;
        }
    }

    @media (min-width: 360px) and (max-width: 575px) {
        #slideshow {
            height: 142px;
        }
    }

    @media (max-width: 359px) {
        #slideshow {
            height: 142px;
        }
    }
</style>
