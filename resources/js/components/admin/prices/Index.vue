<template>
    <my-list
            id="admin-prices-list"
            model="Price"
            :api-url="apiUrl"
            :fields="fields"
            :user="user"
            :append-params="appendParams"
            :default-custom-actions="['view', 'update', 'delete']"
            search
            search-label="لینک ربات، لینک کالا"
            :filters="filters"
            table-class="table-responsive table-hover table-sm"
            detail-row-component="price-detail-row">

        <template slot="top">
            <suspend-price :user="user"></suspend-price>

            <button class="btn btn-warning" data-toggle="modal" data-target="#helpModal">
                <i class="fa fa-question"></i>
                راهنما
            </button>

            <template v-if="$root.can('status-bot', 'Price', user)">
                <div class="mr-1 float-right">
                    <select class="form-control bg-danger text-white" @change.prevent="bRejectBotLink">
                        <option value="">رد لینک ربات به علت ...؟</option>
                        <option v-for="(text, value) in rejectBotComments" :value="value">{{ text }}</option>
                    </select>
                </div>

                <button class="btn btn-success float-right mr-1" @click.prevent="bApproveBotLink">تایید لینک ربات</button>
            </template>

            <!-- Modal -->
            <div class="modal fade" id="helpModal" tabindex="-1" role="dialog" aria-labelledby="helpModalLabel"
                 aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="helpModalLabel">راهنما</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <h5>روش های مختلف جستجو:</h5>

                            <div class="alert alert-info">
                                <h6>جستجوی بر اساس  شناسه فروشگاه</h6>

                                <p dir="ltr" class="text-right font-weight-bold">seller:=1,38,41</p>
                                <p>فقط قیمت های مربوط به فروشگاه های مشخص شده را نمایش می دهد.</p>

                                <p dir="ltr" class="text-right font-weight-bold">seller:!1,38,41</p>
                                <p>همه قیمت ها بجز قیمت فروشگاه های مشخص شده را نمایش می دهد.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- modal -->
            <div class="clearfix"></div>
            <hr />
        </template>

        <template slot="product_name" slot-scope="props">
            <a v-if="$root.can('update', 'Price', user)" :href="apiUrl + '/' + props.rowData.id + '/edit'">
                {{ props.rowData.product.name }}
            </a>
            <template v-else>{{ props.rowData.product.name }}</template>
            <a v-if="props.rowData.product.link" :href="props.rowData.product.link" target="_blank"><i
                    class="fa fa-external-link"></i></a>
        </template>

        <template slot="store_name" slot-scope="props">
            {{ props.rowData.user.seller.store_name }} <span class="bg-pink btn-sm id-helper">{{ props.rowData.user.seller.id }}</span>
            <a v-if="props.rowData.user.seller.link" :href="props.rowData.user.seller.link" target="_blank"><i
                    class="fa fa-external-link"></i></a>
        </template>

        <template slot="website" slot-scope="props">
            <a v-if="props.rowData.user.seller.website" :href="props.rowData.user.seller.website"
               :title="props.rowData.user.seller.website"
               target="_blank" rel="nofollow noopener noreferrer">
                <i class="it it-website"></i>
            </a>
        </template>

        <!--
        <template slot="guaranty" slot-scope="props">
                <span v-if="props.rowData.guaranty">
                    {{ props.rowData.guaranty.name }}
                </span>
        </template>
        -->

        <span slot="amount" slot-scope="props">
            {{ props.rowData.amount.toLocaleString() }}
        </span>

        <div slot="last_updated_by" slot-scope="props">
            <span :title="last_updated_by[props.rowData.last_updated_by]['title']">
                <i :class="['fa', last_updated_by[props.rowData.last_updated_by]['icon']]"></i>
            </span>
        </div>

        <div slot="status" slot-scope="props">
            <i :title="statuses[props.rowData.status]['title']"
               :class="['it ', statuses[props.rowData.status]['icon'], statuses[props.rowData.status]['color']]"></i>
        </div>

        <div v-if="props.rowData.user.bot && props.rowData.bot_url" slot="bot_status" slot-scope="props"
             :title="bot_statuses[props.rowData.bot_status]['title']  + (props.rowData.reject_bot_comment && props.rowData.bot_status === 'r' ? ': ' + rejectBotComments[props.rowData.reject_bot_comment] : '')">
            <button v-if="$root.can('status-bot', 'Price', user)"
                    :class="['btn btn-sm', bot_statuses[props.rowData.bot_status]['bg']]"
               @click.prevent="approveBotItem(props.rowData, props.rowIndex, $event)">
                <i :class="['it', bot_statuses[props.rowData.bot_status]['icon']]"></i>
            </button>
            <span v-else :class="[bot_statuses[props.rowData.bot_status]['color']]">
                    <i :class="['it', bot_statuses[props.rowData.bot_status]['icon']]"></i>
            </span>
        </div>

        <template slot="bot_url" slot-scope="props">
            <a v-if="props.rowData.bot_url" :href="props.rowData.bot_url" target="_blank"><i class="fa fa-external-link"></i></a>
        </template>


        <template slot="custom-actions" class="custom-actions" slot-scope="props">
            <!--<button v-if="$root.can('create', 'Violation', user) && props.rowData.status === 'p'"
                    class="btn btn-sm btn-warning" title="تعلیق و اطلاع رسانی به فروشنده"
                    @click.prevent="suspendWithNotify(props.rowData, props.rowIndex)">
                <i class="fa fa-minus-circle"></i></button>-->
            <template v-if="$root.can('update-by-bot', 'Price', user) && props.rowData.user && props.rowData.user.bot && props.rowData.status !== 's'">
                <template v-if="props.rowData.user.bot.active === 1 && props.rowData.user.bot.status === 'a' && props.rowData.bot_status === 'a' && props.rowData.bot_url">
                    <button class="btn btn-sm btn-primary" title="بروزرسانی قیمت توسط ربات"
                            @click.prevent="updateByBot(props.rowData, props.rowIndex, $event)">
                        <i class="it it-robot"></i>
                    </button>
                    <!--<button v-else disabled
                            class="btn btn-sm btn-primary" title="بروزرسانی قیمت توسط ربات">
                        <i class="fa fa-asterisk rotate"></i>
                    </button>-->
                </template>
            </template>
        </template>

        <template slot="filters">
            <modal-select-seller
                    placeholder=""
                    button-caption="فیلتر فروشگاه"
                    :user="user"
                    :selected="null"
                    @change="doFilterUser"
            >
            </modal-select-seller>
            <modal-select-product
                    placeholder=""
                    button-caption="فیلتر کالا"
                    :user="user"
                    :selected="null"
                    @change="doFilterProduct"
                    :all-categories="allCategories"
                    :all-subcategories="allSubcategories"
                    :all-brands="allBrands"
            >
            </modal-select-product>
        </template>

    </my-list>


</template>

<script>
    import Vue from 'vue';

    import PriceDetailRow from './DetailRow';

    Vue.component('price-detail-row', PriceDetailRow);

    import ModalSelectSeller from "./../sellers/ModalSelectSeller";
    import ModalSelectProduct from "./../products/ModalSelectProduct";
    import SuspendPrice from "./../../SuspendPrice";
////
    export default {
        components: {ModalSelectSeller, ModalSelectProduct, SuspendPrice},
        data: function () {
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
                bot_statuses: {
                    'p': {bg: 'btn-secondary', color: 'text-secondary', icon: 'it-extend', title: 'منتظر تایید'},
                    'a': {bg: 'btn-success', color: 'text-success', icon: 'it-done1', title: 'تایید شده'},
                    'r': {bg: 'btn-danger', color: 'text-danger', icon: 'it-close', title: 'رد شده'},
                },
                amount_statuses: {
                    'g': {color: 'text-success', icon: 'check-circle'},
                    'y': {color: 'text-warning', icon: 'exclamation-triangle'},
                    'r': {color: 'text-danger', icon: 'times-circle'},
                },
                statuses: {
                    'p': {color: 'text-success', icon: 'it-done1', title: 'منتشر شده'},
                    'u': {color: 'text-danger', icon: 'it-close', title: 'عدم انتشار'},
                    's': {color: 'text-warning', icon: 'it-remove_circle_outline', title: 'معلق'},
                },
                last_updated_by: {
                    'MAN': {color: 'btn-info', icon: 'fa-user', title: 'کاربر'},
                    'BOT': {color: 'btn-success', icon: 'fa-android', title: 'ربات قیمت خوان'},
                    'SB': {color: 'btn-success', icon: 'fa-android', title: 'ربات سایت خوان'},
                },
                last_update_labels: {
                    'y': 'سال قبل',
                    'm': 'ماه قبل',
                    'd': 'روز قبل',
                    'h': 'ساعت قبل',
                    'i': 'دقیقه قبل',
                    's': 'ثانیه قبل',
                },
                fields: [
                    {
                        name: '__sequence',
                        title: 'ردیف',
                        titleClass: 'text-center',
                        dataClass: 'text-center',
                        width: '1%',
                    },
                    {
                        name: '__checkbox',
                        titleClass: 'text-center',
                        dataClass: 'text-center',
                        width: '1%',
                    },
                    {
                        name: '__slot:product_name',
                        title: 'نام کالا',
                        titleClass: 'text-left',
                        dataClass: 'text-left',
                    },
                    {
                        name: '__slot:store_name',
                        title: 'فروشگاه',
                        titleClass: 'text-center',
                        dataClass: 'text-center text-sm',
                    },
                    {
                        name: '__slot:website',
                        title: 'وب سایت',
                        titleClass: 'text-center',
                        dataClass: 'text-center',
                    },
                    /*
                    {
                        name: 'product.category.name',
                        title: 'دسته',
                        titleClass: 'text-left',
                        dataClass: 'text-center',
                    },
                    {
                        name: 'product.brand.name',
                        title: 'برند',
                        titleClass: 'text-left',
                        dataClass: 'text-center',
                    },
                    */
                    /*{
                        name: '__slot:guaranty',
                        title: 'گارانتی',
                        titleClass: 'text-left',
                        dataClass: 'text-center',
                    },
                    {
                        name: 'guaranty_duration',
                        title: 'مدت گارانتی',
                        sortField: 'guaranty_duration',
                        titleClass: 'text-left',
                        dataClass: 'text-center',
                    },*/
                    {
                        name: '__slot:amount',
                        title: 'قیمت',
                        sortField: 'amount',
                        titleClass: 'text-center',
                        dataClass: 'text-center nowrap',
                    },
                    {
                        name: 'last_update',
                        title: 'بروزرسانی',
                        sortField: 'updated_at',
                        titleClass: 'text-center',
                        dataClass: 'text-center nowrap text-secondary',
                        callback: function (val) {
                            val = val.split(' ');
                            return val[0] + ' ' + self.last_update_labels[val[1]];
                        }
                    },
                    {
                        name: '__slot:last_updated_by',
                        sortField: 'last_updated_by',
                        title: 'توسط',
                        titleClass: 'text-center',
                        dataClass: 'text-center',
                        width: '1%',
                    },
                    {
                        name: '__slot:status',
                        sortField: 'status',
                        title: 'انتشار',
                        titleClass: 'text-center',
                        dataClass: 'text-center',
                        width: '1%',
                    },
                    {
                        name: '__slot:bot_status',
                        title: 'ربات',
                        sortField: 'bot_status',
                        titleClass: 'text-center',
                        dataClass: 'text-center',
                        width: '1%',
                    },
                    {
                        name: '__slot:bot_url',
                        title: 'لینک',
                        titleClass: 'text-left',
                        dataClass: 'text-center',
                        width: '1%',
                    },
                    {
                        name: 'attempts',
                        title: 'خطا',
                        sortField: 'attempts',
                        titleClass: 'text-center',
                        dataClass: 'text-center',
                        width: '1%',
                    },
                    {
                        name: '__slot:custom-actions',
                        title: 'عملیات',
                        titleClass: 'text-left',
                        dataClass: 'text-right nowrap',
                        width: '1%',
                    },
                    {
                        name: 'id',
                        title: 'شناسه',
                        sortField: 'id',
                        titleClass: 'text-center',
                        dataClass: 'text-center',
                        width: '80px',
                    },
                ],
                appendParams: {
                    user_id: '', product_id: '', bot_status: '', status: '', guaranty_id: '',
                    seller_bot_status: '', seller_bot_active: '', last_updated_by : '', parent_category_id: '', category_id: '',
                    brand_id: ''
                },
                filters: [
                    {
                        name: 'parent_category_id',
                        label: 'همه دسته ها',
                        options: function () {
                            return self.allCategories;
                        },
                        relations: [
                            {
                                name: 'category_id',
                                label: 'همه زیردسته ها',
                                options: function () {
                                    return self.allSubcategories.filter(function (el) {
                                        if (el.parent_id === self.appendParams['parent_category_id']) return el;
                                    });
                                }
                            },
                            {
                                name: 'brand_id',
                                label: 'همه برندها',
                                options: function () {
                                    let category_id = self.appendParams['category_id'];
                                    if (!category_id)
                                        category_id = self.appendParams['parent_category_id'];

                                    return self.allBrands.filter(function (el) {
                                        if (el.category_id === category_id) return el;
                                    });
                                }
                            }
                        ],
                    },
                    {
                        name: 'seller_bot_status',
                        label: 'وضعیت ربات',
                        options: function () {
                            return [
                                {text: 'منتظر تایید', value: 'p'},
                                {text: 'تایید شده', value: 'a'},
                                {text: 'رد شده', value: 'r'},
                            ];
                        }
                    },
                    {
                        name: 'seller_bot_active',
                        label: 'وضعیت عملیاتی ربات',
                        options: function () {
                            return [
                                {text: 'فعال', value: '1'},
                                {text: 'غیر فعال', value: '0'},
                            ];
                        }
                    },
                    {
                        name: 'bot_status',
                        label: 'وضعیت لینک ربات قیمت',
                        options: function () {
                            return [
                                {text: 'منتظر تایید', value: 'p'},
                                {text: 'تایید شده', value: 'a'},
                                {text: 'رد شده', value: 'r'},
                            ];
                        }
                    },
                    {
                        name: 'status',
                        label: 'وضعیت انتشار قیمت',
                        options: function () {
                            return [
                                {text: 'منتشر شده', value: 'p'},
                                {text: 'عدم انتشار', value: 'u'},
                                {text: 'معلق', value: 's'},
                            ];
                        }
                    },
                    {
                        name: 'last_updated_by',
                        label: 'بروزرسانی توسط',
                        options: function () {
                            return [
                                {text: 'ربات', value: 'BOT'},
                                {text: 'کاربر', value: 'MAN'},
                            ];
                        }
                    },
                ],
            /*
            batchActions: [
                {
                    name: 'bPublish',
                    label: 'انتشار',
                    callback: self.bPublish
                },
                {
                    name: 'bUnpublish',
                    label: 'عدم انتشار',
                    callback: self.bUnpublish
                },

                {
                    name: 'bApproveBotLink',
                    label: 'تایید لینک ربات',
                    callback: self.bApproveBotLink
                },
                {
                    name: 'bRejectBotLink',
                    label: 'عدم تایید لینک ربات',
                    callback: self.bRejectBotLink
                },

                ],
                */
            };
        },
        props: {
            'init-data': {
                type: Object,
            },
            'user': {
                type: Object,
                required: true
            },
            'all-brands': {
                type: Array,
                default() {
                    return [];
                }
            },
            'all-categories': {
                type: Array,
                default() {
                    return [];
                }
            },
            'all-subcategories': {
                type: Array,
                default() {
                    return [];
                }
            },
        },
        methods: {
            can(action, model) {
                return this.$root.can(action, model, this.user);
            },
            doFilterUser: function (val) {
                this.appendParams.user_id = val;
                this.$children[0].onFilter();
            },
            doFilterProduct: function (val) {
                this.appendParams.product_id = val;
                this.$children[0].onFilter();
            },
            approveBotItem(data, index, e) {
                let self = this;
                let jel = $(e.currentTarget);

                jel.attr('disabled', '');
                self.$root.loading = true;
                axios['post'](self.apiUrl + '/' + data.id + '/approve-bot',)
                    .then(function (response) {
                        jel.removeAttr('disabled');
                        self.$root.loading = false;
                        //self.table.tableData[index].bot_status = self.table.tableData[index].bot_status === 'a' ? self.table.tableData[index].bot_status = 'p' : self.table.tableData[index].bot_status = 'a';
                        self.table.reload();
                        self.$root.toastr.success(response.data.message);
                    })
                    .catch(function (error) {
                        jel.removeAttr('disabled');
                        self.$root.fireError(error);
                    });
            },
            updateByBot(data, index, e) {
                let self = this;
                let jel = $(e.currentTarget);

                jel.attr('disabled', '');
                data.processing = 1;
                self.$root.loading = true;
                axios['post'](self.apiUrl + '/' + data.id + '/update-by-bot',)
                    .then(function (response) {
                        jel.removeAttr('disabled');
                        self.$root.loading = false;
                        data.amount = response.data.price.amount;
                        data.last_update = response.data.price.last_update;
                        data.last_updated_by = response.data.price.last_updated_by;
                        data.status = response.data.price.status;
                        data.attempts = response.data.price.attempts;
                        data.bot_status = response.data.price.bot_status;
                        data.reject_bot_comment = response.data.price.reject_bot_comment;
                        data.processing = response.data.price.processing;
                        if (response.data.status){
                          self.$root.toastr.success(response.data.message);
                        }else{
                          self.$root.toastr.error(response.data.message);
                        }

                    })
                    .catch(function (error) {
                        jel.removeAttr('disabled');
                        self.$root.fireError(error);
                        data.processing = 0;
                    });
            },
            publishItem: function (data, index) {
                return this.$children[0].publishItem(data, index);
            },
            bPublish(bclear) {
                let self = this;
                let ids = self.$children[0].$refs.vuetable.selectedTo;

                if (ids.length === 0) {
                    self.$swal('خطا!', 'ابتدا، یک یا چند آیتم را انتخاب کنید.', 'error');
                    return false;
                }

                self.$swal({
                    title: ids.length + ' آیتم منتشر خواهد شد. ادامه می دهید؟',
                    icon: 'info',
                    showCancelButton: true,
                    confirmButtonText: 'ادامه می دهم',
                    cancelButtonText: 'انصراف',
                }).then(function (result) {
                    if (result.value) {
                        self.loadingAjax = true;

                        axios['post'](self.apiUrl + '/b-publish', {ids: ids})
                            .then(function (response) {
                                self.loadingAjax = false;

                                self.$children[0].$refs.vuetable.refresh();
                                self.$root.toastr.success('با موفقیت انجام شد!');
                                self.$children[0].$refs.vuetable.selectedTo = [];
                                self.selectedCount = 0;
                                bclear();
                            })
                            .catch(function (error) {
                                self.loadingAjax = false;

                                if (error.response) {
                                    self.$root.toastr.error(error.response.statusText);
                                }
                            });
                    }
                }).catch(function () {
                    self.$children[0].$refs.vuetable.selectedTo = [];
                    self.selectedCount = 0;
                    bclear();
                });
            },
            bUnpublish(bclear) {
                let self = this;
                let ids = self.$children[0].$refs.vuetable.selectedTo;

                if (ids.length === 0) {
                    self.$swal('خطا!', 'ابتدا، یک یا چند آیتم را انتخاب کنید.', 'error');
                    return false;
                }

                self.$swal({
                    title: ids.length + ' آیتم از انتشار خارج خواهد شد. ادامه می دهید؟',
                    icon: 'info',
                    showCancelButton: true,
                    confirmButtonText: 'ادامه می دهم',
                    cancelButtonText: 'انصراف',
                }).then(function (result) {
                    if (result.value) {
                        self.loadingAjax = true;

                        axios['post'](self.apiUrl + '/b-unpublish', {ids: ids})
                            .then(function (response) {
                                self.loadingAjax = false;

                                self.$children[0].$refs.vuetable.refresh();
                                self.$root.toastr.success('با موفقیت انجام شد!');
                                self.$children[0].$refs.vuetable.selectedTo = [];
                                self.selectedCount = 0;
                                bclear();
                            })
                            .catch(function (error) {
                                self.loadingAjax = false;

                                if (error.response) {
                                    self.$root.toastr.error(error.response.statusText);
                                }
                            });
                    }
                }).catch(function () {
                    self.$children[0].$refs.vuetable.selectedTo = [];
                    self.selectedCount = 0;
                    bclear();
                });
            },
            bApproveBotLink() {
                let self = this;
                let ids = self.$children[0].$refs.vuetable.selectedTo;

                if (ids.length === 0) {
                    self.$swal('خطا!', 'ابتدا، یک یا چند آیتم را انتخاب کنید.', 'error');
                    return false;
                }

                self.$swal({
                    title: 'لینک ربات ' + ids.length + ' آیتم تایید خواهد شد. ادامه می دهید؟',
                    icon: 'info',
                    showCancelButton: true,
                    confirmButtonText: 'ادامه می دهم',
                    cancelButtonText: 'انصراف',
                }).then(function (result) {
                    if (result.value) {
                        self.loadingAjax = true;

                        axios['post'](self.apiUrl + '/b-approvebotlink', {ids: ids})
                            .then(function (response) {
                                self.loadingAjax = false;

                                self.$children[0].getState();
                                self.$children[0].$refs.vuetable.selectedTo = [];
                                self.selectedCount = 0;

                                self.$root.toastr.success(response.data.message);
                            })
                            .catch(function (error) {
                                self.loadingAjax = false;

                                if (error.response) {
                                    self.$root.toastr.error(error.response.statusText);
                                }
                            });
                    }
                }).catch(function () {
                    self.$children[0].$refs.vuetable.selectedTo = [];
                    self.selectedCount = 0;
                });
            },
            bRejectBotLink(e) {
                let self = this;
                let ids = self.$children[0].$refs.vuetable.selectedTo;
                let el = e.target;
                let val = el.value;
                el.value = '';

                if (ids.length === 0) {
                    self.$swal('خطا!', 'ابتدا، یک یا چند آیتم را انتخاب کنید.', 'error');
                    return false;
                }


                self.$swal({
                    title: 'لینک ربات ' + ids.length + ' آیتم رد خواهد شد. ادامه می دهید؟',
                    icon: 'info',
                    showCancelButton: true,
                    confirmButtonText: 'ادامه می دهم',
                    cancelButtonText: 'انصراف',
                }).then(function (result) {
                    if (result.value) {
                        self.loadingAjax = true;

                        axios['post'](self.apiUrl + '/b-rejectbotlink', {ids: ids, 'reject_bot_comment': val})
                            .then(function (response) {
                                self.loadingAjax = false;

                                self.$children[0].getState();
                                self.$root.toastr.success('با موفقیت انجام شد!');
                                self.$children[0].$refs.vuetable.selectedTo = [];
                                self.selectedCount = 0;
                            })
                            .catch(function (error) {
                                self.loadingAjax = false;

                                if (error.response) {
                                    self.$root.toastr.error(error.response.statusText);
                                }
                            });
                    }
                }).catch(function () {
                    self.$children[0].$refs.vuetable.selectedTo = [];
                    self.selectedCount = 0;
                });
            },
            suspendWithNotify (data, index) {
                let self = this;
                self.$root.adminSuspendPrice(data.id, data.user.seller.store_name, data.product.name);
            }
        },
        computed: {
            apiUrl: function () {
                return this.$root.siteUrl + 'admin/prices';
            },
            table() {
                return this.$children[0].$refs.vuetable;
            }
        },
        created: function () {
            //window.B = this;
        }
    }
</script>
