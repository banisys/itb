<template>
    <div class="row">
        <template v-for="banner in $root.shuffle(items).slice(0, 2)">
            <!--<div :class="items.length > 1 ? 'col' : 'col-12'">-->
            <div class="col">
                <a :href="banner.link"
                   @click="onClick(banner)"
                   target="_blank"
                   rel="sponsored nofollow noopener"
                >
                    <!--<template v-if="old">
                        <template v-if="module.type === 'video'">
                            <video loop autoplay muted playsinline
                                   :poster="module.poster"
                                   class="rounded shadow-sm">
                                <source :src="module.url['xx']" type="video/mp4">
                                Your browser does not support the video tag.
                            </video>
                        </template>
                        <template v-else-if="module.type === 'picture'">
                            <picture>
                                <img :src="module.url['xx']" class="rounded shadow-sm"
                                     :alt="module.alt"
                                     :title="module.title"/>
                            </picture>
                        </template>
                        <template v-else>
                            <picture>
                                <img :src="module.url['o']" class="rounded shadow-sm"
                                     :alt="module.alt"
                                     :title="module.title"/>
                            </picture>
                        </template>
                    </template>-->
                    <template>
                        <template v-if="banner.type === 'video'">
                            <video loop autoplay muted playsinline
                                   :poster="banner.poster"
                                   class="rounded shadow-sm">
                                <source :src="banner.url['xx']" type="video/mp4">
                                Your browser does not support the video tag.
                            </video>
                        </template>
                        <template v-else-if="banner.type === 'picture'">
                            <picture>
                                <source media="(min-width: 1500px)" type="image/jpeg"
                                        :srcset="banner.url['xx']" >
                                <source media="(min-width: 1300px) and (max-width: 1499px)" type="image/jpeg"
                                        :srcset="banner.url['el']">
                                <source media="(min-width: 1200px) and (max-width: 1299px)" type="image/jpeg"
                                        :srcset="banner.url['xl']">
                                <source media="(min-width: 992px) and (max-width: 1199px)" type="image/jpeg"
                                        :srcset="banner.url['lg']">
                                <source media="(min-width: 768px) and (max-width: 991px)" type="image/jpeg"
                                        :srcset="banner.url['md']">
                                <source media="(min-width: 576px) and (max-width: 767px)" type="image/jpeg"
                                        :srcset="banner.url['sm']">
                                <source media="(min-width: 360px) and (max-width: 575px)" type="image/jpeg"
                                        :srcset="banner.url['tm']">
                                <source media="(max-width: 359px)" type="image/jpeg"
                                        :srcset="banner.url['im']">

                                <img :src="banner.url['xx']" class="rounded shadow-sm"
                                     :alt="banner.alt"
                                     :title="banner.title"/>
                            </picture>
                        </template>
                        <template v-else>
                            <picture>
                                <img :src="banner.url['o']" class="rounded shadow-sm"
                                     :alt="banner.alt"
                                     :title="banner.title"/>
                            </picture>
                        </template>
                    </template>
                </a>
            </div>
        </template>
    </div>
</template>

<script>
    export default {
        name: 'banners',
        components: {},
        data() {
            let self = this;

            return {

            };
        },
        props: {
            items: {
                type: Array,
                required: true,
            }
        },
        methods: {
            onClick (banner) {
                if (banner.analytics) {
                    //this.$root.gtag('event', 'Click', {'event_category': 'Banner', 'event_label': banner.analytics});
                }
            },
        },
    }
</script>
<style scoped>

</style>

