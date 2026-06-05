<template>
    <div>
        <slot v-if="!load" name="image"></slot>

        <div class="product-images-main">
            <carousel loop :pagination-enabled="false" navigation-enabled rtl
                      :per-page-custom="[[1500, 1], [1300, 1], [1200, 1], [992, 1], [768, 1], [576, 1], [360, 1], [200, 1]]">
                <slide v-for="(slide, index) in images" :key="index" class="d-flex justify-content-center align-items-center">
                    <picture>
                        <source :srcset="makeSourceset(slide, 'medium_webp')" type="image/webp">
                        <source :srcset="makeSourceset(slide, 'medium')" type="image/jpeg">
                        <img :src="slide.url['medium']"
                             :alt="slide.alt"
                             :title="slide.title"
                             :width="width"
                             :height="height"
                             loading="eager" decoding="async"
                             @mouseup="onMouseup($event, slide, index)"
                             @mousedown="onMouseDown">
                    </picture>
                </slide>
            </carousel>
        </div>

        <div class="product-images-thumb">
            <picture v-for="(slide, index) in images" :key="index">
                <source :srcset="makeSourceset(slide, 'tiny_webp')" type="image/webp">
                <source :srcset="makeSourceset(slide, 'tiny')" type="image/jpeg">

                <img :src="slide.url['tiny']" :class="['rounded', active === index ? 'active' : '']"
                     :alt="slide.alt"
                     :title="slide.title"
                     width="72"
                     height="66"
                     @click.prevent="setActive(index)">
            </picture>

            <!--<carousel :pagination-enabled="false" scrollPerPage
                      :per-page-custom="[[1500, 4], [1300, 4], [1200, 4], [992, 4], [768, 4], [576, 4], [360, 4], [200, 4]]">
                <slide v-for="(slide, index) in images" :key="index" dir="rtl" :class="[active === index ? 'active' : '']">
                    <picture>
                        <source :srcset="makeSourceset(slide, 'tiny_webp')" type="image/webp">
                        <source :srcset="makeSourceset(slide, 'tiny')" type="image/jpeg">

                        <img :src="slide.url['tiny']" :class="['rounded', active === index ? 'active' : '']"
                             :alt="slide.alt"
                             :title="slide.title"
                             width="72"
                             height="66"
                             @click.prevent="setActive(index)">
                    </picture>
                </slide>
            </carousel>-->

        </div>

        <div class="clearfix"></div>

        <!-- Modal -->
        <div class="modal fade" id="product-images-modal-box" tabindex="-1" role="dialog"
             aria-labelledby="product-images-modal-box-label" aria-hidden="true">
            <div class="modal-dialog modal-xl" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="product-images-modal-box-label">{{ title }}</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body" style="background: #000000">
                        <div style="height: 550px;">
                            <template v-if="showModalCarousel">
                                <carousel class="product-images-modal" loop :pagination-enabled="false" navigation-enabled rtl
                                          :per-page-custom="[[1500, 1], [1300, 1], [1200, 1], [992, 1], [768, 1], [576, 1], [360, 1], [200, 1]]">
                                    <slide v-for="(slide, index) in images" :key="index">

                                        <picture>
                                            <source :srcset="makeSourceset(slide, 'original_webp')" type="image/webp">
                                            <source :srcset="makeSourceset(slide, 'original')" type="image/jpeg">

                                            <img :src="slide.url['original']"
                                                 :alt="slide.alt"
                                                 :title="slide.title"
                                                 width="600"
                                                 height="550">
                                        </picture>

                                    </slide>
                                </carousel>
                            </template>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
//import {Carousel, Slide} from 'vue-carousel';
import Carousel from "./vue-carousel/Carousel";
import Slide from "./vue-carousel/Slide";

export default {
    name: "product-images",
    components: {Carousel, Slide},
    data() {
        return {
            load: false,
            active: 0,
            showModalCarousel: false,
            modalIndex: 0,
            width: 290,
            height: 266,
            x: 0,
            y: 0,
        };
    },
    props: {
        images: {
            type: Array,
        },
        title: {
            type: String,
            default() {
                return '';
            }
        }
    },
    methods: {
        setActive(index) {
            let self = this;

            this.active = index;
            this.$children[0].$children[0].carousel.goToPage(index);
            if (this.$children[1] && this.$children[1].$children[0] && this.$children[1].$children[0].carousel) {
                self.$children[1].$children[0].carousel.goToPage(index);
            }
        },
        showModalBox(index) {
            this.modalIndex = index;
            $('#product-images-modal-box').modal('show');
        },
        makeSourceset(image, size) {
            return image.url[size] + ', ' + image.url[size + '_1_5x'] + ' 1.5x, ' + image.url[size + '_2x'] + ' 2x';
        },
        onMouseDown(e) {
            this.x = e.screenX;
            this.y = e.screenY;
        },
        onMouseup(e, slide, index) {
            let movement = Math.sqrt(Math.pow(e.screenX - this.x, 2) + Math.pow(e.screenY - this.y, 2));
            if (movement < 1) {
                this.modalIndex = index;
                this.showModalBox(index);
            }
        }
    },
    mounted() {
        this.load = true;
        let self = this;
        $('#product-images-modal-box').on('shown.bs.modal', function (e) {
            self.showModalCarousel = true;
            window.setTimeout(function () {
                self.setActive(self.modalIndex);
            }, 1);
        });
    }
}
</script>

<style scoped>

</style>
