<template>
    <div v-if="loaded && items.length" class="position-relative d-flex justify-content-between align-items-center">
        <div class="w-100 position-relative">
            <div class="itt-content-box">
                <div class="d-flex itt-container">
                    <div class="img-box"
                         :class="[!$root.$data.desktop && dataItems.length < 3 && $root.$data.windowInnerWidth > 576 ||  $root.$data.desktop && dataItems.length < 3 ? 'position-absolute' : '']"
                    >
                        <img
                            width="auto"
                            src="../../../images/it-takhfif-bg-1.png" alt="it takhfif"/>
                    </div>
                    <div
                        class="ml-2"
                        :class="[!$root.$data.desktop || dataItems.length < 3 ? 'd-flex justify-content-center' : '']"
                        :style=
                            "[
                  !$root.$data.desktop &&  dataItems.length > 3 || !$root.$data.desktop &&  dataItems.length < 3 && $root.$data.windowInnerWidth < 576
                  ?
                  {width: 'calc(100% - 110px)'}
                  :
                  $root.$data.desktop &&  dataItems.length > 3
                  ?
                  {width: 'calc(100% - 120px)'}
                  :
                  {width: '100%'}
                 ]">
                        <template v-if="$root.$data.desktop">
                            <template v-if="dataItems.length < 3">
                                <desktop
                                    style="max-width: 350px"
                                    v-for="(item, index) in dataItems" :key="index"
                                    :item="item"
                                />
                            </template>
                            <template v-else>
                                <carousel
                                    dir="rtl"
                                    :rtl="true"
                                    :per-page="3"
                                    :per-page-custom="[]"
                                    :paginationEnabled="false"
                                    navigationEnabled
                                    :navigationClickTargetSize="0"
                                >
                                    <slide v-for="(item, index) in dataItems" :key="index">
                                        <desktop
                                            :key="index"
                                            :item="item"
                                        />
                                    </slide>
                                </carousel>
                            </template>
                        </template>
                        <template v-else>
                            <mobile
                                :style="[!$root.$data.desktop && dataItems.length < 3 && $root.$data.windowInnerWidth > 576 ? {maxWidth: '170px'} : {}]"
                                v-for="(item, index) in dataItems" :key="index"
                                :item="item"
                            />
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
<script>
import Carousel from "../vue-carousel/Carousel";
import Slide from "../vue-carousel/Slide";
import Mobile from "./components/Mobile";
import Desktop from "./components/Desktop";

export default {
    name: 'Index',
    components: {
        Desktop,
        Carousel,
        Slide,
        Mobile
    },
    data() {
        let self = this;
        return {
            loaded: false,
            dataItems: [],
            showTimeBar: false,
            x: 0,
            y: 0,
        };
    },
    props: {
        items: {
            type: Array,
            required: true,
        }
    },
    methods: {
        recalculateTime() {
            let self = this;
            let now = Math.round((new Date()).getTime() / 1000);
            let percent, remain_time, h, m, s;
            self.dataItems.forEach(function (el) {
                percent = 100 - parseInt(((el.end_at_seconds - now) / el.duration_seconds) * 100);
                if (percent > 100) {
                    percent = 100;
                }
                if (percent < 0) {
                    percent = 0;
                }

                el.time_percent = percent;

                if (percent >= 0 && percent <= 100) {
                    remain_time = el.end_at_seconds - now;
                    if (remain_time > 86400) {
                        remain_time = parseInt(remain_time / 86400);
                    } else {
                        h = parseInt(remain_time / 3600);
                        m = parseInt((remain_time - h * 3600) / 60);
                        s = remain_time - h * 3600 - m * 60;
                        remain_time = (h < 10 ? '0' + h : h) + ' : ' + (m < 10 ? '0' + m : m) + ' : ' + (s < 10 ? '0' + s : s);
                    }
                    el.remain_time = remain_time;
                } else {
                    el.remain_time = 0;
                }
            });

            window.setTimeout(function () {
                self.recalculateTime();
            }, 1000);
        },
    },
    mounted() {
        let self = this;
        self.dataItems = self.$root.shuffle(self.items);
        //<==here
        //self.dataItems = self.dataItems.slice(1, 3);
        //<==here
        self.recalculateTime();
        this.loaded = true;
    },
}
</script>


<style lang="scss" scoped>
.itt-content-box {
    overflow-x: auto
}

.itt-container {
    width: max-content;
    position: relative;
    background-color: #ff333c;
    min-width: 100%;
    height: max-content;
    padding: 8px;
}

.itt-container {
    .img-box {
        right: 0;
        bottom: 0;
        top: 0;
        display: flex;
        align-items: center;

        img {
            width: 100px;
            height: auto;
        }
    }
}

@media (min-width: 992px) {
    .itt-content-box {
        border-radius: 15px !important;
        overflow-x: hidden;

        .itt-container {
            width: calc(100% - 120px);

            .img-box {
                img {
                    width: 120px;
                }
            }
        }
    }
}
</style>


<style>
.itt-time {
    font-size: 0.65rem;
    padding: 0 3px;
}

.itt-time-percent-bar {
    width: 95%;
    background-color: #e2e2e2;
    height: 4px;
    position: relative;
    border-radius: 0.25rem;
    clear: both;
    margin: auto;
}

.itt-time-percent-value {
    background-color: #ffbb00;
    position: absolute;
    left: 0;
    top: 0;
    width: 0;
    height: 100%;
    border-radius: 0.25rem;
}

@media (max-width: 991px) {
    .itt-box {
        max-width: 100%;
        padding: 0;
    }
}
</style>

