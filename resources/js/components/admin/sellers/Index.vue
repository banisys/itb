<template>
    <my-list
        :init-data="initData"
        model="Seller"
        :api-url="apiUrl"
        :fields="fields"
        :user="user"
        :append-params="appendParams"
        :default-custom-actions="['view', 'delete']"
        search
        :row-class="rowClass"
        table-class="table-responsive table-hover table-sm"
        :filters="filters"
        detail-row-component="seller-detail-row">


        <template slot="top">
            <admin-sellers-assign-to-sales-expert-modal :user="user" :seller="selected"
                                                        :all-sales-experts="allSalesExperts">
            </admin-sellers-assign-to-sales-expert-modal>
        </template>

        <template slot="store_name" slot-scope="props">
            <a v-if="can('update')" :href="apiUrl + '/' + props.rowData.id + '/edit'">
                {{ props.rowData.store_name }}
            </a>
            <template v-else>{{ props.rowData.store_name }}</template>
            <a v-if="props.rowData.link" :href="props.rowData.link" target="_blank"><i class="fa fa-external-link"></i></a>
        </template>

        <template slot="negative_score" slot-scope="props">
        <span class="text-danger en" dir="ltr">
            <template v-if="props.rowData.negative_score > 0">
            -
            </template>
            {{ props.rowData.negative_score }}
            <i class="fa fa-caret-down"></i>
            </span>
        </template>


        <template slot="start_at" slot-scope="props">
        <span v-if="props.rowData.user.active_membership_service"
              :title="props.rowData.user.active_membership_service.start_at.substr(11, 8)">
        {{ props.rowData.user.active_membership_service.start_at.substr(0, 10) }}
        </span>
        </template>

        <template slot="end_at" slot-scope="props">
        <span v-if="props.rowData.user.active_membership_service"
              :title="props.rowData.user.active_membership_service.end_at.substr(11, 8)">
        {{ props.rowData.user.active_membership_service.end_at.substr(0, 10) }}
        </span>
        </template>

        <template slot="service_status" slot-scope="props">
            <span v-if="props.rowData.user.active_membership_service"
                  :class="[service_statuses[props.rowData.user.active_membership_service.active]['color']]"
                  :title="service_statuses[props.rowData.user.active_membership_service.active]['title']">
            <i :class="['fa', 'fa-lg', service_statuses[props.rowData.user.active_membership_service.active]['icon']]"></i>
            </span>

            <span v-else title="بدون سرویس">
                <i :class="['fa', 'fa-exclamation-triangle']"></i>
            </span>
        </template>

        <template slot="review_status" slot-scope="props">
            <span :class="[review_statuses[props.rowData.status]['color']]"
                  :title="review_statuses[props.rowData.status]['title']">
                <i :class="['fa', 'fa-lg', review_statuses[props.rowData.status]['icon']]"></i>
            </span>
        </template>

        <template slot="account_status" slot-scope="props">
            <span v-if="props.rowData.user"
                  :class="[account_statuses[props.rowData.user.active]['color']]"
                  :title="account_statuses[props.rowData.user.active]['title']">
                <i :class="['fa', 'fa-lg', account_statuses[props.rowData.user.active]['icon']]"></i>
            </span>
        </template>

        <template slot="robot_status" slot-scope="props">
            <span v-if="props.rowData.user.bot"
                  :class="[robot_statuses[props.rowData.user.bot.status]['color']]"
                  :title="robot_statuses[props.rowData.user.bot.status]['title']">
                <i :class="['fa', 'fa-lg', robot_statuses[props.rowData.user.bot.status]['icon']]"></i>
            </span>
            <span v-else title="بدون ربات">
                <i :class="['fa', 'fa-exclamation-triangle']"></i>
            </span>
        </template>

        <template slot="enamad_status" slot-scope="props">
        <span v-if="props.rowData.enamad" :class="[enamad_statuses[props.rowData.enamad.status]['color']]"
              :title="props.rowData.expdate ? 'تاریخ انقضا: ' + props.rowData.expdate : enamad_statuses[props.rowData.enamad.status]['title']">
            <i :class="[enamad_statuses[props.rowData.enamad.status]['icon']]"></i>
        </span>
            <span v-else :class="enamad_statuses['n']['color']"
                  :title="enamad_statuses['n']['title']">
            <i :class="enamad_statuses['n']['icon']"></i>
        </span>
        </template>

        <template slot="prices_count" slot-scope="props">
        <span v-if="props.rowData.user.membership_service">
            {{ props.rowData.pricing_count }} / {{ props.rowData.user.membership_service.prices_count }}
        </span>
        </template>

        <template slot="sales_expert" slot-scope="props">
            <template v-if="$root.can('assign', 'Seller', user)">
                <button v-if="props.rowData.user.sales_expert" :title="props.rowData.user.sales_expert.name"
                        @click.prevent="assignToSalesExpert(props.rowData, props.rowIndex)"
                        class="btn btn-info btn-sm">
                    <i :class="['fa', 'fa-user']"></i>
                </button>
                <button v-else title="مشخص نشده"
                        @click.prevent="assignToSalesExpert(props.rowData, props.rowIndex)"
                        class="btn btn-secondary btn-sm">
                    <i :class="['fa', 'fa-user']"></i>
                </button>
            </template>
            <template v-else>
                <span v-if="props.rowData.user.sales_expert" :title="props.rowData.user.sales_expert.name"
                      class="text-info">
                <i :class="['fa', 'fa-user']"></i>
                </span>
                <span v-else title="مشخص نشده" class="text-secondary">
                <i :class="['fa', 'fa-user']"></i>
                </span>
            </template>
        </template>

        <template slot="custom-actions" class="custom-actions" slot-scope="props">
            <button v-if="can('_list', 'Price')" class="btn btn-sm btn-primary" title="قیمت محصولات"
                    @click.prevent="viewPrices(props.rowData, props.rowIndex)">
                <i class="fa fa-cubes"></i></button>
        </template>

        <template v-if="mounted === true" slot="top">
            <my-bulk-message :my-list="myList"/>

            <button class="btn btn-warning float-right" data-toggle="modal" data-target="#helpModal">
                <i class="fa fa-question"></i>
                راهنما
            </button>
            <div class="clearfix"></div>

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
                                <h6>جستجوی شناسه</h6>
                                <p dir="ltr" style="text-align:left;font-weight:bold;">id:1</p>
                                <p>فروشنده با شناسه 1 را نمایش می دهد.</p>
                            </div>

                            <div class="alert alert-info">
                                <h6>جستجوی تعداد کالا</h6>
                                <p dir="ltr" style="text-align:left;font-weight:bold;">product:=300</p>
                                <p>فروشنده هایی که تعداد 300 کالا را قیمت گذاری کرده اند نمایش می دهد.</p>
                                <p dir="ltr" style="text-align:left;font-weight:bold;">product:<300</p>
                                <p>فروشنده هایی که کمتر از 300 کالا را قیمت گذاری کرده اند نمایش می دهد.</p>
                                <p dir="ltr" style="text-align:left;font-weight:bold;">product:>300</p>
                                <p>فروشنده هایی که بیشتر از 300 کالا را قیمت گذاری کرده اند نمایش می دهد.</p>
                            </div>

                            <div class="alert alert-info">
                                <h6>جستجوی آخرین بروزرسانی قیمت</h6>
                                <p dir="ltr" style="text-align:left;font-weight:bold;">update:=10</p>
                                <p>فروشنده هایی که 10 روز از آخرین بروزرسانی قیمت هایشان میگذرد را نمایش می دهد.</p>
                                <p dir="ltr" style="text-align:left;font-weight:bold;">update:<10</p>
                                <p>فروشنده هایی که کمتر از 10 روز از آخرین بروزرسانی قیمت هایشان میگذرد را نمایش می
                                    دهد.</p>
                                <p dir="ltr" style="text-align:left;font-weight:bold;">update:>10</p>
                                <p>فروشنده هایی که بیشتر از 10 روز از آخرین بروزرسانی قیمت هایشان میگذرد را نمایش می
                                    دهد.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- modal -->
            <hr/>
        </template>

        <div slot="top" v-if="$root.loading" class="loading-ajax">در حال بروزرسانی...</div>
    </my-list>
</template>

<script>
import Vue from 'vue';

import SellerDetailRow from './DetailRow';
import AdminSellersAssignToSalesExpertModal from "./AssignToSalesExpertModal";
import MyBulkMessage from "../../MyBulkMessage";

Vue.component('seller-detail-row', SellerDetailRow);

export default {
    //
    components: {MyBulkMessage, AdminSellersAssignToSalesExpertModal},
    data: function () {
        let self = this;

        return {
            selected: null,
            allSalesExperts1: [{value: '0', text: 'بدون کارشناس'}],
            loadingAjax: false,
            mounted: false,
            channels: {
                'mail': {label: 'ایمیل', theme: 'bg-warning'},
                'sms': {label: 'پیامک', theme: 'bg-danger text-white'},
                'message': {label: 'پیغام', theme: 'bg-info text-white'},
            },
            message: {
                channel: 'mail',
                mod: 'selected',
                text: '',
                ids: [],
                filters: null,
            },
            review_statuses: {
                'a': {color: 'text-success', title: 'تایید شده', icon: 'fa-check-circle'},
                'r': {color: 'text-danger', title: 'رد شده', icon: 'fa-times-circle'},
                'p': {color: 'text-warning', title: 'منتظر بررسی', icon: 'fa-clock-o'},
            },
            account_statuses: {
                '1': {color: 'text-success', title: 'فعال', icon: 'fa-check-circle'},
                '2': {color: 'text-warning', title: 'ایمیل فعال سازی', icon: 'fa-clock-o'},
                '0': {color: 'text-danger', title: 'محدود شده', icon: 'fa-times-circle'},
            },
            robot_statuses: {
                'a': {color: 'text-success', title: 'تایید شده', icon: 'fa-check-circle'},
                'r': {color: 'text-danger', title: 'رد شده', icon: 'fa-times-circle'},
                'p': {color: 'text-warning', title: 'منتظر بررسی', icon: 'fa-clock-o'},
            },
            service_statuses: {
                '1': {color: 'text-success', title: 'فعال', icon: 'fa-check-circle'},
                '0': {color: 'text-danger', title: 'غیر فعال', icon: 'fa-times-circle'},
            },
            enamad_statuses: {
                'n': {color: 'text-secondary', title: 'بررسی نشده', icon: 'fa fa-lg fa-question'},
                'h': {color: 'text-success', title: 'دارد', icon: 'fa fa-lg fa-check-circle'},
                'd': {color: 'text-danger', title: 'ندارد', icon: 'fa fa-lg fa-times-circle'},
                'e': {color: 'text-warning', title: 'منقضی شده', icon: 'fa fa-lg fa-exclamation-triangle'},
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
                    name: '__slot:store_name',
                    title: 'فروشگاه',
                    sortField: 'store_name',
                    titleClass: 'text-left',
                    dataClass: 'text-left',
                },
                {
                    name: '__slot:negative_score',
                    title: 'امتیاز منفی',
                    sortField: 'negative_score',
                    titleClass: 'text-left',
                    dataClass: 'text-center',
                },
                /*{
                    name: 'user.name',
                    title: 'فروشنده',
                    titleClass: 'text-left',
                    dataClass: 'text-center',
                },*/
                {
                    name: 'manager_name',
                    title: 'مدیر',
                    sortField: 'manager_name',
                    titleClass: 'text-left',
                    dataClass: 'text-center',
                },
                {
                    name: '__slot:start_at',
                    title: 'شروع سرویس',
                    titleClass: 'text-left nowrap',
                    dataClass: 'text-center nowrap',
                    width: '1%',
                },
                {
                    name: '__slot:end_at',
                    title: 'انقضای سرویس',
                    titleClass: 'text-left nowrap',
                    dataClass: 'text-center nowrap',
                    width: '1%',
                },
                {
                    name: '__slot:service_status',
                    title: 'سرویس',
                    titleClass: 'text-left nowrap',
                    dataClass: 'text-center',
                    width: '1%',
                },
                /*{
                    name: '__slot:service_start',
                    title: 'شروع سرویس',
                    titleClass: 'text-left',
                    dataClass: 'text-center nowrap',
                    width: '1%',
                },
                {
                    name: '__slot:service_end',
                    title: 'انقضای سرویس',
                    titleClass: 'text-left',
                    dataClass: 'text-center nowrap',
                    width: '1%',
                },*/
                {
                    name: '__slot:review_status',
                    title: 'پروفایل',
                    titleClass: 'text-left nowrap',
                    dataClass: 'text-center',
                    width: '1%',
                },
                {
                    name: '__slot:account_status',
                    title: 'اکانت',
                    titleClass: 'text-left nowrap',
                    dataClass: 'text-center',
                    width: '1%',
                },
                {
                    name: '__slot:robot_status',
                    title: 'ربات',
                    titleClass: 'text-left nowrap',
                    dataClass: 'text-center',
                    width: '1%',
                },
                {
                    name: '__slot:enamad_status',
                    title: 'اینماد',
                    sortField: 'enamad',
                    titleClass: 'text-left nowrap',
                    dataClass: 'text-center',
                    width: '1%',
                },
                {
                    name: '__slot:prices_count',
                    title: 'تعداد محصولات',
                    titleClass: 'text-left nowrap',
                    dataClass: 'text-center en',
                    width: '1%',
                },
                {
                    name: '__slot:sales_expert',
                    title: 'کارشناس فروش',
                    titleClass: 'text-left',
                    dataClass: 'text-center nowrap',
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
                city_id: '', state_id: '', review_status: '', service_status: '',
                account_status: '', robot_status: '', gender: '', website: '', sales_expert_id: '', enamad: '',
            },
            filters: [
                {
                    name: 'account_status',
                    label: 'اکانت',
                    options: function () {
                        return [
                            {text: 'محدود شده', value: 0},
                            {text: 'فعال', value: 1},
                            {text: 'ایمیل فعال سازی', value: 2},
                        ];
                    }
                },
                {
                    name: 'review_status',
                    label: 'پروفایل',
                    options: function () {
                        return [
                            {text: 'تایید شده', value: 'a'},
                            {text: 'منتظر بررسی', value: 'p'},
                            {text: 'رد شده', value: 'r'},
                        ];
                    }
                },
                {
                    name: 'service_status',
                    label: 'سرویس',
                    options: function () {
                        return [
                            {text: 'فعال', value: 1},
                            {text: 'غیر فعال', value: 0},
                            {text: 'بدون سرویس', value: 'na'},
                            {text: 'یک هفته مانده به انقضا', value: '1w'},
                            {text: 'دو هفته مانده به انقضا', value: '2w'},
                            {text: 'یک ماه مانده به انقضا', value: '1m'},
                            {text: 'یک هفته گذشته از انقضا', value: '-1w'},
                            {text: 'دو هفته گذشته از انقضا', value: '-2w'},
                            {text: 'یک ماه گذشته از انقضا', value: '-1m'},
                        ];
                    }
                },
                {
                    name: 'gender',
                    label: 'جنسیت',
                    options: function () {
                        return [
                            {text: 'مرد', value: 'male'},
                            {text: 'زن', value: 'female'}
                        ];
                    }
                },
                {
                    name: 'robot_status',
                    label: 'ربات',
                    options: function () {
                        return [
                            {text: 'تایید شده', value: 'a'},
                            {text: 'منتظر بررسی', value: 'p'},
                            {text: 'رد شده', value: 'r'},
                            {text: 'بدون ربات', value: 'na'},
                        ];
                    }
                },
                {
                    name: 'website',
                    label: 'سایت',
                    options: function () {
                        return [
                            {text: 'دارای سایت', value: '1'},
                            {text: 'بدون سایت', value: '0'},
                        ];
                    }
                },
                {
                    name: 'state_id',
                    label: 'استان',
                    options: function () {
                        return self.allstates;
                    },
                    relations: [
                        {
                            name: 'city_id',
                            label: 'شهر',
                            options: function () {
                                return self.allcities.filter(function (el) {
                                    if (el.state_id === self.appendParams['state_id']) return el;
                                });
                            }
                        },
                    ],
                },
                {
                    name: 'sales_expert_id',
                    label: 'فیلتر کارشناس فروش',
                    options: function () {
                        return self.allSalesExperts1;
                    }
                },
                {
                    name: 'enamad',
                    label: 'وضعیت اینماد',
                    options: function () {
                        return [
                            {text: 'دارد', value: 'h'},
                            {text: 'ندارد', value: 'd'},
                            {text: 'منقضی شده', value: 'e'},
                            {text: 'بررسی نشده', value: 'n'},
                        ];
                    }
                },
            ],
        };
    },
    props: {
        initData: {
            type: Object,
        },
        'user': {
            type: Object,
            required: true
        },
        'allstates': {
            type: Array,
            default() {
                return [];
            }
        },
        'allcities': {
            type: Array,
            default() {
                return [];
            }
        },
        'all-sales-experts': {
            type: Array,
            default() {
                return [];
            }
        },
    },
    computed: {
        apiUrl: function () {
            return this.$root.siteUrl + 'admin/sellers';
        },
        myList() {
            return this.$children[0];
        },
    },
    methods: {
        can: function (action, model) {
            if (this.$children[0]) {
                return this.$children[0].can(action, model);
            }

            return false;
        },
        viewMembershipservice: function (data, index) {
            let key = 'admin/membership-services';

            if (data.user && data.user.membership_service) {
                window.location = this.$root.siteUrl + key + '/' + data.user.membership_service.id + '/edit';
            } else {
                window.location = this.$root.siteUrl + key + '/create?user_id=' + data.user_id;
            }
        },
        assignToSalesExpert(data, index) {
            this.selected = data;

            $('#admin-sellers-assign-to-sales-expert-modal').modal();
        },
        viewPrices: function (data, index) {
            let self = this;
            let key = 'admin/prices';

            let state = {
                'appendParams': {'user_id': data.user_id},
                'currentPage': 1,
                'sortOrder': [],
            };

            localStorage.setItem(self.$root.siteUrl + key, JSON.stringify(state));

            window.location = self.$root.siteUrl + key;
        },
        rowClass(data, index) {
            return data.type === 'file' ? 'table-warning' : '';
        }
    },
    mounted() {
        let self = this;

        self.allSalesExperts.forEach(function (el) {
            self.allSalesExperts1.push(el);
        });

        this.mounted = true;
    }
}
</script>

<style scoped>

</style>