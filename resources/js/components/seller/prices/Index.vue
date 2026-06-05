<template>
    <my-list
            :init-data="initData"
            model="Price"
            :api-url="apiUrl"
            :fields="fields"
            :append-params="appendParams"
            :default-custom-actions="['view', 'update', 'delete']"
            search
            :per-pages="[100,200,500]"
            table-class="table-responsive table-sm table-hover"
            :filters="filters"
            :sort-order="[{field: 'api_prices.id', sortField: 'api_prices.id', direction: 'asc'}]"
            detail-row-component="seller-price-detail-row">

        <template slot="top">

            <a class="btn btn-success" :href="apiUrl + '/create'">قیمت گذاری کالای جدید</a>
            <button class="btn btn-primary" @click.prevent="bUpdate">بروزرسانی قیمت های انتخاب شده</button>

            <div class="clearfix"></div>

            <hr />
            <div v-if="loadingAjax" class="loading-ajax">در حال بارگذاری...</div>
        </template>

        <template slot="product_name" slot-scope="props">
            <a :href="props.rowData.product.link" target="_blank">{{ props.rowData.product.name }}
                <i class="fa fa-external-link"></i>
            </a>
        </template>

        <div slot="updated_at" slot-scope="props">
            {{ props.rowData.updated_at_fa.substr(0, 10) }}
        </div>

        <div slot="last_updated_by" slot-scope="props">
            <span :title="last_updated_by[props.rowData.last_updated_by]['title']">
                <i :class="['fa', last_updated_by[props.rowData.last_updated_by]['icon']]"></i>
            </span>
        </div>


        <div slot="amount" slot-scope="props">
            <template v-if="props.rowData.status !== 's'">
                <my-money-input class="form-control" :value="props.rowData.amount.toString()"
                                @change="changePrice($event, props.rowData, props.rowIndex)"></my-money-input>
            </template>
            <template v-else>
                {{ props.rowData.amount.toLocaleString() }}
            </template>
        </div>

        <div slot="num_violations" slot-scope="props" class="font-weight-bold">
            <span :class="[violationStatuses[props.rowData.num_violations]['color']]">
                {{ props.rowData.num_violations }}
                <i :class="['fa', violationStatuses[props.rowData.num_violations]['icon']]"></i>
            </span>
        </div>

        <div slot="guaranty" slot-scope="props">
            <template v-if="props.rowData.guaranty">
                {{ props.rowData.guaranty.name }}
            </template>
        </div>

        <template slot="url" slot-scope="props">
            <a v-if="props.rowData.url" :href="props.rowData.url" class="btn btn-sm btn-info" target="_blank">
                <i class="fa fa-globe"></i>
            </a>
        </template>

        <template slot="robot" slot-scope="props">
            <span v-if="props.rowData.bot_url" :title="bot_statuses[props.rowData.bot_status]['title'] +
                (props.rowData.bot_status === 'r' ? ' (' + rejectBotComments[props.rowData.reject_bot_comment] + ')' : '')"
                  :class="[bot_statuses[props.rowData.bot_status]['color']]">
                    <i :class="['fa', 'fa-lg', bot_statuses[props.rowData.bot_status]['icon']]"></i>
            </span>
            <span v-else title="بدون ربات">
                <i :class="['fa', 'fa-exclamation-triangle']"></i>
            </span>
        </template>


        <template slot="status" slot-scope="props">
            <button v-if="props.rowData.status !== 's'" :class="['btn', 'btn-sm', statuses[props.rowData.status]['color']]"
                    :title="statuses[props.rowData.status]['title']"
                    @click.prevent="publishItem(props.rowData, props.rowIndex)">
                <i :class="['fa', statuses[props.rowData.status]['icon']]"></i>
            </button>
            <span v-else :class="['btn', 'btn-sm', 'disabled', statuses[props.rowData.status]['color']]"
                  :title="statuses[props.rowData.status]['title']">
                    <i :class="['fa', statuses[props.rowData.status]['icon']]"></i>
            </span>
        </template>

        <template slot="custom-actions" slot-scope="props">

            <button class="btn btn-sm btn-primary" title="جزئیات" @click.prevent="viewItem(props.rowData, props.rowIndex)">
                <i class="fa fa-eye"></i></button>

            <template v-if="props.rowData.status !== 's'">
                <button class="btn btn-sm btn-primary" title="ویرایش" @click.prevent="editItem(props.rowData, props.rowIndex)">
                    <i class="fa fa-pencil"></i></button>
            </template>
            <template v-else>
                 <span class="btn btn-sm btn-primary disabled">
                    <i class="fa fa-pencil"></i></span>
            </template>

            <template v-if="props.rowData.status !== 's' && props.rowData.num_violations < 2">
                <button class="btn btn-sm btn-danger" title="حذف" @click.prevent="deleteItem(props.rowData, props.rowIndex)">
                    <i class="fa fa-trash"></i></button>
            </template>
            <template v-else>
                 <span class="btn btn-sm btn-danger disabled">
                    <i class="fa fa-trash"></i></span>
            </template>
        </template>


    </my-list>
</template>

<script>
    import Vue from 'vue';

    import sellerPriceDetailRow from './DetailRow';

    Vue.component('seller-price-detail-row', sellerPriceDetailRow);

    import MyMoneyInput from '../../MyMoneyInput';
    ////////Vue.component('amount-field', AmountField);
    ////
    export default {
        components: {MyMoneyInput},
        data: function () {
            let self = this;

            return {
                loadingAjax: false,
                violationStatuses: {
                    '0': {color: 'text-success', icon: 'fa-check-circle', title: ''},
                    '1': {color: 'text-info', icon: 'fa-info-circle', title: ''},
                    '2': {color: 'text-warning', icon: 'fa-exclamation-triangle', title: ''},
                    '3': {color: 'text-danger', icon: 'fa-times-circle', title: ''},
                    '4': {color: 'text-secondary', icon: 'fa-minus-circle', title: ''},
                },
                statuses: {
                    'p': {color: 'btn-success', icon: 'fa-check-circle', title: 'فعال'},
                    'u': {color: 'btn-danger', icon: 'fa-times-circle', title: 'غیر فعال'},
                    's': {color: 'btn-warning', icon: 'fa-minus-circle', title: 'معلق'},
                },
                bot_statuses: {
                    'a': {color: 'text-success', icon: 'fa-check-circle', title: 'تایید شده'},
                    'p': {color: 'text-warning', icon: 'fa-clock-o', title: 'منتظر بررسی'},
                    'r': {color: 'text-danger', icon: 'fa-times-circle', title: 'رد شده'},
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
                last_updated_by: {
                    'MAN': {color: 'btn-info', icon: 'fa-user', title: 'کاربر'},
                    'BOT': {color: 'btn-success', icon: 'fa-android', title: 'ربات'},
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
                    /*{
                        name: '__slot:updated_at',
                        title: 'بروزرسانی',
                        sortField: 'updated_at',
                        titleClass: 'text-left',
                        dataClass: 'text-center',
                    },*/
                    {
                        name: '__slot:product_name',
                        title: 'نام کالا یا خدمات',
                        titleClass: 'text-left',
                        dataClass: 'text-left',
                    },
                    {
                        name: 'last_update',
                        title: 'بروزرسانی',
                        sortField: 'updated_at',
                        titleClass: 'text-center',
                        dataClass: 'text-center nowrap',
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
                        name: '__slot:amount',
                        title: 'قیمت (تومان)',
                        sortField: 'amount',
                        titleClass: 'text-left',
                        dataClass: 'text-left en',
                    },
                    {
                        name: '__slot:num_violations',
                        title: 'تعداد تخلف',
                        sortField: 'num_violations',
                        titleClass: 'text-center',
                        dataClass: 'text-center',
                        width: '1%',
                    },
                    {
                        name: '__slot:guaranty',
                        title: 'گارانتی',
                        titleClass: 'text-center',
                        dataClass: 'text-center',
                    },
                    {
                        name: 'guaranty_duration',
                        title: 'مدت',
                        sortField: 'guaranty_duration',
                        titleClass: 'text-center',
                        dataClass: 'text-center',
                    },
                    {
                        name: 'clicks',
                        title: 'تعداد بازدید',
                        sortField: 'clicks',
                        titleClass: 'text-center',
                        dataClass: 'text-center',
                        callback(val) {
                            return val.toLocaleString();
                        }
                    },
                    {
                        name: '__slot:url',
                        title: 'لینک کالا',
                        titleClass: 'text-center nowrap',
                        dataClass: 'text-center',
                        width: '70px',
                    },
                    {
                        name: '__slot:robot',
                        title: 'ربات',
                        titleClass: 'text-center nowrap',
                        dataClass: 'text-center',
                        width: '70px',
                    },
                    {
                        name: '__slot:status',
                        title: 'انتشار',
                        titleClass: 'text-center nowrap',
                        dataClass: 'text-center',
                        width: '1%',
                    },
                    {
                        name: '__slot:custom-actions',
                        title: 'عملیات',
                        titleClass: 'text-left',
                        dataClass: 'text-center nowrap',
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
                    per_page: 100, status: '', bot_status: '', product_id: '', parent_category_id: '', category_id: '',
                    brand_id: '', num_violations: '', last_updated_by: '',
                },
                filters: [
                    {
                        name: 'status',
                        label: 'وضعیت انتشار',
                        options: function () {
                            return [
                                {text: 'فعال', value: 'p'},
                                {text: 'غیر فعال', value: 'u'},
                                {text: 'معلق', value: 's'},
                            ];
                        }
                    },
                    {
                        name: 'bot_status',
                        label: 'وضعیت ربات',
                        options: function () {
                            return [
                                {text: 'تایید شده', value: 'a'},
                                {text: 'منتظر بررسی', value: 'p'},
                                {text: 'رد شده', value: 'r'},
                            ];
                        }
                    },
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
                        name: 'num_violations',
                        label: 'وضعیت تخلف',
                        options: function () {
                            return [
                                {text: 'بدون تخلف', value: '0'},
                                {text: 'یک بار', value: '1'},
                                {text: 'دو بار', value: '2'},
                                {text: 'سه بار', value: '3'},
                                {text: 'چهار بار', value: '4'},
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
            };
        },
        props: {
            'init-data': {
                type: Object,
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
            analytics: {
                type: String,
                default() {
                    return '';
                }
            }
        },
        methods: {
            refresh () {
                let self = this;

                if (self.$children[0] && self.$children[0]) {
                    self.$children[0].getState();
                    //self.$children[0].$refs.vuetable.reload();
                }
            },
            publishItem: function (data, index) {
                return this.$children[0].publishItem(data, index);
            },
            deleteItem: function (data, index) {
                return this.$children[0].deleteItem(data, index);
            },
            editItem: function (data, index) {
                return this.$children[0].editItem(data, index);
            },
            viewItem: function (data, index) {
                return this.$children[0].viewItem(data, index);
            },
            changePrice: function (event, data, index) {
                data.amount = event.target.value;
                //console.log(data.id);
                //console.log(event.target.value);
            },
            bUpdate: function (bclear) {
                let self = this;
                let ids = self.$children[0].$refs.vuetable.selectedTo;
                let found = null;
                let items = [];

                ids.forEach(function (id) {
                    found = self.$children[0].$refs.vuetable.tableData.find(function (el) {
                        if (el.id === id) return el;
                    });

                    if (found) {
                        items.push({id: found.id, amount: found.amount});
                    }
                });

                if (ids.length === 0) {
                    self.$swal('خطا!', 'ابتدا، یک یا چند قیمت را انتخاب کنید.', 'error');
                    return false;
                }

                self.$swal({
                    title: ids.length + ' آیتم بروزرسانی خواهد شد. ادامه می دهید؟',
                    icon: 'info',
                    showCancelButton: true,
                    confirmButtonText: 'ادامه می دهم',
                    cancelButtonText: 'انصراف',
                }).then(function (result) {
                    if (result.value) {
                        self.loadingAjax = true;

                        // gtag
                        //self.$root.gtag('event', 'Click', {'event_category': 'UpdatePrice', 'event_label': self.analytics, 'event_value': ids.length});

                        axios['post'](self.apiUrl + '/b-update', {items: items})
                            .then(function (response) {
                                self.loadingAjax = false;

                                self.refresh();

                                if (response.data.success) {
                                    self.$root.toastr.success(response.data.success);
                                    self.$children[0].$refs.vuetable.selectedTo = [];
                                    self.selectedCount = 0;
                                    bclear();
                                }
                                if (response.data.error)
                                    self.$root.toastr.error(response.data.error);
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
            doFilterProduct: function (val) {
                this.appendParams.product_id = val;
                this.$children[0].doFilter();
            },
        },

        computed: {
            apiUrl: function () {
                return this.$root.siteUrl + 'seller/prices';
            },
        },
        mounted: function () {
            //window.PR = this;
        }
    }
</script>
