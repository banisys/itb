<template>
    <carousel dir="ltr"
              :per-page="4"
              :per-page-custom="perPageCustom"
              :paginationEnabled="false"
              navigationEnabled
              :navigationClickTargetSize="0"
              :autoplay="false"
              :autoplay-timeout="3000"
              :loop="false"
    >
        <slide v-for="(product, index) in initData" :key="index" dir="rtl">
            <a :href="product.link">
                <!--<img class="thumb" :src="slide.url" :alt="slide.alt" :title="slide.title" :width="164" :height="150" />-->
                <div class="caption">{{ product.name }}</div>
            </a>
        </slide>
    </carousel>
</template>

<script>
    import {Carousel, Slide} from 'vue-carousel';

    export default {
        name: "my-products",
        components: {
            Carousel,
            Slide
        },
        data () {
            let self = this;

            return {
                perPageCustom: [[480, 2], [768, 4], [2000, 6]]
            };
        },
        props: {
            'init-data': {
                type: Array,
                default() {
                    return [];
                }
            },
            'params': {
                type: Object,
                default() {
                    return {layout: 'layout-1'};
                }
            },
            'show-add-to-cart': {
                type: Boolean,
                default() {
                    return false;
                }
            }
        },
        computed: {
            apiUrl: function () {
                return this.$root.siteUrl + 'cart';
            },
        },
        methods: {

        },
        created () {
            let self = this;

            switch (self.params.layout) {
                case 'layout-2':
                    self.perPageCustom = [[480, 1], [768, 2], [2000, 3]];
                    break;
                default:
                    self.perPageCustom = [[480, 2], [768, 4], [2000, 6]];
            }

            //console.log(self.perPageCustom);
        }
    }
</script>

<style scoped>

</style>