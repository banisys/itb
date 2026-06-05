<template>
    <div class="row-details">
        <VueSlideToggle :open="$root.$data.showVueTableRowData === rowData.id" :duration="500">
            <ul class="details-box" v-if="view">
                <li class="details-box-section">
                    <div>
                        بروزرسانی
                    </div>
                    <div>
                        <div class="d-flex flex-column">
                            {{ rowData.last_update.split(' ')[0] }}

                            {{ view.$data.last_update_labels[rowData.last_update.split(' ')[1]] }}
                        </div>
                    </div>
                </li>
                <li class="details-box-section">
                    <div class="d-flex align-items-center">
                        قیمت
                    </div>
                    <div>
                        <template v-if="rowData.status !== 's'">
                            <my-money-input
                                class="d-flex"
                                :title="view.last_updated_by[rowData.last_updated_by]['title']"
                                :icon-class="rowData.last_updated_by === 'MAN' ? 'it it-user-login' : 'it it-bot-icon-75'"
                                :value="rowData.amount.toString()"
                                @change="(v) => view.changePrice(v, rowData, rowIndex)"
                            />
                        </template>
                        <template v-else>
                            {{ rowData.amount.toLocaleString() }}
                        </template>
                    </div>
                </li>
                <li class="details-box-section">
                    <div>
                        بروزرسانی
                    </div>
                    <div>
                        <div class="d-block num-fa">
                            <div class="d-inline">
                                {{ rowData.last_update.split(' ')[0] }}
                            </div>
                            <div class="d-inline">
                                {{ view.last_update_labels[rowData.last_update.split(' ')[1]] }}
                            </div>
                        </div>
                    </div>
                </li>

                <li class="details-box-section">
                    <div>
                        تخلف
                    </div>
                    <div class="font-weight-bold" :class="[view.violationStatuses[rowData.num_violations]['color']]">
                        -
                        {{ rowData.num_violations }}
                        -
                    </div>
                </li>
                <li class="details-box-section">
                    <div>
                        بازدید
                    </div>
                    <div>
                        -
                        {{ rowData.clicks }}
                        -
                    </div>
                </li>
                <li class="details-box-section">
                    <div>
                        ربات
                    </div>
                    <div>
                        <div v-if="rowData.bot_url" :title="view.bot_statuses[rowData.bot_status]['title'] +
                                  (rowData.bot_status === 'r' ? ' (' + view.rejectBotComments[rowData.reject_bot_comment] + ')' : '')"
                             :class="[view.bot_statuses[rowData.bot_status]['color']]">
                            <i :class="['fa', 'fa-lg', view.bot_statuses[rowData.bot_status]['icon']]"></i>
                        </div>
                        <div v-else title="بدون ربات">
                            <i :class="['it', 'it-warning-icon gray-color']"></i>
                        </div>
                    </div>
                </li>
                <li class="details-box-section">
                    <div>
                        عملیات
                    </div>
                    <div class="d-flex actions-container">
                        <!------------------------------------->
                        <div
                            v-if="rowData.status !== 's'"
                            class="btn-box"
                            :title="view.statuses[rowData.status]['title']"
                            @click.prevent="view.publishItem(rowData, rowIndex)"
                            :class="[view.statuses[rowData.status]['color']]"
                            v-wave>
                            <i :class="['it', view.statuses[rowData.status]['icon']]"></i>
                        </div>
<!--                        @click.prevent="view.publishItem(rowData, rowIndex)"-->
                        <div
                            v-else
                            class="btn-box"
                            :class="[view.statuses[rowData.status]['color']]"
                            :title="view.statuses[rowData.status]['title']">
                            <i :class="['it', view.statuses[rowData.status]['icon']]"></i>
                        </div>

                        <!------------------------------------->
                        <!--@click="$refs.pricing.showPricingBox(rowData,searchedIds)"-->
                        <template v-if="rowData.status !== 's'">
                            <div class="btn-box blue-color"
                                 @click="view.$refs.pricing.showPricingBox(rowData.product,[])"
                                 v-wave
                            >
                                <i class="it it-edit-icon"></i>
                            </div>
                        </template>
                        <template v-else>
                            <div class="btn-box blue-color disabled">
                                <i class="it it-edit-icon"></i>
                            </div>
                        </template>

                        <!------------------------------------->

                        <template v-if="rowData.status !== 's' && rowData.num_violations < 2">
                            <div class="btn-box red-color" title="حذف"
                                 @click="view.$refs.pricing.showDestroyingPriceBox(rowData.product,[])"
                                 v-wave
                            >
                                <i class="it it-trash-icon"></i>
                            </div>
                        </template>
                        <template v-else>
                            <div class="btn-box red-color disabled">
                                <i class="it it-trash-icon"></i>
                            </div>
                        </template>
                        <!------------------------------------->
                    </div>
                </li>




                <!--                <template v-if="rowData.product.details.user_priced">-->
                <!--                    <li class="details-box-section">-->
                <!--                   <span>-->
                <!--                       قیمت شما-->
                <!--                </span>-->
                <!--                        <div class="d-flex justify-content-center">-->
                <!--                            <template v-if="rowData.product.details.priced_by === 'MAN'">-->
                <!--                                <i class="it it-user-login d-flex align-items-center" style="margin-top: -5px;"></i>-->
                <!--                            </template>-->
                <!--                            <template v-else>-->
                <!--                                <i class="it it-bot-icon-75 price-icon-bot  d-flex align-items-center"></i>-->
                <!--                            </template>-->
                <!--                            &nbsp;-->
                <!--                            <div class="d-flex align-items-center">-->
                <!--                                {{ rowData.user_amount.toLocaleString() }}-->
                <!--                            </div>-->
                <!--                        </div>-->
                <!--                    </li>-->
                <!--                </template>-->
                <!--                <template v-if="rowData.product.details.user_priced && view && myList">-->
                <!--                    <li class="details-box-section">-->
                <!--                        <span>حذف قیمت</span>-->
                <!--                        <div @click="view.showDestroyingPriceBox(rowData,myList.searchedIds)"-->
                <!--                             class="cursor-pointer">-->
                <!--                            <div class="btn-box red-color" v-wave>-->
                <!--                                <i class="it it-trash-icon"></i>-->
                <!--                            </div>-->
                <!--                        </div>-->
                <!--                    </li>-->
                <!--                </template>-->
            </ul>
        </VueSlideToggle>

    </div>
</template>

<script>
import {VueSlideToggle} from 'vue-slide-toggle'
import myMoneyInput from "./myMoneyInput";
export default {
    name: "detailRow",
    data: function () {
        return {
            view: null,
            myList: null
        }
    },
    props: {
        'rowData': {
            type: Object,
            required: true
        },
        'rowIndex': {
            type: Number,
            required: true
        },
        options: {
            type: Object,
        }
    },
    methods: {
        onClick() {},
        checkLastCategory(obj, index) {
            let ind = Math.abs(index);
            let result = Object.keys(obj).map((key) => [Number(key), obj[key]]);
            return result[result.length - 1][0] === ind;
        },
    },
    components: {VueSlideToggle,myMoneyInput},
    mounted() {
        this.myList = this.$root.getRefsDom('myList').myList;
        this.view = this.$root.getRefsDom('view').view;
        $('.row-details').parent().css({padding: 0, borderTop: 0});
    }
}
</script>

<style lang="scss" scoped>
.details-box-section {
    .actions-btn-container {
        //  min-width: 85px;
        //  justify-content: space-between;
    }
}

.row-details {
    background-color: white;
    //padding: 0 15px;
}

.details-box {
    padding: 0;
    list-style-type: none;
    //margin-top: 15px;
    margin-bottom: 10px;

    .details-box-section {
        span:nth-child(1) {
            color: rgba(0, 0, 0, .87);
            font-weight: 600;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        width: 100%;
        display: flex;
        justify-content: space-between;
        min-height: 50px;
        padding: 10px 15px;
        border-top: 1px solid #e4e4e4;

        &:nth-child(1) {
            border-top: none;
        }
    }

    overflow: hidden;
    border: 1px solid #e4e4e4;
    border-radius: 5px;
}

</style>
