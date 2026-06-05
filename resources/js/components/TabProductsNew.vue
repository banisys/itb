<template>
    <div :class="[showMoreState === true ? 'my-expand' : 'my-collapse']">
        <ul id="myTab" role="tablist" class="nav nav-tabs pr-2 pl-2">
            <template v-for="(tab, index) in showableTabs">
                <li class="nav-item" style="max-width: 65%">
                    <a :id="tab.id + '-tab'" data-toggle="tab" :href="'#' + tab.id" role="tab" :aria-controls="tab.id"
                       :aria-selected="((index === 0) ? 'true' : 'false')"
                       :class="['nav-link', ((index === 0) ? 'active' : '')]">
                        <template v-if="tab.heading === 'h2'">
                            <h2 class="box-title text-truncate">{{ tab.label }}</h2>
                        </template>
                        <template v-else-if="tab.heading === 'h3'">
                            <h3 class="box-title text-truncate">{{ tab.label }}</h3>
                        </template>
                        <template v-else>
                            <div class="box-title text-truncate">{{ tab.label }}</div>
                        </template>
                    </a>
                </li>
            </template>
        </ul>
        <div id="myTabContent" class="tab-content">
            <template v-for="(tab, index) in showableTabs">
                <div :id="tab.id" role="tabpanel" :aria-labelledby="tab.id + '-tab'"
                     :class="['tab-pane', 'fade', ((index === 0) ? 'active show' : '')]">
                    <div class="shadow-sm bg-white rounded">
                        <div class="row no-gutters">
                            <template v-if="tab.products.length">
                                <template v-for="(product, jndex) in tab.products">
                                    <div class="col text-center pt-2 pr-2 pl-2 pb-4">
                                        <a :href="product.link"
                                           :title="product.name">

                                            <template v-if="product.image">
                                                <picture>
                                                    <source :srcset="makeSourceset(product.image, 'small_webp')"
                                                            type="image/webp">
                                                    <source :srcset="makeSourceset(product.image, 'small')"
                                                            type="image/jpg">

                                                    <img v-if="product.image" :src="product.image['url']['small']"
                                                         loading="lazy"
                                                         :alt="product.name" :title="product.name"
                                                         width="164" height="150">
                                                </picture>
                                            </template>
                                        </a>
                                        <div class="title mt-3 mb-2">
                                            <a :href="product.link">{{ product.name }}</a>
                                        </div>
                                        <!--<div class="product-price num-fa text-custom-green text-center nowrap text-lg">
                                            <template v-if="product.amount">
                                                <span class="font-weight-bold">
                                                    {{ product.amount.toLocaleString() }}
                                                </span>
                                                <span class="text-sm text-secondary ml-1">تومان</span>
                                            </template>
                                            <template v-else>
                                                <span class="text-sm text-secondary ml-1">ناموجود</span>
                                            </template>
                                        </div>
                                        <div class="product-stores-count num-fa text-secondary">
                                            <template v-if="product.sellers_count">
                                                <i class="it it-store mr-1"></i>
                                                {{ product.sellers_count }} فروشگاه
                                            </template>
                                        </div>-->
                                    </div>
                                </template>
                            </template>
                        </div>
                    </div>
                </div>
            </template>
        </div>
        <div class="text-center">
            <span class="btn btn-more bg-white shadow text-primary"
                  @click.prevent="showMore(!showMoreState)" @keyup.enter="showMore(!showMoreState)"
                  @keyup.space="showMore(!showMoreState)">
                <template v-if="showMoreState === true">
                    نمایش کمتر
                    <i :class="['it', 'it-arrow-up']"></i>
                </template>
                <template v-else>
                    نمایش بیشتر
                    <i :class="['it', 'it-arrow-down']"></i>
                </template>
            </span>
        </div>
    </div>
</template>

<script>
export default {
    name: "tab-products-new",
    data: function () {
        let self = this;

        return {


            showMoreState: false,
            showableTabs: null,
            silceCounts: {
                xx: 10,
                el: 8,
                xl: 8,
                lg: 8,
                md: 6,
                sm: 4,
                tm: 2,
                im: 2,
            },
            fullCounts: {
                xx: 20,
                el: 20,
                xl: 20,
                lg: 20,
                md: 18,
                sm: 20,
                tm: 20,
                im: 20,
            },
        };
    },
    props: {
        titles: {
            type: Array,
            required: true,
        },
    },
    methods: {


        showMore(state) {
            let self = this;
            self.showMoreState = state;
            let device = this.$root.device();

            if (self.showMoreState === true) {
                self.showableTabs.forEach(function (tab, index) {
                    tab.products = self.tabs[index].products.slice(0, self.fullCounts[device]);
                });
            } else {
                window.setTimeout(function () {
                    self.showableTabs.forEach(function (tab, index) {
                        tab.products = self.tabs[index].products.slice(0, self.silceCounts[device]);
                    });
                }, 0);
            }
        },
        makeSourceset(image, size) {
            return image.url[size] + ', ' + image.url[size + '_1_5x'] + ' 1.5x, ' + image.url[size + '_2x'] + ' 2x';
        }
    },
    mounted() {
        console.log(this.titles);
        
        /*let self = this;

        this.showableTabs = JSON.parse(JSON.stringify(self.tabs));

        window.setTimeout(function () {
            self.showMore(false);
        }, 0);*/
    }

}
</script>

<style scoped>
.tab-products .my-collapse, .tab-products .my-expand {
    overflow: hidden;
    transition: height 0.55s ease;
    padding-bottom: 20px;
}

.tab-products .nav-link.active {
    color: #212529;
}

.tab-products .nav-link {
    color: #6f6f6f;
    background-color: transparent;
    border: none;
    padding: 0;
}

.tab-products .nav-tabs {
    border: none;
}

.tab-products .tab-content {
    padding: 0;
    min-height: auto;
}

.tab-products .nav-item {
    margin-bottom: 0;
}

.tab-products .nav-item a {
    padding-left: 8px;
    margin-left: 8px;
    border-left: 2px solid #212529;
    border-radius: 0;
}

.tab-products .nav-item:last-child a {
    border-left: none;
}

.tab-products .flex-item {
    width: 25%;
    margin: 0;
    border-bottom: 1px solid #d1d1d1;
    border-left: 1px solid #d1d1d1;
    margin-bottom: -1px;
    padding: 10px;
    text-align: center;
}

.tab-products .btn-more {
    margin-top: 0;
}

.tab-products .flex-item .title {
    font-weight: 500;
    height: 46px;
}

.tab-products .col .title {
    font-weight: 500;
    height: 46px;
    overflow: hidden;
}

.tab-products .col {
    border-left: 1px solid #dee2e6;
    border-bottom: 1px solid #dee2e6;
}

@media (min-width: 1500px) {
    .tab-products .col:nth-child(5n) {
        border-left: none;
    }

    /*.tab-products .my-collapse {
        height: 583px;
    }

    .tab-products .my-expand {
        height: 1073px;
    }*/
    .tab-products .col {
        min-width: 260px;
    }
}

@media (min-width: 1300px) and (max-width: 1499px) {
    .tab-products .col:nth-child(4n) {
        border-left: none;
    }

    /*.tab-products .my-collapse {
        height: 583px;
    }

    .tab-products .my-expand {
        height: 1318px;
    }*/
    .tab-products .col {
        min-width: 260px;
    }
}

@media (min-width: 1200px) and (max-width: 1299px) {
    .tab-products .col:nth-child(4n) {
        border-left: none;
    }

    /*.tab-products .my-collapse {
        height: 583px;
    }

    .tab-products .my-expand {
        height: 1318px;
    }*/
    .tab-products .col {
        min-width: 230px;
    }
}

@media (min-width: 992px) and (max-width: 1199px) {
    .tab-products .col:nth-child(4n) {
        border-left: none;
    }

    /*.tab-products .my-collapse {
        height: 583px;
    }

    .tab-products .my-expand {
        height: 1318px;
    }*/
    .tab-products .col {
        min-width: 210px;
    }
}

@media (min-width: 768px) and (max-width: 991px) {
    .tab-products .col:nth-child(3n) {
        border-left: none;
    }

    /*.tab-products .my-collapse {
        height: 583px;
    }

    .tab-products .my-expand {
        height: 1563px;
    }*/
    .tab-products .col {
        min-width: 210px;
    }
}

@media (min-width: 576px) and (max-width: 767px) {
    .tab-products .col:nth-child(2n) {
        border-left: none;
    }

    /*.tab-products .my-collapse {
        height: 583px;
    }

    .tab-products .my-expand {
        height: 2544px;
    }*/
    .tab-products .col {
        min-width: 200px;
    }
}

@media (min-width: 360px) and (max-width: 575px) {
    .tab-products .col:nth-child(1n) {
        border-left: none;
    }

    /*.tab-products .my-collapse {
        height: 583px;
    }

    .tab-products .my-expand {
        height: 4992px;
    }*/
    .tab-products .col {
        min-width: 200px;
    }
}

@media (max-width: 359px) {
    .tab-products .col:nth-child(1n) {
        border-left: none;
    }

    /*.tab-products .my-collapse {
        height: 583px;
    }

    .tab-products .my-expand {
        height: 4992px;
    }*/
    .tab-products .col {
        min-width: 180px;
    }
}
</style>
