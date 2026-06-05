<template>
    <div :class="[showMoreState === true ? 'my-expand' : 'my-collapse']">
        <h2 class="box-title">
            {{ title }}
        </h2>
        <div class="box-count num-fa">{{ links.length }} لیست قیمت</div>

        <template v-if="showableLinks.length">
            <div class="shadow-sm bg-white rounded p-3">
                <div class="row">
                    <template v-for="(link, index) in showableLinks">
                        <div class="col-xx-2-4 col-el-2-4 col-xl-3 col-lg-3 col-md-4 col-sm-6 col-tm-6 col-6 flex-item text-truncate">
                            <a :href="link.url">{{ link.title }}</a>
                        </div>
                    </template>
                </div>
            </div>
        </template>

        <div class="text-center">
            <span class="btn btn-more bg-white shadow text-primary"
                    @click.prevent="showMore(!showMoreState)" @keyup.enter="showMore(!showMoreState)" @keyup.space="showMore(!showMoreState)">
                <template v-if="showMoreState === true">
                    نمایش کمتر لیست های قیمت
                    <i :class="['it', 'it-arrow-up']"></i>
                </template>
                <template v-else>
                    نمایش بیشتر لیست های قیمت
                    <i :class="['it', 'it-arrow-down']"></i>
                </template>
            </span>
        </div>
    </div>
</template>

<script>
    export default {
        name: "prices-list-links",
        data: function () {
            let self = this;

            return {
                showMoreState: false,
                showableLinks: [],
                silceCounts: {
                    xx: 15,
                    el: 15,
                    xl: 12,
                    lg: 12,
                    md: 9,
                    sm: 6,
                    tm: 6,
                    im: 6,
                },
                fullCounts: {
                    xx: 75,
                    el: 75,
                    xl: 72,
                    lg: 72,
                    md: 72,
                    sm: 72,
                    tm: 72,
                    im: 72,
                },
            };
        },
        props: {
            links: {
                type: Array,
                required: true,
            },
            title: {
                type: String,
            }
        },
        methods: {
            showMore(state) {
                let self = this;
                self.showMoreState = state;
                let device = this.$root.device();

                if (self.showMoreState === true) {
                    self.showableLinks = self.links.slice(0, self.fullCounts[device]);
                } else {
                    window.setTimeout(function () {
                        self.showableLinks = self.links.slice(0, self.silceCounts[device]);
                    }, 0);
                }
            }
        },
        mounted() {
            this.showMore(false);
        }
    }
</script>

<style scoped>
    #prices-list-links .my-collapse, #prices-list-links .my-expand {
        overflow: hidden;
        transition: height 0.35s ease;
        padding-bottom: 20px;
    }

    #prices-list-links .my-collapse {
        height: 231px;
    }

    @media (min-width: 1500px) {
        #prices-list-links .my-expand {
            height: 406px;
        }
    }

    @media (min-width: 1300px) and (max-width: 1499px) {
        #prices-list-links .my-expand {
            height: 406px;
        }
    }

    @media (min-width: 1200px) and (max-width: 1299px) {
        #prices-list-links .my-expand {
            height: 476px;
        }
    }

    @media (min-width: 992px) and (max-width: 1199px) {
        #prices-list-links .my-expand {
            height: 476px;
        }
    }

    @media (min-width: 768px) and (max-width: 991px) {
        #prices-list-links .my-expand {
            height: 616px;
        }
    }

    @media (min-width: 576px) and (max-width: 767px) {
        #prices-list-links .my-expand {
            height: 826px;
        }
    }

    @media (min-width: 360px) and (max-width: 575px) {
        #prices-list-links .my-expand {
            height: 826px;
        }
    }

    @media (max-width: 359px) {
        #prices-list-links .my-expand {
            height: 826px;
        }
    }

</style>
