<template>
    <div class="card bg-white detail-row">
        <div class="card-body">
            <div class="row">
                <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                    <div class="inline field row no-gutters">
                        <label class="col-4">لینک کالا</label>
                        <span class="col-8 en">{{ rowData.url }}</span>
                    </div>
                </div>
                <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                    <div class="inline field row no-gutters">
                        <label class="col-4">لینک ربات</label>
                        <span class="col-8 en">{{ rowData.bot_url }}</span>
                    </div>
                </div>
                <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                    <div class="inline field row no-gutters">
                        <label class="col-4">وضعیت ربات</label>
                        <span class="col-8">
                            <span v-if="rowData.bot_url" :class="'btn btn-sm ' + bot_statuses[rowData.bot_status]['color']">
                                <template v-if="rowData.bot_status === 'a'">
                                    تایید شده
                                </template>
                                <template v-else-if="rowData.bot_status === 'p'">
                                    منتظر بررسی
                                </template>
                                <template v-else>
                                    رد شده
                                </template>
                                <i :class="'fa ' + bot_statuses[rowData.bot_status]['icon']"></i>
                            </span>
                            {{ (rowData.bot_status === 'r' ? ' (' + rejectBotComments[rowData.reject_bot_comment] + ')' : '') }}
                        </span>
                    </div>
                </div>
                <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                    <div class="inline field row no-gutters">
                        <label class="col-4">برند</label>
                        <span class="col-8">{{ rowData.product.brand.name }}</span>
                    </div>
                </div>

                <div v-if="rowData.num_violations" class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                    <hr />
                    <h5>تخلفات قیمت گذاری</h5>
                    <seller-prices-violations-list
                            :price-id="rowData.id">
                    </seller-prices-violations-list>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
    import SellerPricesViolationsList from "../../seller/prices/ViolationsList";
    export default {
        components: {SellerPricesViolationsList},
        data: function () {
            let self = this;

            return {
                bot_statuses: {
                    'a': {color: 'btn-success', icon: 'fa-check-circle', title: 'تایید شده'},
                    'p': {color: 'btn-warning', icon: 'fa-clock-o', title: 'منتظر بررسی'},
                    'r': {color: 'btn-danger', icon: 'fa-times-circle', title: 'رد شده'},
                },
                rejectBotComments: {
                    'bot-reject-comment-not-same': 'عدم تطابق کالا',
                    'bot-reject-comment-redirect': 'ریدایرکت شدن لینک',
                    'bot-reject-comment-differ-links': 'یکسان نبودن لینک ربات و لینک کالا',
                    'bot-reject-comment-404-error': 'خطای 404',
                    'bot-reject-comment-wrong-link': 'لینک اشتباه',
                    'bot-reject-comment-not-response': 'عدم دریافت پاسخ مناسب از سرور و بازنشدن لینک',
                    'bot-reject-no-online-buy': 'عدم امکان خرید اینترنتی',
                    'bot-reject-stock-product': 'کالای استوک',
                    'bot-reject-no-match-picture': 'عدم تطابق عکس با کالا',
                    'bot-reject-no-part-number': 'فاقد پارت نامبر',
                    'bot-reject-un-real-price': 'قیمت غیر واقعی',
                    'bot-reject-defect-information': 'نقص اطلاعات'

                },
            };
        },
        props: {
            rowData: {
                type: Object,
                required: true
            },
            rowIndex: {
                type: Number
            }
        },
    }
</script>
