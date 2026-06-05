<template>
    <div class="card bg-dark detail-row">
        <div class="card-body">
            <div class="row">

                <div class="col-12">
                    <div class="inline field row no-gutters">
                        <label class="col-2">لینک ربات</label>
                        <span class="col-10 en">
                            {{ rowData.bot_url }}
                            <a :href="rowData.bot_url" target="_blank" rel="nofollow noopener noreferrer"><i
                                class="fa fa-external-link text-secondary"></i></a>
                        </span>
                    </div>
                </div>

                <div class="col-12">
                    <div class="inline field row no-gutters">
                        <label class="col-2">لینک کالا</label>
                        <span class="col-10 en">
                            {{ rowData.url }}
                            <a :href="rowData.url" target="_blank" rel="nofollow noopener noreferrer"><i
                                class="fa fa-external-link text-secondary"></i></a>
                        </span>
                    </div>
                </div>

                <div class="col-12">
                    <div class="inline field row no-gutters">
                        <label class="col-2">لینک کالا در آی تی بازار</label>
                        <span class="col-10 en">
                            {{ rowData.product.link }}
                            <a :href="rowData.product.link" target="_blank"><i
                                class="fa fa-external-link text-secondary"></i></a>
                        </span>
                    </div>
                </div>

                <div v-if="rowData.bot_status === 'r'" class="col-12">
                    <div class="inline field row no-gutters">
                        <label class="col-2">علت رد لینک ربات</label>
                        <span class="col-10">
                            {{ rejectBotComments[rowData.reject_bot_comment] }}
                        </span>
                    </div>
                </div>

                <template v-if="rowData.logs.length">
                    <div class="col-12">
                        <div class="inline field row no-gutters">
                            <label class="col-2">علت عدم آپدیت: </label>
                            <div class="col-10 text-white">
                                <template v-for="log in rowData.logs">
                                    {{ log.created_at + "-" + log.error_code + ": " + log.error_message }} <br>
                                </template>
                            </div>
                        </div>
                    </div>
                </template>

                <template v-if="$root.can('status-bot', 'Price', $parent.$parent.user)">
                    <div class="col-12">
                        <hr/>
                        <button class="btn btn-success float-left mr-1" @click.prevent="approveBotLink">تایید لینک
                            ربات
                        </button>
                        <div class="float-left">
                            <select class="form-control bg-danger text-white" @change.prevent="rejectBotLink">
                                <option value="">رد لینک ربات به علت ...؟</option>
                                <option v-for="(text, value) in rejectBotComments" :value="value">{{ text }}</option>
                            </select>
                        </div>
                    </div>
                </template>


            </div>

            <button v-if="$root.can('_list', 'UserAction')" class="find-useractions btn btn-sm btn-dark"
                    @click="findUserActions(rowData.id)">
                <i class="fa fa-search-plus"></i>
            </button>
        </div>
    </div>
</template>

<script>
export default {
    name: 'page-detail-row',
    data() {
        let self = this;

        return {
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
    methods: {
        findUserActions(id) {
            this.$root.findUserActions(id, 'page');
        },
        rejectBotLink(e) {
            let self = this;
            let ids = [self.rowData.id];
            let el = e.target;

            self.loadingAjax = true;
            axios['post'](self.$root.siteUrl + 'admin/prices/b-rejectbotlink', {
                ids: ids,
                'reject_bot_comment': el.value
            })
                .then(function (response) {
                    self.loadingAjax = false;

                    self.$root.toastr.success(response.data.message);
                    self.$root['admin-prices-list'].$refs.vuetable.toggleDetailRow(self.rowData.id);
                    self.$root['admin-prices-list'].getState();
                })
                .catch(function (error) {
                    self.loadingAjax = false;

                    if (error.response) {
                        self.$root.toastr.error(error.response.statusText);
                    }
                });
        },
        approveBotLink() {

            let self = this;
            let ids = [self.rowData.id];

            self.loadingAjax = true;
            axios['post'](self.$root.siteUrl + 'admin/prices/b-approvebotlink', {ids: ids})
                .then(function (response) {
                    self.loadingAjax = false;

                    self.$root.toastr.success(response.data.message);
                    self.$root['admin-prices-list'].$refs.vuetable.toggleDetailRow(self.rowData.id);
                    self.$root['admin-prices-list'].getState();
                })
                .catch(function (error) {
                    self.loadingAjax = false;

                    if (error.response) {
                        self.$root.toastr.error(error.response.statusText);
                    }
                });
        }
    },
    mounted() {
        //window.OO = this;
    }
}
</script>
