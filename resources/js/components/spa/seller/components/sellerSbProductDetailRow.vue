<template>
    <div class="row-details">
        <VueSlideToggle :open="$root.$data.showVueTableRowData === rowData.id" :duration="500">
            <ul class="details-box" v-if="view">
                <li class="details-box-section">
                    <div class="d-flex align-items-center">
                        قیمت
                    </div>
                    <div>
                        {{ rowData.sale_price.toLocaleString() }}
                        <div v-if="rowData.regular_price" class="text-danger line-through">
                            {{ rowData.regular_price.toLocaleString() }}
                        </div>
                    </div>
                </li>
                <li class="details-box-section">
                    <div class="d-flex align-items-center">
                        لینک های کالا
                    </div>
                    <div class="d-flex justify-content-center align-items-center">
                        <div class="d-xl-flex flex-column links-box justify-content-around">
                            <a rel="nofollow noopener noreferrer" target="_blank" v-if="rowData.permalink" :href="rowData.permalink"
                               title="لینک فروشگاه شما">
                                <i class="it it-store"></i>
                            </a>
                            <template v-if="rowData.product">
                                &nbsp;
                                <a title="لینک آی تی بازار" :href="rowData.product.link"
                                   target="_blank">
                                    <i class="it it-review"></i>
                                </a>
                            </template>
                        </div>
                    </div>
                </li>
                <li class="details-box-section">
                    <div class="d-flex align-items-center">
                        وضعیت
                    </div>
                    <div class="d-flex">
                         <template v-if="rowData.select === 's' && rowData.state === 'j'">
                            <span class="max-content" :class="['fa', view.states[rowData.state]['icon']]">
                            </span>
                        </template>
                        <template v-else-if="['pr', 'tr'].indexOf(rowData.status) !== -1">
                            <span class="max-content" :title="view.rejectCauses(rowData)" :class="['fa', view.statuses[rowData.status]['icon'],view.statuses[rowData.status]['color']]">
                            </span>
                            <!--                        {{ statuses[props.rowData.status]['title'] }}-->
                        </template>
                        <template v-else-if="rowData.status === 'a'">
                            <span title="قابل انتخاب" class="max-content fa fa-lg fa-check-circle green-color max-content">
                            </span>
                        </template>
                    </div>
                </li>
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
    components: {VueSlideToggle, myMoneyInput},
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
            //color: rgba(0, 0, 0, .87);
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
