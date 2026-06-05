<template>
    <div>
        <slot v-if="!$root.lazy1_loaded" name="loading"></slot>
        <template v-else>
            <div class="buttons text-right">
                <!--
                <button class="btn">
                  <i class="it it-compare-products"></i>
                </button>
                <button class="btn">
                  <i class="it it-heart-o"></i>
                </button>
                <button class="btn">
                  <i class="it it-share"></i>
                </button>
                -->
                <!--
                <button v-if="!isFavorite"
                        class="btn"
                        @click.prevent="add2Favorites"
                        :disabled="$root.loading"
                        title="افزودن به علاقه مندی ها">
                  <i class="it it-heart-o"></i>
                </button>
                <button v-else
                        class="btn"
                        @click.prevent="removeFromFavorites"
                        :disabled="$root.loading"
                        title="حذف از علاقه مندی ها">
                  <i class="it it-heart text-danger"></i>
                </button>
                -->
                <product-pricing v-if="$root.role === 'S'" :product="product"></product-pricing>
            </div>
            <div class="chart shadow-sm1 rounded m-auto">
                <template v-if="chartData && chartData.labels && chartData.labels.length">
                    <line-chart :chart-data="chartData" :options="chartOptions"></line-chart>
                </template>
                <template v-else>
                    <img :src="$root.siteUrl + 'dist/images/diagram.jpg'" width="248" height="216">
                </template>
            </div>
        </template>
    </div>
</template>

<script>

import LineChart from './LineChart.js'
import ProductPricing from './ProductPricing';

export default {
    name: "product-chart",
    components: {LineChart, ProductPricing},
    data() {
        let self = this;

        return {
            chartData: {},
            /************************/
            chartOptions: {
                tooltips: {
                    intersect: false,
                    enabled: true,
                    titleAlign: 'right',
                    bodyAlign: 'right',
                    titleFontStyle: 'bold',
                    bodyFontStyle: 'bold',
                    titleFontFamily: 'IRANSans',
                    bodyFontFamily: 'IRANSans',
                    callbacks: {
                        label: ((tooltipItem, data) => {
                            let label = data.datasets[tooltipItem.datasetIndex].label || '';
                            if (label) {
                                label += ': ';
                            }
                            label += (Math.round(tooltipItem.yLabel * 100) / 100).toLocaleString();
                            return self.convertToFarsiDigits(label);
                        }),
                        title: ((tooltipItems, data) => {
                            return self.convertToFarsiDigits(tooltipItems[0].xLabel);
                        }),
                        labelColor: function (tooltipItem, chart) {
                            let col = chart.config.data.datasets[tooltipItem.datasetIndex].borderColor;
                            return {
                                borderColor: col,
                                backgroundColor: col
                            };
                        },
                    },
                },
                title: {
                    display: true,
                    text: 'تغییرات قیمت 30 روز گذشته',
                    fontSize: 13,
                    fontStyle: 'bold',
                    fontFamily: 'IRANSans'
                    // precision: 0,
                    // callback: function (value, index, values) {
                    //   return self.convertToFarsiDigits(value.toLocaleString());
                    // }
                },
                legend: {
                    display: false
                },
                responsive: true,
                maintainAspectRatio: false,
                spanGaps: false,
                elements: {
                    point: false,//{radius: 2}
                },
                scales: {
                    xAxes: [{
                        gridLines: {
                            borderDash: [2, 2],
                            color: "#dddddd"
                        },
                        ticks: {
                            callback: function (value, index, values) {
                                return self.convertToFarsiDigits(value);
                            },
                            fontFamily: 'IRANSans'
                        }
                    }],
                    yAxes: [{
                        gridLines: {
                            borderDash: [2, 2],
                            color: "#dddddd"
                        },
                        ticks: {
                            callback: function (value, index, values) {
                                return self.convertToFarsiDigits(value.toLocaleString());
                            },
                            fontFamily: 'IRANSans'
                        }
                    }]
                },
            }
            /************************/
        };
    },
    props: {
        product: {
            type: Object,
            required: true
        },
        isFavorite: {
            type: Boolean,
            default() {
                return false;
            }
        },
        /*
        pricesSnapshot: {
            type: Object,
            default() {
                return {};
            }
        },
        btnEditPrice: {
            type: Boolean,
            default() {
                return false;
            }
        },
        price: {
            type: Object,
        }*/
    },
    computed: {
        loaded() {
            return this.$root.lazy1_loaded;
        }
    },
    watch: {
        loaded() {
            this.fetch();
        }
    },
    methods: {
        convertToFarsiDigits(str) {
            let search = ["0", "1", "2", "3", "4", "5", "6", "7", "8", "9"];
            let replace = ["۰", "۱", "۲", "۳", "۴", "۵", "۶", "۷", "۸", "۹",];

            return str.replaceArray(search, replace);
        },

        add2Favorites() {
            let self = this;
            axios['post'](self.$root.siteUrl + 'favorites', {product_id: self.product.id})
                .then(function (response) {
                    self.$parent.result.is_favorite = true;
                })
                .catch(function (error) {
                    self.$root.fireError(error);
                });
        },
        removeFromFavorites() {
            let self = this;

            axios['delete'](self.$root.siteUrl + 'favorites', {params: {product_id: self.product.id}})
                .then(function (response) {
                    self.$parent.result.is_favorite = false;
                })
                .catch(function (error) {
                    self.$root.fireError(error);
                });
        },

        fetch() {
            let self = this;
            if (!self.$root.prices_snapshot) {
                return false;
            }
            self.chartData = {
                labels: self.$root.prices_snapshot.labels,
                datasets: [
                    {
                        label: 'پایین ترین قیمت',
                        borderColor: '#00a82b',
                        backgroundColor: 'rgba(0,0,0,0)',
                        color: '#00a82b',
                        tension: 0,
                        data: self.$root.prices_snapshot.min,
                        borderWidth: 2,
                    },
                    {
                        label: 'میانگین قیمت',
                        borderColor: '#bdbdbd',
                        backgroundColor: 'rgba(0,0,0,0)',
                        color: '#bdbdbd',
                        tension: 0,
                        data: self.$root.prices_snapshot.avg,
                        borderWidth: 2,
                    }
                ]
            };
        },
    },
    mounted() {
        //this.fetch();
        //window.C = this;
    }
}
</script>
<style>
.small {
    max-width: 600px;
    margin: 150px auto;
}
</style>
