<template>
    <div class="row" :id="[modules.length ? extId:'']">
        <template v-for="module in modules">
            <!--<div :class="modules.length > 1 ? 'col' : 'col-12'">-->
            <div class="col">
                <a :href="module.link"
                   @click="bannerClick(module)"
                   :target="module.target"
                   :rel="module.rel">
                    <template v-if="old">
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
                    </template>
                    <template v-else>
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
                                <source media="(min-width: 1500px)" type="image/jpeg"
                                        :srcset="module.url['xx']">
                                <source media="(min-width: 1300px) and (max-width: 1499px)"
                                        :srcset="module.url['el']" type="image/jpeg">
                                <source media="(min-width: 1200px) and (max-width: 1299px)"
                                        :srcset="module.url['xl']" type="image/jpeg">
                                <source media="(min-width: 992px) and (max-width: 1199px)"
                                        :srcset="module.url['lg']" type="image/jpeg">
                                <source media="(min-width: 768px) and (max-width: 991px)"
                                        :srcset="module.url['md']" type="image/jpeg">
                                <source media="(min-width: 576px) and (max-width: 767px)"
                                        :srcset="module.url['sm']" type="image/jpeg">
                                <source media="(min-width: 360px) and (max-width: 575px)"
                                        :srcset="module.url['tm']" type="image/jpeg">
                                <source media="(max-width: 359px)"
                                        :srcset="module.url['im']" type="image/jpeg">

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
                    </template>
                </a>
            </div>
        </template>
    </div>
</template>

<script>
// import string from "./admin/products/c-field-management/components/String";

export default {
    name: 'banner',
    components: {},
    data() {
        let self = this;

        return {
            modules: [],
        };
    },
    props: {
        extId: {
            type: String,
            required: false,
            default() {
                return ''
            }
        },
        apiUrl: {
            type: String,
            required: true,
        },
        cssClass: {
            type: String,
            default() {
                return '';
            },
        },
        position: {
            type: String,
            required: true,
        },
        old: {
            type: Boolean,
            default() {
                return false;
            },
        },
    },
    methods: {
        fetchData() {
            let self = this;

            axios['get'](self.apiUrl, {params: {position: self.position}})
                .then((response) => {
                    //console.log(response.data.modules)
                    self.modules = response.data.modules;
                    self.corrcetPosition12_1();
                })
                .catch((error) => {
                    console.log('banner loading error!');
                });
        },
        bannerClick(module) {
            if (module.analytics) {
                //this.$root.gtag('event', 'Click', {'event_category': 'Banner', 'event_label': module.analytics});
            }
        },
        corrcetPosition12_1() {
            let self = this;

            window.setTimeout(function () {
                // get banner ids of #banners-position-12
                let ids_12 = [];
                $('#banners-position-12 .row .col').each(function (index, el) {
                    ids_12.push({
                        el: $(el),
                        id: $(el).find('a').attr('href').replaceArray([self.$root.siteUrl + 'banner/'], [''])
                    });
                });

                let ids_12_1 = [];
                $('#banners-position-12-1 .row .col').each(function (index, el) {
                    ids_12_1.push({
                        el: $(el),
                        id: $(el).find('a').attr('href').replaceArray([self.$root.siteUrl + 'banner/'], [''])
                    });
                });

                let found;
                ids_12_1.forEach(function (el) {
                    found = null;

                    ids_12.forEach(function (el1, index) {
                        if (index < 2 && el1.id === el.id) {
                            found = el.el;
                        }
                    });

                    if (found) {
                        //console.log('found!');
                        found.remove();
                    }
                });

                //console.log(ids_12);
                //console.log(ids_12_1);
            }, 500);
        }
    },
    mounted() {
        this.fetchData();
        //window.B = this;
    },
    watch: {
        modules: {
            handler(v) {
                //console.log(v)
            },
            deep: true
        }
    }
}
</script>
<style scoped>
.col {
    margin-bottom: 5px;
}
.rounded{
  border-radius: 10px!important;
}
</style>

