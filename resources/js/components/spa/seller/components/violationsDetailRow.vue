<template>
    <div class="row-details">
        <VueSlideToggle :open="$root.$data.showVueTableRowData === rowData.id" :duration="500">

            <ul class="details-box" v-if="view">
                <li class="details-box-section">
                    <div>
                        قیمت شما
                    </div>
                    <div>
                        {{ rowData.amount.toLocaleString() }}
                    </div>
                </li>
                <li class="details-box-section">
                    <div>
                        وضعیت
                    </div>
                    <div>

                        <div class="status-icon-box" :title="view.priceStatuses[(rowData.price.status)]['title']"
                             :class="[view.priceStatuses[(rowData.price.status)]['color']]">
                            <i :class="['fa', 'fa-lg', view.priceStatuses[(rowData.price.status)]['icon']]"></i>
                        </div>

                    </div>
                </li>
                <li class="details-box-section">
                    <div>
                        تخلف
                    </div>
                    <div>
                        <div class="font-weight-bold">
                            <div :class="[view.violationStatuses[rowData.price.num_violations]['color']]">
                                {{ rowData.price.num_violations }}
                                <!--<i :class="['fa', violationStatuses[props.rowData.num_violations]['icon']]"></i>-->
                            </div>
                        </div>
                    </div>
                </li>
                <li class="details-box-section">
                    <div>
                        شروع تعلیق
                    </div>
                    <div v-if="rowData.created_at" class="en date-box" dir="ltr">
                        {{ rowData.created_at }}
                    </div>
                </li>
                <li class="details-box-section">
                    <div>
                        پایان تعلیق
                    </div>
                    <div v-if="rowData.suspend_end_at" class="en date-box" dir="ltr">
                        {{ rowData.suspend_end_at }}
                    </div>
                </li>
                <li class="details-box-section">
                    <div>
                        علت تعلیق
                    </div>
                    <div class="en date-box" dir="ltr">
                        {{ view.causes[rowData.cause] ? view.causes[rowData.cause]['title'] : '' }}
                    </div>
                </li>
                <!--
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
                        عملیات
                    </div>
                    <div class="d-flex actions-container">

                        <div
                            v-if="rowData.status !== 's'"
                            class="btn-box"
                            :title="view.statuses[rowData.status]['title']"
                            @click.prevent="view.publishItem(rowData, rowIndex)"
                            :class="[view.statuses[rowData.status]['color']]"
                            v-wave>
                            <i :class="['it', view.statuses[rowData.status]['icon']]"></i>
                        </div>
                        <div
                            v-else
                            class="btn-box"
                            @click.prevent="view.publishItem(rowData, rowIndex)"
                            :class="['disabled', view.statuses[rowData.status]['color']]"
                            :title="view.statuses[rowData.status]['title']">
                            <i :class="['it', view.statuses[rowData.status]['icon']]"></i>
                        </div>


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
                    </div>
                </li>
                -->
            </ul>


        </VueSlideToggle>

    </div>
</template>

<script>
import {VueSlideToggle} from 'vue-slide-toggle'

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
    components: {VueSlideToggle},
    mounted() {
        this.myList = this.$root.getRefsDom('myList').myList;
        this.view = this.$root.getRefsDom('view').view;
        $('.row-details').parent().css({padding: 0, borderTop: 0});
    }
}
</script>

<style lang="scss" scoped>
.status-icon-box{
    width: 30px;
}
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