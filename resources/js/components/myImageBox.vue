<template>
    <div class="text-center">
        <template v-if="activeImage">
            <img :src="activeImage.url['medium']"
                    :alt="activeImage.alt"
                    :title="activeImage.title"
                    width="290"
                    height="266"
                    class="medium-image lazyload"
                    style="margin:0 auto 20px auto;max-width:100%;cursor:zoom-in"
                    data-toggle="modal"
                    data-target="#productImageModal" />
        </template>
        <my-carousel
                id="product-images-slider"
                :images="images1"
                :thumb-width="98"
                :thumb-height="90"
                @item-click="select">
        </my-carousel>
        <!-- Modal -->
        <div class="modal fade" id="productImageModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">{{ title }}</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body" style="background: #000000">
                        <div id="carouselProductImagePreview" class="carousel slide" data-ride="carousel">
                            <div class="carousel-inner">
                                <div v-for="(image, index) in images" :class="'carousel-item' + (activeImage ? (image.id === activeImage.id ? ' active' : '') : (index === 0 ? ' active' : ''))">
                                    <img class="" :src="image.url['original']" :alt="image.alt" :title="image.title" />
                                </div>
                            </div>
                            <a class="carousel-control-prev" href="#carouselProductImagePreview" role="button" data-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="sr-only">Previous</span>
                            </a>
                            <a class="carousel-control-next" href="#carouselProductImagePreview" role="button" data-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="sr-only">Next</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
    import MyCarousel from "./myCarousel";
//
    export default {
        components: {MyCarousel},
        data: function () {
            let self = this;

            return {
                activeImage: null
            };
        },
        computed: {
            images1: function () {
                let result = [];
                let self = this;

                self.images.forEach(function (el) {
                    result.push({
                        id: el.id,
                        url: el.url['tiny'],
                        alt: el.alt,
                        title: el.title,
                    });
                });

                return result;
            }
        },
        props: {
            'images': Array,
            'title': String,
        },
        methods: {
            select: function (item) {


                let self = this;

                let found = self.images.find(function (el) {
                    if (item.id === el.id) return el;
                });

                //console.log(found);

                this.activeImage = found;
            }
        },
        mounted: function () {
            //window.IMAGEbox = this;
            if (this.images.length > 0)
                this.activeImage = this.images[0];
        }
    }
</script>
