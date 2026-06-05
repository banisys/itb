<template>
    <div class="row-details">
        <VueSlideToggle :open="$root.$data.showVueTableRowData === rowData.id" :duration="500">
            <ul class="details-box">
                <li class="details-box-section">
                <span>
                    فروشندگان
                </span>
                    <span>
                     {{ rowData.sellers_count }}
                        فروشگاه
                </span>
                </li>
                <li class="details-box-section">
                   <span>
                   کمترین قیمت
                </span>
                    <span>
                <template v-if="rowData.amount">
                    {{ rowData.amount.toLocaleString() }}
                </template>
                <template v-else>
                    ناموجود!
                </template>
                </span>
                </li>
                <template v-if="rowData.details.user_priced">
                    <li class="details-box-section">
                   <span>
                       قیمت شما
                </span>
                        <div class="d-flex justify-content-center">
                            <template v-if="rowData.details.priced_by === 'MAN'">
                                <i class="it it-user-login d-flex align-items-center" style="margin-top: -5px;"></i>
                            </template>
                            <template v-else>
                                <i class="it it-bot-icon-75 price-icon-bot  d-flex align-items-center"></i>
                            </template>
                            &nbsp;
                            <div class="d-flex align-items-center">
                                {{ rowData.details.price_amount.toLocaleString() }}
                            </div>
                        </div>
                    </li>
                </template>
                <template v-if="rowData.details.user_priced && view && myList">
                    <li class="details-box-section">
                        <span>حذف قیمت</span>
                        <template v-if="rowData.details.price_status!== 's'">
                            <div @click="view.showDestroyingPriceBox(rowData,myList.searchedIds)"
                                 class="cursor-pointer">
                                <div class="btn-box red-color" v-wave>
                                    <i class="it it-trash-icon"></i>
                                </div>
                            </div>
                        </template>
                        <template v-else>
                            <div class="cursor-pointer">
                                <div class="btn-box red-color disabled" v-wave>
                                    <i class="it it-trash-icon"></i>
                                </div>
                            </div>
                        </template>
                    </li>
                </template>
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
        this.view = this.$root.getRefsDom('pricing').pricing;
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