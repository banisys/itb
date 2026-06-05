<template>
    <div class="pb-3">
        <panel-header class="mb-2" :icon="currentRouteData ? currentRouteData.icon : ''" :title="'داشبورد'"/>
<!--details.storeName-->
        <div class="w-100 overflow-auto">
            <template v-for="item in alerts">
                <div class="alert-box bg-light-gray mt-1">
                    {{ item.text }}
                </div>
            </template>
        </div>
        <div class="row m-manager  ">
            <div class="col-6 radial-container">
                <div class="prices-statistic-box d-flex justify-content-between pr-2 pl-2 sky-blue-bg">
                    <div class="statistic-title">
<!--                        دفعات نمایش قیمت کالا-->
                      مدت همکاری
                        <div class="text-center statistic-num-one">
<!--                            {{ statistics.pricesClicks }}-->
                            {{ statistics.collaboration }}
                        </div>
                    </div>
                    <div class="d-flex align-items-center justify-content-center d-icon-box">
                        <span class="it it-diagram d-one"></span>
                    </div>
                </div>
            </div>
            <div class="col-6 radial-container">
                <div class="prices-statistic-box  d-flex justify-content-between pr-2 pl-2 yellow-bg">
                    <div class="statistic-title">
                        بازدید از نمایه فروشگاه
                        <div class="text-center statistic-num-two">
                            {{ statistics.profileClicks }}
                        </div>
                    </div>
                    <div class="d-flex align-items-center justify-content-center d-icon-box">
                        <span class="it it-diagram d-two"></span>
                    </div>
                </div>
            </div>
        </div>
        <div class="row m-manager  ">
            <div class="col-6 radial-container">
                <div class="prices-statistic-box purple-bg d-flex justify-content-between pr-2 pl-2">
                    <div class="statistic-title">
                        کالای منتشر شده
                    </div>
                    <div class="statistic-chart d-flex justify-content-center align-items-center">
                        <radial-progress-bar
                            :startColor="'#a703b2'"
                            :stopColor="'#a703b2'"
                            :innerStrokeColor="'#b4b4b4'"
                            :strokeWidth="$root.$data.windowInnerWidth < 1300 ? 10 : 15"
                            :innerStrokeWidth="$root.$data.windowInnerWidth < 1300 ? 10 : 15"
                            :diameter="$root.$data.windowInnerWidth < 1300 ? 100 : 150"
                            :completed-steps="prices.activeCount"
                            :total-steps="prices.relatedCount"
                        >
                        <span class="purple-color">
                            {{ prices.activeCount }}/{{ prices.relatedCount }}
                        </span>
                        </radial-progress-bar>
                    </div>
                </div>
            </div>
            <div class="col-6 radial-container">
                <div class="prices-statistic-box blue-bg d-flex justify-content-between pr-2 pl-2">
                    <div class="statistic-title">
                        حداکثر کالای مجاز
                    </div>
                    <div class="statistic-chart d-flex justify-content-center align-items-center">
                        <radial-progress-bar
                            :startColor="'#6149de'"
                            :stopColor="'#6149de'"
                            :innerStrokeColor="'#b4b4b4'"
                            :strokeWidth="$root.$data.windowInnerWidth < 1300 ? 10 : 15"
                            :innerStrokeWidth="$root.$data.windowInnerWidth < 1300 ? 10 : 15"
                            :diameter="$root.$data.windowInnerWidth < 1300 ? 100 : 150"
                            :completed-steps="prices.relatedCount"
                            :total-steps="prices.maxCount"
                        >
                        <span class="blue-color">
                              {{ prices.relatedCount }}/{{ prices.maxCount }}
                        </span>
                        </radial-progress-bar>
                    </div>
                </div>
            </div>
        </div>
        <div class="row date-container-box">
            <div class="col-tm-12 col-sm-6 col-lg-6 col-xl-4 date-container m-manager">
                <div>
                    <hooper
                        ref="hooperOne"
                        :wheelControl="false"
                        class="slider-container"
                        :rtl="true">
                        <slide
                            v-if="statistics.mService.dateStatistics"
                            v-for="(item,index) in statistics.mService.dateStatistics"
                            :key="index"
                            style="width: 100%"
                        >
                            <div class="date-statistic-box d-flex justify-content-between">
                                <div
                                    class="date-details-box d-flex justify-content-around align-items-center flex-column">
                                    <div>
                                        انقضای قرارداد پنل
                                    </div>
                                    <div>{{ item['endAt'] }}</div>
                                    <div class="progress-bar position-relative" style="width: 100%">
                                        {{
                                            checkExpirationPercent('mService', item['remainingDays'], item['totalDays'])
                                        }}
                                        <div
                                            :style="{width:mServicePercent}"
                                            class="position-absolute">

                                        </div>
                                    </div>
                                    <div>
                                        <template v-if="item['remainingDays']">
                                            {{ item['remainingDays'] }}

                                            روز دیگر
                                        </template>
                                        <template v-else>
                                            منقضی شده
                                        </template>
                                    </div>
                                </div>
                                <div class="clock-icon d-flex justify-content-center align-items-center">
                                    <div class="position-relative">
                                        <span class="it it-time-icon"></span>
                                        <div v-if="!item['remainingDays']"
                                             class="check-box position-absolute d-flex justify-content-center align-items-center error-check">
                                            <i class="it it-close"></i>
                                        </div>
                                        <div v-else-if="item['remainingDays'] < 15"
                                             class="check-box position-absolute d-flex justify-content-center align-items-center warning-check">
                                            <i class="it it-warning"></i>
                                        </div>
                                        <div v-else-if="item['remainingDays'] >=  15"
                                             class="check-box position-absolute d-flex justify-content-center align-items-center normal-check">
                                            <i class="it it-check"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </slide>
                        <slide v-if="!statistics.mService.dateStatistics">
                            <div class="date-statistic-box d-flex justify-content-between">
                                <div
                                    class="date-details-box d-flex justify-content-around align-items-center flex-column">
                                    <div>انقضای قرارداد پنل</div>
                                    <div class="invisible">00 / 00</div>
                                    <div class="progress-bar position-relative" style="width: 100%">
                                        <div
                                            :style="{width:0}"
                                            class="position-absolute">
                                        </div>
                                    </div>
                                    <div>
                                        بدون قرارداد
                                    </div>
                                </div>
                                <div class="clock-icon d-flex justify-content-center align-items-center">
                                    <div class="position-relative">
                                        <span class="it it-time-icon"></span>
                                        <div
                                            class="check-box position-absolute d-flex justify-content-center align-items-center error-check">
                                            <i class="it it-close"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </slide>
                        <hooper-navigation
                            v-if="statistics.mService.dateStatistics && statistics.mService.dateStatistics.length>1"
                            slot="hooper-addons"></hooper-navigation>
                    </hooper>
                </div>
            </div>
            <div class="col-tm-12 col-sm-6 col-lg-6 col-xl-4 date-container m-manager  ">
                <div>
                    <hooper
                        ref="hooperTwo"
                        :wheelControl="false"
                        class="slider-container"
                        :rtl="true">
                        <slide
                            v-if="statistics.bService.dateStatistics"
                            v-for="(item,index) in statistics.bService.dateStatistics"
                            :key="index"
                        >
                            <div class="date-statistic-box d-flex justify-content-between">
                                <div
                                    class="date-details-box d-flex justify-content-around align-items-center flex-column">
                                    <div>انقضای قرارداد بنر</div>
                                    <div>{{ item['endAt'] }}</div>
                                    <div class="progress-bar position-relative" style="width: 100%">
                                        {{
                                            checkExpirationPercent('bService', item['remainingDays'], item['totalDays'])
                                        }}
                                        <div
                                            :style="[item['remainingDays'] ? {width:bServicePercent} : {width:0}]"
                                            class="position-absolute">
                                        </div>
                                    </div>
                                    <div>
                                        <template v-if="item['remainingDays']">
                                            {{ item['remainingDays'] }}

                                            روز دیگر
                                        </template>
                                        <template v-else>
                                            منقضی شده
                                        </template>
                                    </div>
                                </div>
                                <div class="clock-icon d-flex justify-content-center align-items-center">
                                    <div class="position-relative">
                                        <span class="it it-time-icon"></span>
                                        <div v-if="!item['remainingDays']"
                                             class="check-box position-absolute d-flex justify-content-center align-items-center error-check">
                                            <i class="it it-close"></i>
                                        </div>
                                        <div v-else-if="item['remainingDays'] < 15"
                                             class="check-box position-absolute d-flex justify-content-center align-items-center warning-check">
                                            <i class="it it-warning"></i>
                                        </div>
                                        <div v-else-if="item['remainingDays'] >=  15"
                                             class="check-box position-absolute d-flex justify-content-center align-items-center normal-check">
                                            <i class="it it-check"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </slide>
                        <slide v-if="!statistics.bService.dateStatistics">
                            <div class="date-statistic-box d-flex justify-content-between">
                                <div
                                    class="date-details-box d-flex justify-content-around align-items-center flex-column">
                                    <div>انقضای قرارداد بنر</div>
                                    <div class="invisible">00 / 00</div>
                                    <div class="progress-bar position-relative" style="width: 100%">
                                        <div
                                            :style="{width:0}"
                                            class="position-absolute">
                                        </div>
                                    </div>
                                    <div>
                                        بدون قرارداد
                                    </div>
                                </div>
                                <div class="clock-icon d-flex justify-content-center align-items-center">
                                    <div class="position-relative">
                                        <span class="it it-time-icon"></span>
                                        <div
                                            class="check-box position-absolute d-flex justify-content-center align-items-center error-check">
                                            <i class="it it-close"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </slide>
                        <hooper-navigation
                            v-if="statistics.bService.dateStatistics && statistics.bService.dateStatistics.length>1"
                            slot="hooper-addons"></hooper-navigation>
                    </hooper>
                </div>
            </div>
            <div class="col-tm-12 col-sm-6 col-lg-6 col-xl-4 date-container m-manager  ">
                <div>
                    <hooper
                        ref="hooperTree"
                        :wheelControl="false"
                        class="slider-container"
                        :rtl="true">
                        <slide
                            v-if="statistics.tService.dateStatistics"
                            v-for="(item,index) in statistics.tService.dateStatistics"
                            :key="index"
                        >
                            <div class="date-statistic-box d-flex justify-content-between">
                                <div
                                    class="date-details-box d-flex justify-content-around align-items-center flex-column">
                                    <div>انقضای قرارداد بنر</div>
                                    <div>{{ item['endAt'] }}</div>
                                    <div class="progress-bar position-relative" style="width: 100%">
                                        {{
                                            checkExpirationPercent('tService', item['remainingDays'], item['totalDays'])
                                        }}
                                        <div
                                            :style="[item['remainingDays'] ? {width:tServicePercent} : {width:0}]"
                                            class="position-absolute">
                                        </div>
                                    </div>
                                    <div>
                                        <template v-if="item['remainingDays']">
                                            {{ item['remainingDays'] }}

                                            روز دیگر
                                        </template>
                                        <template v-else>
                                            منقضی شده
                                        </template>
                                    </div>
                                </div>
                                <div class="clock-icon d-flex justify-content-center align-items-center">
                                    <div class="position-relative">
                                        <span class="it it-time-icon"></span>
                                        <div v-if="!item['remainingDays']"
                                             class="check-box position-absolute d-flex justify-content-center align-items-center error-check">
                                            <i class="it it-close"></i>
                                        </div>
                                        <div v-else-if="item['remainingDays'] < 15"
                                             class="check-box position-absolute d-flex justify-content-center align-items-center warning-check">
                                            <i class="it it-warning"></i>
                                        </div>
                                        <div v-else-if="item['remainingDays'] >=  15"
                                             class="check-box position-absolute d-flex justify-content-center align-items-center normal-check">
                                            <i class="it it-check"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </slide>
                        <slide v-if="!statistics.tService.dateStatistics">
                            <div class="date-statistic-box d-flex justify-content-between">
                                <div
                                    class="date-details-box d-flex justify-content-around align-items-center flex-column">
                                    <div>انقضای قرارداد آی تی تخفیف</div>
                                    <div class="invisible">00 / 00</div>
                                    <div class="progress-bar position-relative" style="width: 100%">
                                        <div
                                            :style="{width:0}"
                                            class="position-absolute">
                                        </div>
                                    </div>
                                    <div>
                                        بدون قرارداد
                                    </div>
                                </div>
                                <div class="clock-icon d-flex justify-content-center align-items-center">
                                    <div class="position-relative">
                                        <span class="it it-time-icon"></span>
                                        <div
                                            class="check-box position-absolute d-flex justify-content-center align-items-center error-check">
                                            <i class="it it-close"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </slide>
                        <hooper-navigation
                            v-if="statistics.tService.dateStatistics && statistics.tService.dateStatistics.length>1"
                            slot="hooper-addons"></hooper-navigation>
                    </hooper>
                </div>
            </div>
        </div>
    </div>
</template>
<script>
import panelHeader from "../components/panelHeader";
import axios from "axios";
import RadialProgressBar from 'vue-radial-progress'
import {
    Hooper,
    Slide,
    Navigation as HooperNavigation
} from 'hooper';

export default {
    name: "home",
    data: function () {
        let self = this;
        return {
            mounted: false,
            completedSteps: 0,
            totalSteps: 10,
            alerts: [],
            details: {
                userId: null,
                userName: null,
                storeName: null,
            },
            prices: {
                relatedCount: 0,
                activeCount: 0,
                maxCount: 0
            },
            statistics: {
                mService: {dateStatistics: []},
                bService: {dateStatistics: []},
                tService: {dateStatistics: []},
                profileClicks: 0,
                collaboration: ''
                // pricesClicks: 0
            },

            mServicePercent: 0 + '%',
            bServicePercent: 0 + '%',
            tServicePercent: 0 + '%',

            loopKey: 0,
        }
    },
    methods: {
        checkExpirationPercent(type, remaining, total) {
            let percent = 100 - ((remaining / total) * 100) + '%';
            if (percent === '100%' || percent === 'NaN%') {
                percent = '0%';
            }
            if (type === 'mService') {
                setTimeout(() => {
                    this.mServicePercent = percent
                }, 100);
            } else if (type === 'bService') {
                setTimeout(() => {
                    this.bServicePercent = percent
                }, 100);
            } else {
                setTimeout(() => {
                    this.tServicePercent = percent
                }, 100);
            }
        },

        async getPageData() {
            try {
                this.$root.$data.generalLoadingMode = true;
                let response = await axios.get('get-home-infos');
                this.$root.$data.generalLoadingMode = false;
                this.alerts = response.data.alerts;
                this.details = response.data.details;
                let mService = response.data.statistics.mService;
                let bService = response.data.statistics.bService;
                let tService = response.data.statistics.tService;
                this.statistics.mService.dateStatistics = mService ? mService.dateStatistics : null;
                this.statistics.bService.dateStatistics = bService ? bService.dateStatistics : null;
                this.statistics.tService.dateStatistics = tService ? tService.dateStatistics : null;
                this.statistics.profileClicks = response.data.statistics.profileClicks;
                // this.statistics.pricesClicks = response.data.statistics.pricesClicks;
                this.statistics.collaboration = response.data.statistics.collaboration
                setTimeout(() => {
                    this.prices = response.data.statistics.prices;
                }, 100);
            } catch (error) {
                this.$root.checkAuthorized(error);
            }
        },
        updateSliders() {
            if (this.loopKey < 500) {
                this.$refs.hooperOne.update();
                this.$refs.hooperTwo.update();
                this.$refs.hooperTree.update();
                setTimeout(() => {
                    this.updateSliders();
                }, 1);
                this.loopKey += 1;
            } else {
                this.loopKey = 0;
            }
        },
    },
    components: {
        panelHeader,
        RadialProgressBar,
        Hooper,
        Slide,
        HooperNavigation,
    },
    mounted() {
        this.getPageData();
    },
    watch: {
        isMenuOpen: function () {
            this.updateSliders()
        }
    },
    props: {
        currentRouteData: {
            type: Object,
            default() {
                return null;
            },
        },
        isMenuOpen: {
            type: Boolean,
            default: true,
        },
    },

}
</script>

<style lang="scss">
.it-diagram {
    font-size: 100px !important;
}

.d-icon-box {
    width: 150px;
    height: 150px;
}

.d-two {
    color: #fee7bb
}

.d-one {
    color: #cde9fe
}

.statistic-num-one, .statistic-num-two {
    line-height: 90px;
    font-weight: normal;
    font-stretch: normal;
    font-style: normal;
    letter-spacing: -0.9px;
    padding: 10px 5px;
}

.statistic-num-two {
    font-size: 30px;
    text-align: right;
    color: #f8a23a;
}

.statistic-num-one {
    font-size: 30px;
    text-align: right;
    color: #4aa2d1;
}

.statistics-box {
    height: 170px;

    &:nth-child(1) {
        background-color: #fff9ee;
    }

    &:nth-child(2) {
        background-color: #f5fbff;
    }
}

.check-box {
    width: 25px;
    height: 25px;
    border-radius: 50%;
    background-color: white;
    bottom: -9px;
    right: 0;
}

.error-check {
    border: 2px solid #ff0600;
    color: #ff0600;

    i {
        position: absolute;
        font-size: 12px;
        left: 5px;
    }
}

.warning-check {
    border: 2px solid #ff8303;
    color: #ff8303;

    i {
        position: absolute;
    }
}

.normal-check {
    border: 2px solid #38c172;
    color: #38c172;
}

@import 'hooper/dist/hooper.css';
/******hooper*****/
.hooper-next, .hooper-prev {
    padding: 0 !important;
    top: 85%;
}

/******hooper*****/
.date-details-box {
    width: calc(100% - 115px);
    // padding: 10px 0; mobile
    padding: 10px;
    //width: 65%;
    font-size: 18px;
    font-weight: normal;
    font-stretch: normal;
    font-style: normal;
    line-height: 2.22;
    letter-spacing: -0.54px;
    text-align: right;
    color: #000;
}

.clock-icon {
    height: 100%;
    width: 115px;
    border-radius: 5px;
    background-color: #f8f8f8;
    //width: 152px;
    span {
        font-size: 68px;
        color: #1a73e8;
    }
}

.slider-container {
    box-shadow: 0 8px 10px 0 rgba(0, 0, 0, 0.15);
    width: 100%;
    height: 168px;
    border-radius: 5px;
    overflow: hidden;
}

.purple-bg {
    background-color: #feeeff;
}

.blue-bg {
    background-color: #f4f2ff;
}

.sky-blue-bg {
    background-color: #f5fbff;
}

.yellow-bg {
    background-color: #fff9ee;
}


.blue-color {
    color: #6149de;
}

.purple-color {
    color: #a703b2;
}

/********************/
.date-statistic-box {
    height: 168px;
    background-color: #fff;
}

/******************/
.statistic-chart {
    min-width: 162px;
    font-weight: 500;
    line-height: 1.77;
    letter-spacing: -0.39px;
    color: #6149de;
}

.statistic-title {
    width: max-content !important;
    font-size: 18px;
    font-weight: normal;
    font-stretch: normal;
    font-style: normal;
    line-height: 2.22;
    letter-spacing: -0.54px;
    text-align: right;
    color: #000;
}

.statistic-title, .statistic-chart {
    width: max-content;
    height: 168px;
}


.prices-statistic-box {
    font-size: 22px;
    font-weight: 500;
    font-stretch: normal;
    font-style: normal;
    line-height: 1.82;
    letter-spacing: -0.66px;
    text-align: left;
}

.prices-statistic-box {
    width: 100%;
    min-height: 168px;
    border-radius: 5px;
    box-shadow: 0 8px 10px 0 rgba(0, 0, 0, 0.15);
}

@media (max-width: 1299px) {
    .d-icon-box {
        display: none !important;
    }
    .slider-container, .prices-statistic-box {
        box-shadow: 0 3px 7px 0 rgba(0, 0, 0, 0.15);
    }
    .slider-container {
        height: 135px
    }
    .date-statistic-box {
        height: 135px
    }
    .clock-icon {
        width: 90px;
    }
    .date-details-box {
        width: calc(100% - 90px);
    }
    .clock-icon {
        span {
            font-size: 64px;
        }
    }
    .date-details-box {
        font-size: 15px;
    }
    .statistic-title {
        font-size: 15px;
    }
    .statistic-title {
        height: max-content;
        width: 100px;
        line-height: 2.67;
        letter-spacing: -0.45px;
        color: #000;
    }
    .prices-statistic-box {
        flex-direction: column;
        align-items: center;
        min-height: max-content;
    }
    .statistic-chart {
        height: max-content;
        font-size: 13px;
    }
    .radial-container {
        &:nth-child(1) {
            padding-left: 5px;
        }

        &:nth-child(2) {
            padding-right: 5px;
        }
    }

    .date-container-box {
        margin: 0 -5px -5px -5px;
    }
    .date-container {
        &:nth-child(n) {
            padding-left: 5px;
        }

        &:nth-child(n+1) {
            padding-right: 5px;
        }
    }
}

.m-manager {
    margin-top: 10px;
}

@media(min-width: 1299px) {
    .m-manager {
        margin-top: 25px;
    }
}
</style>
