<template>
    <my-carousel v-if="images1 && images1.length > 0"
                 :with-caption="withCaption"
                 :images="images1"
                 :thumb-width="thumbWidth"
                 :thumb-height="thumbHeight">
    </my-carousel>
</template>

<script>
    import MyCarousel from "./myCarousel";

    export default {
        components: { MyCarousel },
        data: function () {
            let self = this;

            return {
                images1: self.images,
            };
        },
        props: {
            'with-caption': {
                type: Boolean,
                default() {
                    return false;
                }
            },
            'id': String,
            'images': {
                type: Array,
                default() {
                    return [];
                }
            },
            'thumb-width': {
                type: Number,
                default() {
                    return 170;
                }
            },
            'thumb-height': {
                type: Number,
                default() {
                    return 89;
                }
            },
            'tag-category': String,
            'tag-parent-category': String,
            'cache-key': String,
            'url': String,
        },
        computed: {},
        methods: {
            loadArticles: function () {
                let self = this;
                //console.log('p');
                axios['get'](self.url, {
                    params: {
                        'wp': 1,
                        'cache_key': self.cacheKey,
                        'tag_category': self.tagCategory,
                        'tag_parent_category': self.tagParentCategory,
                    }
                })
                    .then(function (response) {
                        //console.log(response);
                        self.images1 = response.data;
                    })
                    .catch(function (error) {

                    });
            }
        },
        mounted: function () {
            window.Articles = this;
            //console.log(this.items);

            if (this.images.length === 0) {
                this.loadArticles();
            }
        }
    }
</script>

