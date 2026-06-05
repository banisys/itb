<template>
    <div class="thumbnail-slider-wrapper" dir="ltr">
        <div>
            <div :id="id" class="thumbnail-slider">
                <div class="inner">
                    <ul>
                        <li v-for="image in images" class="card">
                            <a v-if="image.link" :href="image.link" @click="onClick(image)">
                                <img class="thumb" :src="image.url" :alt="image.alt" :title="image.title" :width="thumbWidth" :height="thumbHeight" />
                                <div v-if="caption" class="caption"><span>{{ image.caption }}</span></div>
                                <div v-if="withPrices" class="prices">
                                    <div>
                                        <i class="fa fa-caret-up text-danger"></i> {{ image.max_price.toLocaleString() }}
                                        تومان
                                    </div>
                                    <div>
                                        <i class="fa fa-caret-down text-success"></i> {{ image.min_price.toLocaleString() }}
                                        تومان
                                    </div>
                                </div>
                            </a>
                            <a v-else @click.prevent="onClick(image)" href="#">
                                <img class="thumb" :src="image.url" :alt="image.alt" :title="image.title" :width="thumbWidth" :height="thumbHeight" />
                                <div v-if="caption" class="caption"><span>{{ image.caption }}</span></div>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
    export default {
        data: function () {
            let self = this;

            return {};
        },
        props: {
            'id': String,
            'images': Array,
            'thumb-width': String,
            'thumb-height': String,
            caption: {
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
            'auto-advance': {
                type: Boolean,
                default() {
                    return true;
                }
            },
            'show-mode': {
                type: Number,
                default() {
                    return 1;
                }
            }
        },
        methods: {
            onClick: function (image) {
                this.$emit('select', image);
            }
        },
        mounted: function () {
            let self = this;
            window.C = this;

            let w = parseInt(self.thumbWidth) + 10 + 'px';
            let h = parseInt(self.thumbHeight) + (self.caption ? 60 : 10);
            h = (self.withPrices ? (h + 50) : h) + 'px';

            new ThumbnailSlider({
                sliderId: self.id ? self.id : "thumbnail-slider",
                orientation: "horizontal",
                thumbWidth: w,
                thumbHeight: h,
                showMode: self.showMode,
                autoAdvance: self.autoAdvance,
                selectable: false,
                slideInterval: 3000,
                transitionSpeed: 1500,
                shuffle: false,
                startSlideIndex: 0, //0-based
                pauseOnHover: true,
                initSliderByCallingInitFunc: false,
                rightGap: 0,
                keyboardNav: true,
                mousewheelNav: false,
                before: null,
                license: "mylicense"
            });
        }
    }
</script>
<style>
    .prices {

    }
</style>
